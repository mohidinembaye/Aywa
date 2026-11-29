<?php

namespace Tests\Feature\Lifecycle;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Enums\TicketStatus;
use App\Events\TicketAbsent;
use App\Events\TicketCalled;
use App\Exceptions\InvalidTicketTransitionException;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\User;
use App\Services\Lifecycle\CheckIn\TicketCheckInService;
use App\Services\Lifecycle\TicketLifecycleService;
use App\Services\Lifecycle\TicketStateMachine;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\Support\Repositories\TestTicketRepository;
use Tests\TestCase;

class TicketAbsentScenarioTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $organization;

    protected Establishment $establishment;

    protected Service $service;

    protected Queue $queue;

    protected User $agent;

    protected TicketLifecycleService $lifecycleService;

    protected TicketStateMachine $stateMachine;

    protected TicketCheckInService $checkInService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);
        $this->app->bind(TicketRepositoryInterface::class, TestTicketRepository::class);

        $this->lifecycleService = $this->app->make(TicketLifecycleService::class);
        $this->stateMachine = $this->app->make(TicketStateMachine::class);
        $this->checkInService = $this->app->make(TicketCheckInService::class);

        $this->organization = Organization::factory()->create();
        $this->establishment = Establishment::factory()->create(['organization_id' => $this->organization->id]);
        $this->service = Service::factory()->create(['establishment_id' => $this->establishment->id]);
        $this->queue = Queue::factory()->create(['service_id' => $this->service->id]);

        $this->agent = User::factory()->create([
            'organization_id' => $this->organization->id,
            'role' => 'agent',
        ]);
    }

    public function test_complete_absent_ticket_workflow_and_terminal_state_lock(): void
    {
        Event::fake([TicketCalled::class, TicketAbsent::class]);

        // 1. Deux tickets en attente dans la file
        $ticket1 = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A01',
            'tracking_code' => 'AYWA-A01-TEST',
            'status' => TicketStatus::WAITING,
            'joined_at' => now()->subMinutes(10),
        ]);

        $ticket2 = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A02',
            'tracking_code' => 'AYWA-A02-TEST',
            'status' => TicketStatus::WAITING,
            'joined_at' => now()->subMinutes(5),
        ]);

        // 2. Appel du premier ticket au guichet
        $called = $this->lifecycleService->callNext($this->queue->id, $this->agent->id);
        $this->assertNotNull($called);
        $this->assertEquals($ticket1->id, $called->id);
        $this->assertEquals(TicketStatus::CALLED, $called->fresh()->status);
        $this->assertNotNull($called->fresh()->called_at);

        Event::assertDispatched(TicketCalled::class, function ($event) use ($ticket1) {
            return $event->ticket->id === $ticket1->id && (string) $event->agentId === (string) $this->agent->id;
        });

        // 3. Déclaration d'absence par l'agent
        $absent = $this->lifecycleService->markAbsent($called, $this->agent->id);
        $this->assertEquals(TicketStatus::ABSENT, $absent->fresh()->status);

        Event::assertDispatched(TicketAbsent::class, function ($event) use ($ticket1) {
            return $event->ticket->id === $ticket1->id && (string) $event->agentId === (string) $this->agent->id;
        });

        // 4. Vérification de l'historique d'audit
        $histories = TicketHistory::where('ticket_id', $ticket1->id)->orderBy('created_at', 'asc')->get();
        $this->assertTrue($histories->contains(fn ($h) => $h->to_status === 'called'));
        $this->assertTrue($histories->contains(fn ($h) => $h->to_status === 'absent'));

        // 5. Verrouillage strict de l'état final (Interdiction absolue de quitter 'absent')
        $this->expectException(InvalidTicketTransitionException::class);
        $this->stateMachine->startServing($absent->fresh(), $this->agent->id);
    }

    public function test_absent_ticket_cannot_check_in_and_unblocks_queue_for_next_ticket(): void
    {
        // 1. Deux tickets créés
        $ticket1 = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'B01',
            'tracking_code' => 'AYWA-B01-TEST',
            'status' => TicketStatus::CALLED,
            'called_at' => now()->subMinutes(8),
            'called_by' => $this->agent->id,
        ]);

        $ticket2 = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'B02',
            'tracking_code' => 'AYWA-B02-TEST',
            'status' => TicketStatus::WAITING,
            'joined_at' => now()->subMinutes(6),
        ]);

        // 2. Ticket 1 marqué absent
        $this->lifecycleService->markAbsent($ticket1, $this->agent->id);
        $this->assertEquals(TicketStatus::ABSENT, $ticket1->fresh()->status);

        // 3. Tentative de check-in refusée pour le ticket absent
        $scanResult = $this->checkInService->checkIn($ticket1->tracking_code, $this->agent);
        $this->assertFalse($scanResult->success);
        $this->assertStringContainsString('absent', $scanResult->message);

        // 4. La file d'attente n'est pas bloquée : l'agent appelle immédiatement Ticket 2
        $nextCalled = $this->lifecycleService->callNext($this->queue->id, $this->agent->id);
        $this->assertNotNull($nextCalled);
        $this->assertEquals($ticket2->id, $nextCalled->id);
        $this->assertEquals(TicketStatus::CALLED, $nextCalled->fresh()->status);
    }
}
