<?php

namespace Tests\Feature\Estimation;

use App\Contracts\Repositories\NotificationPreferenceRepositoryInterface;
use App\Contracts\Services\TicketAlertServiceInterface;
use App\Enums\NotificationChannel;
use App\Enums\TicketStatus;
use App\Events\TicketCalled;
use App\Jobs\SendTicketNotificationJob;
use App\Models\Desk;
use App\Models\NotificationPreference;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue as QueueFacade;
use Tests\TestCase;

class ProgressiveAlertsTest extends TestCase
{
    use RefreshDatabase;

    protected Queue $queue;
    protected TicketAlertServiceInterface $alertService;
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

        $this->alertService = app(TicketAlertServiceInterface::class);
        $this->prefRepo = app(NotificationPreferenceRepositoryInterface::class);
    }

    public function test_threshold_imminent_alert_dispatched_for_ticket_at_position_one(): void
    {
        QueueFacade::fake();

        $ticket1 = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'P01',
            'tracking_code' => 'AYWA-P01-AAA',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $this->prefRepo->savePreference($ticket1->id, 'whatsapp', '+221770000001');

        $count = $this->alertService->checkAndDispatchProgressiveAlerts($this->queue->id);

        $this->assertEquals(1, $count);

        QueueFacade::assertPushed(SendTicketNotificationJob::class, function ($job) use ($ticket1) {
            return $job->ticketId === $ticket1->id && $job->thresholdKey === 'imminent';
        });

        // Second check should not dispatch again (anti-duplicate)
        $count2 = $this->alertService->checkAndDispatchProgressiveAlerts($this->queue->id);
        $this->assertEquals(0, $count2);
    }

    public function test_threshold_preparing_alert_dispatched_for_ticket_at_position_between_two_and_five(): void
    {
        QueueFacade::fake();

        // 3 tickets ahead
        for ($i = 1; $i <= 3; $i++) {
            Ticket::factory()->create([
                'queue_id' => $this->queue->id,
                'number' => 'P0' . $i,
                'tracking_code' => 'AYWA-P0' . $i . '-AAA',
                'status' => TicketStatus::WAITING,
                'joined_at' => Carbon::now('UTC')->addSeconds($i),
            ]);
        }

        $ticket4 = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'P04',
            'tracking_code' => 'AYWA-P04-AAA',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->addSeconds(4),
        ]);

        $this->prefRepo->savePreference($ticket4->id, 'email', 'user4@aywa.sn');

        $this->alertService->checkAndDispatchProgressiveAlerts($this->queue->id);

        QueueFacade::assertPushed(SendTicketNotificationJob::class, function ($job) use ($ticket4) {
            return $job->ticketId === $ticket4->id && $job->thresholdKey === 'preparing';
        });
    }

    public function test_threshold_approaching_alert_dispatched_for_ticket_at_position_between_six_and_twenty(): void
    {
        QueueFacade::fake();

        for ($i = 1; $i <= 10; $i++) {
            Ticket::factory()->create([
                'queue_id' => $this->queue->id,
                'number' => sprintf('P%02d', $i),
                'tracking_code' => sprintf('AYWA-P%02d-AAA', $i),
                'status' => TicketStatus::WAITING,
                'joined_at' => Carbon::now('UTC')->addSeconds($i),
            ]);
        }

        $ticket11 = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'P11',
            'tracking_code' => 'AYWA-P11-AAA',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->addSeconds(11),
        ]);

        $this->prefRepo->savePreference($ticket11->id, 'sms', '+221771112233');

        $this->alertService->checkAndDispatchProgressiveAlerts($this->queue->id);

        QueueFacade::assertPushed(SendTicketNotificationJob::class, function ($job) use ($ticket11) {
            return $job->ticketId === $ticket11->id && $job->thresholdKey === 'approaching';
        });
    }

    public function test_ticket_without_preference_or_channel_none_is_skipped(): void
    {
        QueueFacade::fake();

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'P01',
            'tracking_code' => 'AYWA-P01-AAA',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $this->prefRepo->savePreference($ticket->id, 'none', null);

        $count = $this->alertService->checkAndDispatchProgressiveAlerts($this->queue->id);

        $this->assertEquals(0, $count);
        QueueFacade::assertNothingPushed();
    }

    public function test_dispatch_called_alert_pushes_job(): void
    {
        QueueFacade::fake();

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'P01',
            'tracking_code' => 'AYWA-P01-AAA',
            'status' => TicketStatus::CALLED,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $this->prefRepo->savePreference($ticket->id, 'whatsapp', '+221780001122');

        $this->alertService->dispatchCalledAlert($ticket, 'Guichet 2');

        QueueFacade::assertPushed(SendTicketNotificationJob::class, function ($job) use ($ticket) {
            return $job->ticketId === $ticket->id
                && $job->thresholdKey === 'called'
                && $job->data['counter_name'] === 'Guichet 2';
        });

        // Anti-duplicate: second call does not dispatch
        $this->alertService->dispatchCalledAlert($ticket, 'Guichet 2');
        QueueFacade::assertPushed(SendTicketNotificationJob::class, 1);
    }
}
