<?php
// bootstrap/app.php - Version complète avec gestion des erreurs 403 en modal

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role'       => \App\Http\Middleware\CheckRole::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        // Intercepter les erreurs 403 et les renvoyer en JSON
        // pour les afficher en modal côté client
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->expectsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'error'   => true,
                    'message' => $e->getMessage() ?: 'Accès non autorisé.',
                    'code'    => 403,
                ], 403);
            }

            // Pour les requêtes normales, rediriger vers la page précédente
            // avec un message flash d'erreur affiché en modal
            return redirect()->back()->with('access_denied',
                $e->getMessage() ?: "Vous n'avez pas les droits pour effectuer cette action."
            );
        });

    })->create();
