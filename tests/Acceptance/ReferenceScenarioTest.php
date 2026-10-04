<?php

namespace Tests\Acceptance;

use App\Contracts\Services\TicketCheckInServiceInterface;
use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueuePlan;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Lifecycle\TicketLifecycleService;
use App\Services\QueueService;
use App\Services\TicketService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ReferenceScenarioTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $organization;

    protected Establishment $establishment;

    protected Service $service;

    protected Queue $queue;

    protected User $agent;

    protected User $admin;

    protected TicketService $ticketService;

    protected QueueService $queueService;

    protected TicketLifecycleService $lifecycleService;

    protected TicketCheckInServiceInterface $checkInService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organization = Organization::factory()->createOne(['name' => 'Banque Horizon']);
        $this->establishment = Establishment::factory()->createOne([
            'organization_id' => $this->organization->id,
            'name' => 'Agence Principale Plateau',
        ]);
        $this->service = Service::factory()->createOne([
            'establishment_id' => $this->establishment->id,
            'name' => 'Opérations Courantes',
            'prefix' => 'A',
            'is_active' => true,
        ]);

        $this->agent = User::factory()->agent()->create([
            'organization_id' => $this->organization->id,
            'establishment_id' => $this->establishment->id,
            'name' => 'Amadou Agent',
            'email' => 'agent.horizon@aywa.test',
        ]);

        $this->admin = User::factory()->admin()->create([
            'organization_id' => $this->organization->id,
            'name' => 'Super Admin',
            'email' => 'admin@aywa.test',
        ]);

        $this->ticketService = $this->app->make(TicketService::class);
        $this->queueService = $this->app->make(QueueService::class);
        $this->lifecycleService = $this->app->make(TicketLifecycleService::class);
        $this->checkInService = $this->app->make(TicketCheckInServiceInterface::class);
    }

    /**
     * Scénario de Référence d'Or :
     * 1. 00h00 : Planification automatique et ouverture des files du jour.
     * 2. Journée : L'agent ajuste le planning et crée le compte hôte (vigile).
     * 3. Prise en ligne de A42 (Alice Diop) avec tracking code et QR code.
     * 4. Création sur site de A43 (Bob Ndiaye) par l'hôte avec canal SMS.
     * 5. Prise en ligne de A44 (Charlie Faye).
     * 6. Contrôle de l'ordonnancement FIFO unifié : A42 (pos 0), A43 (pos 1), A44 (pos 2).
     * 7. Arrivée d'Alice sur site : Scan QR par l'hôte et validation de présence.
     * 8. Traitement au guichet par l'agent : Appel A42, Alice absente, marquage absent, libération guichet.
     * 9. Appel A43 (Bob) : début de service (serving), fin de service (served).
     * 10. Reprise de ticket : Alice reprend A45 et se place en fin de file (derrière A44).
     * 11. Traçabilité d'audit inaltérable de chaque action de la chaîne dans audit_logs.
     */
    public function test_complete_golden_reference_scenario(): void
    {
        $today = Carbon::today('UTC');

        // ---------------------------------------------------------------------
        // ÉTAPE 1 : 00h00 - Planification automatique nocturne et ouverture file
        // ---------------------------------------------------------------------
        $plan = QueuePlan::create([
            'service_id' => $this->service->id,
            'day_of_week' => $today->dayOfWeek,
            'opens_at' => '08:00',
            'closes_at' => '17:00',
            'is_active' => true,
        ]);

        // Déclenchement de la commande nocturne d'ouverture des files journalières
        $exitCode = Artisan::call('aywa:open-daily-queues', ['--date' => $today->toDateString()]);
        $this->assertEquals(0, $exitCode);

        $this->queue = Queue::where('service_id', $this->service->id)
            ->whereDate('date', $today->toDateString())
            ->firstOrFail();

        $this->assertEquals('open', $this->queue->status);

        // ---------------------------------------------------------------------
        // ÉTAPE 2 : Journée - Ajustement de planning & Création de compte Hôte (Vigile)
        // ---------------------------------------------------------------------
        $this->actingAs($this->agent);

        // 2.1 Enregistrement / ajustement de plan par l'agent
        $planResponse = $this->post(route('agent.planning.plans.store'), [
            'service_id' => $this->service->id,
            'day_of_week' => ($today->dayOfWeekIso % 7) + 1, // Prochain jour
            'opens_at' => '08:30',
            'closes_at' => '17:30',
        ]);
        $planResponse->assertRedirect();

        // 2.2 Création du compte hôte par l'agent
        $hostResponse = $this->post(route('agent.hosts.store'), [
            'name' => 'Moussa Vigile',
            'email' => 'vigil.horizon@aywa.test',
            'password' => 'VigilSecure2026!',
            'establishment_id' => $this->establishment->id,
        ]);
        $hostResponse->assertRedirect();

        $host = User::where('email', 'vigil.horizon@aywa.test')->firstOrFail();
        $this->assertEquals(UserRole::HOST, $host->role);
        $this->assertEquals($this->organization->id, $host->organization_id);

        // ---------------------------------------------------------------------
        // ÉTAPE 3 : Prise en ligne de A42 (Alice Diop)
        // ---------------------------------------------------------------------
        $this->travelTo(Carbon::parse($today->toDateString().' 09:00:00'));
        Auth::logout(); // Usager public anonyme

        $ticket42Response = $this->post('/tickets', [
            'service_id' => $this->service->id,
            'channel' => 'whatsapp',
            'destination' => '+221771112233',
        ]);
        $ticket42Response->assertRedirect();

        $ticket42 = Ticket::where('queue_id', $this->queue->id)->latest('joined_at')->firstOrFail();
        $this->assertEquals('online', $ticket42->source->value);
        $this->assertEquals('waiting', $ticket42->status->value);
        $this->assertNotNull($ticket42->tracking_code);

        // ---------------------------------------------------------------------
        // ÉTAPE 4 : Création sur place de A43 (Bob Ndiaye) par l'hôte (Choix SMS)
        // ---------------------------------------------------------------------
        $this->travelTo(Carbon::parse($today->toDateString().' 09:05:00'));
        $this->actingAs($host);

        $ticket43Response = $this->post('/host/tickets', [
            'service_id' => $this->service->id,
            'channel' => 'sms',
            'destination' => '+221783334455',
        ]);
        $ticket43Response->assertRedirect();

        $ticket43 = Ticket::where('queue_id', $this->queue->id)
            ->where('source', 'onsite')
            ->latest('joined_at')
            ->firstOrFail();

        $this->assertEquals('onsite', $ticket43->source->value);
        $this->assertEquals('waiting', $ticket43->status->value);
        $this->assertEquals('sms', $ticket43->notificationPreference?->channel->value);

        // ---------------------------------------------------------------------
        // ÉTAPE 5 : Prise en ligne de A44 (Charlie Faye)
        // ---------------------------------------------------------------------
        $this->travelTo(Carbon::parse($today->toDateString().' 09:10:00'));
        Auth::logout();

        $ticket44Response = $this->post('/tickets', [
            'service_id' => $this->service->id,
            'channel' => 'email',
            'destination' => 'charlie@aywa.test',
        ]);
        $ticket44Response->assertRedirect();

        $ticket44 = Ticket::where('queue_id', $this->queue->id)
            ->where('source', 'online')
            ->latest('joined_at')
            ->firstOrFail();

        // ---------------------------------------------------------------------
        // ÉTAPE 6 : Vérification de l'ordre FIFO unifié
        // ---------------------------------------------------------------------
        $this->assertEquals(0, $this->queueService->positionOf($this->queue->id, $ticket42->id));
        $this->assertEquals(1, $this->queueService->positionOf($this->queue->id, $ticket43->id));
        $this->assertEquals(2, $this->queueService->positionOf($this->queue->id, $ticket44->id));

        // ---------------------------------------------------------------------
        // ÉTAPE 7 : Arrivée d'Alice sur place et Scan QR / Check-in par l'Hôte
        // ---------------------------------------------------------------------
        $this->actingAs($host);
        $scanResult = $this->checkInService->checkInByTrackingCode($ticket42->tracking_code, (string) $host->id);
        $this->assertTrue($scanResult->success);
        $this->assertNotNull($ticket42->fresh()->checked_in_at);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ticket.checked_in',
            'entity_id' => (string) $ticket42->id,
        ]);

        // ---------------------------------------------------------------------
        // ÉTAPE 8 : Traitement au Guichet par l'Agent - Appel et Absence de A42
        // ---------------------------------------------------------------------
        $this->actingAs($this->agent);

        // 8.1 L'agent appelle le ticket suivant (A42)
        $callResponse = $this->post(route('agent.tickets.call-next'), [
            'queue_id' => $this->queue->id,
        ]);
        $callResponse->assertRedirect(route('agent.tickets.show', $ticket42->id));

        $ticket42 = $ticket42->fresh();
        $this->assertEquals('called', $ticket42->status->value);
        $this->assertNotNull($ticket42->called_at);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ticket.called',
            'entity_id' => (string) $ticket42->id,
        ]);

        // 8.2 Alice ne se présente pas : l'agent la marque absente
        $absentResponse = $this->post(route('agent.tickets.absent', $ticket42));
        $absentResponse->assertRedirect(route('agent.tickets.index', ['queue_id' => $this->queue->id]));

        $ticket42 = $ticket42->fresh();
        $this->assertEquals('absent', $ticket42->status->value);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ticket.absent',
            'entity_id' => (string) $ticket42->id,
        ]);

        // ---------------------------------------------------------------------
        // ÉTAPE 9 : Prise en charge et Clôture avec succès de A43 (Bob)
        // ---------------------------------------------------------------------
        // 9.1 L'agent appelle le suivant (A43)
        $callBobResponse = $this->post(route('agent.tickets.call-next'), [
            'queue_id' => $this->queue->id,
        ]);
        $callBobResponse->assertRedirect(route('agent.tickets.show', $ticket43->id));

        $ticket43 = $ticket43->fresh();
        $this->assertEquals('called', $ticket43->status->value);

        // 9.2 Début de service (serving)
        $startBobResponse = $this->post(route('agent.tickets.start', $ticket43));
        $startBobResponse->assertRedirect(route('agent.tickets.show', $ticket43->id));

        $ticket43 = $ticket43->fresh();
        $this->assertEquals('serving', $ticket43->status->value);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ticket.serving',
            'entity_id' => (string) $ticket43->id,
        ]);

        // 9.3 Clôture de service (served)
        $completeBobResponse = $this->post(route('agent.tickets.complete', $ticket43));
        $completeBobResponse->assertRedirect(route('agent.tickets.index', ['queue_id' => $this->queue->id]));

        $ticket43 = $ticket43->fresh();
        $this->assertEquals('served', $ticket43->status->value);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ticket.served',
            'entity_id' => (string) $ticket43->id,
        ]);

        // ---------------------------------------------------------------------
        // ÉTAPE 10 : Reprise de ticket pour Alice (A45 rejoint la fin de file)
        // ---------------------------------------------------------------------
        Auth::logout();
        // Alice consulte son écran d'absence (Votre tour est passé)
        $missedViewResponse = $this->get(route('tickets.presence.turn_passed', $ticket42->tracking_code));
        $missedViewResponse->assertStatus(200);

        // Alice reprend un nouveau ticket en ligne
        $this->travelTo(Carbon::parse($today->toDateString().' 09:30:00'));
        $ticket45Response = $this->post('/tickets', [
            'service_id' => $this->service->id,
            'channel' => 'whatsapp',
            'destination' => '+221771112233',
        ]);
        $ticket45Response->assertRedirect();

        $ticket45 = Ticket::where('queue_id', $this->queue->id)
            ->where('source', 'online')
            ->latest('joined_at')
            ->firstOrFail();

        // Vérification des positions FIFO : A44 est maintenant en tête (0 devant), et A45 est derrière A44 (1 devant)
        $this->assertEquals(0, $this->queueService->positionOf($this->queue->id, $ticket44->id));
        $this->assertEquals(1, $this->queueService->positionOf($this->queue->id, $ticket45->id));

        // ---------------------------------------------------------------------
        // ÉTAPE 11 : Contrôle d'Inviolabilité et d'Exhaustivité de l'Audit Trail
        // ---------------------------------------------------------------------
        $this->actingAs($this->admin);
        $auditViewResponse = $this->get(route('admin.audit'));
        $auditViewResponse->assertStatus(200);

        $expectedActions = [
            'ticket.created',
            'ticket.checked_in',
            'ticket.called',
            'ticket.absent',
            'ticket.serving',
            'ticket.served',
        ];

        foreach ($expectedActions as $action) {
            $this->assertDatabaseHas('audit_logs', [
                'action' => $action,
            ]);
        }
    }
}
