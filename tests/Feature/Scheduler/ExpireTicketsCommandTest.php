<?php

namespace Tests\Feature\Scheduler;

use App\Enums\TicketStatus;
use App\Events\TicketExpired;
use App\Jobs\ExpireCalledTicketsJob;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueueSetting;
use App\Models\Service;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue as QueueFacade;
use Tests\TestCase;

class ExpireTicketsCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_expires_called_tickets_exceeding_grace_period(): void
    {
        Event::fake([TicketExpired::class]);

        $organization = Organization::factory()->create();
        $establishment = Establishment::factory()->create(['organization_id' => $organization->id]);
        $service = Service::factory()->create(['establishment_id' => $establishment->id]);
        $queue = Queue::factory()->create(['service_id' => $service->id]);

        QueueSetting::create([
            'queue_id' => $queue->id,
            'presence_grace_period_seconds' => 300,
        ]);

        // Ticket appelé il y a 10 minutes (délai 300s dépassé)
        $expiredCandidate = Ticket::factory()->create([
            'queue_id' => $queue->id,
            'number' => 'C99',
            'status' => TicketStatus::CALLED,
            'called_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        // Ticket appelé il y a seulement 1 minute (délai non dépassé)
        $freshTicket = Ticket::factory()->create([
            'queue_id' => $queue->id,
            'number' => 'C100',
            'status' => TicketStatus::CALLED,
            'called_at' => Carbon::now('UTC')->subMinute(),
        ]);

        $this->artisan('aywa:expire-tickets --grace=300')
            ->assertExitCode(0);

        $expiredCandidate->refresh();
        $freshTicket->refresh();

        $this->assertEquals(TicketStatus::EXPIRED, $expiredCandidate->status);
        $this->assertEquals(TicketStatus::CALLED, $freshTicket->status);

        Event::assertDispatched(TicketExpired::class, function ($event) use ($expiredCandidate) {
            return $event->ticket->id === $expiredCandidate->id;
        });

        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $expiredCandidate->id,
            'to_status' => TicketStatus::EXPIRED->value,
        ]);
    }

    public function test_async_option_dispatches_expire_job(): void
    {
        QueueFacade::fake();

        $this->artisan('aywa:expire-tickets --async --grace=240')
            ->assertExitCode(0);

        QueueFacade::assertPushed(ExpireCalledTicketsJob::class, function ($job) {
            return $job->gracePeriodSeconds === 240;
        });
    }
}
