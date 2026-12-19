<?php

namespace App\Http\Controllers;

use App\AppNotification;
use App\Contribuable;
use App\DeclarationStatut;
use App\Document;
use App\DocumentDownload;
use App\EmailDelivery;
use App\Obligation;
use App\Services\FiscalSuiviService;
use App\TrackedDocType;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Contrôleur unifié des Archives (Corbeille) : regroupe tous les éléments supprimés ou archivés,
 * permet leur restauration ou leur suppression définitive par l'administrateur.
 */
class ArchiveController extends Controller
{
    public const TYPES = ['document', 'contribuable', 'obligation', 'tracked_doc_type', 'user'];

    protected $suivi;

    /** Injecte le service de suivi fiscal et impose l'authentification. */
    public function __construct(FiscalSuiviService $suivi)
    {
        $this->middleware('auth');
        $this->suivi = $suivi;
    }

    /** Affiche la page Archives / Corbeille unifiée. */
    public function index()
    {
        $user = Auth::user();
        $visibleTypes = $this->visibleTypesForRole($user ? $user->role : '');

        $archivedDocs = in_array('document', $visibleTypes, true)
            ? Document::with(['contribuable' => function ($q) {
                $q->withTrashed();
            }])
                ->archives()
                ->latest('archived_at')
                ->get()
                ->map(function (Document $doc) {
                    return $doc->toFront();
                })
                ->values()
            : collect();

        return view('archives.index', [
            'authUser'             => fiscaltrackAuthUser(),
            'initialArchives'      => $archivedDocs,
            'initialTrashItems'    => $this->collectTrashItems($visibleTypes),
            'initialContribuables' => Contribuable::latest()->get(),
        ]);
    }

    /** Retourne en JSON la liste unifiée des éléments dans la corbeille. */
    public function items()
    {
        $user = Auth::user();
        $visibleTypes = $this->visibleTypesForRole($user ? $user->role : '');

        return response()->json([
            'items' => $this->collectTrashItems($visibleTypes),
        ]);
    }

    /** Restaure un élément archivé / supprimé vers son module d'origine. */
    public function restore(string $type, int $id)
    {
        $this->assertTypeAccessible($type);

        $error = $this->restoreSingle($type, $id);
        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        $user = Auth::user();

        return response()->json([
            'success' => true,
            'message' => 'Élément restauré avec succès.',
            'items'   => $this->collectTrashItems($this->visibleTypesForRole($user ? $user->role : '')),
            'kpis'    => $this->suivi->kpis(),
        ]);
    }

    /** Supprime définitivement un élément de la corbeille (administrateur uniquement). */
    public function forceDestroy(string $type, int $id)
    {
        $this->ensureAdmin();
        $this->assertValidType($type);

        $error = $this->forceDestroySingle($type, $id);
        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        $user = Auth::user();

        return response()->json([
            'success' => true,
            'message' => 'Élément supprimé définitivement.',
            'items'   => $this->collectTrashItems($this->visibleTypesForRole($user ? $user->role : '')),
            'kpis'    => $this->suivi->kpis(),
        ]);
    }

    /** Restaure ou supprime définitivement une sélection mixte d'éléments de la corbeille. */
    public function bulk(Request $request)
    {
        $data = $request->validate([
            'action'        => 'required|in:restore,delete',
            'items'         => 'required|array|min:1|max:100',
            'items.*.type'  => 'required|string|in:'.implode(',', self::TYPES),
            'items.*.id'    => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        if ($data['action'] === 'delete') {
            $this->ensureAdmin();
        }

        $visibleTypes = $this->visibleTypesForRole($user ? $user->role : '');
        foreach ($data['items'] as $entry) {
            if (! in_array($entry['type'], $visibleTypes, true)) {
                abort(403, 'Action non autorisée sur ce type d’élément.');
            }
        }

        // Trier dans un ordre sûr selon les dépendances (parents restaurés d'abord, enfants supprimés d'abord)
        $order = $data['action'] === 'restore'
            ? ['contribuable' => 1, 'tracked_doc_type' => 2, 'obligation' => 3, 'document' => 4, 'user' => 5]
            : ['document' => 1, 'obligation' => 2, 'tracked_doc_type' => 3, 'user' => 4, 'contribuable' => 5];

        $sorted = collect($data['items'])->sortBy(function ($entry) use ($order) {
            return $order[$entry['type']] ?? 99;
        })->values();

        $processed = 0;
        $errors = [];

        foreach ($sorted as $entry) {
            $err = $data['action'] === 'restore'
                ? $this->restoreSingle($entry['type'], (int) $entry['id'])
                : $this->forceDestroySingle($entry['type'], (int) $entry['id']);

            if ($err !== null) {
                $errors[] = $err;
            } else {
                $processed++;
            }
        }

        if ($processed === 0 && ! empty($errors)) {
            return response()->json(['message' => $errors[0]], 422);
        }

        return response()->json([
            'success' => true,
            'count'   => $processed,
            'errors'  => $errors,
            'items'   => $this->collectTrashItems($visibleTypes),
            'kpis'    => $this->suivi->kpis(),
        ]);
    }

    /** Vide intégralement la corbeille (administrateur uniquement). */
    public function emptyTrash()
    {
        $this->ensureAdmin();

        $count = 0;
        foreach (Document::archives()->pluck('id') as $docId) {
            if ($this->forceDestroySingle('document', (int) $docId) === null) {
                $count++;
            }
        }
        foreach (Obligation::onlyTrashed()->pluck('id') as $oblId) {
            if ($this->forceDestroySingle('obligation', (int) $oblId) === null) {
                $count++;
            }
        }
        foreach (TrackedDocType::onlyTrashed()->pluck('id') as $typeId) {
            if ($this->forceDestroySingle('tracked_doc_type', (int) $typeId) === null) {
                $count++;
            }
        }
        foreach (User::onlyTrashed()->pluck('id') as $userId) {
            if ($this->forceDestroySingle('user', (int) $userId) === null) {
                $count++;
            }
        }
        foreach (Contribuable::onlyTrashed()->pluck('id') as $contribId) {
            if ($this->forceDestroySingle('contribuable', (int) $contribId) === null) {
                $count++;
            }
        }

        $this->suivi->syncNotifications();

        return response()->json([
            'success' => true,
            'count'   => $count,
            'items'   => [],
            'kpis'    => $this->suivi->kpis(),
        ]);
    }

    /** Collecte et normalise les éléments archivés/supprimés visibles pour le rôle. */
    public function collectTrashItems(array $visibleTypes): array
    {
        $items = [];

        if (in_array('document', $visibleTypes, true)) {
            $docs = Document::with(['contribuable' => function ($q) {
                $q->withTrashed();
            }])->archives()->get();

            foreach ($docs as $doc) {
                $ts = $doc->archived_at ? $doc->archived_at->timestamp : 0;
                $contribNom = $doc->contribuable ? $doc->contribuable->nom : '—';
                $items[] = [
                    'uid'         => 'document:'.$doc->id,
                    'type'        => 'document',
                    'type_label'  => 'Document',
                    'id'          => (int) $doc->id,
                    'title'       => $doc->nom ?: 'Document sans titre',
                    'subtitle'    => $doc->type ?: 'Document GED',
                    'details'     => implode(' · ', array_filter([
                        'Contribuable : '.$contribNom,
                        $doc->fournisseur ? 'Fournisseur : '.$doc->fournisseur : null,
                        $doc->montant ? number_format((int) $doc->montant, 0, ',', ' ').' FCFA' : null,
                    ])),
                    'archived_at' => $doc->archived_at ? $doc->archived_at->format('d/m/Y H:i') : '—',
                    'archived_ts' => $ts,
                ];
            }
        }

        if (in_array('contribuable', $visibleTypes, true)) {
            $contribs = Contribuable::onlyTrashed()->withCount([
                'obligations' => function ($q) {
                    $q->withTrashed();
                },
                'documents',
            ])->get();

            foreach ($contribs as $c) {
                $ts = $c->deleted_at ? $c->deleted_at->timestamp : 0;
                $items[] = [
                    'uid'         => 'contribuable:'.$c->id,
                    'type'        => 'contribuable',
                    'type_label'  => 'Contribuable',
                    'id'          => (int) $c->id,
                    'title'       => $c->nom_raison_sociale ?: $c->nom,
                    'subtitle'    => $c->niu ? 'NIU : '.$c->niu : ($c->regime ?: 'Contribuable'),
                    'details'     => implode(' · ', array_filter([
                        $c->email ?: null,
                        $c->ville ?: null,
                        $c->obligations_count.' obligation(s)',
                        $c->documents_count.' document(s)',
                    ])),
                    'archived_at' => $c->deleted_at ? $c->deleted_at->format('d/m/Y H:i') : '—',
                    'archived_ts' => $ts,
                ];
            }
        }

        if (in_array('obligation', $visibleTypes, true)) {
            $obligations = Obligation::onlyTrashed()->with([
                'contribuable' => function ($q) {
                    $q->withTrashed();
                },
                'trackedDocType' => function ($q) {
                    $q->withTrashed();
                },
            ])->get();

            foreach ($obligations as $o) {
                $ts = $o->deleted_at ? $o->deleted_at->timestamp : 0;
                $contribNom = $o->contribuable ? $o->contribuable->nom : '—';
                $typeNom = $o->trackedDocType ? $o->trackedDocType->nom : 'Obligation';
                $items[] = [
                    'uid'         => 'obligation:'.$o->id,
                    'type'        => 'obligation',
                    'type_label'  => 'Obligation',
                    'id'          => (int) $o->id,
                    'title'       => $typeNom.' — '.Obligation::periodeLabel($o->periode).' '.$o->annee,
                    'subtitle'    => 'Contribuable : '.$contribNom,
                    'details'     => implode(' · ', array_filter([
                        $o->organisme ?: null,
                        $o->date_limite ? 'Échéance : '.$o->date_limite->format('d/m/Y') : null,
                        $o->montant !== null ? number_format((int) $o->montant, 0, ',', ' ').' FCFA' : null,
                    ])),
                    'archived_at' => $o->deleted_at ? $o->deleted_at->format('d/m/Y H:i') : '—',
                    'archived_ts' => $ts,
                ];
            }
        }

        if (in_array('tracked_doc_type', $visibleTypes, true)) {
            $types = TrackedDocType::onlyTrashed()->get();

            foreach ($types as $t) {
                $ts = $t->deleted_at ? $t->deleted_at->timestamp : 0;
                $items[] = [
                    'uid'         => 'tracked_doc_type:'.$t->id,
                    'type'        => 'tracked_doc_type',
                    'type_label'  => 'Type d’obligation',
                    'id'          => (int) $t->id,
                    'title'       => $t->nom,
                    'subtitle'    => 'Périodicité : '.($t->periodicite ?: 'libre'),
                    'details'     => $t->organisme_defaut ? 'Organisme par défaut : '.$t->organisme_defaut : 'Catalogue fiscal',
                    'archived_at' => $t->deleted_at ? $t->deleted_at->format('d/m/Y H:i') : '—',
                    'archived_ts' => $ts,
                ];
            }
        }

        if (in_array('user', $visibleTypes, true)) {
            $users = User::onlyTrashed()->get();
            $roleLabels = [
                'admin'              => 'Administrateur',
                'comptable'          => 'Comptable',
                'responsable_fiscal' => 'Responsable fiscal',
                'fiscal'             => 'Responsable fiscal',
                'contribuable'       => 'Contribuable',
            ];

            foreach ($users as $u) {
                $ts = $u->deleted_at ? $u->deleted_at->timestamp : 0;
                $items[] = [
                    'uid'         => 'user:'.$u->id,
                    'type'        => 'user',
                    'type_label'  => 'Compte utilisateur',
                    'id'          => (int) $u->id,
                    'title'       => $u->name ?: $u->email,
                    'subtitle'    => $u->email,
                    'details'     => 'Rôle : '.($roleLabels[$u->role] ?? $u->role),
                    'archived_at' => $u->deleted_at ? $u->deleted_at->format('d/m/Y H:i') : '—',
                    'archived_ts' => $ts,
                ];
            }
        }

        usort($items, function ($a, $b) {
            return ($b['archived_ts'] ?? 0) <=> ($a['archived_ts'] ?? 0);
        });

        return $items;
    }

    /** Restaure un seul élément selon son type. Retourne null si succès, sinon un message d'erreur. */
    private function restoreSingle(string $type, int $id): ?string
    {
        if ($type === 'document') {
            $doc = Document::whereNotNull('archived_at')->findOrFail($id);
            if ($doc->contribuable_id && ! Contribuable::whereKey($doc->contribuable_id)->exists()) {
                return 'Restaurez d’abord le contribuable associé avant de restaurer ce document.';
            }
            if ($doc->obligation_id && ! Obligation::whereKey($doc->obligation_id)->exists()) {
                $doc->obligation_id = null;
            }
            $doc->archived_at = null;
            $doc->save();
            $this->syncLinkedObligationStatus($doc->obligation_id);

            return null;
        }

        if ($type === 'contribuable') {
            $contrib = Contribuable::onlyTrashed()->findOrFail($id);
            $contrib->restore();
            $this->suivi->syncNotifications();

            return null;
        }

        if ($type === 'obligation') {
            $obligation = Obligation::onlyTrashed()->findOrFail($id);
            if ($obligation->contribuable_id && ! Contribuable::whereKey($obligation->contribuable_id)->exists()) {
                return 'Restaurez d’abord le contribuable associé avant de restaurer cette obligation.';
            }
            if ($obligation->tracked_doc_type_id && ! TrackedDocType::whereKey($obligation->tracked_doc_type_id)->exists()) {
                return 'Restaurez d’abord le type d’obligation associé avant de restaurer cette obligation.';
            }
            $obligation->restore();
            $this->suivi->mirrorDeclarationStatut($obligation);
            $this->suivi->syncNotifications();

            return null;
        }

        if ($type === 'tracked_doc_type') {
            $docType = TrackedDocType::onlyTrashed()->findOrFail($id);
            $docType->restore();

            return null;
        }

        if ($type === 'user') {
            $user = User::onlyTrashed()->findOrFail($id);
            if ($user->role === 'contribuable' && $user->contribuable_id && ! Contribuable::whereKey($user->contribuable_id)->exists()) {
                return 'Restaurez d’abord la fiche contribuable associée avant de restaurer ce compte.';
            }
            $user->restore();

            return null;
        }

        return 'Type d’élément inconnu.';
    }

    /** Supprime définitivement un seul élément selon son type. Retourne null si succès. */
    private function forceDestroySingle(string $type, int $id): ?string
    {
        if ($type === 'document') {
            $doc = Document::whereNotNull('archived_at')->findOrFail($id);
            $obligationId = $doc->obligation_id;
            $this->deleteDocumentFile($doc);
            $doc->delete();
            $this->syncLinkedObligationStatus($obligationId);

            return null;
        }

        if ($type === 'contribuable') {
            $contrib = Contribuable::onlyTrashed()->findOrFail($id);
            DB::transaction(function () use ($contrib) {
                $obligationIds = Obligation::withTrashed()
                    ->where('contribuable_id', $contrib->id)
                    ->pluck('id');

                Document::where('contribuable_id', $contrib->id)
                    ->update(['contribuable_id' => null, 'obligation_id' => null]);

                if ($obligationIds->isNotEmpty()) {
                    Document::whereIn('obligation_id', $obligationIds)
                        ->update(['obligation_id' => null]);
                    AppNotification::whereIn('obligation_id', $obligationIds)->delete();
                    EmailDelivery::whereIn('obligation_id', $obligationIds)->update(['obligation_id' => null]);
                }

                AppNotification::where('contribuable_id', $contrib->id)->delete();
                EmailDelivery::where('contribuable_id', $contrib->id)->update(['contribuable_id' => null]);
                DocumentDownload::where('contribuable_id', $contrib->id)->update(['contribuable_id' => null]);
                User::withTrashed()->where('contribuable_id', $contrib->id)->update(['contribuable_id' => null]);
                DeclarationStatut::where('contribuable_id', $contrib->id)->delete();

                Obligation::withTrashed()->where('contribuable_id', $contrib->id)->forceDelete();
                $contrib->forceDelete();
            });
            $this->suivi->syncNotifications();

            return null;
        }

        if ($type === 'obligation') {
            $obligation = Obligation::onlyTrashed()->findOrFail($id);
            DB::transaction(function () use ($obligation) {
                Document::where('obligation_id', $obligation->id)->update(['obligation_id' => null]);
                AppNotification::where('obligation_id', $obligation->id)->delete();
                EmailDelivery::where('obligation_id', $obligation->id)->update(['obligation_id' => null]);
                $obligation->forceDelete();
            });
            $this->suivi->syncNotifications();

            return null;
        }

        if ($type === 'tracked_doc_type') {
            $docType = TrackedDocType::onlyTrashed()->findOrFail($id);
            if (Obligation::withTrashed()->where('tracked_doc_type_id', $docType->id)->exists()) {
                return 'Impossible de supprimer définitivement ce type : des obligations archivées y sont encore rattachées.';
            }
            DeclarationStatut::where('tracked_doc_type_id', $docType->id)->delete();
            $docType->forceDelete();

            return null;
        }

        if ($type === 'user') {
            $user = User::onlyTrashed()->findOrFail($id);
            DB::transaction(function () use ($user) {
                if ($user->photo_path && Storage::disk('public')->exists($user->photo_path)) {
                    Storage::disk('public')->delete($user->photo_path);
                }
                AppNotification::where('user_id', $user->id)->delete();
                EmailDelivery::where('user_id', $user->id)->update(['user_id' => null]);
                DocumentDownload::where('user_id', $user->id)->update(['user_id' => null]);
                $user->forceDelete();
            });

            return null;
        }

        return 'Type d’élément inconnu.';
    }

    private function deleteDocumentFile(Document $doc): void
    {
        if (! $doc->fichier_path) {
            return;
        }
        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($doc->fichier_path)) {
                Storage::disk($disk)->delete($doc->fichier_path);
            }
        }
    }

    private function syncLinkedObligationStatus(?int $obligationId): void
    {
        if (! $obligationId) {
            return;
        }
        $obligation = Obligation::find($obligationId);
        if (! $obligation) {
            return;
        }

        $hasJustificatif = $obligation->hasJustificatif();
        if ($hasJustificatif && $obligation->statut !== Obligation::STATUT_JUSTIFICATIF) {
            $obligation->statut = Obligation::STATUT_JUSTIFICATIF;
            if (! $obligation->date_depot) {
                $obligation->date_depot = now()->toDateString();
            }
            $obligation->save();
        } elseif (! $hasJustificatif && $obligation->statut === Obligation::STATUT_JUSTIFICATIF) {
            $obligation->statut = Obligation::STATUT_A_DECLARER;
            $obligation->save();
        }

        $this->suivi->mirrorDeclarationStatut($obligation);
        $this->suivi->syncNotifications();
    }

    public function visibleTypesForRole(?string $role): array
    {
        if ($role === 'admin') {
            return self::TYPES;
        }
        if ($role === 'comptable') {
            return ['document', 'obligation', 'tracked_doc_type'];
        }
        if (in_array($role, ['responsable_fiscal', 'fiscal'], true)) {
            return ['obligation', 'tracked_doc_type'];
        }

        return [];
    }

    private function assertValidType(string $type): void
    {
        if (! in_array($type, self::TYPES, true)) {
            abort(404);
        }
    }

    private function assertTypeAccessible(string $type): void
    {
        $this->assertValidType($type);
        $user = Auth::user();
        if (! in_array($type, $this->visibleTypesForRole($user ? $user->role : ''), true)) {
            abort(403, 'Accès non autorisé.');
        }
    }

    private function ensureAdmin(): void
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'La suppression définitive est réservée à l’administrateur.');
        }
    }
}
