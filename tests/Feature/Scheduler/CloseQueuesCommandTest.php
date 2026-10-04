<?php

namespace Tests\Feature\Scheduler;

use App\Enums\TicketStatus;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CloseQueuesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_closes_active_queues_and_expires_waiting_tickets(): void
    {
        $organization = Organization::factory()->create();
        $establishment = Establishment::factory()->create(['organization_id' => $organization->id]);
        $service = Service::factory()->create(['establishment_id' => $establishment->id]);

        $today = Carbon::today('UTC')->toDateString();

        $queue = Queue::factory()->create([
            'service_id' => $service->id,
            'date' => $today,
            'status' => 'open',
        ]);

        $waitingTicket = Ticket::factory()->create([
            'queue_id' => $queue->id,
            'status' => TicketStatus::WAITING,
        ]);

        $this->artisan("aywa:close-queues --date={$today}")
            ->assertExitCode(0);

        $queue->refresh();
        $waitingTicket->refresh();

        $this->assertEquals('closed', $queue->status);
        $this->assertEquals(TicketStatus::EXPIRED, $waitingTicket->status);
    }
}
