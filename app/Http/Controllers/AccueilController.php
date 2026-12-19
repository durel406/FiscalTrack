<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

/**
 * Contrôleur de la page d'accueil post-connexion selon le rôle.
 */
class AccueilController extends Controller
{
    /** Redirige l'affichage d'accueil vers l'espace contribuable ou le tableau de bord cabinet. */
    public function index()
    {
        if (Auth::user()->role === 'contribuable') {
            return view('accueil-role', [
                'isContribuable' => true,
                'destination' => route('contribuable.portal'),
            ]);
        }

        return view('accueil-role', [
            'isContribuable' => false,
            'destination' => route('dashboard'),
        ]);
    }
}