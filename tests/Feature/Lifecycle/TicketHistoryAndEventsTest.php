<?php

namespace Tests\Feature\Lifecycle;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Enums\TicketStatus;
use App\Events\TicketAbsent;
use App\Events\TicketCalled;
use App\Events\TicketScanned;
use App\Events\TicketServed;
use App\Events\TicketServingStarted;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Lifecycle\TicketLifecycleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\Support\Repositories\TestTicketRepository;
use Tests\TestCase;

class TicketHistoryAndEventsTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $organization;

    protected Establishment $establishment;

    protected Service $service;

    protected Queue $queue;

    protected User $agent;

    protected TicketLifecycleService $lifecycleService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->bind(TicketRepositoryInterface::class, TestTicketRepository::class);

        $this->organization = Organization::factory()->create();
        $this->establishment = Establishment::factory()->create(['organization_id' => $this->organization->id]);
        $this->service = Service::factory()->create(['establishment_id' => $this->establishment->id]);
        $this->queue = Queue::factory()->create(['service_id' => $this->service->id]);
        $this->agent = User::factory()->create([
            'organization_id' => $this->organization->id,
            'role' => 'agent',
        ]);

        $this->lifecycleService = $this->app->make(TicketLifecycleService::class);
    }

    public function test_ticket_observer_automatically_records_status_change_in_ticket_history(): void
    {
        $this->actingAs($this->agent);

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'status' => TicketStatus::WAITING,
        ]);

        $this->assertDatabaseMissing('ticket_histories', [
            'ticket_id' => $ticket->id,
        ]);

        $ticket->status = TicketStatus::CALLED;
        $ticket->called_at = now();
        $ticket->save();

        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'changed_by' => $this->agent->id,
            'from_status' => 'waiting',
            'to_status' => 'called',
        ]);
    }

    public function test_lifecycle_service_call_next_dispatches_ticket_called_event_after_commit(): void
    {
        Event::fake([TicketCalled::class]);

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'status' => TicketStatus::WAITING,
            'joined_at' => now()->subMinutes(5),
        ]);

        $called = $this->lifecycleService->callNext($this->queue->id, $this->agent->id);

        $this->assertNotNull($called);
        $this->assertEquals($ticket->id, $called->id);
        $this->assertEquals(TicketStatus::CALLED, $called->status);

        Event::assertDispatched(TicketCalled::class, function ($event) use ($ticket) {
            return $event->ticket->id === $ticket->id && (string) $event->agentId === (string) $this->agent->id;
        });
    }

    public function test_lifecycle_service_start_serving_dispatches_ticket_serving_started_event(): void
    {
        Event::fake([TicketServingStarted::class]);

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'status' => TicketStatus::CALLED,
            'called_at' => now()->subMinute(),
        ]);

        $serving = $this->lifecycleService->startServing($ticket, $this->agent->id);

        $this->assertEquals(TicketStatus::SERVING, $serving->status);
        $this->assertNotNull($serving->serving_at);

        Event::assertDispatched(TicketServingStarted::class, function ($event) use ($ticket) {
            return $event->ticket->id === $ticket->id && (string) $event->agentId === (string) $this->agent->id;
        });
    }

    public function test_lifecycle_service_complete_serving_dispatches_ticket_served_event(): void
    {
        Event::fake([TicketServed::class]);

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'status' => TicketStatus::SERVING,
            'called_at' => now()->subMinutes(10),
            'serving_at' => now()->subMinutes(8),
        ]);

        $served = $this->lifecycleService->completeServing($ticket, $this->agent->id);

        $this->assertEquals(TicketStatus::SERVED, $served->status);
        $this->assertNotNull($served->served_at);

        Event::assertDispatched(TicketServed::class, function ($event) use ($ticket) {
            return $event->ticket->id === $ticket->id && (string) $event->agentId === (string) $this->agent->id;
        });
    }

    public function test_lifecycle_service_mark_absent_dispatches_ticket_absent_event(): void
    {
        Event::fake([TicketAbsent::class]);

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'status' => TicketStatus::CALLED,
            'called_at' => now()->subMinutes(5),
        ]);

        $absent = $this->lifecycleService->markAbsent($ticket, $this->agent->id);

        $this->assertEquals(TicketStatus::ABSENT, $absent->status);

        Event::assertDispatched(TicketAbsent::class, function ($event) use ($ticket) {
            return $event->ticket->id === $ticket->id && (string) $event->agentId === (string) $this->agent->id;
        });
    }

    public function test_ticket_event_subscriber_records_history_on_scan(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'status' => TicketStatus::WAITING,
        ]);

        $vigil = User::factory()->create([
            'organization_id' => $this->organization->id,
            'role' => 'host',
        ]);

        // Dispatch réel de l'événement (subscriber est enregistré via I07LifecycleServiceProvider)
        event(new TicketScanned($ticket, $vigil->id));

        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'changed_by' => $vigil->id,
            'reason' => 'Arrivée physique enregistrée via scan QR code',
        ]);
    }
}
