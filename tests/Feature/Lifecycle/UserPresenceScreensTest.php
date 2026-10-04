<?php

namespace Tests\Feature\Lifecycle;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Enums\TicketStatus;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Repositories\TestTicketRepository;
use Tests\TestCase;

class UserPresenceScreensTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $organization;
    protected Establishment $establishment;
    protected Service $service;
    protected Queue $queue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $this->app->bind(TicketRepositoryInterface::class, TestTicketRepository::class);

        $this->organization = Organization::factory()->create();
        $this->establishment = Establishment::factory()->create(['organization_id' => $this->organization->id]);
        $this->service = Service::factory()->create(['establishment_id' => $this->establishment->id]);
        $this->queue = Queue::factory()->create(['service_id' => $this->service->id]);
    }

    public function test_your_turn_screen_renders_for_called_ticket(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A42',
            'tracking_code' => 'AYWA-A42-TEST1',
            'status' => TicketStatus::CALLED,
            'called_at' => now(),
        ]);

        $response = $this->get(route('tickets.presence.your_turn', $ticket->tracking_code));

        $response->assertOk();
        $response->assertViewIs('tickets.presence.your_turn');
        $response->assertSee('A42');
        $response->assertSee("C'est votre tour", false);
        $response->assertSee('Je ne peux pas venir');
    }

    public function test_your_turn_screen_redirects_to_served_if_already_served(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A43',
            'tracking_code' => 'AYWA-A43-SRV',
            'status' => TicketStatus::SERVED,
        ]);

        $response = $this->get(route('tickets.presence.your_turn', $ticket->tracking_code));

        $response->assertRedirect(route('tickets.presence.served', $ticket->tracking_code));
    }

    public function test_your_turn_screen_redirects_to_turn_passed_if_absent_or_expired(): void
    {
        $ticketAbsent = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A81',
            'tracking_code' => 'AYWA-A81-ABS',
            'status' => TicketStatus::ABSENT,
        ]);

        $responseAbsent = $this->get(route('tickets.presence.your_turn', $ticketAbsent->tracking_code));
        $responseAbsent->assertRedirect(route('tickets.presence.turn_passed', $ticketAbsent->tracking_code));

        $ticketExpired = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A82',
            'tracking_code' => 'AYWA-A82-EXP',
            'status' => TicketStatus::EXPIRED,
        ]);

        $responseExpired = $this->get(route('tickets.presence.your_turn', $ticketExpired->tracking_code));
        $responseExpired->assertRedirect(route('tickets.presence.turn_passed', $ticketExpired->tracking_code));
    }

    public function test_user_can_cancel_ticket_with_cannot_come_button(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'tracking_code' => 'AYWA-A42-CNCL',
            'status' => TicketStatus::CALLED,
            'called_at' => now(),
        ]);

        $response = $this->post(route('tickets.presence.cancel', $ticket->tracking_code));

        $response->assertRedirect(route('tickets.presence.cancelled', $ticket->tracking_code));

        $this->assertEquals(TicketStatus::CANCELLED, $ticket->fresh()->status);
    }

    public function test_turn_passed_screen_renders_successfully(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'B12',
            'tracking_code' => 'AYWA-B12-ABS',
            'status' => TicketStatus::ABSENT,
        ]);

        $response = $this->get(route('tickets.presence.turn_passed', $ticket->tracking_code));

        $response->assertOk();
        $response->assertViewIs('tickets.presence.turn_passed');
        $response->assertSee('B12');
        $response->assertSee('Votre tour est passé', false);
    }

    public function test_served_screen_renders_successfully(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'C05',
            'tracking_code' => 'AYWA-C05-SRV',
            'status' => TicketStatus::SERVED,
        ]);

        $response = $this->get(route('tickets.presence.served', $ticket->tracking_code));

        $response->assertOk();
        $response->assertViewIs('tickets.presence.served');
        $response->assertSee('C05');
        $response->assertSee('Vous avez été servi', false);
    }

    public function test_cancelled_screen_renders_successfully(): void
    {
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'D09',
            'tracking_code' => 'AYWA-D09-CNL',
            'status' => TicketStatus::CANCELLED,
        ]);

        $response = $this->get(route('tickets.presence.cancelled', $ticket->tracking_code));

        $response->assertOk();
        $response->assertViewIs('tickets.presence.cancelled');
        $response->assertSee('D09');
        $response->assertSee('Ticket annulé', false);
    }
}
