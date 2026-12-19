<?php

namespace App\Http\Controllers;

use App\Document;
use App\Contribuable;
use App\TrackedDocType;
use App\Obligation;
use App\DocumentDownload;
use App\Services\FiscalSuiviService;
use App\Services\MailDeliveryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Contrôleur de la mini-GED : gestion, archivage, suppression et téléchargement sécurisé des pièces.
 */
class DocumentController extends Controller
{
    protected $suivi;
    protected $mailDelivery;

    /** Injecte les services de suivi fiscal et d'envoi d'e-mails. */
    public function __construct(FiscalSuiviService $suivi, MailDeliveryService $mailDelivery)
    {
        $this->middleware('auth');
        $this->suivi = $suivi;
        $this->mailDelivery = $mailDelivery;
    }

    /** Affiche la liste des documents actifs dans la GED. */
    public function page()
    {
        $data = DeclarationController::donneesSuivi();
        $data['authUser'] = fiscaltrackAuthUser();
        $data['initialDocuments'] = Document::with('contribuable')
            ->actifs()
            ->where(function ($q) {
                $q->whereNull('contribuable_id')->orWhereHas('contribuable');
            })
            ->latest()
            ->get()
            ->map(function ($d) { return $d->toFront(); })
            ->values();

        return view('documents.index', $data);
    }

    /** Affiche la vue des archives / corbeille unifiée. */
    public function archivesPage()
    {
        return app(ArchiveController::class)->index();
    }

    /** Enregistre un nouveau document GED et son fichier privé. */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $doc = new Document();
        $doc->fill($this->fields($data));
        $this->attachFile($request, $doc);
        $doc->save();
        $this->lierObligation($doc, $data);
        $this->mailDelivery->notifyDocumentAvailable($doc->fresh(['contribuable']));

        return response()->json(['document' => $doc->load('contribuable')->toFront()]);
    }

    /** Met à jour un document GED existant et remplace le fichier si fourni. */
    public function update(Request $request, $id)
    {
        $doc = Document::findOrFail($id);
        $previousObligationId = $doc->obligation_id;
        $data = $this->validated($request);

        $doc->fill($this->fields($data));
        $this->attachFile($request, $doc);
        $doc->save();
        $this->lierObligation($doc, $data);
        if ($previousObligationId && (int) $previousObligationId !== (int) $doc->obligation_id) {
            $this->syncLinkedObligationStatus((int) $previousObligationId);
        }
        if ($request->hasFile('fichier')) {
            $this->mailDelivery->notifyDocumentAvailable($doc->fresh(['contribuable']));
        }

        return response()->json(['document' => $doc->load('contribuable')->toFront()]);
    }

    /** Archive un document et réévalue le statut de l'obligation liée. */
    public function archive($id)
    {
        $doc = Document::findOrFail($id);
        $doc->archived_at = now();
        $doc->save();
        $this->syncLinkedObligationStatus($doc->obligation_id);

        return response()->json(['document' => $doc->load('contribuable')->toFront()]);
    }

    /** Restaure un document archivé dans la GED active. */
    public function restore($id)
    {
        $doc = Document::findOrFail($id);
        if ($doc->contribuable_id && ! Contribuable::whereKey($doc->contribuable_id)->exists()) {
            return response()->json([
                'message' => 'Restaurez d’abord le contribuable associé avant de restaurer ce document.',
            ], 422);
        }
        if ($doc->obligation_id && ! Obligation::whereKey($doc->obligation_id)->exists()) {
            $doc->obligation_id = null;
        }
        $doc->archived_at = null;
        $doc->save();
        $this->syncLinkedObligationStatus($doc->obligation_id);

        return response()->json(['document' => $doc->load('contribuable')->toFront()]);
    }

    /** Applique une action groupée (archiver, restaurer ou supprimer) sur une sélection. */
    public function bulk(Request $request)
    {
        $data = $request->validate([
            'action' => 'required|in:archive,restore,delete',
            'ids' => 'required|array|min:1|max:100',
            'ids.*' => 'required|integer|distinct|exists:documents,id',
        ]);

        if ($data['action'] === 'delete' && Auth::user()->role !== 'admin') {
            abort(403, 'La suppression définitive est réservée à l’administrateur.');
        }

        $documents = Document::with('contribuable')->whereIn('id', $data['ids'])->get();
        $affectedObligationIds = $documents->pluck('obligation_id')->filter()->unique()->values();
        DB::transaction(function () use ($documents, $data) {
            foreach ($documents as $document) {
                if ($data['action'] === 'archive') {
                    $document->archived_at = now();
                    $document->save();
                } elseif ($data['action'] === 'restore') {
                    $document->archived_at = null;
                    $document->save();
                } else {
                    $this->deleteStoredFile($document);
                    $document->delete();
                }
            }
        });
        foreach ($affectedObligationIds as $obligationId) {
            $this->syncLinkedObligationStatus((int) $obligationId);
        }

        return response()->json([
            'success' => true,
            'count' => $documents->count(),
            'ids' => $documents->pluck('id')->values(),
            'documents' => $data['action'] === 'delete'
                ? []
                : $documents->map(function (Document $document) {
                    return $document->fresh('contribuable')->toFront();
                })->values(),
        ]);
    }

    /** Supprime définitivement un document et son fichier physique (administrateur uniquement). */
    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'La suppression définitive est réservée à l’administrateur.');
        }

        $doc = Document::findOrFail($id);
        $obligationId = $doc->obligation_id;

        $this->deleteStoredFile($doc);
        $doc->delete();
        $this->syncLinkedObligationStatus($obligationId);

        return response()->json(['success' => true]);
    }

    /** Sert ou télécharge le fichier d'un document après contrôle d'accès par rôle. */
    public function fichier($id)
    {
        $doc = Document::findOrFail($id);
        $user = Auth::user();

        if ($user->role === 'contribuable') {
            if ((int) $user->contribuable_id !== (int) $doc->contribuable_id || $doc->archived_at) {
                abort(404);
            }
        } elseif (! in_array($user->role, ['admin', 'comptable', 'responsable_fiscal'], true)) {
            abort(403);
        }

        $disk = $this->fileDisk($doc);
        if (! $doc->fichier_path || ! $disk || ! Storage::disk($disk)->exists($doc->fichier_path)) {
            abort(404, 'Aucun fichier associé à ce document.');
        }

        if ($user->role === 'contribuable') {
            $download = DocumentDownload::create([
                'document_id' => $doc->id,
                'contribuable_id' => $doc->contribuable_id,
                'user_id' => $user->id,
            ]);
            $this->mailDelivery->notifyDocumentDownloaded($doc, $download->id);

            return Storage::disk($disk)->download(
                $doc->fichier_path,
                $doc->fichier_nom ?: basename($doc->fichier_path),
                [
                    'Content-Type' => $doc->fichier_mime ?: 'application/octet-stream',
                    'X-Content-Type-Options' => 'nosniff',
                ]
            );
        }

        return response()->file(Storage::disk($disk)->path($doc->fichier_path), [
            'Content-Type' => $doc->fichier_mime ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function validated(Request $request)
    {
        $rules = [
            'nom'             => 'required|string|max:255',
            'type'            => 'nullable|string|max:120',
            'fournisseur'     => 'nullable|string|max:255',
            'montant'         => 'nullable|integer|min:0',
            'contribuable_id' => 'nullable|integer|exists:contribuables,id,deleted_at,NULL',
            'obligation_id'   => 'nullable|integer|exists:obligations,id,deleted_at,NULL',
            'fichier'         => ($request->isMethod('post') ? 'required' : 'nullable').'|file|max:10240|mimes:pdf,png,jpg,jpeg',
        ];

        return $request->validate($rules);
    }

    private function fields(array $data)
    {
        return [
            'nom'             => $data['nom'],
            'type'            => isset($data['type']) ? $data['type'] : null,
            'fournisseur'     => isset($data['fournisseur']) ? $data['fournisseur'] : null,
            'montant'         => isset($data['montant']) ? $data['montant'] : 0,
            'contribuable_id' => isset($data['contribuable_id']) ? $data['contribuable_id'] : null,
            'obligation_id'   => isset($data['obligation_id']) ? $data['obligation_id'] : null,
        ];
    }

    private function attachFile(Request $request, Document $doc)
    {
        if (! $request->hasFile('fichier')) {
            return;
        }

        $this->deleteStoredFile($doc);

        $file = $request->file('fichier');
        $doc->fichier_path = $file->store('documents', 'local');
        $doc->fichier_nom  = $file->getClientOriginalName();
        $doc->fichier_mime = $file->getMimeType() ?: $file->getClientMimeType();
    }

    private function fileDisk(Document $doc)
    {
        if (! $doc->fichier_path) {
            return null;
        }

        if (Storage::disk('local')->exists($doc->fichier_path)) {
            return 'local';
        }

        return Storage::disk('public')->exists($doc->fichier_path) ? 'public' : null;
    }

    private function deleteStoredFile(Document $doc)
    {
        $disk = $this->fileDisk($doc);
        if ($disk) {
            Storage::disk($disk)->delete($doc->fichier_path);
        }
    }

    /**
     * Rattache le document à une obligation existante (explicite ou déduite).
     * Ne crée plus d'obligation « silencieuse » : l'obligation doit exister.
     */
    private function lierObligation(Document $doc, array $data)
    {
        if (! empty($data['obligation_id'])) {
            $obligation = Obligation::find($data['obligation_id']);
            if ($obligation) {
                $doc->obligation_id = $obligation->id;
                if (! $doc->contribuable_id) {
                    $doc->contribuable_id = $obligation->contribuable_id;
                }
                $doc->save();
                $this->suivi->syncNotifications();
            }

            return;
        }

        if (! $doc->contribuable_id || ! $doc->type) {
            return;
        }

        $type = TrackedDocType::whereRaw('LOWER(TRIM(nom)) = ?', [mb_strtolower(trim($doc->type))])->first();
        if (! $type) {
            return;
        }

        // Rattacher à l'obligation ouverte la plus urgente du même type / contribuable
        $obligation = Obligation::where('contribuable_id', $doc->contribuable_id)
            ->where('tracked_doc_type_id', $type->id)
            ->whereNotIn('statut', [Obligation::STATUT_JUSTIFICATIF])
            ->orderByRaw("CASE WHEN date_limite IS NULL THEN 1 ELSE 0 END")
            ->orderBy('date_limite')
            ->first();

        if ($obligation) {
            $doc->obligation_id = $obligation->id;
            $doc->save();
            if ($obligation->statut === Obligation::STATUT_DECLARE) {
                $obligation->statut = Obligation::STATUT_JUSTIFICATIF;
                $obligation->save();
            }
            $this->suivi->mirrorDeclarationStatut($obligation);
            $this->suivi->syncNotifications();
        }
    }

    private function syncLinkedObligationStatus($obligationId): void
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
            $obligation->date_depot = null;
            $obligation->save();
        }

        $this->suivi->mirrorDeclarationStatut($obligation);
        $this->suivi->syncNotifications();
    }
}
