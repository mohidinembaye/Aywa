<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class SecurityMiddlewaresTest extends TestCase
{
    use RefreshDatabase;

    protected User $host;

    protected Organization $org;

    protected Establishment $establishment;

    protected function setUp(): void
    {
        parent::setUp();

        // Réinitialisation des compteurs de rate-limiting entre les tests
        RateLimiter::clear('throttle:tickets:*');

        $this->org = Organization::create([
            'name' => 'Banque Test AYWA',
            'slug' => 'banque-test-aywa',
            'category' => 'banque',
            'address' => 'Dakar Plateau',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->establishment = Establishment::create([
            'organization_id' => $this->org->id,
            'name' => 'Agence Principale',
            'slug' => 'agence-principale',
            'is_active' => true,
        ]);

        $this->host = User::create([
            'name' => 'Hôte Test',
            'email' => 'hote.test@aywa.sn',
            'password' => bcrypt('password123'),
            'role' => UserRole::HOST,
            'organization_id' => $this->org->id,
            'establishment_id' => $this->establishment->id,
        ]);

        // Définition de routes d'essais dédiées au middleware de sécurité
        Route::post('/test/tickets', function () {
            return response()->json(['status' => 'created', 'ticket' => 'A01'], 201);
        })->middleware(['web', 'throttle.ticket']);

        Route::get('/test/tickets', function () {
            return response()->json(['status' => 'list']);
        })->middleware(['web', 'throttle.ticket']);

        Route::post('/test/web/form', function () {
            return response('Formulaire soumis avec succès');
        })->middleware('web');

        Route::post('/api/v1/test/action', function () {
            return response()->json(['status' => 'api_success']);
        })->middleware('web');
    }

    /**
     * 1. Vérifie la présence des en-têtes de sécurité HTTP sur les réponses Web.
     */
    public function test_security_headers_are_present_on_web_responses(): void
    {
        $response = $this->get('/health');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    /**
     * 1. (bis) Vérifie la présence des en-têtes de sécurité HTTP sur les réponses API.
     */
    public function test_security_headers_are_present_on_api_responses(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    /**
     * 2. Vérifie qu'un identifiant Request ID unique (UUID) est automatiquement généré s'il n'est pas fourni.
     */
    public function test_request_id_is_automatically_generated_as_uuid(): void
    {
        $response = $this->get('/health');

        $response->assertStatus(200);
        $requestId = $response->headers->get('X-Request-ID');

        $this->assertNotEmpty($requestId);
        $this->assertTrue(Str::isUuid($requestId), "Le Request ID généré ($requestId) doit être un UUID valide.");
    }

    /**
     * 3. Vérifie qu'un Request ID existant transmis dans la requête est conservé et propagé dans la réponse.
     */
    public function test_request_id_is_preserved_and_propagated(): void
    {
        $customRequestId = 'AYWA-TRACE-REQ-99887766';

        $response = $this->withHeader('X-Request-ID', $customRequestId)
            ->get('/health');

        $response->assertStatus(200);
        $response->assertHeader('X-Request-ID', $customRequestId);
    }

    /**
     * 4. Vérifie que le 11e ticket d'une même IP en 1 minute reçoit une réponse HTTP 429 Too Many Requests.
     */
    public function test_throttle_ticket_creation_returns_429_on_11th_attempt_per_ip(): void
    {
        $ip = '192.168.10.42';

        // 10 requêtes consécutives autorisées
        for ($i = 1; $i <= 10; $i++) {
            $response = $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->postJson('/test/tickets');

            $this->assertEquals(201, $response->getStatusCode(), "La requête #$i doit être acceptée.");
        }

        // La 11e requête doit être rejetée avec HTTP 429
        $rejectedResponse = $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->postJson('/test/tickets');

        $this->assertEquals(429, $rejectedResponse->getStatusCode(), 'La 11e requête doit retourner un code HTTP 429.');
        $rejectedResponse->assertHeader('Retry-After');
        $rejectedResponse->assertJsonFragment([
            'code' => 'TOO_MANY_REQUESTS',
        ]);
    }

    /**
     * 5. Vérifie qu'un Hôte est limité selon son compte et NON selon l'adresse IP du poste.
     */
    public function test_throttle_ticket_creation_for_host_is_based_on_account_not_ip(): void
    {
        $postIp = '192.168.5.10';

        // Étape 1 : Un visiteur public épuise le quota de l'IP (10 requêtes)
        for ($i = 1; $i <= 10; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $postIp])
                ->postJson('/test/tickets');
        }

        // La 11e requête anonyme depuis cette IP est bloquée
        $blockedAnon = $this->withServerVariables(['REMOTE_ADDR' => $postIp])
            ->postJson('/test/tickets');
        $this->assertEquals(429, $blockedAnon->getStatusCode());

        // Étape 2 : L'Hôte authentifié crée un ticket depuis CE MÊME POSTE (même IP)
        // Il ne doit PAS être bloqué par l'IP !
        $hostResponse = $this->actingAs($this->host)
            ->withServerVariables(['REMOTE_ADDR' => $postIp])
            ->postJson('/test/tickets');

        $this->assertEquals(201, $hostResponse->getStatusCode(), 'L\'hôte ne doit pas être bloqué par le quota IP du poste.');
    }

    /**
     * 6. Vérifie qu'une IP différente ne contourne pas la limitation liée au numéro de téléphone de l'usager.
     */
    public function test_throttle_ticket_creation_by_phone_prevents_ip_rotation_bypass(): void
    {
        $phone = '+221771234567';

        // 5 tentatives autorisées depuis 5 adresses IP distinctes
        for ($i = 1; $i <= 5; $i++) {
            $differentIp = "192.168.100.$i";

            $response = $this->withServerVariables(['REMOTE_ADDR' => $differentIp])
                ->postJson('/test/tickets', ['phone' => $phone]);

            $this->assertEquals(201, $response->getStatusCode(), "La requête #$i avec IP tournante doit réussir.");
        }

        // 6e tentative avec une NOUVELLE adresse IP mais le MÊME numéro de téléphone
        $bypassAttempt = $this->withServerVariables(['REMOTE_ADDR' => '192.168.100.99'])
            ->postJson('/test/tickets', ['phone' => $phone]);

        $this->assertEquals(429, $bypassAttempt->getStatusCode(), 'La rotation d\'IP ne doit pas contourner la limite par téléphone.');
        $bypassAttempt->assertJsonFragment([
            'code' => 'TOO_MANY_REQUESTS',
        ]);
    }

    /**
     * Vérifie que les requêtes hors création de ticket (GET, listes, formulaires) ne sont jamais bloquées par le throttle.
     */
    public function test_non_ticket_creation_requests_are_never_blocked_by_throttle(): void
    {
        $ip = '192.168.20.10';

        // Même après 15 requêtes GET, aucun blocage 429 ne survient
        for ($i = 1; $i <= 15; $i++) {
            $response = $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->getJson('/test/tickets');

            $this->assertEquals(200, $response->getStatusCode());
        }
    }

    /**
     * 7. Vérifie que les routes Web POST restent protégées contre les attaques CSRF (HTTP 419 sans token).
     */
    public function test_web_routes_remain_protected_against_csrf(): void
    {
        $originalEnv = app()['env'];
        app()['env'] = 'production';

        try {
            // Envoi d'une requête POST classique sur le Web sans jeton CSRF
            $response = $this->post('/test/web/form', ['nom' => 'Test']);

            // Doit retourner 419 Page Expired / Token Mismatch
            $response->assertStatus(419);
        } finally {
            app()['env'] = $originalEnv;
        }
    }

    /**
     * 8. Vérifie que les routes API sont exemptées de vérification CSRF mais acceptent les requêtes valides.
     */
    public function test_api_routes_are_exempt_from_csrf_verification(): void
    {
        // Envoi d'une requête POST sur une route api/* sans aucun jeton CSRF
        $response = $this->postJson('/api/v1/test/action', ['data' => 'sample']);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'api_success']);
    }

    /**
     * 8. (bis) Vérifie que l'API applique les en-têtes CORS lors d'une requête avec Origin.
     */
    public function test_api_applies_cors_headers_properly(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'http://localhost:3000',
        ])->getJson('/api/v1/health');

        $response->assertStatus(200);
        $response->assertHeader('Access-Control-Allow-Origin', '*');
        $response->assertHeader('Access-Control-Expose-Headers', 'X-Request-ID');
    }

    /**
     * Vérifie que CORS n'est pas actif de manière aveugle sur les pages Web non-API.
     */
    public function test_cors_is_not_applied_to_non_api_web_routes(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'http://malicious-external-site.com',
        ])->get('/catalog');

        $response->assertStatus(200);
        // La route Web /catalog ne doit pas exposer les en-têtes CORS API
        $this->assertNull($response->headers->get('Access-Control-Allow-Origin'));
    }
}
