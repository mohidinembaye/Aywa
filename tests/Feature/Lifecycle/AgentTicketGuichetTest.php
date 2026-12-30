<?php

namespace Tests\Feature\Lifecycle;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Enums\TicketStatus;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Repositories\TestTicketRepository;
use Tests\TestCase;

class AgentTicketGuichetTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $organization;

    protected Establishment $establishment;

    protected Service $service;

    protected Queue $queue;

    protected User $agent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);
        $this->app->bind(TicketRepositoryInterface::class, TestTicketRepository::class);

        $this->organization = Organization::factory()->create();
        $this->establishment = Establishment::factory()->create(['organization_id' => $this->organization->id]);
        $this->service = Service::factory()->create(['establishment_id' => $this->establishment->id]);
        $this->queue = Queue::factory()->create(['service_id' => $this->service->id]);

        $this->agent = User::factory()->create([
            'organization_id' => $this->organization->id,
            'role' => 'agent',
        ]);
    }

    public function test_guest_cannot_access_agent_tickets_page(): void
    {
        $response = $this->get(route('agent.tickets.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_with_unauthorized_role_gets_403(): void
    {
        $hostUser = User::factory()->create([
            'organization_id' => $this->organization->id,
            'role' => 'host',
        ]);

        $response = $this->actingAs($hostUser)->get(route('agent.tickets.index'));
        $response->assertStatus(403);
    }

    public function test_agent_can_view_desk_index(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A01',
            'status' => TicketStatus::CALLED,
            'called_at' => now(),
            'called_by' => $this->agent->id,
        ]);

        $response = $this->actingAs($this->agent)->get(route('agent.tickets.index', ['queue_id' => $this->queue->id]));

        $response->assertOk();
        $response->assertViewIs('agent.tickets.index');
        $response->assertSee('A01');
    }

    public function test_agent_can_call_next_ticket(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A10',
            'status' => TicketStatus::WAITING,
            'joined_at' => now()->subMinutes(5),
        ]);

        $response = $this->actingAs($this->agent)->post(route('agent.tickets.call-next'), [
            'queue_id' => $this->queue->id,
        ]);

        $response->assertRedirect(route('agent.tickets.show', $ticket->id));

        $fresh = $ticket->fresh();
        $this->assertEquals(TicketStatus::CALLED, $fresh->status);
        $this->assertNotNull($fresh->called_at);
        $this->assertEquals((string) $this->agent->id, (string) $fresh->called_by);
    }

    public function test_agent_call_next_when_empty_redirects_with_info(): void
    {
        $response = $this->actingAs($this->agent)->post(route('agent.tickets.call-next'), [
            'queue_id' => $this->queue->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('info');
    }

    public function test_agent_can_start_serving_ticket(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A15',
            'status' => TicketStatus::CALLED,
            'called_at' => now()->subMinutes(2),
            'called_by' => $this->agent->id,
        ]);

        $response = $this->actingAs($this->agent)->post(route('agent.tickets.start', $ticket->id));

        $response->assertRedirect(route('agent.tickets.show', $ticket->id));

        $fresh = $ticket->fresh();
        $this->assertEquals(TicketStatus::SERVING, $fresh->status);
        $this->assertNotNull($fresh->serving_at);
    }

    public function test_agent_can_complete_serving_ticket(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A20',
            'status' => TicketStatus::SERVING,
            'called_at' => now()->subMinutes(10),
            'serving_at' => now()->subMinutes(5),
            'called_by' => $this->agent->id,
        ]);

        $response = $this->actingAs($this->agent)->post(route('agent.tickets.complete', $ticket->id));

        $response->assertRedirect(route('agent.tickets.index', ['queue_id' => $this->queue->id]));

        $fresh = $ticket->fresh();
        $this->assertEquals(TicketStatus::SERVED, $fresh->status);
        $this->assertNotNull($fresh->served_at);
    }

    public function test_agent_can_mark_ticket_absent(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A25',
            'status' => TicketStatus::CALLED,
            'called_at' => now()->subMinutes(6),
            'called_by' => $this->agent->id,
        ]);

        $response = $this->actingAs($this->agent)->post(route('agent.tickets.absent', $ticket->id));

        $response->assertRedirect(route('agent.tickets.index', ['queue_id' => $this->queue->id]));

        $fresh = $ticket->fresh();
        $this->assertEquals(TicketStatus::ABSENT, $fresh->status);
    }

    public function test_lifecycle_api_endpoints(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A30',
            'status' => TicketStatus::WAITING,
            'joined_at' => now()->subMinutes(10),
        ]);

        // 1. API Call next
        $responseCall = $this->actingAs($this->agent)->postJson("/api/v1/lifecycle/queues/{$this->queue->id}/call-next");
        $responseCall->assertOk();
        $responseCall->assertJsonPath('status', 'success');
        $responseCall->assertJsonPath('ticket.id', $ticket->id);
        $this->assertEquals(TicketStatus::CALLED, $ticket->fresh()->status);

        // 2. API Start serving
        $responseStart = $this->actingAs($this->agent)->postJson("/api/v1/lifecycle/tickets/{$ticket->id}/start-serving");
        $responseStart->assertOk();
        $responseStart->assertJsonPath('status', 'success');
        $this->assertEquals(TicketStatus::SERVING, $ticket->fresh()->status);

        // 3. API Complete serving
        $responseComplete = $this->actingAs($this->agent)->postJson("/api/v1/lifecycle/tickets/{$ticket->id}/complete-serving");
        $responseComplete->assertOk();
        $responseComplete->assertJsonPath('status', 'success');
        $this->assertEquals(TicketStatus::SERVED, $ticket->fresh()->status);
    }
}
