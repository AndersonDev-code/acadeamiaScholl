<?php
// app/Http/Middleware/CheckPermission.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Super admin et admin passent toujours
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Vérifier la permission
        if (!$user->peutFaire($permission)) {
            return redirect()->back()->with(
                'access_denied',
                "Accès refusé — Vous n'avez pas la permission requise pour effectuer cette action."
            );
        }

        return $next($request);
    }
}
