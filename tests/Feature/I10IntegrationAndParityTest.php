<?php

namespace Tests\Feature;

use App\Contracts\Services\QrCodeServiceInterface;
use App\Data\CreateTicketData;
use App\Data\QueueSnapshotData;
use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Events\TicketCalled;
use App\Facades\AywaQueue;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueueSetting;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Test d'intégration globale et de parité Web / API de l'incrément I10.
 * Couvre l'intégralité du scénario d'acceptation I10 (Groupes 1, 2, 3 et 4).
 */
class I10IntegrationAndParityTest extends TestCase
{
    use RefreshDatabase;

    protected User $agent;

    protected Organization $organization;

    protected Establishment $establishment;

    protected Service $service;

    protected Queue $queue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organization = Organization::create([
            'name' => 'Banque Nationale AYWA',
            'slug' => 'banque-nationale-aywa',
            'category' => 'banque',
            'category_label' => 'Banque & Finance',
            'address' => 'Avenue Roume, Dakar',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->agent = User::create([
            'name' => 'Agent Guichet',
            'email' => 'agent.guichet@aywa.sn',
            'password' => 'secret123',
            'role' => UserRole::AGENT,
            'organization_id' => $this->organization->id,
        ]);

        $this->establishment = Establishment::create([
            'organization_id' => $this->organization->id,
            'name' => 'Agence Plateau',
            'slug' => 'agence-plateau',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->service = Service::create([
            'establishment_id' => $this->establishment->id,
            'name' => 'Opérations de Caisse',
            'slug' => 'operations-caisse',
            'prefix' => 'B',
            'default_duration_minutes' => 8,
            'is_active' => true,
        ]);

        $this->queue = Queue::create([
            'service_id' => $this->service->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC')->subHours(1),
        ]);

        QueueSetting::create([
            'queue_id' => $this->queue->id,
            'alert_threshold_imminent' => 1,
            'alert_threshold_preparing' => 3,
            'alert_threshold_approaching' => 5,
        ]);
    }

    /**
     * Scénario complet d'acceptation I10 validant les 8 points requis :
     * 1. Création / Prise de tickets + FIFO
     * 2. Génération & Persistance QR Code sans PII
     * 3. Suivi public + TicketCalled + Polling
     * 4. Affichage Kiosk synchronisé
     * 5. Check-in de présence
     * 6. Cycle serve -> complete via AywaQueue
     * 7. Zéro PII sur toute la chaîne
     * 8. Parité stricte Web / API
     */
    public function test_complete_i10_end_to_end_scenario_and_web_api_parity(): void
    {
        Storage::fake('minio');
        Event::fake([TicketCalled::class]);

        $sensitivePhone = '+221771234567';
        $sensitiveEmail = 'client.confidentiel@aywa.sn';

        // -------------------------------------------------------------
        // 1. CRÉATION DE TICKETS (API + FAÇADE) & CALCUL POSITION FIFO
        // -------------------------------------------------------------
        // Ticket 1 via l'API v1
        $apiResponse = $this->postJson('/api/v1/tickets', [
            'queue_id' => $this->queue->id,
            'source' => 'online',
            'channel' => 'email',
            'destination' => $sensitiveEmail ?? 'usager@aywa.sn',
        ]);
        $apiResponse->assertStatus(201);
        $t1Data = $apiResponse->json('data');
        $this->assertEquals('B1', $t1Data['number']);
        $this->assertEquals(1, $t1Data['position']);
        $this->assertEquals(0, $t1Data['waiting_ahead_count']);

        // Ticket 2 via la Façade AywaQueue (preuve d'interopérabilité)
        $t2 = AywaQueue::takeTicket(new CreateTicketData(
            queueId: $this->queue->id,
            source: TicketSource::ONLINE,
            channel: NotificationChannel::EMAIL,
            destination: $sensitiveEmail,
        ));
        $this->assertEquals('B2', $t2->number);

        // Ticket 3 via Façade
        $t3 = AywaQueue::takeTicket(new CreateTicketData(
            queueId: $this->queue->id,
            source: TicketSource::ONLINE,
            channel: NotificationChannel::NONE,
        ));
        $this->assertEquals('B3', $t3->number);

        // Vérification de la position FIFO pour le Ticket 2
        $t2Position = AywaQueue::calculatePosition($t2);
        $this->assertEquals(2, $t2Position['position']);
        $this->assertEquals(1, $t2Position['waiting_ahead_count']);
        $this->assertEquals(8, $t2Position['estimated_wait_minutes']); // 1 devant * 8 min

        // -------------------------------------------------------------
        // 2. GÉNÉRATION ET PERSISTANCE DU QR CODE VIA ABSTRACTION STORAGE
        // -------------------------------------------------------------
        /** @var QrCodeServiceInterface $qrService */
        $qrService = app(QrCodeServiceInterface::class);
        $qrPath = $qrService->storeTicketQrCode($t2);

        $this->assertEquals("qrcodes/{$t2->tracking_code}.svg", $qrPath);
        Storage::disk('minio')->assertExists($qrPath);

        $qrContent = Storage::disk('minio')->get($qrPath);
        $this->assertStringContainsString('<svg', $qrContent);
        // Zéro PII dans le QR code
        $this->assertStringNotContainsString($sensitiveEmail, $qrContent);
        $this->assertStringNotContainsString($sensitivePhone, $qrContent);

        // -------------------------------------------------------------
        // 3. SUIVI PUBLIC WEB + TICKETCALLED BROADCAST + FALLBACK POLLING
        // -------------------------------------------------------------
        // Page de suivi Web Blade
        $trackingWeb = $this->get("/tickets/{$t2->tracking_code}");
        $trackingWeb->assertStatus(200);
        $trackingWeb->assertViewIs('tickets.track');
        $trackingWeb->assertSee('B2');
        $trackingWeb->assertSee($t2->tracking_code);

        // Endpoint de fallback polling HTTP
        $positionApi = $this->getJson("/api/v1/tickets/{$t2->tracking_code}/position");
        $positionApi->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'ticket_number' => 'B2',
                    'tracking_code' => $t2->tracking_code,
                    'position' => 2,
                    'waiting_ahead_count' => 1,
                    'estimated_wait_minutes' => 8,
                ],
            ]);

        // Appel de B1 par l'agent via AywaQueue
        $called = AywaQueue::callNext($this->queue->id, $this->agent->id);
        $this->assertNotNull($called);
        $this->assertEquals('B1', $called->number);
        $this->assertEquals(TicketStatus::CALLED, $called->status);

        // Vérification de l'événement TicketCalled diffusé sans PII
        Event::assertDispatched(TicketCalled::class, function (TicketCalled $event) use ($called) {
            $payload = $event->broadcastWith();
            $channels = $event->broadcastOn();

            return $event->ticket->id === $called->id
                && in_array('queues.'.$this->queue->id, array_map(fn ($c) => $c->name, $channels))
                && $payload['ticket_number'] === 'B1'
                && ! isset($payload['destination'])
                && ! isset($payload['email']);
        });

        // -------------------------------------------------------------
        // 4. AFFICHAGE KIOSK PUBLIC SYNCHRONISÉ AVEC LA FILE
        // -------------------------------------------------------------
        $kioskDisplay = $this->get("/queues/{$this->queue->id}/display");
        $kioskDisplay->assertStatus(200);
        $kioskDisplay->assertViewIs('queues.display');
        $kioskDisplay->assertSee('B1'); // Numéro actuellement appelé
        $kioskDisplay->assertSee('B2'); // Prochain ticket
        $kioskDisplay->assertSee('B3'); // Prochain ticket
        $kioskDisplay->assertSee('Banque Nationale AYWA');

        // -------------------------------------------------------------
        // 5. CHECK-IN DE PRÉSENCE VIA QR CODE / TRACKING CODE
        // -------------------------------------------------------------
        $checkInResponse = $this->actingAs($this->agent)->postJson('/api/v1/tickets/check-in', [
            'code' => $t2->tracking_code,
            'host_user_id' => $this->agent->id,
        ]);
        $checkInResponse->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'tracking_code' => $t2->tracking_code,
                ],
            ]);

        $this->assertNotNull($t2->fresh()->checked_in_at);

        // -------------------------------------------------------------
        // 6. CYCLE DE VIE : SERVE → COMPLETE VIA FAÇADE AYWAQUEUE
        // -------------------------------------------------------------
        $serving = AywaQueue::serve($called, $this->agent->id);
        $this->assertEquals(TicketStatus::SERVING, $serving->status);

        $served = AywaQueue::complete($serving, $this->agent->id);
        $this->assertEquals(TicketStatus::SERVED, $served->status);

        $this->assertDatabaseHas('tickets', [
            'id' => $called->id,
            'status' => TicketStatus::SERVED->value,
        ]);

        // -------------------------------------------------------------
        // 7. VÉRIFICATION STRICTE ZÉRO PII SUR L'ENSEMBLE DES INTERFACES
        // -------------------------------------------------------------
        // Écran public Kiosk : aucun numéro de tel ni email
        $kioskDisplay->assertDontSee($sensitivePhone);
        $kioskDisplay->assertDontSee($sensitiveEmail);

        // Écran public de tracking : aucune donnée personnelle
        $trackingWeb->assertDontSee($sensitivePhone);
        $trackingWeb->assertDontSee($sensitiveEmail);

        // Réponse API consultation ticket
        $ticketShowApi = $this->getJson("/api/v1/tickets/{$t2->tracking_code}");
        $ticketShowApi->assertStatus(200)
            ->assertJsonMissing([
                'destination' => $sensitiveEmail,
                'email' => $sensitiveEmail,
            ]);

        // -------------------------------------------------------------
        // 8. PARITÉ STRICTE WEB / API (MÊME MÉTIER & MÊME SNAPSHOT)
        // -------------------------------------------------------------
        // Snapshot récupéré côté Web via la façade AywaQueue
        $facadeSnapshot = AywaQueue::getSnapshot($this->queue->id);
        $this->assertInstanceOf(QueueSnapshotData::class, $facadeSnapshot);

        // Snapshot récupéré côté API JSON
        $apiSnapshot = $this->getJson("/api/v1/queues/{$this->queue->id}/snapshot");
        $apiSnapshot->assertStatus(200);
        $apiSnapshotData = $apiSnapshot->json('data');

        // Comparaison stricte de la parité : Web et API retournent exactement les mêmes métriques
        $this->assertEquals($facadeSnapshot->waitingCount, $apiSnapshotData['waiting_count']);
        $this->assertEquals($facadeSnapshot->currentlyServingNumber, $apiSnapshotData['currently_serving_number']);
        $this->assertEquals($facadeSnapshot->serviceName, $apiSnapshotData['service_name']);
        $this->assertEquals($facadeSnapshot->nextTickets, $apiSnapshotData['next_tickets']);
        $this->assertEquals($facadeSnapshot->estimatedWaitTimeMinutes, $apiSnapshotData['estimated_wait_time_minutes']);
    }
}
