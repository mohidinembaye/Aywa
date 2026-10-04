<?php

namespace Tests\Unit\Lifecycle;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Enums\TicketStatus;
use App\Events\TicketScanned;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Lifecycle\CheckIn\TicketCheckInService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\Support\Repositories\TestTicketRepository;
use Tests\TestCase;

class TicketCheckInServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TicketCheckInService $checkInService;
    protected Organization $organization;
    protected Establishment $establishment;
    protected Service $service;
    protected Queue $queue;
    protected User $operator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->bind(TicketRepositoryInterface::class, TestTicketRepository::class);

        $this->checkInService = $this->app->make(TicketCheckInService::class);

        $this->organization = Organization::factory()->create();
        $this->establishment = Establishment::factory()->create(['organization_id' => $this->organization->id]);
        $this->service = Service::factory()->create(['establishment_id' => $this->establishment->id]);
        $this->queue = Queue::factory()->create(['service_id' => $this->service->id]);
        $this->operator = User::factory()->create([
            'organization_id' => $this->organization->id,
            'role' => 'host',
        ]);
    }

    public function test_can_check_in_by_qr_code_token(): void
    {
        Event::fake([TicketScanned::class]);

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'tracking_code' => 'AYWA-QR-TOKEN-123',
            'status' => TicketStatus::WAITING,
            'checked_in_at' => null,
        ]);

        $result = $this->checkInService->checkIn('AYWA-QR-TOKEN-123', $this->operator);

        $this->assertTrue($result->success);
        $this->assertFalse($result->alreadyCheckedIn);
        $this->assertNotNull($result->ticket);
        $this->assertNotNull($ticket->fresh()->checked_in_at);
        $this->assertNull($ticket->fresh()->presence_confirmed_at);

        Event::assertDispatched(TicketScanned::class, function ($event) use ($ticket) {
            return $event->ticket->id === $ticket->id && (string) $event->vigilId === (string) $this->operator->id;
        });
    }

    public function test_can_check_in_by_tracking_code(): void
    {
        Event::fake([TicketScanned::class]);

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'tracking_code' => 'AYWA-A42-XYZ12',
            'status' => TicketStatus::WAITING,
            'checked_in_at' => null,
        ]);

        $result = $this->checkInService->checkIn('AYWA-A42-XYZ12', $this->operator);

        $this->assertTrue($result->success);
        $this->assertFalse($result->alreadyCheckedIn);
        $this->assertNotNull($ticket->fresh()->checked_in_at);

        Event::assertDispatched(TicketScanned::class);
    }

    public function test_check_in_fails_when_ticket_not_found(): void
    {
        $result = $this->checkInService->checkIn('non-existent-code', $this->operator);

        $this->assertFalse($result->success);
        $this->assertNull($result->ticket);
        $this->assertStringContainsString('introuvable', $result->message);
    }

    public function test_check_in_fails_when_operator_belongs_to_another_organization(): void
    {
        $otherOrg = Organization::factory()->create();
        $otherOperator = User::factory()->create([
            'organization_id' => $otherOrg->id,
            'role' => 'host',
        ]);

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'tracking_code' => 'AYWA-B01-TESTS',
            'status' => TicketStatus::WAITING,
        ]);

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage("Ce ticket n'appartient pas à votre organisation.");

        $this->checkInService->checkIn('AYWA-B01-TESTS', $otherOperator);
    }

    public function test_check_in_is_rejected_for_terminal_or_completed_states(): void
    {
        $rejectedStatuses = ['cancelled', 'absent', 'expired', 'served'];

        foreach ($rejectedStatuses as $index => $status) {
            $ticket = Ticket::factory()->create([
                'queue_id' => $this->queue->id,
                'number' => 'T' . ($index + 1),
                'tracking_code' => 'AYWA-' . strtoupper($status),
                'status' => TicketStatus::from($status),
                'checked_in_at' => null,
            ]);

            $result = $this->checkInService->checkIn('AYWA-' . strtoupper($status), $this->operator);

            $this->assertFalse($result->success, "Check-in should fail for status: {$status}");
            $this->assertStringContainsString($status, $result->message);
            $this->assertNull($ticket->fresh()->checked_in_at);
        }
    }

    public function test_check_in_is_idempotent(): void
    {
        Event::fake([TicketScanned::class]);

        $initialTime = now()->subMinutes(10);
        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'tracking_code' => 'AYWA-IDEMPOTENT',
            'status' => TicketStatus::WAITING,
            'checked_in_at' => $initialTime,
        ]);

        $result = $this->checkInService->checkIn('AYWA-IDEMPOTENT', $this->operator);

        $this->assertTrue($result->success);
        $this->assertTrue($result->alreadyCheckedIn);
        $this->assertStringContainsString('déjà enregistrée', $result->message);
        $this->assertEquals($initialTime->timestamp, $ticket->fresh()->checked_in_at->timestamp);

        // Pas de second événement émis pour scan en double
        Event::assertNotDispatched(TicketScanned::class);
    }

    public function test_check_in_for_called_ticket_confirms_presence_immediately(): void
    {
        Event::fake([TicketScanned::class]);

        $ticket = Ticket::factory()->create([
            'queue_id' => $this->queue->id,
            'tracking_code' => 'AYWA-CALLED-SCAN',
            'status' => TicketStatus::CALLED,
            'called_at' => now()->subMinute(),
            'checked_in_at' => null,
            'presence_confirmed_at' => null,
        ]);

        $result = $this->checkInService->checkIn('AYWA-CALLED-SCAN', $this->operator);

        $this->assertTrue($result->success);
        $fresh = $ticket->fresh();
        $this->assertNotNull($fresh->checked_in_at);
        $this->assertNotNull($fresh->presence_confirmed_at);
    }
}
