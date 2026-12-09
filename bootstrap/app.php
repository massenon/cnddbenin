<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // Configuration de la redirection pour les utilisateurs non authentifiés
        // On utilise une fonction anonyme pour pointer vers la route nommée 'admin.login'
        $middleware->redirectTo(
            fn () => route('admin.login')
        );

        // Alias de contrôle d'accès par rôle : ->middleware('role:admin,manager')
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
            'unlocked' => \App\Http\Middleware\EnsureUnlocked::class,
        ]);

        // En-têtes de sécurité sur tout le site (voir SecurityHeaders pour le détail)
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        // HTML des pages publiques allégé (espaces entre balises) : voir CompactHtml
        $middleware->append(\App\Http\Middleware\CompactHtml::class);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 404 : page publique (layout du site, noindex) hors de l'espace /admin ; l'admin garde errors/404.blade.php.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson() || $request->is('admin', 'admin/*')) {
                return null; // rendu par défaut
            }

            return response()->view('errors.public-404', [], 404);
        });
    })->create();