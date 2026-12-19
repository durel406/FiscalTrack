<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Contrôleur de gestion du profil personnel, de la photo et des préférences d'interface.
 */
class ProfileController extends Controller
{
    /** Protège toutes les actions du profil par authentification. */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Affiche la page « Mon profil ». */
    public function show()
    {
        $user = Auth::user();

        return view('profile.index', [
            'profile' => $this->toFront($user),
        ]);
    }

    /** Met à jour le nom complet et l'adresse e-mail de l'utilisateur connecté. */
    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->name = trim($data['name']);
        $user->email = strtolower(trim($data['email']));
        $user->save();

        return response()->json([
            'message' => 'Profil mis à jour.',
            'profile' => $this->toFront($user->fresh()),
        ]);
    }

    /** Remplace la photo de profil sur le disque public et supprime l'ancienne. */
    public function updatePhoto(Request $request)
    {
        $data = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = Auth::user();
        $oldPath = $user->photo_path;
        $newPath = $data['photo']->store('profile-photos/'.$user->id, 'public');

        if (! $newPath) {
            return response()->json(['message' => 'Impossible d’enregistrer la photo.'], 500);
        }

        $user->photo_path = $newPath;
        $user->save();

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return response()->json([
            'message' => 'Photo de profil mise à jour.',
            'profile' => $this->toFront($user->fresh()),
        ]);
    }

    /** Modifie le mot de passe après vérification du mot de passe actuel. */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return response()->json([
                'message' => 'Le mot de passe actuel est incorrect.',
                'errors'  => ['current_password' => ['Le mot de passe actuel est incorrect.']],
            ], 422);
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return response()->json([
            'message' => 'Mot de passe modifié avec succès.',
        ]);
    }

    /** Affiche la page des paramètres d'affichage et d'alertes. */
    public function settings()
    {
        return view('settings.index', [
            'profile' => $this->toFront(Auth::user()),
        ]);
    }

    private function toFront($user)
    {
        $roleLabels = [
            'admin' => 'Administrateur',
            'comptable' => 'Comptable',
            'responsable_fiscal' => 'Responsable fiscal',
            'fiscal' => 'Responsable fiscal',
            'contribuable' => 'Contribuable',
        ];
        $roleKey = $user->role === 'responsable_fiscal' ? 'fiscal' : $user->role;

        return [
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'role'       => $roleKey,
            'role_label' => $roleLabels[$user->role] ?? $user->role,
            'status'     => $user->status ?: 'active',
            'identifiant'=> $user->identifiant,
            'photo_url'  => $user->photo_path ? Storage::disk('public')->url($user->photo_path) : null,
            'created_at' => $user->created_at ? $user->created_at->format('d/m/Y') : '—',
        ];
    }
}
