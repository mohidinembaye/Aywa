<?php

namespace App\Security\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RequestId
{
    /**
     * Traite la requête entrante, génère ou propage l'identifiant unique de corrélation,
     * et l'injecte dans la réponse HTTP.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Récupération ou génération d'un Request ID unique (UUID v4)
        $rawHeader = $request->header('X-Request-ID') ?? $request->header('Request-Id');
        $requestId = is_string($rawHeader) ? trim($rawHeader) : '';

        if ($requestId === '') {
            $requestId = (string) Str::uuid();
        }

        // 2. Enregistrement dans les en-têtes et attributs de la requête pour exploitation aval (logs, audit)
        $request->headers->set('X-Request-ID', $requestId);
        $request->attributes->set('request_id', $requestId);

        /** @var Response $response */
        $response = $next($request);

        // 3. Propagation du Request ID dans les en-têtes de réponse
        $response->headers->set('X-Request-ID', $requestId);

        return $response;
    }
}
