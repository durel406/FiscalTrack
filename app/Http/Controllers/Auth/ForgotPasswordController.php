<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

/**
 * Contrôleur d'envoi des liens de réinitialisation de mot de passe par e-mail.
 */
class ForgotPasswordController extends Controller
{
    /** Réserve le formulaire aux utilisateurs non connectés. */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /** Affiche le formulaire de demande de réinitialisation. */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /** Envoie le lien de réinitialisation sans révéler l'existence de l'e-mail. */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Swift_TransportException $exception) {
            Log::error('Échec de l’envoi du lien de réinitialisation.', [
                'exception' => get_class($exception),
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withErrors([
                    'email' => 'Le courriel de réinitialisation n’a pas pu être envoyé. Vérifiez la connexion Internet et les paramètres SMTP, puis réessayez.',
                ])
                ->withInput($request->only('email'));
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors([
                'email' => 'Un lien vient déjà d’être envoyé. Veuillez patienter avant de réessayer.',
            ]);
        }

        return back()->with('status', 'Si cette adresse correspond à un compte, un lien de réinitialisation a été envoyé.');
    }
}
