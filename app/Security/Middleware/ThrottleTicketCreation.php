<?php

namespace App\Security\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ThrottleTicketCreation
{
    /**
     * Limites de débit configurées pour AYWA I11.
     */
    public const IP_MAX_ATTEMPTS = 10;

    public const PHONE_MAX_ATTEMPTS = 5;

    public const HOST_MAX_ATTEMPTS = 60;

    public const DECAY_SECONDS = 60;

    public function __construct(
        protected RateLimiter $limiter
    ) {}

    /**
     * Traite la requête entrante et applique la limitation d'accès sur la création de tickets.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Ne jamais bloquer les requêtes de consultation ou hors création de ticket (GET, HEAD, etc.)
        if (! $this->isTicketCreationRequest($request)) {
            return $next($request);
        }

        $user = $request->user() ?? auth()->user();

        // 2. Gestion de l'Hôte : la limitation s'applique au COMPTE HÔTE et NON à l'IP
        //    (car plusieurs visiteurs physiques utilisent le même guichet/borne d'accueil)
        if ($this->isHost($user)) {
            $hostKey = 'throttle:tickets:host:'.$user->id;

            if ($this->limiter->tooManyAttempts($hostKey, self::HOST_MAX_ATTEMPTS)) {
                return $this->buildRateLimitedResponse($request, $hostKey);
            }

            $this->limiter->hit($hostKey, self::DECAY_SECONDS);

            return $next($request);
        }

        // 3. Limitation par IP pour les créations publiques / en ligne
        $ip = $request->ip() ?? 'unknown';
        $ipKey = 'throttle:tickets:ip:'.$ip;

        if ($this->limiter->tooManyAttempts($ipKey, self::IP_MAX_ATTEMPTS)) {
            return $this->buildRateLimitedResponse($request, $ipKey);
        }

        // 4. Limitation par téléphone si fourni (empêche le contournement par changement d'IP)
        $phone = $this->extractPhoneNumber($request);
        $phoneKey = null;

        if (! empty($phone)) {
            $phoneKey = 'throttle:tickets:phone:'.$phone;

            if ($this->limiter->tooManyAttempts($phoneKey, self::PHONE_MAX_ATTEMPTS)) {
                return $this->buildRateLimitedResponse($request, $phoneKey);
            }
        }

        // 5. Enregistrement des tentatives autorisées
        $this->limiter->hit($ipKey, self::DECAY_SECONDS);

        if (! empty($phoneKey)) {
            $this->limiter->hit($phoneKey, self::DECAY_SECONDS);
        }

        return $next($request);
    }

    /**
     * Détermine si la requête est une création de tickets.
     */
    protected function isTicketCreationRequest(Request $request): bool
    {
        if (! $request->isMethod('POST')) {
            return false;
        }

        return true;
    }

    /**
     * Vérifie si l'utilisateur est un Hôte d'accueil.
     */
    protected function isHost(mixed $user): bool
    {
        if (! $user) {
            return false;
        }

        if (isset($user->role)) {
            if ($user->role === UserRole::HOST || $user->role === 'host') {
                return true;
            }
            if (is_object($user->role) && isset($user->role->value) && $user->role->value === 'host') {
                return true;
            }
        }

        return false;
    }

    /**
     * Extrait et normalise le numéro de téléphone s'il est fourni dans la requête.
     */
    protected function extractPhoneNumber(Request $request): ?string
    {
        $phone = $request->input('phone')
            ?? $request->input('telephone')
            ?? $request->input('destination')
            ?? $request->input('contact');

        if (empty($phone) || ! is_string($phone)) {
            return null;
        }

        $cleaned = preg_replace('/[^0-9+]/', '', trim($phone));

        return ! empty($cleaned) ? $cleaned : null;
    }

    /**
     * Construit la réponse HTTP 429 Too Many Requests conforme aux règles Web et API.
     */
    protected function buildRateLimitedResponse(Request $request, string $key): Response
    {
        $retryAfter = $this->limiter->availableIn($key);

        $headers = [
            'Retry-After' => (string) $retryAfter,
            'X-RateLimit-Reset' => (string) (now()->getTimestamp() + $retryAfter),
        ];

        $message = 'Trop de requêtes de création de ticket. Veuillez patienter avant de renouveler votre demande.';

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => $message,
                'code' => 'TOO_MANY_REQUESTS',
                'retry_after' => $retryAfter,
            ], 429, $headers);
        }

        return response($message, 429, $headers);
    }
}
