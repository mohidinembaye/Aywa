<?php

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureSameOrganization;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Faire confiance au reverse proxy HTTPS (Koyeb / Nginx)
        $middleware->trustProxies(at: '*');

        // [AJOUT I4] Exclure les routes API de la validation CSRF pour permettre la connexion par jeton (Sanctum)
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);

        // [AJOUT I4] Définition des alias de middleware pour le contrôle d'accès et l'isolation organisationnelle
        $middleware->alias([
            'role' => EnsureRole::class,
            'same.org' => EnsureSameOrganization::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
