<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureRole
{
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

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Accès non autorisé.');
        }

        return $next($request);
    }
}
