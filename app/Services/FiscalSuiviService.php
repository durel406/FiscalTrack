<?php

namespace App\Services;

use App\AppNotification;
use App\Document;
use App\Obligation;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FiscalSuiviService
{
    /**
     * KPIs de suivi fiscal pour le dashboard.
     */
    public function kpis($obligations = null)
    {
        if ($obligations === null) {
            $obligations = Obligation::with(['documents'])
                ->where(function ($q) {
                    $q->whereNull('contribuable_id')->orWhereHas('contribuable');
                })
                ->get();
        }

        $enAttente = 0;
        $enRetard = 0;
        $proches = 0;
        $aujourdhui = 0;
        $cloturees = 0;
        $sansPiece = 0;
        $avecPiece = 0;

        foreach ($obligations as $o) {
            $cloturee = $o->isCloturee();
            $bucket = Obligation::echeanceBucket($o->joursAvantEcheance(), $cloturee);
            $docs = $o->relationLoaded('documents')
                ? $o->documents->whereNull('archived_at')
                : $o->documents()->actifs()->get();
            $hasPiece = $docs->contains(function ($d) {
                return ! empty($d->fichier_path);
            });

            if ($cloturee) {
                $cloturees++;
            } else {
                $enAttente++;
                if ($bucket === 'retard') {
                    $enRetard++;
                }
                if ($bucket === 'proche') {
                    $proches++;
                }
                if ($bucket === 'aujourdhui') {
                    $aujourdhui++;
                }
                if (! $hasPiece) {
                    $sansPiece++;
                }
            }

            if ($hasPiece) {
                $avecPiece++;
            }
        }

        $total = $obligations->count();
        return [
            'contribuables_actifs'   => \App\Contribuable::where('statut', 'active')->count(),
            'contribuables_total'    => \App\Contribuable::count(),
            'obligations_total'      => $total,
            'obligations_en_attente' => $enAttente,
            'obligations_en_retard'  => $enRetard,
            'obligations_proches'    => $proches,
            'obligations_aujourdhui' => $aujourdhui,
            'obligations_cloturees'  => $cloturees,
            'avec_justificatif'      => $avecPiece,
            'documents_ged'          => Document::actifs()
                ->where(function ($q) {
                    $q->whereNull('contribuable_id')->orWhereHas('contribuable');
                })
                ->count(),
            'documents_total'        => Document::where(function ($q) {
                    $q->whereNull('contribuable_id')->orWhereHas('contribuable');
                })
                ->count(),
            'notifications_non_lues' => AppNotification::unread()->count(),
        ];
    }

    /**
     * Synchronise les notifications in-app à partir des échéances d'obligations ouvertes.
     * Règle : J-7, J, retard — uniquement si non clôturée.
     */
    public function syncNotifications()
    {
        $today = Carbon::today();
        $created = 0;

        $obligations = Obligation::with(['contribuable.user', 'trackedDocType'])
            ->where(function ($q) {
                $q->whereNull('contribuable_id')->orWhereHas('contribuable');
            })
            ->whereNotNull('date_limite')
            ->whereNotIn('statut', [Obligation::STATUT_DECLARE, Obligation::STATUT_JUSTIFICATIF])
            ->get();

        foreach ($obligations as $o) {
            $contribuable = $o->contribuable;
            $typeDoc = $o->trackedDocType;
            $contribNom = $contribuable && ! empty($contribuable->nom)
                ? $contribuable->nom
                : 'Contribuable inconnu';
            $typeNom = $typeDoc && ! empty($typeDoc->nom)
                ? $typeDoc->nom
                : 'Type inconnu';

            $diff = $today->diffInDays($o->date_limite->copy()->startOfDay(), false);
            if ($diff > 7) {
                continue;
            }

            if ($diff >= 1) {
                $type = 'proche';
                $title = 'Échéance proche';
                $msg = sprintf(
                    '%s — %s (%s %d) arrive à échéance le %s (dans %d jour%s).',
                    $contribNom,
                    $typeNom,
                    $o->periode,
                    $o->annee,
                    $o->date_limite->format('d/m/Y'),
                    $diff,
                    $diff > 1 ? 's' : ''
                );
            } elseif ($diff === 0) {
                $type = 'aujourdhui';
                $title = "Échéance aujourd'hui";
                $msg = sprintf(
                    '%s — %s (%s %d) arrive à échéance aujourd\'hui.',
                    $contribNom,
                    $typeNom,
                    $o->periode,
                    $o->annee
                );
            } else {
                $type = 'retard';
                $late = abs($diff);
                $title = 'Échéance dépassée';
                $msg = sprintf(
                    '%s — %s (%s %d) en retard depuis %d jour%s (échéance du %s).',
                    $contribNom,
                    $typeNom,
                    $o->periode,
                    $o->annee,
                    $late,
                    $late > 1 ? 's' : '',
                    $o->date_limite->format('d/m/Y')
                );
            }

            $key = sprintf(
                'obl:%d|%s|%s',
                $o->id,
                $type,
                $o->date_limite->format('Y-m-d')
            );

            $existing = AppNotification::where('dedupe_key', $key)->first();
            if ($existing) {
                $existing->message = $msg;
                $existing->title = $title;
                $existing->save();
            } else {
                AppNotification::create([
                    'obligation_id' => $o->id,
                    'user_id'       => null,
                    'type'          => $type,
                    'title'         => $title,
                    'message'       => $msg,
                    'dedupe_key'    => $key,
                ]);
                $created++;
            }

            $user = $contribuable ? $contribuable->user : null;
            if ($user && $user->status === 'active') {
                AppNotification::firstOrCreate(
                    ['dedupe_key' => 'taxpayer:'.$user->id.':'.$key],
                    [
                        'obligation_id' => $o->id,
                        'user_id' => $user->id,
                        'contribuable_id' => $contribuable->id,
                        'type' => $type,
                        'title' => $title,
                        'message' => $msg,
                    ]
                );

                app(MailDeliveryService::class)->sendObligationReminder(
                    $user,
                    $o,
                    $type,
                    $title,
                    $msg
                );
            }
        }

        return $created;
    }

    /** Liste toutes les obligations formatées pour l'interface JavaScript. */
    public function listObligationsForFront()
    {
        return Obligation::with(['contribuable', 'trackedDocType', 'documents'])
            ->where(function ($q) {
                $q->whereNull('contribuable_id')->orWhereHas('contribuable');
            })
            ->orderBy('date_limite')
            ->orderBy('annee', 'desc')
            ->get()
            ->map(function ($o) {
                return $o->toFront();
            })
            ->values();
    }

    /** Liste les notifications visibles par l'utilisateur connecté, triées par urgence. */
    public function listNotificationsForFront()
    {
        $user = auth()->user();
        $query = AppNotification::with('obligation')
            ->where(function ($q) {
                $q->whereNull('contribuable_id')->orWhereHas('contribuable');
            })
            ->where(function ($q) {
                $q->whereNull('obligation_id')->orWhereHas('obligation', function ($oq) {
                    $oq->whereNull('contribuable_id')->orWhereHas('contribuable');
                });
            });
        if ($user && $user->role === 'contribuable') {
            $query->where('user_id', $user->id);
        } elseif ($user) {
            $query->where(function ($notifications) use ($user) {
                $notifications->whereNull('user_id')->orWhere('user_id', $user->id);
            });
        }

        return $query
            ->orderByRaw("CASE type WHEN 'retard' THEN 0 WHEN 'aujourdhui' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at')
            ->limit(100)
            ->get()
            ->map(function ($n) {
                return $n->toFront();
            })
            ->values();
    }

    /**
     * Maintient declaration_statuts en miroir pour compatibilité matrice héritée.
     */
    public function mirrorDeclarationStatut(Obligation $obligation)
    {
        if (! \Schema::hasTable('declaration_statuts')) {
            return;
        }

        $stored = $obligation->isCloturee() ? 'declare' : 'non_declare';

        DB::table('declaration_statuts')->updateOrInsert(
            [
                'contribuable_id'     => $obligation->contribuable_id,
                'tracked_doc_type_id' => $obligation->tracked_doc_type_id,
            ],
            [
                'statut'     => $stored,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
