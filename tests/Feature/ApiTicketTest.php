<?php

namespace Tests\Feature;

use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueueSetting;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTicketTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $organization;

    protected Establishment $establishment;

    protected Service $service;

    protected Queue $queue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organization = Organization::create([
            'name' => 'Banque Test',
            'slug' => 'banque-test',
            'category' => 'banque',
            'category_label' => 'Banque & Finance',
            'address' => 'Dakar Plateau',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->establishment = Establishment::create([
            'organization_id' => $this->organization->id,
            'name' => 'Agence Centrale',
            'slug' => 'agence-centrale',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->service = Service::create([
            'establishment_id' => $this->establishment->id,
            'name' => 'Caisse Rapide',
            'slug' => 'caisse-rapide',
            'prefix' => 'C',
            'default_duration_minutes' => 10,
            'is_active' => true,
        ]);

        $this->queue = Queue::create([
            'service_id' => $this->service->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC')->subHour(),
        ]);

        QueueSetting::create([
            'queue_id' => $this->queue->id,
            'presence_grace_period_seconds' => 300,
            'alert_threshold_approaching' => 10,
            'alert_threshold_preparing' => 3,
            'alert_threshold_imminent' => 1,
        ]);
    }

    /**
     * Test de prise d'un ticket en ligne via l'API v1 sans fuite de PII.
     */
    public function test_can_create_ticket_online_via_api(): void
    {
        $payload = [
            'queue_id' => $this->queue->id,
            'source' => 'online',
            'channel' => 'email',
            'destination' => 'usager@example.sn',
        ];

        $response = $this->postJson('/api/v1/tickets', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'number',
                    'tracking_code',
                    'source',
                    'status',
                    'status_label',
                    'queue_id',
                    'service_name',
                    'position',
                    'waiting_ahead_count',
                    'estimated_wait_minutes',
                ],
            ])
            ->assertJson([
                'data' => [
                    'number' => 'C1',
                    'source' => 'online',
                    'status' => 'waiting',
                    'position' => 1,
                    'waiting_ahead_count' => 0,
                    'estimated_wait_minutes' => 0,
                ],
            ])
            // Vérification stricte : aucune donnée personnelle (PII) dans la réponse
            ->assertJsonMissing([
                'destination' => 'usager@example.sn',
                'email' => 'usager@example.sn',
            ]);

        $this->assertDatabaseHas('tickets', [
            'queue_id' => $this->queue->id,
            'number' => 'C1',
            'status' => TicketStatus::WAITING->value,
        ]);

        $this->assertDatabaseHas('notification_preferences', [
            'channel' => NotificationChannel::EMAIL->value,
            'destination' => 'usager@example.sn',
        ]);
    }

    /**
     * Test qu'on ne peut pas prendre un ticket si la file est fermée.
     */
    public function test_cannot_create_ticket_when_queue_is_closed(): void
    {
        $this->queue->update(['status' => 'closed']);

        $response = $this->postJson('/api/v1/tickets', [
            'queue_id' => $this->queue->id,
            'source' => 'online',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'message' => 'La file d\'attente est actuellement fermée ou suspendue.',
            ]);
    }

    /**
     * Test de consultation d'un ticket par son tracking_code et par son UUID.
     */
    public function test_can_show_ticket_by_tracking_code_and_by_id(): void
    {
        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C10',
            'tracking_code' => 'AYWA-C10-XYZ',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        // Consultation par tracking_code
        $responseCode = $this->getJson("/api/v1/tickets/{$ticket->tracking_code}");
        $responseCode->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $ticket->id,
                    'number' => 'C10',
                    'tracking_code' => 'AYWA-C10-XYZ',
                ],
            ]);

        // Consultation par UUID
        $responseUuid = $this->getJson("/api/v1/tickets/{$ticket->id}");
        $responseUuid->assertStatus(200)
            ->assertJson([
                'data' => [
                    'number' => 'C10',
                    'tracking_code' => 'AYWA-C10-XYZ',
                ],
            ]);

        // Ticket inexistant
        $response404 = $this->getJson('/api/v1/tickets/INEXISTANT');
        $response404->assertStatus(404);
    }

    /**
     * Test de l'endpoint position avec respect FIFO et zéro donnée personnelle.
     */
    public function test_ticket_position_endpoint_calculates_fifo_metrics_without_pii(): void
    {
        $t1 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-AAA',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(20),
        ]);

        $t2 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C02',
            'tracking_code' => 'AYWA-C02-BBB',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        $t3 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C03',
            'tracking_code' => 'AYWA-C03-CCC',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        // Test position pour le 3ème ticket : 2 personnes devant, position 3, 20 min d'attente (2 * 10 min)
        $response = $this->getJson("/api/v1/tickets/{$t3->tracking_code}/position");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'ticket_number' => 'C03',
                    'tracking_code' => 'AYWA-C03-CCC',
                    'status' => 'waiting',
                    'status_label' => 'En attente',
                    'position' => 3,
                    'waiting_ahead_count' => 2,
                    'estimated_wait_minutes' => 20,
                    'service_name' => 'Caisse Rapide',
                ],
            ]);

        // Test pour le 1er ticket : 0 personne devant, position 1
        $responseFirst = $this->getJson("/api/v1/tickets/{$t1->tracking_code}/position");
        $responseFirst->assertStatus(200)
            ->assertJson([
                'data' => [
                    'position' => 1,
                    'waiting_ahead_count' => 0,
                    'estimated_wait_minutes' => 0,
                ],
            ]);
    }

    /**
     * Test des endpoints de file et snapshot instantané.
     */
    public function test_queue_show_and_snapshot_endpoints(): void
    {
        Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-XYZ',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::CALLED,
            'joined_at' => Carbon::now('UTC')->subMinutes(30),
            'called_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C02',
            'tracking_code' => 'AYWA-C02-XYZ',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        // Détail file
        $responseQueue = $this->getJson("/api/v1/queues/{$this->queue->id}");
        $responseQueue->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $this->queue->id,
                    'service_name' => 'Caisse Rapide',
                    'is_open' => true,
                ],
            ]);

        // Snapshot file
        $responseSnapshot = $this->getJson("/api/v1/queues/{$this->queue->id}/snapshot");
        $responseSnapshot->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'queue_id' => $this->queue->id,
                    'service_name' => 'Caisse Rapide',
                    'organization_name' => 'Banque Test',
                    'waiting_count' => 1,
                    'currently_called_number' => 'C01',
                    'currently_serving_number' => null,
                    'next_tickets' => ['C02'],
                    'estimated_wait_time_minutes' => 10,
                ],
            ]);
    }

    /**
     * Test complet du tableau de bord agent et des transitions d'état FIFO.
     */
    public function test_agent_dashboard_and_lifecycle_transitions(): void
    {
        $agent = User::create([
            'name' => 'Agent API',
            'email' => 'agent-api@aywa.test',
            'password' => 'password',
            'role' => UserRole::AGENT,
            'organization_id' => $this->organization->id,
            'is_active' => true,
        ]);
        $this->actingAs($agent);

        $t1 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-111',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(15),
        ]);

        $t2 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C02',
            'tracking_code' => 'AYWA-C02-222',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        // 1. Consultation du dashboard agent
        $responseDashboard = $this->getJson("/api/v1/agent/queues/{$this->queue->id}/dashboard");
        $responseDashboard->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'metrics' => [
                        'waiting_count' => 2,
                        'called_count' => 0,
                        'serving_count' => 0,
                        'total_active' => 2,
                    ],
                ],
            ]);

        // 2. Appel du premier ticket (FIFO) -> C01
        $responseCall = $this->postJson("/api/v1/agent/queues/{$this->queue->id}/call-next");
        $responseCall->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $t1->id,
                    'number' => 'C01',
                    'status' => 'called',
                ],
            ]);

        $this->assertEquals(TicketStatus::CALLED, $t1->fresh()->status);

        // 3. Prise en charge au guichet (serve)
        $responseServe = $this->postJson("/api/v1/agent/tickets/{$t1->id}/serve");
        $responseServe->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $t1->id,
                    'status' => 'serving',
                ],
            ]);

        $this->assertEquals(TicketStatus::SERVING, $t1->fresh()->status);

        // 4. Clôture du ticket (complete)
        $responseComplete = $this->postJson("/api/v1/agent/tickets/{$t1->id}/complete");
        $responseComplete->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $t1->id,
                    'status' => 'served',
                ],
            ]);

        $this->assertEquals(TicketStatus::SERVED, $t1->fresh()->status);

        // 5. Appel du ticket suivant -> C02
        $responseCall2 = $this->postJson("/api/v1/agent/queues/{$this->queue->id}/call-next");
        $responseCall2->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $t2->id,
                    'number' => 'C02',
                    'status' => 'called',
                ],
            ]);

        // 6. Marquage de C02 comme absent
        $responseAbsent = $this->postJson("/api/v1/agent/tickets/{$t2->id}/mark-absent");
        $responseAbsent->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $t2->id,
                    'status' => 'absent',
                ],
            ]);

        $this->assertEquals(TicketStatus::ABSENT, $t2->fresh()->status);

        // 7. Plus aucun ticket en attente
        $responseEmpty = $this->postJson("/api/v1/agent/queues/{$this->queue->id}/call-next");
        $responseEmpty->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Aucun ticket en attente dans cette file.',
                'data' => null,
            ]);
    }
}
