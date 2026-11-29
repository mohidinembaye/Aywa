<?php

namespace Tests\Feature;

use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    protected Service $service;

    protected Queue $queue;

    protected function setUp(): void
    {
        parent::setUp();

        $org = Organization::create([
            'name' => 'CBAO Banque',
            'slug' => 'cbao-banque',
            'category' => 'banque',
            'address' => 'Place Kermel',
        ]);

        $est = Establishment::create([
            'organization_id' => $org->id,
            'name' => 'Agence Kermel',
            'slug' => 'agence-kermel',
        ]);

        $this->service = Service::create([
            'establishment_id' => $est->id,
            'name' => 'Caisse Rapide',
            'slug' => 'caisse-rapide',
            'prefix' => 'C',
            'is_active' => true,
        ]);

        $this->queue = Queue::create([
            'service_id' => $this->service->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
        ]);
    }

    /**
     * Vérifie qu'une création API réussie renvoie HTTP 201 avec number, tracking_code et lien de suivi.
     */
    public function test_api_v1_ticket_creation_returns_201_with_number_tracking_code_and_tracking_url(): void
    {
        $payload = [
            'service_id' => $this->service->id,
            'channel' => NotificationChannel::EMAIL->value,
            'destination' => 'client@aywa.sn',
            'source' => TicketSource::ONLINE->value,
        ];

        $response = $this->postJson('/api/v1/tickets', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'number',
                'tracking_code',
                'tracking_url',
                'data' => [
                    'id',
                    'number',
                    'tracking_code',
                    'source',
                    'status',
                    'joined_at',
                    'tracking_url',
                ],
            ]);

        $responseData = $response->json();

        $this->assertNotEmpty($responseData['number']);
        $this->assertStringStartsWith('C', $responseData['number']);
        $this->assertNotEmpty($responseData['tracking_code']);
        $this->assertStringStartsWith('AYWA-', $responseData['tracking_code']);
        $this->assertStringContainsString($responseData['tracking_code'], $responseData['tracking_url']);
    }

    /**
     * Vérifie qu'un service inexistant produit une erreur HTTP 422.
     */
    public function test_api_v1_ticket_creation_with_non_existent_service_returns_422(): void
    {
        $payload = [
            'service_id' => '00000000-0000-0000-0000-000000000000',
        ];

        $response = $this->postJson('/api/v1/tickets', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['service_id']);
    }

    /**
     * Vérifie que le choix d'un canal d'alerte sans coordonnées valides produit 422.
     */
    public function test_api_v1_ticket_creation_with_invalid_email_destination_returns_422(): void
    {
        $payload = [
            'service_id' => $this->service->id,
            'channel' => 'email',
            'destination' => 'pas-un-email-valide',
        ];

        $response = $this->postJson('/api/v1/tickets', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['destination']);
    }

    /**
     * Vérifie la consultation d'un ticket par son tracking_code via l'API v1.
     */
    public function test_api_v1_ticket_show_returns_200_with_details(): void
    {
        $creation = $this->postJson('/api/v1/tickets', [
            'service_id' => $this->service->id,
        ]);

        $trackingCode = $creation->json('tracking_code');

        $response = $this->getJson("/api/v1/tickets/{$trackingCode}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'tracking_code' => $trackingCode,
                    'status' => 'waiting',
                ],
            ]);
    }

    /**
     * Vérifie qu'un code de suivi inconnu renvoie une erreur 404.
     */
    public function test_api_v1_ticket_show_with_unknown_code_returns_404(): void
    {
        $response = $this->getJson('/api/v1/tickets/CODE-INCONNU-999');

        $response->assertStatus(404)
            ->assertJson([
                'status' => 'error',
            ]);
    }
}
