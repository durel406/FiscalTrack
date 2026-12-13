<?php

namespace App\Http\Controllers;

use App\Contribuable;
use App\Document;
use App\DocumentDownload;
use App\Services\MailDeliveryService;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ContribuableController extends Controller
{
    public function index()
    {
        // On passe les contribuables déjà existants en base, pour que la page
        // n'affiche pas un tableau vide tant que le JS n'a pas fait de fetch().
        return view('contribuables.index', [
            'initialContribuables' => Contribuable::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        return Contribuable::create($data);
    }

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

    public function show(Contribuable $contribuable)
    {
        return response()->json([
            'contribuable' => $contribuable,
            'obligations' => $contribuable->obligations()
                ->with('trackedDocType')
                ->orderBy('date_limite')
                ->get()
                ->map(function ($obligation) {
                    return $obligation->toFront();
                }),
            'documents' => $contribuable->documents()
                ->actifs()
                ->latest()
                ->get()
                ->map(function (Document $document) {
                    return $document->toFront();
                }),
            'downloads' => $contribuable->downloads()
                ->with('document')
                ->latest()
                ->get()
                ->map(function (DocumentDownload $download) {
                    return [
                        'document' => $download->document ? $download->document->nom : 'Document supprimé',
                        'downloaded_at' => $download->created_at->format('d/m/Y H:i'),
                    ];
                }),
        ]);
    }

    public function destroy(Contribuable $contribuable)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'La suppression est réservée à l’administrateur.');
        }

        $contribuable->delete();
        return response()->json(['success' => true]);
    }

    public function bulkDestroy(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'La suppression est réservée à l’administrateur.');
        }

        $data = $request->validate([
            'ids' => 'required|array|min:1|max:100',
            'ids.*' => 'required|integer|distinct|exists:contribuables,id',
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

    private function validated(Request $request, $ignoreId = null): array
    {
        $data = $request->validate([
            'nom' => 'nullable|string|max:255',
            'nom_raison_sociale' => 'required|string|max:255',
            'prenom_sigle' => 'nullable|string|max:255',
            'niu' => 'nullable|string|max:50',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('contribuables', 'email')->ignore($ignoreId)],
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
        }

        return $data;
    }
}
