<?php

namespace App\Providers\Modules;

use App\Security\Middleware\RequestId;
use App\Security\Middleware\SecurityHeaders;
use App\Security\Middleware\ThrottleTicketCreation;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

class SecurityServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les liaisons de conteneur pour la sécurité.
     */
    public function register(): void
    {
        //
    }

    /**
     * Amorce les middlewares de sécurité, aliases et règles CSRF / CORS.
     */
    public function boot(Router $router): void
    {
        // 1. Enregistrement des alias de middleware sur le routeur
        $router->aliasMiddleware('security.headers', SecurityHeaders::class);
        $router->aliasMiddleware('request.id', RequestId::class);
        $router->aliasMiddleware('throttle.ticket', ThrottleTicketCreation::class);
        $router->aliasMiddleware('throttle.tickets', ThrottleTicketCreation::class);

        // 2. Enregistrement dans le Kernel HTTP global
        if ($this->app->bound(Kernel::class)) {
            $kernel = $this->app->make(Kernel::class);

            $kernel->prependMiddleware(RequestId::class);
            $kernel->pushMiddleware(SecurityHeaders::class);
            $kernel->prependMiddlewareToGroup('web', RequestId::class);
            $kernel->appendMiddlewareToGroup('web', SecurityHeaders::class);
        }

        // 3. Exemption CSRF pour les routes API (séparation stricte : CSRF pour Web, CORS / Token pour API)
        PreventRequestForgery::except(['api/*']);
    }
}
