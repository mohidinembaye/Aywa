<?php

namespace Tests\Feature\Estimation;

use App\Contracts\Repositories\NotificationPreferenceRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\NotificationGatewayInterface;
use App\Enums\NotificationChannel;
use App\Enums\TicketStatus;
use App\Events\TicketCalled;
use App\Jobs\SendTicketNotificationJob;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue as QueueFacade;
use Tests\TestCase;

class NonBlockingQueueNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected Queue $queue;
    protected TicketRepositoryInterface $ticketRepo;
    protected NotificationPreferenceRepositoryInterface $prefRepo;

    protected function setUp(): void
    {
        parent::setUp();

        $org = Organization::factory()->create();
        $establishment = \App\Models\Establishment::factory()->create(['organization_id' => $org->id]);
        $service = Service::factory()->create([
            'establishment_id' => $establishment->id,
            'default_duration_minutes' => 5,
        ]);

        $this->queue = Queue::factory()->create([
            'service_id' => $service->id,
        ]);

        $this->ticketRepo = app(TicketRepositoryInterface::class);
        $this->prefRepo = app(NotificationPreferenceRepositoryInterface::class);
    }

    public function test_calling_ticket_dispatches_notification_job_asynchronously_in_under_50ms(): void
    {
        QueueFacade::fake();

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'N01',
            'tracking_code' => 'AYWA-N01-XYZ',
            'status' => TicketStatus::CALLED,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $this->prefRepo->savePreference($ticket->id, 'whatsapp', '+221770001122');

        $startTime = microtime(true);

        // Firing TicketCalled event triggers the notification listeners
        event(new TicketCalled($ticket, 'agent-123', 'Guichet 3'));

        $elapsedMs = (microtime(true) - $startTime) * 1000;

        // Must remain non-blocking: execution completes well under 50ms
        $this->assertLessThan(50, $elapsedMs, "Event processing took {$elapsedMs}ms, which exceeds the 50ms limit.");

        // Verify the job was pushed onto the queue
        QueueFacade::assertPushed(SendTicketNotificationJob::class, function ($job) use ($ticket) {
            return $job->ticketId === $ticket->id
                && $job->thresholdKey === 'called'
                && $job->data['counter_name'] === 'Guichet 3';
        });
    }

    public function test_job_execution_delegates_to_notification_gateway(): void
    {
        Http::fake([
            'gate.whapi.cloud/*' => Http::response(['sent' => true], 200),
        ]);

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'N02',
            'tracking_code' => 'AYWA-N02-XYZ',
            'status' => TicketStatus::CALLED,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $this->prefRepo->savePreference($ticket->id, 'whatsapp', '+221778889900');

        $job = new SendTicketNotificationJob($ticket->id, 'called', ['counter_name' => 'Guichet 1']);

        $gateway = app(NotificationGatewayInterface::class);
        $job->handle($this->ticketRepo, $gateway);

        // Assert HTTP call was sent by the WhatsApp driver
        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'gate.whapi.cloud/messages/text')
                && $request['to'] === '221778889900';
        });

        // Preference should be marked notified_called
        $pref = $this->prefRepo->findByTicketId($ticket->id);
        $this->assertTrue($pref->notified_called);
    }
}
