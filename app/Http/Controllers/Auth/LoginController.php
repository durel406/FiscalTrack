<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Contrôleur d'authentification des utilisateurs (connexion, contrôle de statut et déconnexion).
 */
class LoginController extends Controller
{
    /** Limite l'accès aux visiteurs non connectés, sauf pour la déconnexion. */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /** Affiche le formulaire de connexion. */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /** Authentifie l'utilisateur, vérifie le statut actif et régénère la session. */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Veuillez saisir votre identifiant (adresse e-mail).',
            'email.email' => 'Le format de l’identifiant est invalide. Saisissez une adresse complète, par exemple nom@entreprise.com.',
            'password.required' => 'Veuillez saisir votre mot de passe.',
        ]);

        if (! Auth::attempt($credentials, $request->filled('remember'))) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => 'Identifiant ou mot de passe incorrect. Vérifiez le format de l’adresse e-mail (ex. nom@entreprise.com) et réessayez.']);
        }

        if (Auth::user()->status === 'inactive') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => 'Ce compte est suspendu. Contactez un administrateur.']);
        }

        $request->session()->regenerate();

        if (Auth::user()->role === 'contribuable' && (! Auth::user()->contribuable_id || ! Auth::user()->contribuable()->exists())) {
            Auth::logout();

            return back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => 'Ce compte contribuable n’est pas rattaché à une fiche active.']);
        }

        return redirect()->route('accueil')->with('app_notice', [
            'type' => 'success',
            'message' => 'Accès autorisé',
        ]);
    }

    /** Ferme la session, invalide le cookie de session et régénère le jeton CSRF. */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
