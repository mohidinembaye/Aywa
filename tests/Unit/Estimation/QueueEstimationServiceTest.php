<?php

namespace Tests\Unit\Estimation;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Enums\TicketStatus;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Services\Estimation\QueueEstimationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Repositories\TestTicketRepository;
use Tests\TestCase;

class QueueEstimationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected QueueEstimationService $estimationService;
    protected Organization $organization;
    protected Establishment $establishment;
    protected Service $service;
    protected Queue $queue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->bind(TicketRepositoryInterface::class, TestTicketRepository::class);
        $this->estimationService = $this->app->make(QueueEstimationService::class);

        $this->organization = Organization::factory()->create();
        $this->establishment = Establishment::factory()->create(['organization_id' => $this->organization->id]);
        $this->service = Service::factory()->create([
            'establishment_id' => $this->establishment->id,
            'default_duration_minutes' => 15,
        ]);
        $this->queue = Queue::factory()->create(['service_id' => $this->service->id]);
    }

    public function test_estimate_for_ticket_at_head_of_queue(): void
    {
        // Seul ticket dans la file
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A01',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $estimate = $this->estimationService->estimateForTicket($ticket);

        $this->assertEquals(1, $estimate->position);
        $this->assertEquals(0, $estimate->waitingBefore);
        $this->assertEquals(0, $estimate->estimatedWaitMinutes);
        $this->assertEquals('waiting', $estimate->ticketStatus);
    }

    public function test_estimate_with_default_service_duration_when_no_history(): void
    {
        // 3 tickets en attente arrivés avant
        Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A01',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(20),
        ]);
        Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A02',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(15),
        ]);
        Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A03',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        // Mon ticket (4ème dans la file)
        $myTicket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A04',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $estimate = $this->estimationService->estimateForTicket($myTicket);

        $this->assertEquals(4, $estimate->position);
        $this->assertEquals(3, $estimate->waitingBefore);
        // 3 usagers devant * 15 min par défaut / 1 guichet = 45 minutes
        $this->assertEquals(45, $estimate->estimatedWaitMinutes);
        $this->assertEquals(15, $estimate->averageServiceDurationMinutes);
        $this->assertEquals('default', $estimate->confidenceLevel);
    }

    public function test_estimate_with_real_observed_service_duration(): void
    {
        // Création de 5 tickets servis avec durée réelle moyenne de 10 min
        for ($i = 1; $i <= 5; $i++) {
            Ticket::factory()->create([
                'queue_id' => $this->queue->id,
                'number' => 'S0' . $i,
                'status' => TicketStatus::SERVED,
                'joined_at' => Carbon::now('UTC')->subMinutes(60 + $i * 10),
                'called_at' => Carbon::now('UTC')->subMinutes(50 + $i * 10),
                'serving_at' => Carbon::now('UTC')->subMinutes(40 + $i * 10),
                'served_at' => Carbon::now('UTC')->subMinutes(30 + $i * 10), // 10 minutes de service
            ]);
        }

        // 2 tickets en attente avant
        Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A10',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(15),
        ]);
        Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A11',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        // Mon ticket (3ème dans la file)
        $myTicket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'A12',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $estimate = $this->estimationService->estimateForTicket($myTicket);

        $this->assertEquals(3, $estimate->position);
        $this->assertEquals(2, $estimate->waitingBefore);
        // 2 usagers devant * 10 min moyenne réelle / 1 guichet = 20 minutes
        $this->assertEquals(20, $estimate->estimatedWaitMinutes);
        $this->assertEquals(10, $estimate->averageServiceDurationMinutes);
        $this->assertEquals('high', $estimate->confidenceLevel);
    }

    public function test_estimate_with_multiple_active_counters_divides_wait_time(): void
    {
        // 2 tickets actuellement en cours de service (2 guichets actifs)
        Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'G01',
            'status' => TicketStatus::SERVING,
            'serving_at' => Carbon::now('UTC')->subMinutes(3),
        ]);
        Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'G02',
            'status' => TicketStatus::SERVING,
            'serving_at' => Carbon::now('UTC')->subMinutes(2),
        ]);

        // 4 tickets en attente avant
        for ($i = 1; $i <= 4; $i++) {
            Ticket::factory()->create([
                'queue_id' => $this->queue->id,
                'number' => 'W0' . $i,
                'status' => TicketStatus::WAITING,
                'joined_at' => Carbon::now('UTC')->subMinutes(20 - $i),
            ]);
        }

        // Mon ticket (5ème dans la file)
        $myTicket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'W05',
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $estimate = $this->estimationService->estimateForTicket($myTicket);

        $this->assertEquals(5, $estimate->position);
        $this->assertEquals(4, $estimate->waitingBefore);
        $this->assertEquals(2, $estimate->activeCountersCount);
        // 4 usagers devant * 15 min / 2 guichets = 30 minutes
        $this->assertEquals(30, $estimate->estimatedWaitMinutes);
    }

    public function test_estimate_for_called_or_serving_ticket_returns_zero_wait(): void
    {
        $calledTicket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'number' => 'C01',
            'status' => TicketStatus::CALLED,
            'called_at' => Carbon::now('UTC'),
        ]);

        $estimate = $this->estimationService->estimateForTicket($calledTicket);

        $this->assertEquals(0, $estimate->position);
        $this->assertEquals(0, $estimate->waitingBefore);
        $this->assertEquals(0, $estimate->estimatedWaitMinutes);
        $this->assertEquals('called', $estimate->ticketStatus);
    }

    public function test_estimate_for_newcomer_in_queue(): void
    {
        // 3 tickets déjà en attente
        for ($i = 1; $i <= 3; $i++) {
            Ticket::factory()->create([
                'queue_id' => $this->queue->id,
                'number' => 'N0' . $i,
                'status' => TicketStatus::WAITING,
                'joined_at' => Carbon::now('UTC')->subMinutes(15 - $i),
            ]);
        }

        $estimate = $this->estimationService->estimateForNewcomer($this->queue->id);

        $this->assertEquals(4, $estimate->position);
        $this->assertEquals(3, $estimate->waitingBefore);
        $this->assertEquals(45, $estimate->estimatedWaitMinutes);
    }
}
