<?php
// app/Http/Middleware/CheckRole.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Super admin passe toujours
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Vérifier le rôle
        if (!$user->hasRole(...$roles)) {
            // Rediriger vers la page précédente avec message flash
            // qui sera affiché en modal rouge
            return redirect()->back()->with(
                'access_denied',
                'Accès refusé — Vous ne disposez pas du rôle requis pour accéder à cette page!'
            );
        }

        return $next($request);
    }
}
