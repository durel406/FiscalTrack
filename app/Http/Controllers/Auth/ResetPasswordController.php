<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * Contrôleur de validation et d'enregistrement du nouveau mot de passe réinitialisé.
 */
class ResetPasswordController extends Controller
{
    /** Réserve la réinitialisation aux visiteurs non connectés. */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /** Affiche le formulaire de saisie du nouveau mot de passe. */
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->input('email'),
        ]);
    }

    /** Valide le jeton de réinitialisation et met à jour le mot de passe. */
    public function reset(Request $request)
    {
        $credentials = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset($credentials, function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Votre mot de passe a été réinitialisé. Vous pouvez vous connecter.');
        }

        $message = $status === Password::INVALID_TOKEN
            ? 'Ce lien de réinitialisation est invalide ou a expiré.'
            : 'Aucun compte ne correspond à cette adresse e-mail.';

        return back()->withErrors(['email' => $message])->withInput($request->only('email'));
    }
}
