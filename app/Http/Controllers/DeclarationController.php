<?php

namespace App\Http\Controllers;

use App\Contribuable;
use App\Document;
use App\Obligation;
use App\TrackedDocType;
use App\Services\FiscalSuiviService;
use App\Services\MailDeliveryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Contrôleur du suivi des obligations fiscales, du catalogue des types et des liens de vérification.
 */
class DeclarationController extends Controller
{
    protected $suivi;

    /** Injecte le service de suivi fiscal et impose l'authentification. */
    public function __construct(FiscalSuiviService $suivi)
    {
        $this->middleware('auth');
        $this->suivi = $suivi;
    }

    /** Affiche la page principale du suivi des obligations. */
    public function page()
    {
        $data = self::donneesSuivi();
        $data['authUser'] = fiscaltrackAuthUser();

        return view('declarations.index', $data);
    }

    /** Affiche le catalogue des types d'obligations (DGI / CNPS). */
    public function typesPage()
    {
        $data = self::donneesSuivi();
        $data['authUser'] = fiscaltrackAuthUser();

        return view('declarations.types', $data);
    }

    /** Rassemble les données initiales partagées entre le tableau de bord et le module Déclaration. */
    public static function donneesSuivi()
    {
        $suivi = app(FiscalSuiviService::class);
        $obligations = Obligation::with(['contribuable', 'trackedDocType', 'documents'])
            ->where(function ($q) {
                $q->whereNull('contribuable_id')->orWhereHas('contribuable');
            })
            ->orderBy('date_limite')
            ->orderBy('annee', 'desc')
            ->get();

        return [
            'initialContribuables'      => Contribuable::withCount(['obligations', 'documents'])
                                             ->addSelect([
                                                 'last_download_at' => \App\DocumentDownload::select('created_at')
                                                     ->whereColumn('contribuable_id', 'contribuables.id')
                                                     ->latest()
                                                     ->limit(1),
                                             ])
                                             ->latest()
                                             ->get(),
            'initialTrackedDocTypes'    => TrackedDocType::orderBy('nom')->get()
                                             ->map(function ($t) { return $t->toFront(); })->values(),
            'initialDeclarationStatuts' => \App\DeclarationStatut::all(['contribuable_id', 'tracked_doc_type_id', 'statut']),
            'initialObligations'        => $obligations->map(function ($o) { return $o->toFront(); })->values(),
            'initialNotifications'      => $suivi->listNotificationsForFront(),
            'suiviKpis'                 => $suivi->kpis($obligations),
        ];
    }

    // ================= TYPES À SUIVRE =================

    /** Crée un nouveau type d'obligation dans le catalogue. */
    public function storeTrackedDocType(Request $request)
    {
        $data = $request->validate([
            'nom'              => 'required|string|max:120',
            'periodicite'      => 'nullable|in:libre,mensuelle,trimestrielle,annuelle',
            'organisme_defaut' => 'nullable|string|max:40',
        ]);

        $existing = TrackedDocType::withTrashed()->where('nom', $data['nom'])->first();
        if ($existing) {
            $message = $existing->trashed()
                ? 'Un type d\'obligation portant ce nom se trouve dans les archives (corbeille). Restaurez-le ou supprimez-le définitivement.'
                : 'Ce type d\'obligation existe déjà.';
            throw ValidationException::withMessages(['nom' => [$message]]);
        }

        $type = TrackedDocType::create([
            'nom'              => $data['nom'],
            'periodicite'      => isset($data['periodicite']) ? $data['periodicite'] : 'libre',
            'organisme_defaut' => isset($data['organisme_defaut']) ? $data['organisme_defaut'] : null,
        ]);

        return response()->json(['trackedDocType' => $type->toFront()], 201);
    }

    /** Met à jour un type d'obligation existant. */
    public function updateTrackedDocType(Request $request, $id)
    {
        $type = TrackedDocType::findOrFail($id);

        $data = $request->validate([
            'nom'              => 'required|string|max:120',
            'periodicite'      => 'nullable|in:libre,mensuelle,trimestrielle,annuelle',
            'organisme_defaut' => 'nullable|string|max:40',
        ]);

        $duplicate = TrackedDocType::withTrashed()
            ->where('nom', $data['nom'])
            ->where('id', '<>', $type->id)
            ->first();
        if ($duplicate) {
            $message = $duplicate->trashed()
                ? 'Un type d\'obligation portant ce nom se trouve dans les archives (corbeille). Restaurez-le ou supprimez-le définitivement.'
                : 'Ce type d\'obligation existe déjà.';
            throw ValidationException::withMessages(['nom' => [$message]]);
        }

        $type->nom = $data['nom'];
        $type->periodicite = isset($data['periodicite']) ? $data['periodicite'] : 'libre';
        $type->organisme_defaut = isset($data['organisme_defaut']) ? $data['organisme_defaut'] : null;
        $type->save();

        return response()->json(['trackedDocType' => $type->toFront()]);
    }

    /** Supprime un type d'obligation s'il n'est rattaché à aucune obligation. */
    public function destroyTrackedDocType($id)
    {
        $type = TrackedDocType::findOrFail($id);

        if ($type->obligations()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce type : des obligations y sont encore rattachées.',
            ], 422);
        }

        $type->delete();

        return response()->json(['success' => true]);
    }

    /** Supprime plusieurs types d'obligations inutilisés en une transaction. */
    public function bulkDestroyTrackedDocTypes(Request $request)
    {
        $data = $request->validate([
            'ids' => 'required|array|min:1|max:100',
            'ids.*' => 'required|integer|distinct|exists:tracked_doc_types,id,deleted_at,NULL',
        ]);
        $ids = array_map('intval', $data['ids']);
        $types = TrackedDocType::withCount('obligations')->whereIn('id', $ids)->get();
        $usedTypes = $types->filter(function (TrackedDocType $type) {
            return $type->obligations_count > 0;
        });

        if ($usedTypes->isNotEmpty()) {
            return response()->json([
                'message' => 'Suppression impossible : des obligations sont rattachées aux types suivants : '
                    .$usedTypes->pluck('nom')->implode(', ').'.',
            ], 422);
        }

        DB::transaction(function () use ($types) {
            foreach ($types as $type) {
                $type->delete();
            }
        });

        return response()->json([
            'success' => true,
            'count' => $types->count(),
            'ids' => $types->pluck('id')->values(),
        ]);
    }

    public function updateDeadline(Request $request, $id)
    {
        // Conservé pour compatibilité : l'échéance se gère désormais sur chaque obligation.
        $type = TrackedDocType::findOrFail($id);

        return response()->json(['trackedDocType' => $type->toFront()]);
    }

    // ================= OBLIGATIONS =================

    /** Retourne la liste JSON des obligations et les KPIs de suivi. */
    public function indexObligations()
    {
        return response()->json([
            'obligations' => $this->suivi->listObligationsForFront(),
            'kpis'        => $this->suivi->kpis(),
        ]);
    }

    /** Crée une nouvelle obligation de suivi (avec calcul auto de la date limite si vide). */
    public function storeObligation(Request $request)
    {
        $data = $request->validate([
            'contribuable_id'     => 'required|integer|exists:contribuables,id,deleted_at,NULL',
            'tracked_doc_type_id' => 'required|integer|exists:tracked_doc_types,id,deleted_at,NULL',
            'annee'               => 'required|integer|min:2000|max:2100',
            'periode'             => 'required|string|max:20',
            'date_limite'         => 'nullable|date',
            'organisme'           => 'nullable|string|max:120',
            'montant'             => 'nullable|integer|min:0',
            'statut'              => 'nullable|in:a_declarer,declare,justificatif_depose',
            'fichier'             => 'nullable|file|max:10240|mimes:pdf,png,jpg,jpeg',
            'document_nom'        => 'nullable|string|max:255',
        ]);

        $type = TrackedDocType::findOrFail($data['tracked_doc_type_id']);
        $periode = strtoupper(trim($data['periode']));

        $existingObligation = Obligation::withTrashed()->where([
            'contribuable_id'     => $data['contribuable_id'],
            'tracked_doc_type_id' => $data['tracked_doc_type_id'],
            'annee'               => $data['annee'],
            'periode'             => $periode,
        ])->first();
        if ($existingObligation) {
            $msg = $existingObligation->trashed()
                ? 'Une obligation identique se trouve dans les archives (corbeille). Restaurez-la ou supprimez-la définitivement.'
                : "Une obligation existe déjà pour {$periode} {$data['annee']}.";
            return response()->json(['message' => $msg], 422);
        }

        $dateLimite = isset($data['date_limite']) && $data['date_limite']
            ? $data['date_limite']
            : Obligation::suggestDeadline($data['annee'], $periode, $type->periodicite);

        $contrib = Contribuable::findOrFail($data['contribuable_id']);
        $organisme = isset($data['organisme']) && $data['organisme']
            ? $data['organisme']
            : ($type->organisme_defaut ?: $contrib->organisme);

        $hasFile = $request->hasFile('fichier');

        $obligation = Obligation::create([
            'contribuable_id'     => $data['contribuable_id'],
            'tracked_doc_type_id' => $data['tracked_doc_type_id'],
            'annee'               => $data['annee'],
            'periode'             => $periode,
            'date_limite'         => $dateLimite,
            'statut'              => $hasFile ? Obligation::STATUT_JUSTIFICATIF : Obligation::STATUT_A_DECLARER,
            'organisme'           => $organisme,
            'montant'             => array_key_exists('montant', $data) && $data['montant'] !== null
                ? (int) $data['montant']
                : null,
            'date_depot'          => $hasFile ? now()->toDateString() : null,
        ]);

        $documentFront = null;
        if ($hasFile) {
            $file = $request->file('fichier');
            $doc = new Document();
            $doc->nom = ! empty($data['document_nom'])
                ? $data['document_nom']
                : ('Justificatif — '.$type->nom.' '.$periode.' '.$data['annee']);
            $doc->type = $type->nom;
            $doc->contribuable_id = $obligation->contribuable_id;
            $doc->obligation_id = $obligation->id;
            $doc->fournisseur = $organisme;
            $doc->montant = $obligation->montant ?: 0;
            $doc->fichier_path = $file->store('documents', 'local');
            $doc->fichier_nom = $file->getClientOriginalName();
            $doc->fichier_mime = $file->getClientMimeType();
            $doc->save();
            $documentFront = $doc->load('contribuable')->toFront();
            app(MailDeliveryService::class)->notifyDocumentAvailable($doc);
        }

        $this->suivi->mirrorDeclarationStatut($obligation);
        $this->suivi->syncNotifications();

        $payload = [
            'obligation' => $obligation->load(['contribuable', 'trackedDocType', 'documents'])->toFront(),
            'kpis'       => $this->suivi->kpis(),
        ];
        if ($documentFront) {
            $payload['document'] = $documentFront;
        }

        return response()->json($payload, 201);
    }

    /** Met à jour les informations ou le statut d'une obligation existante. */
    public function updateObligation(Request $request, $id)
    {
        $obligation = Obligation::with('documents')->findOrFail($id);

        $data = $request->validate([
            'date_limite'          => 'nullable|date',
            'date_depot'           => 'nullable|date',
            'statut'               => 'nullable|in:a_declarer,declare,justificatif_depose',
            'organisme'            => 'nullable|string|max:120',
            'montant'              => 'nullable|integer|min:0',
            'resultat_controle'    => 'nullable|in:en_regle,non_conforme',
            'commentaire_controle' => 'nullable|string|max:2000',
            'date_controle'        => 'nullable|date',
            'annee'                => 'nullable|integer|min:2000|max:2100',
            'periode'              => 'nullable|string|max:20',
        ]);

        if (array_key_exists('statut', $data) && $data['statut'] !== null) {
            $this->assertStatutAllowed($obligation, $data['statut']);
            $obligation->statut = $data['statut'];
            if (in_array($data['statut'], [Obligation::STATUT_DECLARE, Obligation::STATUT_JUSTIFICATIF], true)
                && ! $obligation->date_depot) {
                $obligation->date_depot = now()->toDateString();
            }
        }

        foreach (['date_limite', 'date_depot', 'organisme', 'montant', 'resultat_controle', 'commentaire_controle', 'date_controle', 'annee'] as $field) {
            if (array_key_exists($field, $data)) {
                $obligation->{$field} = $data[$field];
            }
        }
        if (isset($data['periode'])) {
            $obligation->periode = strtoupper($data['periode']);
        }

        $obligation->save();
        $this->suivi->mirrorDeclarationStatut($obligation);
        $this->suivi->syncNotifications();

        return response()->json([
            'obligation' => $obligation->fresh(['contribuable', 'trackedDocType', 'documents'])->toFront(),
            'kpis'       => $this->suivi->kpis(),
        ]);
    }

    /** Supprime une obligation et resynchronise les notifications. */
    public function destroyObligation($id)
    {
        $obligation = Obligation::findOrFail($id);
        $obligation->delete();
        $this->suivi->syncNotifications();

        return response()->json(['success' => true, 'kpis' => $this->suivi->kpis()]);
    }

    /** Supprime en masse les obligations sélectionnées. */
    public function bulkDestroyObligations(Request $request)
    {
        $data = $request->validate([
            'ids' => 'required|array|min:1|max:100',
            'ids.*' => 'required|integer|distinct|exists:obligations,id,deleted_at,NULL',
        ]);
        $ids = array_map('intval', $data['ids']);
        $obligations = Obligation::whereIn('id', $ids)->get();

        DB::transaction(function () use ($obligations) {
            foreach ($obligations as $obligation) {
                $obligation->delete();
            }
        });

        $this->suivi->syncNotifications();

        return response()->json([
            'success' => true,
            'count' => $obligations->count(),
            'ids' => $obligations->pluck('id')->values(),
            'kpis' => $this->suivi->kpis(),
        ]);
    }

    /**
     * Dépôt d'un justificatif directement sur une obligation.
     */
    public function attachJustificatif(Request $request, $id)
    {
        $obligation = Obligation::findOrFail($id);

        $data = $request->validate([
            'nom'     => 'nullable|string|max:255',
            'fichier' => 'required|file|max:10240|mimes:pdf,png,jpg,jpeg',
        ]);

        $file = $request->file('fichier');
        $typeNom = $obligation->trackedDocType ? $obligation->trackedDocType->nom : 'Justificatif';
        $doc = new Document();
        $doc->nom = isset($data['nom']) && $data['nom']
            ? $data['nom']
            : ('Justificatif — '.$typeNom.' '.$obligation->periode.' '.$obligation->annee);
        $doc->type = $typeNom;
        $doc->contribuable_id = $obligation->contribuable_id;
        $doc->obligation_id = $obligation->id;
        $doc->fournisseur = $obligation->organisme;
        $doc->montant = 0;
        $doc->fichier_path = $file->store('documents', 'local');
        $doc->fichier_nom = $file->getClientOriginalName();
        $doc->fichier_mime = $file->getMimeType() ?: $file->getClientMimeType();
        $doc->save();
        app(MailDeliveryService::class)->notifyDocumentAvailable($doc->fresh(['contribuable']));

        // Statut automatique : pièce jointe => obligation clôturée
        $obligation->statut = Obligation::STATUT_JUSTIFICATIF;
        if (! $obligation->date_depot) {
            $obligation->date_depot = now()->toDateString();
        }
        $obligation->save();

        $this->suivi->mirrorDeclarationStatut($obligation);
        $this->suivi->syncNotifications();

        return response()->json([
            'document'   => $doc->load('contribuable')->toFront(),
            'obligation' => $obligation->fresh(['contribuable', 'trackedDocType', 'documents'])->toFront(),
            'kpis'       => $this->suivi->kpis(),
        ], 201);
    }

    /**
     * Renouvelle une obligation sur la période suivante (statut remis à déclarer).
     */
    public function renewObligation($id)
    {
        $source = Obligation::with('trackedDocType')->findOrFail($id);
        $periodicite = $source->trackedDocType ? ($source->trackedDocType->periodicite ?: 'libre') : 'libre';
        list($annee, $periode) = $this->nextPeriod((int) $source->annee, $source->periode, $periodicite);

        $existing = Obligation::withTrashed()->where([
            'contribuable_id'     => $source->contribuable_id,
            'tracked_doc_type_id' => $source->tracked_doc_type_id,
            'annee'               => $annee,
            'periode'             => $periode,
        ])->first();

        if ($existing) {
            $msg = $existing->trashed()
                ? "Une obligation identique pour {$periode} {$annee} se trouve dans les archives (corbeille)."
                : "Une obligation existe déjà pour {$periode} {$annee}.";
            return response()->json([
                'message' => $msg,
            ], 422);
        }

        $dateLimite = Obligation::suggestDeadline($annee, $periode, $periodicite);

        $obligation = Obligation::create([
            'contribuable_id'     => $source->contribuable_id,
            'tracked_doc_type_id' => $source->tracked_doc_type_id,
            'annee'               => $annee,
            'periode'             => $periode,
            'date_limite'         => $dateLimite,
            'statut'              => Obligation::STATUT_A_DECLARER,
            'organisme'           => $source->organisme,
        ]);

        $this->suivi->mirrorDeclarationStatut($obligation);
        $this->suivi->syncNotifications();

        return response()->json([
            'obligation' => $obligation->load(['contribuable', 'trackedDocType', 'documents'])->toFront(),
            'kpis'       => $this->suivi->kpis(),
        ], 201);
    }

    protected function nextPeriod($annee, $periode, $periodicite = 'libre')
    {
        $periode = strtoupper((string) $periode);

        if (preg_match('/^T([1-4])$/', $periode, $m)) {
            $t = (int) $m[1];
            if ($t >= 4) {
                return [$annee + 1, 'T1'];
            }

            return [$annee, 'T'.($t + 1)];
        }

        if (preg_match('/^M(\d{2})$/', $periode, $m)) {
            $month = (int) $m[1];
            if ($month >= 12) {
                return [$annee + 1, 'M01'];
            }

            return [$annee, 'M'.str_pad((string) ($month + 1), 2, '0', STR_PAD_LEFT)];
        }

        if ($periode === 'ANNUEL' || $periodicite === 'annuelle') {
            return [$annee + 1, 'ANNUEL'];
        }

        return [$annee + 1, $periode ?: 'AUTRE'];
    }

    // ================= LEGACY MATRIX STATUTS =================

    public function storeStatut(Request $request)
    {
        $data = $request->validate([
            'contribuable_id'     => 'required|integer|exists:contribuables,id',
            'tracked_doc_type_id' => 'required|integer|exists:tracked_doc_types,id',
            'statut'              => 'required|in:aucun,non_declare,declare,penalite,a_declarer,justificatif_depose',
            'annee'               => 'nullable|integer|min:2000|max:2100',
            'periode'             => 'nullable|string|max:20',
        ]);

        $annee = isset($data['annee']) ? (int) $data['annee'] : (int) date('Y');
        $periode = isset($data['periode']) ? strtoupper($data['periode']) : 'AUTRE';

        if ($data['statut'] === 'aucun') {
            Obligation::where([
                'contribuable_id'     => $data['contribuable_id'],
                'tracked_doc_type_id' => $data['tracked_doc_type_id'],
                'annee'               => $annee,
                'periode'             => $periode,
            ])->delete();

            \App\DeclarationStatut::where([
                'contribuable_id'     => $data['contribuable_id'],
                'tracked_doc_type_id' => $data['tracked_doc_type_id'],
            ])->delete();

            $this->suivi->syncNotifications();

            return response()->json(['success' => true, 'statut' => 'aucun']);
        }

        $map = [
            'non_declare' => Obligation::STATUT_A_DECLARER,
            'a_declarer' => Obligation::STATUT_A_DECLARER,
            'penalite' => Obligation::STATUT_A_DECLARER,
            'declare' => Obligation::STATUT_DECLARE,
            'justificatif_depose' => Obligation::STATUT_JUSTIFICATIF,
        ];
        $statut = $map[$data['statut']];

        $type = TrackedDocType::findOrFail($data['tracked_doc_type_id']);
        $obligation = Obligation::firstOrNew([
            'contribuable_id'     => $data['contribuable_id'],
            'tracked_doc_type_id' => $data['tracked_doc_type_id'],
            'annee'               => $annee,
            'periode'             => $periode,
        ]);

        if (! $obligation->exists) {
            $obligation->date_limite = Obligation::suggestDeadline($annee, $periode, $type->periodicite);
            $obligation->organisme = $type->organisme_defaut;
        }

        $this->assertStatutAllowed($obligation, $statut);
        $obligation->statut = $statut;
        if ($obligation->isCloturee() && ! $obligation->date_depot) {
            $obligation->date_depot = now()->toDateString();
        }
        $obligation->save();

        $this->suivi->mirrorDeclarationStatut($obligation);
        $this->suivi->syncNotifications();

        return response()->json([
            'success'    => true,
            'statut'     => $statut,
            'obligation' => $obligation->fresh(['contribuable', 'trackedDocType', 'documents'])->toFront(),
        ]);
    }

    /** Met à jour l'organisme par défaut (DGI / CNPS / Autres) d'un contribuable. */
    public function updateOrganisme(Request $request, $id)
    {
        $data = $request->validate([
            'organisme' => 'nullable|string|max:120',
        ]);

        $c = Contribuable::findOrFail($id);
        $c->organisme = isset($data['organisme']) ? $data['organisme'] : null;
        $c->save();

        return response()->json(['contribuable' => $c]);
    }

    /** Enregistre ou met à jour le lien de vérification des obligations d'un contribuable. */
    public function updateLienVerification(Request $request, $id)
    {
        $data = $request->validate([
            'lien_verification' => [
                'nullable',
                'url',
                'max:500',
                function ($attribute, $value, $fail) {
                    if ($value && ! preg_match('/^https?:\/\//i', $value)) {
                        $fail('Le lien doit commencer par http:// ou https://.');
                    }
                },
            ],
        ], [
            'lien_verification.url' => 'Veuillez saisir une URL valide (ex. https://www.impots.cm/...).',
            'lien_verification.max' => 'Le lien de vérification ne doit pas dépasser 500 caractères.',
        ]);

        $c = Contribuable::findOrFail($id);

        $aDesObligations = Obligation::where('contribuable_id', $c->id)->exists();
        if (! $aDesObligations && ! empty($data['lien_verification'])) {
            return response()->json([
                'message' => "Créez d'abord une obligation de suivi pour ce contribuable.",
            ], 422);
        }

        $c->lien_verification = isset($data['lien_verification']) ? $data['lien_verification'] : null;
        $c->save();

        return response()->json(['contribuable' => $c]);
    }

    /** Vérifie qu'une obligation dispose d'un justificatif GED avant sa clôture. */
    protected function assertStatutAllowed(Obligation $obligation, $statut)
    {
        if (in_array($statut, [Obligation::STATUT_DECLARE, Obligation::STATUT_JUSTIFICATIF], true)) {
            $hasFile = $obligation->exists
                ? $obligation->hasJustificatif()
                : false;

            if (! $hasFile) {
                throw ValidationException::withMessages([
                    'statut' => "Impossible de clôturer l'obligation sans justificatif GED rattaché (fichier obligatoire).",
                ]);
            }
        }
    }
}
