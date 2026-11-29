<?php

namespace Tests\Unit;

use App\Data\CreateTicketData;
use App\Data\QueueSnapshotData;
use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Facades\AywaQueue;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueueSetting;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use App\Services\AywaQueueManager;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class AywaQueueFacadeTest extends TestCase
{
    use RefreshDatabase;

    protected User $agent;

    protected Organization $organization;

    protected Establishment $establishment;

    protected Service $service;

    protected Queue $queue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->agent = User::create([
            'name' => 'Agent Test',
            'email' => 'agent@test.sn',
            'password' => 'secret123',
        ]);

        $this->organization = Organization::create([
            'name' => 'Organisation Test',
            'slug' => 'org-test',
            'category' => 'services',
            'address' => '123 Avenue Test',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->establishment = Establishment::create([
            'organization_id' => $this->organization->id,
            'name' => 'Établissement Principal',
            'slug' => 'etab-principal',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->service = Service::create([
            'establishment_id' => $this->establishment->id,
            'name' => 'Accueil Standard',
            'slug' => 'accueil-standard',
            'prefix' => 'A',
            'default_duration_minutes' => 5,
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
            'alert_threshold_imminent' => 1,
            'alert_threshold_preparing' => 3,
            'alert_threshold_approaching' => 5,
        ]);
    }

    /**
     * Vérifie la bonne résolution de la façade et du conteneur Laravel.
     */
    public function test_facade_and_manager_resolution_from_container(): void
    {
        $manager = app('aywa.queue');

        $this->assertInstanceOf(AywaQueueManager::class, $manager);
        $this->assertInstanceOf(AywaQueueManager::class, AywaQueue::getFacadeRoot());
    }

    /**
     * Vérifie la création et la recherche de ticket via la façade.
     */
    public function test_facade_take_ticket_and_find_ticket(): void
    {
        $dto = new CreateTicketData(
            queueId: $this->queue->id,
            source: TicketSource::ONLINE,
            channel: NotificationChannel::EMAIL,
            destination: 'usager@aywa.sn',
        );

        $ticket = AywaQueue::takeTicket($dto);

        $this->assertInstanceOf(Ticket::class, $ticket);
        $this->assertEquals(TicketStatus::WAITING, $ticket->status);
        $this->assertNotEmpty($ticket->tracking_code);

        // Recherche par UUID
        $foundByUuid = AywaQueue::findTicket($ticket->id);
        $this->assertNotNull($foundByUuid);
        $this->assertEquals($ticket->id, $foundByUuid->id);

        // Recherche par tracking_code
        $foundByCode = AywaQueue::findTicket($ticket->tracking_code);
        $this->assertNotNull($foundByCode);
        $this->assertEquals($ticket->id, $foundByCode->id);
    }

    /**
     * Vérifie l'obtention du snapshot et le calcul de position via la façade.
     */
    public function test_facade_get_snapshot_and_calculate_position(): void
    {
        $t1 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'A01',
            'tracking_code' => 'AYWA-A01-TEST',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        $t2 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'A02',
            'tracking_code' => 'AYWA-A02-TEST',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $snapshot = AywaQueue::getSnapshot($this->queue->id);

        $this->assertInstanceOf(QueueSnapshotData::class, $snapshot);
        $this->assertEquals(2, $snapshot->waitingCount);
        $this->assertEquals('Accueil Standard', $snapshot->serviceName);
        $this->assertEquals(['A01', 'A02'], $snapshot->nextTickets);

        // Calcul position pour t2
        $positionData = AywaQueue::calculatePosition($t2);
        $this->assertIsArray($positionData);
        $this->assertEquals(2, $positionData['position']);
        $this->assertEquals(1, $positionData['waiting_ahead_count']);
    }

    /**
     * Vérifie l'appel du ticket suivant et la récupération des tickets actifs.
     */
    public function test_facade_call_next_and_get_active_tickets(): void
    {
        $t1 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'A01',
            'tracking_code' => 'AYWA-A01-TEST',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
        ]);

        $activeTickets = AywaQueue::getActiveTickets($this->queue->id);
        $this->assertInstanceOf(Collection::class, $activeTickets);
        $this->assertCount(1, $activeTickets);

        $called = AywaQueue::callNext($this->queue->id, $this->agent->id);
        $this->assertNotNull($called);
        $this->assertEquals('A01', $called->number);
        $this->assertEquals(TicketStatus::CALLED, $called->status);
    }

    /**
     * Vérifie le cycle de service (serve, complete, markAbsent) via la façade.
     */
    public function test_facade_lifecycle_operations(): void
    {
        $t1 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'A01',
            'tracking_code' => 'AYWA-A01-TEST',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::CALLED,
            'joined_at' => Carbon::now('UTC')->subMinutes(10),
            'called_at' => Carbon::now('UTC')->subMinutes(2),
        ]);

        // 1. Serve
        $serving = AywaQueue::serve($t1, $this->agent->id);
        $this->assertEquals(TicketStatus::SERVING, $serving->status);

        // 2. Complete
        $served = AywaQueue::complete($serving, $this->agent->id);
        $this->assertEquals(TicketStatus::SERVED, $served->status);

        // 3. Mark absent sur un autre ticket CALLED
        $t2 = Ticket::create([
            'queue_id' => $this->queue->id,
            'number' => 'A02',
            'tracking_code' => 'AYWA-A02-TEST',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::CALLED,
            'joined_at' => Carbon::now('UTC')->subMinutes(15),
            'called_at' => Carbon::now('UTC')->subMinutes(5),
        ]);

        $absent = AywaQueue::markAbsent($t2, $this->agent->id, 'Injoignable');
        $this->assertEquals(TicketStatus::ABSENT, $absent->status);
    }

    /**
     * Vérifie la recherche de file par findQueue.
     */
    public function test_facade_find_queue(): void
    {
        $foundQueue = AywaQueue::findQueue($this->queue->id);
        $this->assertNotNull($foundQueue);
        $this->assertEquals($this->queue->id, $foundQueue->id);
    }
}
