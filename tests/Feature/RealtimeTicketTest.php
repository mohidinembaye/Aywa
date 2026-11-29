<?php

namespace Tests\Feature;

use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Events\TicketAbsent;
use App\Events\TicketCalled;
use App\Events\TicketCancelled;
use App\Events\TicketCheckedIn;
use App\Events\TicketCreated;
use App\Events\TicketServed;
use App\Events\TicketServing;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueueSetting;
use App\Models\Service;
use App\Models\Ticket;
use App\Services\TicketService;
use Carbon\Carbon;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class RealtimeTicketTest extends TestCase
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
     * Vérifie que les 7 événements I3 implémentent le broadcasting et AfterCommit.
     */
    public function test_all_ticket_events_implement_broadcasting_and_after_commit(): void
    {
        $events = [
            TicketCreated::class,
            TicketCalled::class,
            TicketServing::class,
            TicketServed::class,
            TicketAbsent::class,
            TicketCancelled::class,
            TicketCheckedIn::class,
        ];

        foreach ($events as $eventClass) {
            $interfaces = class_implements($eventClass);
            $this->assertArrayHasKey(ShouldBroadcast::class, $interfaces, "{$eventClass} doit implémenter ShouldBroadcast");
            $this->assertArrayHasKey(ShouldDispatchAfterCommit::class, $interfaces, "{$eventClass} doit implémenter ShouldDispatchAfterCommit");
        }
    }

    /**
     * Vérifie que broadcastOn() cible uniquement queues.{queue_id} et tickets.{tracking_code}.
     */
    public function test_broadcast_channels_are_strictly_queue_and_tracking_code(): void
    {
        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-TEST',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $event = new TicketCalled($ticket, 'agent-123');
        $channels = $event->broadcastOn();

        $this->assertCount(2, $channels);

        $channelNames = array_map(fn (Channel $ch) => $ch->name, $channels);
        $this->assertContains("queues.{$this->queue->id}", $channelNames);
        $this->assertContains("tickets.{$ticket->tracking_code}", $channelNames);
        $this->assertNotContains("tickets.{$ticket->id}", $channelNames);
    }

    /**
     * Vérifie l'absence absolue de PII dans les payloads diffusés.
     */
    public function test_broadcast_payload_contains_zero_pii(): void
    {
        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-TEST',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $event = new TicketCalled($ticket, 'agent-123');
        $payload = $event->broadcastWith();

        $this->assertArrayHasKey('ticket_number', $payload);
        $this->assertArrayHasKey('tracking_code', $payload);
        $this->assertArrayHasKey('queue_id', $payload);
        $this->assertArrayHasKey('status', $payload);

        // Aucune donnée personnelle
        $this->assertArrayNotHasKey('email', $payload);
        $this->assertArrayNotHasKey('destination', $payload);
        $this->assertArrayNotHasKey('phone', $payload);
        $this->assertArrayNotHasKey('name', $payload);
    }

    /**
     * Vérifie que TicketService orchestre les transitions et dispatche les événements attendus.
     */
    public function test_ticket_service_dispatches_events_on_state_transitions(): void
    {
        Event::fake([
            TicketCalled::class,
            TicketServing::class,
            TicketServed::class,
            TicketAbsent::class,
        ]);

        $t1 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-AAA',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        $t2 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C02',
            'tracking_code' => 'AYWA-C02-BBB',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        /** @var TicketService $ticketService */
        $ticketService = app(TicketService::class);

        // 1. callNext
        $called = $ticketService->callNext($this->queue->id, null);
        $this->assertNotNull($called);
        $this->assertEquals($t1->id, $called->id);
        Event::assertDispatched(TicketCalled::class, function (TicketCalled $e) use ($called) {
            return $e->ticket->id === $called->id && $e->agentUserId === null;
        });

        // 2. serve
        $serving = $ticketService->serve($called, null);
        $this->assertEquals(TicketStatus::SERVING, $serving->status);
        Event::assertDispatched(TicketServing::class, function (TicketServing $e) use ($serving) {
            return $e->ticket->id === $serving->id;
        });

        // 3. complete
        $served = $ticketService->complete($serving, null);
        $this->assertEquals(TicketStatus::SERVED, $served->status);
        Event::assertDispatched(TicketServed::class, function (TicketServed $e) use ($served) {
            return $e->ticket->id === $served->id;
        });

        // 4. callNext pour t2 puis markAbsent
        $called2 = $ticketService->callNext($this->queue->id, null);
        $absent = $ticketService->markAbsent($called2, null, 'Client non présenté');
        $this->assertEquals(TicketStatus::ABSENT, $absent->status);
        Event::assertDispatched(TicketAbsent::class, function (TicketAbsent $e) use ($absent) {
            return $e->ticket->id === $absent->id && $e->reason === 'Client non présenté';
        });
    }

    /**
     * Vérifie le rendu HTML de la page Web de suivi avec polling fallback et sans PII.
     */
    public function test_web_tracking_page_renders_successfully(): void
    {
        $ticket = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'C42',
            'tracking_code' => 'AYWA-C42-XYZ',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $response = $this->get("/tickets/{$ticket->tracking_code}");

        $response->assertStatus(200);
        $response->assertSee('C42');
        $response->assertSee('AYWA-C42-XYZ');
        $response->assertSee('Banque Test');
        $response->assertSee('Caisse Rapide');
        $response->assertSee('pollPosition');
        $response->assertSee('tickets.');
        $response->assertSee('api/v1/tickets/');

        // 404 pour un ticket inexistant
        $notFound = $this->get('/tickets/NON-EXISTENT');
        $notFound->assertStatus(404);
    }
}
