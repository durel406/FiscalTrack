<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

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

        if (Auth::user()->role === 'contribuable' && ! Auth::user()->contribuable_id) {
            Auth::logout();

            return back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => 'Ce compte contribuable n’est pas encore rattaché à une fiche.']);
        }

        return redirect()->route('accueil')->with('app_notice', [
            'type' => 'success',
            'message' => 'Accès autorisé',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
