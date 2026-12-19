<?php

namespace App\Http\Controllers;

use App\Contribuable;
use App\Services\MailDeliveryService;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Contrôleur d'administration des comptes utilisateurs (création, édition, suspension, suppression).
 */
class UserController extends Controller
{
    const ROLES = ['admin', 'comptable', 'responsable_fiscal', 'contribuable'];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Page HTML — redirige vers /comptes */
    public function page()
    {
        return redirect()->route('comptes.index');
    }

    /** Liste JSON des utilisateurs */
    public function index()
    {
        $this->ensureAdmin();

        return response()->json([
            'users' => User::orderBy('name')->get()->map(function (User $user) {
                return $this->toArray($user);
            })->values(),
        ]);
    }

    /** Crée un compte utilisateur et envoie les identifiants si c'est un contribuable. */
    public function store(Request $request, MailDeliveryService $mailDelivery)
    {
        $this->ensureAdmin();

        $data = $this->validated($request, true);
        $initialPassword = $data['password'];

        $user = User::create([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'password'    => Hash::make($initialPassword),
            'role'        => $data['role'],
            'status'      => $data['status'],
            'identifiant' => $data['role'] === 'admin' ? ($data['identifiant'] ?? null) : null,
            'contribuable_id' => $data['role'] === 'contribuable' ? $data['contribuable_id'] : null,
            'must_change_password' => false,
        ]);
        $activationEmailSent = $user->role === 'contribuable'
            ? $mailDelivery->notifyTaxpayerAccountCreated($user, $initialPassword)
            : null;

        return response()->json([
            'message' => 'Compte créé.',
            'user'    => $this->toArray($user),
            'activation_email_sent' => $activationEmailSent,
        ], 201);
    }

    /** Met à jour un compte utilisateur existant. */
    public function update(Request $request, $id, MailDeliveryService $mailDelivery)
    {
        $this->ensureAdmin();

        $user = User::findOrFail($id);
        $data = $this->validated($request, false, $user->id);

        $wasContribuable = $user->role === 'contribuable';
        $emailChanged = strcasecmp($user->email, $data['email']) !== 0;
        $notifyTaxpayer = $data['role'] === 'contribuable' && (! $wasContribuable || $emailChanged);
        $initialPassword = $notifyTaxpayer ? Str::random(14) : null;
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];
        $user->status = $data['status'];
        $user->identifiant = $data['role'] === 'admin' ? ($data['identifiant'] ?? $user->identifiant) : null;
        $user->contribuable_id = $data['role'] === 'contribuable' ? $data['contribuable_id'] : null;
        $user->must_change_password = false;

        if ($notifyTaxpayer) {
            $user->password = Hash::make($initialPassword);
        } elseif ($data['role'] !== 'contribuable' && ! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        $activationEmailSent = $notifyTaxpayer
            ? $mailDelivery->notifyTaxpayerAccountCreated($user, $initialPassword)
            : null;

        return response()->json([
            'message' => 'Compte mis à jour.',
            'user'    => $this->toArray($user->fresh()),
            'activation_email_sent' => $activationEmailSent,
        ]);
    }

    /** Active ou suspend un compte utilisateur (hors compte courant). */
    public function toggleStatus($id)
    {
        $this->ensureAdmin();

        $user = User::findOrFail($id);

        if ((int) $user->id === (int) Auth::id()) {
            return response()->json(['message' => 'Vous ne pouvez pas suspendre votre propre compte.'], 422);
        }

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        return response()->json([
            'message' => $user->status === 'active' ? 'Compte réactivé.' : 'Compte suspendu.',
            'user'    => $this->toArray($user),
        ]);
    }

    /** Supprime un compte utilisateur (hors compte courant). */
    public function destroy($id)
    {
        $this->ensureAdmin();

        $user = User::findOrFail($id);

        if ((int) $user->id === (int) Auth::id()) {
            return response()->json(['message' => 'Vous ne pouvez pas supprimer votre propre compte.'], 422);
        }

        $user->delete();

        return response()->json(['message' => 'Compte supprimé.']);
    }

    /** Supprime plusieurs comptes utilisateurs en transaction (hors compte courant). */
    public function bulkDestroy(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'ids' => 'required|array|min:1|max:100',
            'ids.*' => 'required|integer|distinct|exists:users,id,deleted_at,NULL',
        ]);
        $ids = array_map('intval', $data['ids']);

        if (in_array((int) Auth::id(), $ids, true)) {
            return response()->json([
                'message' => 'Votre propre compte ne peut pas être supprimé. Retirez-le de la sélection.',
            ], 422);
        }

        $users = User::whereIn('id', $ids)->get();
        DB::transaction(function () use ($users) {
            foreach ($users as $user) {
                $user->delete();
            }
        });

        return response()->json([
            'success' => true,
            'count' => $users->count(),
            'ids' => $users->pluck('id')->values(),
        ]);
    }

    private function validated(Request $request, bool $creating, $ignoreId = null): array
    {
        $rules = [
            'nom'    => ['nullable', 'string', 'max:100'],
            'prenom' => ['nullable', 'string', 'max:100'],
            'email'  => [
                'required',
                'email',
                'max:255',
            ],
            'role'   => ['required', 'string', 'max:100'],
            'statut' => ['required', 'in:active,inactive'],
            'password' => ['nullable', 'string', 'min:8'],
            'identifiant' => ['nullable', 'string', 'max:100'],
            'contribuable_id' => [
                'nullable',
                'required_if:role,Contribuable,contribuable',
                'integer',
                'exists:contribuables,id,deleted_at,NULL',
            ],
        ];

        $validated = $request->validate($rules);
        $emailDuplicate = User::withTrashed()
            ->whereRaw('LOWER(email) = ?', [strtolower(trim($validated['email']))])
            ->when($ignoreId, function ($q) use ($ignoreId) {
                $q->where('id', '<>', $ignoreId);
            })
            ->first();
        if ($emailDuplicate) {
            $msg = $emailDuplicate->trashed()
                ? 'Un compte utilisateur avec cette adresse e-mail se trouve dans les archives (corbeille).'
                : 'Cette adresse e-mail est déjà utilisée.';
            throw \Illuminate\Validation\ValidationException::withMessages(['email' => [$msg]]);
        }
        if (! empty($validated['contribuable_id'])) {
            $contribDuplicate = User::withTrashed()
                ->where('contribuable_id', $validated['contribuable_id'])
                ->when($ignoreId, function ($q) use ($ignoreId) {
                    $q->where('id', '<>', $ignoreId);
                })
                ->first();
            if ($contribDuplicate) {
                $msg = $contribDuplicate->trashed()
                    ? 'Un compte portail lié à ce contribuable se trouve dans les archives (corbeille).'
                    : 'Ce contribuable possède déjà un compte utilisateur.';
                throw \Illuminate\Validation\ValidationException::withMessages(['contribuable_id' => [$msg]]);
            }
        }
        $role = $this->normalizeRole($validated['role']);

        if ($creating && $role !== 'contribuable' && empty($validated['password'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'password' => ['Le mot de passe est obligatoire pour créer un compte du cabinet.'],
            ]);
        }
        if ($creating && $role === 'contribuable' && empty($validated['password'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'password' => ['Le mot de passe initial est obligatoire pour créer un compte contribuable.'],
            ]);
        }

        if (! in_array($role, self::ROLES, true)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'role' => ['Rôle invalide.'],
            ]);
        }

        if ($role === 'contribuable') {
            $contribuable = Contribuable::findOrFail($validated['contribuable_id']);
            if (! $contribuable->email || strcasecmp($contribuable->email, $validated['email']) !== 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'email' => ['L’adresse e-mail du compte doit correspondre à celle enregistrée dans la fiche contribuable.'],
                ]);
            }
        } elseif (empty($validated['nom']) || empty($validated['prenom'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'nom' => ['Le nom et le prénom sont obligatoires pour un membre du cabinet.'],
            ]);
        }

        return [
            'name'        => $role === 'contribuable'
                ? ($contribuable->nom_raison_sociale ?: $contribuable->nom)
                : trim($validated['prenom'].' '.$validated['nom']),
            'email'       => $validated['email'],
            'password'    => $validated['password'] ?? null,
            'role'        => $role,
            'status'      => $validated['statut'],
            'identifiant' => $request->input('identifiant'),
            'contribuable_id' => $validated['contribuable_id'] ?? null,
        ];
    }

    private function normalizeRole(string $role): string
    {
        $map = [
            'Administrateur'      => 'admin',
            'Comptable'           => 'comptable',
            'Responsable fiscal'  => 'responsable_fiscal',
            'Contribuable'        => 'contribuable',
            'admin'               => 'admin',
            'comptable'           => 'comptable',
            'responsable_fiscal'  => 'responsable_fiscal',
            'fiscal'              => 'responsable_fiscal',
        ];

        return $map[$role] ?? $role;
    }

    private function roleLabel(string $role): string
    {
        $map = [
            'admin'              => 'Administrateur',
            'comptable'          => 'Comptable',
            'responsable_fiscal' => 'Responsable fiscal',
            'fiscal'             => 'Responsable fiscal',
            'contribuable'       => 'Contribuable',
        ];

        return $map[$role] ?? $role;
    }

    private function toArray(User $user): array
    {
        $roleKey = $user->role === 'responsable_fiscal' ? 'fiscal' : $user->role;

        return [
            'id'       => $user->id,
            'nom'      => $user->name,
            'email'    => $user->email,
            'role'     => $this->roleLabel($user->role ?: 'comptable'),
            'role_key' => $roleKey ?: 'comptable',
            'statut'   => $user->status ?: 'active',
            'contribuable_id' => $user->contribuable_id,
        ];
    }

    private function ensureAdmin(): void
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Accès réservé à l\'administrateur.');
        }
    }
}
