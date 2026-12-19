<?php

namespace App\Services;

use App\AppNotification;
use App\Document;
use App\EmailDelivery;
use App\Obligation;
use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Service d'envoi, de journalisation et de reprise des e-mails transactionnels.
 */
class MailDeliveryService
{
    /** Relance l'envoi d'un e-mail précédemment échoué ou en attente. */
    public function retry(EmailDelivery $delivery)
    {
        $user = $delivery->user;
        if (! $user) {
            return null;
        }

        if ($delivery->event_type === 'account_activation') {
            $temporaryPassword = Str::random(14);
            $user->password = Hash::make($temporaryPassword);
            $user->must_change_password = false;
            $user->save();
            $message = 'Votre compte contribuable FiscalTrack est prêt. Identifiant : '.$user->email.'. Mot de passe temporaire : '.$temporaryPassword.'. Nous vous conseillons de le remplacer après votre première connexion.';

            return $this->send(
                $user,
                $delivery->event_type,
                'FiscalTrack — Vos identifiants de connexion',
                $message,
                url('/login'),
                $delivery->event_key,
                ['contribuable_id' => $delivery->contribuable_id]
            );
        }

        if ($delivery->event_type === 'document' && $delivery->document) {
            $document = $delivery->document;
            return $this->send(
                $user,
                $delivery->event_type,
                'FiscalTrack — Nouveau justificatif disponible',
                'Un nouveau justificatif est disponible dans votre espace FiscalTrack : '.$document->nom.'.',
                url('/espace-contribuable'),
                $delivery->event_key,
                ['contribuable_id' => $delivery->contribuable_id, 'obligation_id' => $delivery->obligation_id, 'document_id' => $delivery->document_id]
            );
        }

        if ($delivery->event_type === 'document_download' && $delivery->document && $delivery->contribuable_id) {
            $document = $delivery->document;
            $name = $document->contribuable ? $document->contribuable->nom : 'Un contribuable';
            return $this->send(
                $user,
                $delivery->event_type,
                'FiscalTrack — Justificatif téléchargé',
                $name.' a téléchargé le justificatif « '.$document->nom.' ». ',
                url('/contribuables'),
                $delivery->event_key,
                ['contribuable_id' => $delivery->contribuable_id, 'obligation_id' => $delivery->obligation_id, 'document_id' => $delivery->document_id]
            );
        }

        if (strpos($delivery->event_type, 'obligation_') === 0 && $delivery->obligation) {
            $type = substr($delivery->event_type, strlen('obligation_'));
            $labels = [
                'proche' => ['Échéance proche', 'Une échéance approche.'],
                'aujourdhui' => ['Échéance du jour', 'Une obligation arrive à échéance aujourd’hui.'],
                'retard' => ['Échéance dépassée', 'Une obligation est en retard.'],
            ];
            if (! isset($labels[$type])) {
                return null;
            }

            return $this->send(
                $user,
                $delivery->event_type,
                'FiscalTrack — '.$labels[$type][0],
                $labels[$type][1].' Connectez-vous pour consulter les détails.',
                url('/espace-contribuable'),
                $delivery->event_key,
                ['contribuable_id' => $delivery->contribuable_id, 'obligation_id' => $delivery->obligation_id]
            );
        }

        return null;
    }

    /** Envoie un e-mail via Laravel Mail et trace la tentative dans `email_deliveries`. */
    public function send(User $user, $type, $title, $message, $url, $eventKey, array $references = [])
    {
        $delivery = EmailDelivery::firstOrNew(['event_key' => $eventKey]);
        if ($delivery->exists && $delivery->status === 'sent') {
            return true;
        }

        $delivery->fill([
            'user_id' => $user->id,
            'contribuable_id' => isset($references['contribuable_id']) ? $references['contribuable_id'] : null,
            'obligation_id' => isset($references['obligation_id']) ? $references['obligation_id'] : null,
            'document_id' => isset($references['document_id']) ? $references['document_id'] : null,
            'event_type' => $type,
            'recipient' => $user->email,
            'status' => 'pending',
            'attempt_count' => ((int) $delivery->attempt_count) + 1,
            'attempted_at' => now(),
            'sent_at' => null,
            'error_message' => null,
        ]);
        $delivery->save();

        try {
            Mail::to($user->email)->send(new \App\Mail\AlerteContribuableMail($title, $message, $url));
        } catch (\Throwable $exception) {
            $delivery->status = 'failed';
            $delivery->error_message = Str::limit($exception->getMessage(), 4000, '');
            $delivery->save();
            Log::error('FiscalTrack email delivery failed.', [
                'delivery_id' => $delivery->id,
                'event_type' => $type,
                'recipient' => $user->email,
                'error' => $exception->getMessage(),
            ]);

            return null;
        }

        $delivery->status = 'sent';
        $delivery->sent_at = now();
        $delivery->save();

        return true;
    }

    /** Crée une notification in-app et envoie un e-mail lorsqu'un justificatif est disponible. */
    public function notifyDocumentAvailable(Document $document)
    {
        $contribuable = $document->contribuable;
        $user = $contribuable ? $contribuable->user : null;
        if (! $user || $user->status !== 'active') {
            return false;
        }

        $key = 'document:'.$document->id;
        AppNotification::firstOrCreate(
            ['dedupe_key' => 'taxpayer:'.$user->id.':'.$key],
            [
                'obligation_id' => $document->obligation_id,
                'user_id' => $user->id,
                'contribuable_id' => $contribuable->id,
                'document_id' => $document->id,
                'type' => 'document',
                'title' => 'Nouveau justificatif disponible',
                'message' => $document->nom.' est disponible dans votre espace.',
            ]
        );

        return $this->send(
            $user,
            'document',
            'FiscalTrack — Nouveau justificatif disponible',
            'Un nouveau justificatif est disponible dans votre espace FiscalTrack : '.$document->nom.'.',
            url('/espace-contribuable'),
            'document:'.$document->id.':user:'.$user->id,
            ['contribuable_id' => $contribuable->id, 'obligation_id' => $document->obligation_id, 'document_id' => $document->id]
        );
    }

    /** Envoie au contribuable ses identifiants de connexion lors de la création ou mise à jour du compte. */
    public function notifyTaxpayerAccountCreated(User $user, ?string $temporaryPassword = null)
    {
        $emailHash = sha1(strtolower(trim((string) $user->email)));
        $message = 'Votre compte contribuable FiscalTrack est prêt. Identifiant : '.$user->email.'.';
        if ($temporaryPassword) {
            $message .= ' Mot de passe temporaire : '.$temporaryPassword.'. Nous vous conseillons de le remplacer après votre première connexion.';
        } else {
            $message .= ' Connectez-vous avec votre mot de passe habituel.';
        }

        return $this->send(
            $user,
            'account_activation',
            'FiscalTrack — Vos identifiants de connexion',
            $message,
            url('/login'),
            'account:'.$user->id.':activation:'.$emailHash,
            ['contribuable_id' => $user->contribuable_id]
        );
    }

    /** Enregistre une alerte et prévient l'administration lorsqu'un contribuable télécharge une pièce. */
    public function notifyDocumentDownloaded(Document $document, $downloadId)
    {
        $contribuable = $document->contribuable;
        if (! $contribuable) {
            return;
        }

        AppNotification::firstOrCreate(
            ['dedupe_key' => 'download:'.$downloadId],
            [
                'obligation_id' => $document->obligation_id,
                'user_id' => null,
                'contribuable_id' => $contribuable->id,
                'document_id' => $document->id,
                'type' => 'download',
                'title' => 'Justificatif téléchargé',
                'message' => $contribuable->nom.' a téléchargé « '.$document->nom.' ». ',
            ]
        );

        $recipients = User::whereIn('role', ['admin', 'responsable_fiscal'])
            ->where('status', 'active')
            ->get();

        foreach ($recipients as $recipient) {
            $this->send(
                $recipient,
                'document_download',
                'FiscalTrack — Justificatif téléchargé',
                $contribuable->nom.' a téléchargé le justificatif « '.$document->nom.' ».',
                url('/contribuables'),
                'download:'.$downloadId.':user:'.$recipient->id,
                ['contribuable_id' => $contribuable->id, 'obligation_id' => $document->obligation_id, 'document_id' => $document->id]
            );
        }
    }

    /** Envoie un e-mail de rappel d'échéance (proche, du jour ou en retard) au contribuable. */
    public function sendObligationReminder(User $user, Obligation $obligation, $type, $title, $message)
    {
        return $this->send(
            $user,
            'obligation_'.$type,
            'FiscalTrack — '.$title,
            $message,
            url('/espace-contribuable'),
            'obligation:'.$obligation->id.':'.$type.':'.$obligation->date_limite->format('Y-m-d').':user:'.$user->id,
            ['contribuable_id' => $obligation->contribuable_id, 'obligation_id' => $obligation->id]
        );
    }
}
