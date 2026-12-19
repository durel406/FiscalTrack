<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Contrôleur d'activation initiale d'un compte contribuable via son NIU.
 */
class ContribuableActivationController extends Controller
{
    /** Affiche le formulaire d'activation si un changement de mot de passe est requis. */
    public function show()
    {
        if (! Auth::user()->must_change_password) {
            return redirect()->route('contribuable.portal');
        }

        return view('contribuables.activation');
    }

    /** Vérifie le NIU du contribuable et enregistre le mot de passe personnel. */
    public function update(Request $request)
    {
        $data = $request->validate([
            'niu' => 'required|string|max:50',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        $contribuable = $user->contribuable;
        if (! $contribuable || ! $contribuable->niu || ! hash_equals(trim($contribuable->niu), trim($data['niu']))) {
            throw ValidationException::withMessages([
                'niu' => ['Le NIU ne correspond pas à la fiche associée à ce compte.'],
            ]);
        }

        $user->password = Hash::make($data['password']);
        $user->must_change_password = false;
        $user->save();

        return redirect()->route('contribuable.portal')
            ->with('status', 'Votre espace contribuable est activé.');
    }
}
