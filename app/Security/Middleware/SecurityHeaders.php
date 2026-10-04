<?php

namespace App\Security\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Traite la requête entrante et applique les en-têtes HTTP de sécurité pertinents pour AYWA.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        // Protection contre le clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Prévention du MIME sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Filtre XSS pour navigateurs compatibles
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Politique de référencement pour protéger la fuite d'URL sensibles
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Restriction des fonctionnalités matérielles superflues du navigateur
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // HSTS si la connexion est sécurisée (HTTPS)
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
