<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * Middleware de contrôle d'accès par rôle et de révocation immédiate des comptes suspendus.
 */
class EnsureRole
{
    /** Vérifie que l'utilisateur est actif et dispose d'un des rôles autorisés. */
    public function handle($request, Closure $next, ...$roles)
    {
        $user = $request->user();
        if ($user && $user->status === 'inactive') {
            Auth::logout();
            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ce compte est suspendu. Contactez un administrateur.'], 403);
            }

            return redirect()->route('login')
                ->withErrors(['email' => 'Ce compte est suspendu. Contactez un administrateur.']);
        }

        if ($user && $user->role === 'contribuable' && ! $user->contribuable()->exists()) {
            Auth::logout();
            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ce compte contribuable n’est rattaché à aucune fiche active.'], 403);
            }

            return redirect()->route('login')
                ->withErrors(['email' => 'Ce compte contribuable n’est rattaché à aucune fiche active.']);
        }

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Accès non autorisé.');
        }

        return $next($request);
    }
}
