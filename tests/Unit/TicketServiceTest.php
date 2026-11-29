<?php

namespace Tests\Unit;

use App\Data\CreateTicketInput;
use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Services\TicketService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Support\Fakes\FakeTicketRepository;
use Tests\TestCase;

class TicketServiceTest extends TestCase
{
    use RefreshDatabase;

    protected FakeTicketRepository $fakeRepo;

    protected TicketService $service;

    protected Service $serviceModel;

    protected Queue $queueModel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->fakeRepo = new FakeTicketRepository;
        $this->service = new TicketService($this->fakeRepo);

        $org = Organization::create([
            'name' => 'Org Test',
            'slug' => 'org-test',
            'category' => 'banque',
            'address' => 'Dakar',
        ]);

        $est = Establishment::create([
            'organization_id' => $org->id,
            'name' => 'Agence Test',
            'slug' => 'agence-test',
        ]);

        $this->serviceModel = Service::create([
            'establishment_id' => $est->id,
            'name' => 'Guichet Retrait',
            'slug' => 'guichet-retrait',
            'prefix' => 'A',
            'is_active' => true,
        ]);

        $this->queueModel = Queue::create([
            'service_id' => $this->serviceModel->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
        ]);
    }

    public function test_service_creates_ticket_with_fake_repository_when_service_and_queue_valid(): void
    {
        $input = new CreateTicketInput(
            serviceId: $this->serviceModel->id,
            source: TicketSource::ONLINE,
            channel: NotificationChannel::EMAIL,
            destination: 'usager@test.sn'
        );

        $ticket = $this->service->create($input);

        $this->assertNotNull($ticket);
        $this->assertEquals($this->queueModel->id, $ticket->queue_id);
        $this->assertEquals(TicketSource::ONLINE, $ticket->source);
        $this->assertEquals(TicketStatus::WAITING, $ticket->status);
        $this->assertNotNull($this->fakeRepo->findByTrackingCode($ticket->tracking_code));
    }

    public function test_service_throws_validation_exception_when_service_does_not_exist(): void
    {
        $input = new CreateTicketInput(
            serviceId: '00000000-0000-0000-0000-000000000000',
            source: TicketSource::ONLINE
        );

        $this->expectException(ValidationException::class);
        $this->service->create($input);
    }

    public function test_service_throws_validation_exception_when_service_is_inactive(): void
    {
        $this->serviceModel->update(['is_active' => false]);

        $input = new CreateTicketInput(
            serviceId: $this->serviceModel->id,
            source: TicketSource::ONLINE
        );

        $this->expectException(ValidationException::class);
        $this->service->create($input);
    }

    public function test_service_throws_validation_exception_when_queue_is_closed(): void
    {
        $this->queueModel->update(['status' => 'closed', 'closed_at' => Carbon::now('UTC')]);

        $input = new CreateTicketInput(
            serviceId: $this->serviceModel->id,
            source: TicketSource::ONLINE
        );

        $this->expectException(ValidationException::class);
        $this->service->create($input);
    }

    public function test_service_can_cancel_ticket_with_tracking_code(): void
    {
        $input = new CreateTicketInput(
            serviceId: $this->serviceModel->id,
            source: TicketSource::ONLINE
        );

        $ticket = $this->service->create($input);
        $this->assertEquals(TicketStatus::WAITING, $ticket->status);

        $cancelledTicket = $this->service->cancel($ticket->tracking_code, 'Annulé par usager');

        $this->assertEquals(TicketStatus::CANCELLED, $cancelledTicket->status);
    }

    public function test_service_throws_validation_exception_on_cancelling_unknown_code(): void
    {
        $this->expectException(ValidationException::class);
        $this->service->cancel('CODE-INEXISTANT');
    }
}
