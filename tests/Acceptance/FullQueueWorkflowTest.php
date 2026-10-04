<?php

namespace Tests\Acceptance;

use App\Contracts\Services\TicketCheckInServiceInterface;
use App\Events\TicketCalled;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueuePlan;
use App\Models\QueueSetting;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Estimation\QueueEstimationService;
use App\Services\Lifecycle\TicketLifecycleService;
use App\Services\QueueService;
use App\Services\TicketService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class FullQueueWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $org1;

    protected Organization $org2;

    protected Establishment $est1;

    protected Establishment $est2;

    protected Service $service1;

    protected Service $service2;

    protected Queue $queue1;

    protected Queue $queue2;

    protected User $agent1;

    protected User $host1;

    protected User $admin;

    protected QueueService $queueService;

    protected TicketLifecycleService $lifecycleService;

    protected TicketCheckInServiceInterface $checkInService;

    protected QueueEstimationService $estimationService;

    protected TicketService $ticketService;

    protected function setUp(): void
    {
        parent::setUp();

        // Organisation 1 (Banque Horizon)
        $this->org1 = Organization::factory()->createOne(['name' => 'Banque Horizon']);
        $this->est1 = Establishment::factory()->createOne(['organization_id' => $this->org1->id]);
        $this->service1 = Service::factory()->createOne([
            'establishment_id' => $this->est1->id,
            'name' => 'Caisse',
            'prefix' => 'A',
            'default_duration_minutes' => 5,
            'is_active' => true,
        ]);
        $this->queue1 = Queue::factory()->createOne([
            'service_id' => $this->service1->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
        ]);

        QueueSetting::create([
            'queue_id' => $this->queue1->id,
            'presence_grace_period_seconds' => 300,
            'alert_threshold_approaching' => 5,
            'alert_threshold_preparing' => 3,
            'alert_threshold_imminent' => 1,
        ]);

        // Organisation 2 (Clinique Madeleine)
        $this->org2 = Organization::factory()->createOne(['name' => 'Clinique Madeleine']);
        $this->est2 = Establishment::factory()->createOne(['organization_id' => $this->org2->id]);
        $this->service2 = Service::factory()->createOne([
            'establishment_id' => $this->est2->id,
            'name' => 'Consultations',
            'prefix' => 'C',
            'is_active' => true,
        ]);
        $this->queue2 = Queue::factory()->createOne([
            'service_id' => $this->service2->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
        ]);

        // Utilisateurs
        $this->agent1 = User::factory()->agent()->create([
            'organization_id' => $this->org1->id,
            'establishment_id' => $this->est1->id,
        ]);
        $this->host1 = User::factory()->host()->create([
            'organization_id' => $this->org1->id,
            'establishment_id' => $this->est1->id,
        ]);
        $this->admin = User::factory()->admin()->create([
            'organization_id' => $this->org1->id,
        ]);

        $this->queueService = $this->app->make(QueueService::class);
        $this->lifecycleService = $this->app->make(TicketLifecycleService::class);
        $this->checkInService = $this->app->make(TicketCheckInServiceInterface::class);
        $this->estimationService = $this->app->make(QueueEstimationService::class);
        $this->ticketService = $this->app->make(TicketService::class);
    }

    /**
     * S01 : Prise de ticket en ligne sans compte (anonyme).
     */
    public function test_s01_online_ticket_creation_without_account(): void
    {
        $response = $this->post('/tickets', [
            'service_id' => $this->service1->id,
            'channel' => 'sms',
            'destination' => '+221770001122',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'queue_id' => $this->queue1->id,
            'source' => 'online',
            'status' => 'waiting',
        ]);
    }

    /**
     * S02 : Prise de ticket sur place par l'Hôte (Vigile).
     */
    public function test_s02_onsite_ticket_creation_by_vigil_host(): void
    {
        $response = $this->actingAs($this->host1)->post('/host/tickets', [
            'service_id' => $this->service1->id,
            'channel' => 'sms',
            'destination' => '+221780003344',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'queue_id' => $this->queue1->id,
            'source' => 'onsite',
            'status' => 'waiting',
        ]);
    }

    /**
     * S03 : File d'attente unifiée avec entrelacement des canaux de distribution (web et borne).
     */
    public function test_s03_unified_queue_interleaving_channels(): void
    {
        $tOnline = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'source' => 'online',
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        $tOnsite = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'source' => 'onsite',
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $this->assertEquals(0, $this->queueService->positionOf($this->queue1->id, $tOnline->id));
        $this->assertEquals(1, $this->queueService->positionOf($this->queue1->id, $tOnsite->id));
    }

    /**
     * S04 : Ordonnancement strict premier arrivé, premier servi (FIFO) sans passe-droit.
     */
    public function test_s04_strict_fifo_ordering_online_and_onsite(): void
    {
        $t1 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'source' => 'online',
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC')->subMinutes(15),
        ]);

        $t2 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'source' => 'onsite',
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        $t3 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'source' => 'online',
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $this->assertEquals(0, $this->queueService->positionOf($this->queue1->id, $t1->id));
        $this->assertEquals(1, $this->queueService->positionOf($this->queue1->id, $t2->id));
        $this->assertEquals(2, $this->queueService->positionOf($this->queue1->id, $t3->id));
    }

    /**
     * S05 : Décrémentation dynamique des positions lors de l'appel au guichet.
     */
    public function test_s05_dynamic_position_decrement_upon_calling(): void
    {
        $t1 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);
        $t2 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $this->assertEquals(1, $this->queueService->positionOf($this->queue1->id, $t2->id));

        $called = $this->lifecycleService->callNext($this->queue1->id, (string) $this->agent1->id);
        $this->assertNotNull($called);
        $this->assertEquals('called', $t1->fresh()->status->value);

        $this->lifecycleService->startServing($t1->fresh(), (string) $this->agent1->id);
        $this->lifecycleService->completeServing($t1->fresh(), (string) $this->agent1->id);

        $this->assertEquals('served', $t1->fresh()->status->value);
        $this->assertEquals(0, $this->queueService->positionOf($this->queue1->id, $t2->fresh()->id));
    }

    /**
     * S06 : Estimation dynamique du temps d'attente.
     */
    public function test_s06_wait_time_estimation(): void
    {
        $t1 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);
        $t2 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $estimate = $this->estimationService->estimateForTicket($t2);
        $this->assertEquals(2, $estimate->position);
        $this->assertEquals(1, $estimate->waitingBefore);
        $this->assertGreaterThan(0, $estimate->estimatedWaitMinutes);

        $response = $this->getJson("/api/v1/tickets/{$t2->tracking_code}/estimate");
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'ticket' => ['number', 'tracking_code', 'status'],
            'estimate' => [
                'position',
                'waiting_before',
                'estimated_wait_minutes',
            ],
        ]);
    }

    /**
     * S07 : Guichet Agent : appel du ticket suivant.
     */
    public function test_s07_agent_call_desk_workflow(): void
    {
        $t1 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC'),
        ]);

        $response = $this->actingAs($this->agent1)->post(route('agent.tickets.call-next'), [
            'queue_id' => $this->queue1->id,
        ]);

        $response->assertRedirect();
        $this->assertEquals('called', $t1->fresh()->status->value);
    }

    /**
     * S08 : Arrivée physique, check-in et prise en charge intégrale.
     */
    public function test_s08_physical_arrival_check_in_and_serving(): void
    {
        $t1 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC'),
        ]);

        $scan = $this->checkInService->checkInByTrackingCode($t1->tracking_code, (string) $this->host1->id);
        $this->assertTrue($scan->success);
        $this->assertNotNull($t1->fresh()->checked_in_at);

        $called = $this->lifecycleService->callNext($this->queue1->id, (string) $this->agent1->id);
        $this->assertNotNull($called);

        $this->lifecycleService->startServing($t1->fresh(), (string) $this->agent1->id);
        $this->assertEquals('serving', $t1->fresh()->status->value);

        $this->lifecycleService->completeServing($t1->fresh(), (string) $this->agent1->id);
        $this->assertEquals('served', $t1->fresh()->status->value);
    }

    /**
     * S09 : Constat et gestion de l'absence de l'usager appelé.
     */
    public function test_s09_absent_ticket_workflow(): void
    {
        $t1 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'status' => 'called',
            'called_at' => Carbon::now('UTC'),
        ]);

        $this->lifecycleService->markAbsent($t1->fresh(), (string) $this->agent1->id);
        $this->assertEquals('absent', $t1->fresh()->status->value);
    }

    /**
     * S10 : Règle de non-rappel : nouvel enregistrement après absence placé en fin de file.
     */
    public function test_s10_ticket_reissuance_after_absence(): void
    {
        $t1 = Ticket::factory()->create(['queue_id' => $this->queue1->id, 'status' => 'absent']);
        $t2 = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $this->post('/tickets', [
            'service_id' => $this->service1->id,
            'channel' => 'sms',
            'destination' => '+221770001122',
        ]);

        $t3 = Ticket::where('queue_id', $this->queue1->id)
            ->where('status', 'waiting')
            ->latest('joined_at')
            ->firstOrFail();

        $this->assertEquals(0, $this->queueService->positionOf($this->queue1->id, $t2->id));
        $this->assertEquals(1, $this->queueService->positionOf($this->queue1->id, $t3->id));
    }

    /**
     * S11 : Consultation du statut et annulation volontaire par l'usager.
     */
    public function test_s11_direct_tracking_and_cancellation(): void
    {
        $t1 = Ticket::factory()->create(['queue_id' => $this->queue1->id, 'status' => 'waiting']);

        $trackResponse = $this->get('/tickets/'.$t1->tracking_code);
        $trackResponse->assertStatus(200);

        $cancelResponse = $this->post(route('tickets.cancel', $t1->tracking_code));
        $cancelResponse->assertRedirect();
        $this->assertEquals('cancelled', $t1->fresh()->status->value);
    }

    /**
     * S12 : Préférences de notification multicanales (SMS / WhatsApp / Email).
     */
    public function test_s12_notification_preferences_and_delivery(): void
    {
        $this->post('/tickets', [
            'service_id' => $this->service1->id,
            'channel' => 'sms',
            'destination' => '+221779998877',
        ]);

        $ticket = Ticket::where('queue_id', $this->queue1->id)->latest('joined_at')->firstOrFail();
        $this->assertDatabaseHas('notification_preferences', [
            'ticket_id' => $ticket->id,
            'channel' => 'sms',
            'destination' => '+221779998877',
        ]);
    }

    /**
     * S13 : Automatisation nocturne et ouverture programmée des files (Scheduler 00h00).
     */
    public function test_s13_daily_queues_midnight_scheduling(): void
    {
        $targetDate = Carbon::today('UTC')->addDay();

        QueuePlan::create([
            'service_id' => $this->service1->id,
            'day_of_week' => $targetDate->dayOfWeek,
            'opens_at' => '08:00',
            'closes_at' => '18:00',
            'is_active' => true,
        ]);

        $exitCode = Artisan::call('aywa:open-daily-queues', ['--date' => $targetDate->toDateString()]);
        $this->assertEquals(0, $exitCode);
        $this->assertTrue(
            Queue::where('service_id', $this->service1->id)
                ->whereDate('date', $targetDate->toDateString())
                ->where('status', 'open')
                ->exists()
        );
    }

    /**
     * S14 : Parité et exhaustivité de l'API REST v1.
     */
    public function test_s14_rest_api_v1_parity(): void
    {
        $response = $this->postJson('/api/v1/tickets', [
            'service_id' => $this->service1->id,
            'channel' => 'sms',
            'destination' => '+221701112233',
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'status',
            'data' => ['number', 'tracking_code', 'status'],
        ]);
    }

    /**
     * S15 : Écran d'affichage public (TV / Borne) et snapshot temps réel.
     */
    public function test_s15_display_board_and_live_announcements(): void
    {
        $displayResponse = $this->get(route('queues.display', $this->queue1));
        $displayResponse->assertStatus(200);

        $snapshotResponse = $this->getJson("/api/v1/queues/{$this->queue1->id}/snapshot");
        $snapshotResponse->assertStatus(200);
        $snapshotResponse->assertJsonStructure([
            'status',
            'data' => ['queue_id', 'service_name', 'waiting_count'],
        ]);
    }

    /**
     * S16 : Automatisation de l'expiration des tickets non honorés (Timeout).
     */
    public function test_s16_expired_ticket_automation(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'status' => 'called',
            'called_at' => Carbon::now('UTC')->subMinutes(30),
        ]);

        $exitCode = Artisan::call('aywa:expire-tickets', ['--grace' => 60]);
        $this->assertEquals(0, $exitCode);
        $this->assertEquals('expired', $ticket->fresh()->status->value);
    }

    /**
     * S17 : Piste d'audit inviolable et traçabilité des événements.
     */
    public function test_s17_inviolable_audit_trail_logging(): void
    {
        $ticket = Ticket::factory()->create(['queue_id' => $this->queue1->id]);
        $this->actingAs($this->agent1);

        event(new TicketCalled($ticket, (string) $this->agent1->id));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ticket.called',
            'user_id' => (string) $this->agent1->id,
            'entity_id' => (string) $ticket->id,
        ]);
    }

    /**
     * S18 : En-têtes de sécurité HTTP défensifs et limitation de débit (Throttling).
     */
    public function test_s18_defensive_security_headers_and_throttling(): void
    {
        $response = $this->get('/health');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Request-ID');

        // Test de la limitation de débit (throttle.ticket)
        Route::post('/test/throttle-tickets', function () {
            return response()->json(['status' => 'created'], 201);
        })->middleware(['web', 'throttle.ticket']);

        $ip = '10.20.30.40';
        for ($i = 1; $i <= 10; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->postJson('/test/throttle-tickets');
        }

        $blocked = $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->postJson('/test/throttle-tickets');
        $this->assertEquals(429, $blocked->getStatusCode());
    }

    /**
     * S19 : Cloisonnement strict multi-organisations (Tenant Isolation).
     */
    public function test_s19_multi_tenant_organization_isolation(): void
    {
        $tOrg2 = Ticket::factory()->create([
            'queue_id' => $this->queue2->id,
            'status' => 'waiting',
        ]);

        $response = $this->actingAs($this->agent1)->get(route('agent.tickets.show', $tOrg2));
        $this->assertEquals(403, $response->status());
    }

    /**
     * S20 : Smoke test / Golden path de bout en bout.
     */
    public function test_s20_golden_path_smoke_check(): void
    {
        $t = Ticket::factory()->create([
            'queue_id' => $this->queue1->id,
            'status' => 'waiting',
            'joined_at' => Carbon::now('UTC'),
        ]);

        $this->assertEquals('waiting', $t->status->value);
        $this->assertEquals(0, $this->queueService->positionOf($this->queue1->id, $t->id));

        $called = $this->lifecycleService->callNext($this->queue1->id, (string) $this->agent1->id);
        $this->assertEquals($t->id, $called->id);
        $this->assertEquals('called', $t->fresh()->status->value);
    }
}
