<?php

namespace App\Http\Controllers;

use App\AppNotification;
use App\Contribuable;
use App\Document;
use App\DocumentDownload;
use App\Services\ContribuableFichePdf;
use App\Services\MailDeliveryService;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Contrôleur de gestion des contribuables, de leur fiche détaillée et de son export PDF.
 */
class ContribuableController extends Controller
{
    /** Affiche la vue répertoire des contribuables. */
    public function index()
    {
        // On passe les contribuables déjà existants en base, pour que la page
        // n'affiche pas un tableau vide tant que le JS n'a pas fait de fetch().
        return view('contribuables.index', [
            'initialContribuables' => Contribuable::latest()->get(),
        ]);
    }

    /** Enregistre un nouveau contribuable. */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        return Contribuable::create($data);
    }

    /** Met à jour un contribuable et synchronise l'e-mail du compte portail associé. */
    public function update(Request $request, Contribuable $contribuable, MailDeliveryService $mailDelivery)
    {
        $data = $this->validated($request, $contribuable->id);
        $account = $contribuable->user;
        if ($account && empty($data['email'])) {
            throw ValidationException::withMessages([
                'email' => ['Un e-mail est obligatoire lorsqu’un compte contribuable est associé.'],
            ]);
        }
        if ($account && User::where('email', $data['email'])->where('id', '<>', $account->id)->exists()) {
            throw ValidationException::withMessages([
                'email' => ['Cette adresse e-mail est déjà utilisée par un autre compte.'],
            ]);
        }

        $emailChanged = $account && strcasecmp($account->email, (string) $data['email']) !== 0;
        $temporaryPassword = $emailChanged ? Str::random(14) : null;
        DB::transaction(function () use ($contribuable, $data, $account, $emailChanged, $temporaryPassword) {
            $contribuable->update($data);
            if ($emailChanged) {
                $account->email = $data['email'];
                $account->password = Hash::make($temporaryPassword);
                $account->must_change_password = false;
                $account->save();
            }
        });
        if ($emailChanged) {
            $mailDelivery->notifyTaxpayerAccountCreated($account, $temporaryPassword);
        }

        return $contribuable;
    }

    /** Retourne en JSON toutes les informations, obligations, alertes et documents du contribuable. */
    public function show(Contribuable $contribuable)
    {
        return response()->json($this->buildDetailPayload($contribuable));
    }

    /** Génère et télécharge la fiche complète du contribuable au format PDF. */
    public function downloadFiche(Contribuable $contribuable, ContribuableFichePdf $pdfGenerator)
    {
        $payload = $this->buildDetailPayload($contribuable);
        $pdf = $pdfGenerator->render($payload);
        $baseName = Str::slug($contribuable->nom_raison_sociale ?: $contribuable->nom ?: 'contribuable');
        $fileName = 'fiche-'.($baseName ?: 'contribuable').'-'.$contribuable->id.'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
            'Content-Length' => strlen($pdf),
        ]);
    }

    /** Agrège les données complètes (fiche, compte, synthèse, obligations, alertes, documents). */
    private function buildDetailPayload(Contribuable $contribuable): array
    {
        $contribuable->load('user');
        $obligations = $contribuable->obligations()
            ->with(['trackedDocType', 'documents'])
            ->orderBy('date_limite')
            ->orderByDesc('annee')
            ->get();

        $documents = $contribuable->documents()
            ->actifs()
            ->latest()
            ->get();

        $obligationIds = $obligations->pluck('id');
        $documentIds = $documents->pluck('id');

        $alerts = AppNotification::with('obligation')
            ->where(function ($query) use ($contribuable, $obligationIds, $documentIds) {
                $query->where('contribuable_id', $contribuable->id);
                if ($obligationIds->isNotEmpty()) {
                    $query->orWhereIn('obligation_id', $obligationIds);
                }
                if ($documentIds->isNotEmpty()) {
                    $query->orWhereIn('document_id', $documentIds);
                }
            })
            ->orderByRaw("CASE type WHEN 'retard' THEN 0 WHEN 'aujourdhui' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at')
            ->get()
            ->unique(function (AppNotification $notification) {
                return $notification->type.'|'.$notification->title.'|'.$notification->message;
            })
            ->values();

        $downloads = $contribuable->downloads()
            ->with('document')
            ->latest()
            ->get()
            ->map(function (DocumentDownload $download) {
                return [
                    'document' => $download->document ? $download->document->nom : 'Document supprimé',
                    'downloaded_at' => $download->created_at->format('d/m/Y H:i'),
                ];
            })
            ->values();

        $obligationsFront = $obligations->map(function ($obligation) {
            return $obligation->toFront();
        })->values();

        $alertsFront = $alerts->map(function (AppNotification $notification) {
            return $notification->toFront();
        })->values();

        $documentsFront = $documents->map(function (Document $document) {
            return $document->toFront();
        })->values();

        $enRetard = $obligationsFront->where('statut_effectif', 'penalite')->count();
        $enAttente = $obligationsFront->filter(function ($item) {
            return ! in_array($item['statut'], ['declare', 'justificatif_depose'], true);
        })->count();
        $proches = $obligationsFront->filter(function ($item) {
            return in_array($item['echeance_bucket'] ?? null, ['proche', 'aujourdhui'], true);
        })->count();
        $cloturees = $obligationsFront->count() - $enAttente;

        return [
            'contribuable' => $contribuable->toArray(),
            'account' => $contribuable->user ? [
                'email' => $contribuable->user->email,
                'status' => $contribuable->user->status,
            ] : null,
            'summary' => [
                'obligations_total' => $obligationsFront->count(),
                'obligations_en_attente' => $enAttente,
                'obligations_en_retard' => $enRetard,
                'obligations_proches' => $proches,
                'obligations_cloturees' => $cloturees,
                'alerts_count' => $alertsFront->count(),
                'alerts_unread' => $alertsFront->where('unread', true)->count(),
                'documents_count' => $documentsFront->count(),
                'downloads_count' => $downloads->count(),
            ],
            'obligations' => $obligationsFront->all(),
            'alerts' => $alertsFront->all(),
            'documents' => $documentsFront->all(),
            'downloads' => $downloads->all(),
        ];
    }

    /** Supprime un contribuable (action réservée à l'administrateur). */
    public function destroy(Contribuable $contribuable)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'La suppression est réservée à l’administrateur.');
        }

        $contribuable->delete();

        return response()->json(['success' => true]);
    }

    /** Supprime en masse les contribuables sélectionnés (administrateur uniquement). */
    public function bulkDestroy(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'La suppression est réservée à l’administrateur.');
        }

        $data = $request->validate([
            'ids' => 'required|array|min:1|max:100',
            'ids.*' => 'required|integer|distinct|exists:contribuables,id,deleted_at,NULL',
        ]);
        $ids = array_map('intval', $data['ids']);
        $contribuables = Contribuable::whereIn('id', $ids)->get();

        DB::transaction(function () use ($contribuables) {
            foreach ($contribuables as $contribuable) {
                $contribuable->delete();
            }
        });

        return response()->json([
            'success' => true,
            'count' => $contribuables->count(),
            'ids' => $contribuables->pluck('id')->values(),
        ]);
    }

    /** Valide et normalise les champs du formulaire contribuable. */
    private function validated(Request $request, $ignoreId = null): array
    {
        $data = $request->validate([
            'nom' => 'nullable|string|max:255',
            'nom_raison_sociale' => 'required|string|max:255',
            'prenom_sigle' => 'nullable|string|max:255',
            'niu' => 'nullable|string|max:50',
            'email' => ['nullable', 'email', 'max:255'],
            'activite_principale' => 'nullable|string|max:255',
            'regime' => 'nullable|string|max:100',
            'cat' => 'nullable|string|max:100',
            'centre_rattachement' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:255',
            'quartier' => 'nullable|string|max:255',
            'lieux_dit' => 'nullable|string|max:255',
            'montant' => 'nullable|integer|min:0',
            't1' => 'nullable|integer|min:0', 't2' => 'nullable|integer|min:0',
            't3' => 'nullable|integer|min:0', 't4' => 'nullable|integer|min:0', 'tdl' => 'nullable|integer|min:0',
            'impots' => 'nullable|integer|min:0', 'loyer' => 'nullable|integer|min:0', 'bail' => 'nullable|integer|min:0',
            'precompte' => 'nullable|integer|min:0', 'timbre' => 'nullable|integer|min:0',
            'frais_paiement' => 'nullable|integer|min:0',
            'fs_paye' => 'nullable|integer|min:0', 'fs_non_paye' => 'nullable|integer|min:0',
            'ai_igs' => 'nullable|date', 'ai_bail' => 'nullable|date', 'ai_precompte' => 'nullable|date',
            'q_igs' => 'nullable|date', 'q_bail' => 'nullable|date', 'q_precompte' => 'nullable|date',
            'acf_igs' => 'nullable|date', 'acf_bail' => 'nullable|date', 'acf_precompte' => 'nullable|date',
            'lieu' => 'nullable|string|max:255',
            'tel' => 'nullable|string|max:30',
        ]);
        $data['nom'] = $data['nom_raison_sociale'];
        if (! empty($data['email'])) {
            $data['email'] = strtolower(trim($data['email']));
            $duplicate = Contribuable::withTrashed()
                ->whereRaw('LOWER(email) = ?', [$data['email']])
                ->when($ignoreId, function ($q) use ($ignoreId) {
                    $q->where('id', '<>', $ignoreId);
                })
                ->first();
            if ($duplicate) {
                $message = $duplicate->trashed()
                    ? 'Un contribuable utilisant cette adresse e-mail se trouve dans les archives (corbeille).'
                    : 'Cette adresse e-mail est déjà associée à un autre contribuable.';
                throw ValidationException::withMessages(['email' => [$message]]);
            }
        }

        return $data;
    }
}
