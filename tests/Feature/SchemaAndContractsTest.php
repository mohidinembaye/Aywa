<?php

namespace Tests\Feature;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\TicketCheckInServiceInterface;
use App\Data\CreateTicketData;
use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueuePlan;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\Support\Fakes\FakeQueueRepository;
use Tests\Support\Fakes\FakeTicketCheckInService;
use Tests\Support\Fakes\FakeTicketRepository;
use Tests\TestCase;

class SchemaAndContractsTest extends TestCase
{
    use RefreshDatabase;

    public function test_models_generate_valid_uuid_and_uid_alias_works(): void
    {
        $org = Organization::create([
            'name' => 'Test Org',
            'slug' => 'test-org',
            'category' => 'banque',
            'address' => 'Dakar',
        ]);

        $this->assertNotEmpty($org->id);
        $this->assertTrue(Str::isUuid($org->id));
        $this->assertEquals($org->id, $org->uid);

        $est = Establishment::create([
            'organization_id' => $org->id,
            'name' => 'Agence Test',
            'slug' => 'agence-test',
        ]);

        $this->assertTrue(Str::isUuid($est->id));
        $this->assertEquals($org->id, $est->organization->id);
    }

    public function test_users_table_has_roles_and_tenancy_with_uuid(): void
    {
        $org = Organization::create([
            'name' => 'Tenancy Org',
            'slug' => 'tenancy-org',
            'category' => 'sante',
            'address' => 'Fann',
        ]);

        $user = User::create([
            'name' => 'Fatou Agent',
            'email' => 'fatou@test.sn',
            'password' => 'secret123',
            'role' => UserRole::AGENT,
            'organization_id' => $org->id,
        ]);

        $this->assertTrue(Str::isUuid($user->id));
        $this->assertTrue($user->isAgent());
        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->isHost());
        $this->assertEquals($org->id, $user->organization->id);
    }

    public function test_cannot_create_duplicate_queues_for_same_service_and_date(): void
    {
        $org = Organization::create(['name' => 'O', 'slug' => 'o', 'category' => 'b', 'address' => 'A']);
        $est = Establishment::create(['organization_id' => $org->id, 'name' => 'E', 'slug' => 'e']);
        $srv = Service::create(['establishment_id' => $est->id, 'name' => 'S', 'slug' => 's']);

        $date = '2026-10-10';

        Queue::create(['service_id' => $srv->id, 'date' => $date]);

        $this->expectException(QueryException::class);
        Queue::create(['service_id' => $srv->id, 'date' => $date]);
    }

    public function test_cannot_create_duplicate_ticket_number_in_same_queue(): void
    {
        $org = Organization::create(['name' => 'O', 'slug' => 'o-dup', 'category' => 'b', 'address' => 'A']);
        $est = Establishment::create(['organization_id' => $org->id, 'name' => 'E', 'slug' => 'e-dup']);
        $srv = Service::create(['establishment_id' => $est->id, 'name' => 'S', 'slug' => 's-dup']);
        $queue = Queue::create(['service_id' => $srv->id, 'date' => '2026-10-11']);

        Ticket::create([
            'queue_id' => $queue->id,
            'number' => 'A42',
            'tracking_code' => 'AYWA-A42-111',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        $this->expectException(QueryException::class);

        Ticket::create([
            'queue_id' => $queue->id,
            'number' => 'A42',
            'tracking_code' => 'AYWA-A42-222',
            'source' => TicketSource::ONSITE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);
    }

    public function test_ticket_status_transitions_and_finality(): void
    {
        $this->assertTrue(TicketStatus::WAITING->canTransitionTo(TicketStatus::CALLED));
        $this->assertTrue(TicketStatus::WAITING->canTransitionTo(TicketStatus::CANCELLED));
        $this->assertFalse(TicketStatus::WAITING->canTransitionTo(TicketStatus::SERVED));

        $this->assertTrue(TicketStatus::CALLED->canTransitionTo(TicketStatus::SERVING));
        $this->assertTrue(TicketStatus::CALLED->canTransitionTo(TicketStatus::ABSENT));
        $this->assertTrue(TicketStatus::CALLED->canTransitionTo(TicketStatus::EXPIRED));

        $this->assertTrue(TicketStatus::SERVING->canTransitionTo(TicketStatus::SERVED));

        $this->assertTrue(TicketStatus::SERVED->isFinal());
        $this->assertTrue(TicketStatus::ABSENT->isFinal());
        $this->assertTrue(TicketStatus::CANCELLED->isFinal());
        $this->assertTrue(TicketStatus::EXPIRED->isFinal());

        $this->assertFalse(TicketStatus::SERVED->canTransitionTo(TicketStatus::WAITING));
    }

    public function test_fake_ticket_repository_fulfills_contract(): void
    {
        $repo = new FakeTicketRepository();
        $this->assertInstanceOf(TicketRepositoryInterface::class, $repo);

        $ticket1 = $repo->create(new CreateTicketData(
            queueId: (string) Str::uuid(),
            source: TicketSource::ONLINE,
            channel: NotificationChannel::EMAIL,
            destination: 'user@example.sn'
        ));

        $this->assertNotNull($ticket1);
        $this->assertEquals(TicketStatus::WAITING, $ticket1->status);

        $found = $repo->findByTrackingCode($ticket1->tracking_code);
        $this->assertNotNull($found);
        $this->assertEquals($ticket1->id, $found->id);

        $next = $repo->getNextWaitingTicket($ticket1->queue_id);
        $this->assertEquals($ticket1->id, $next->id);

        $updated = $repo->updateStatus($ticket1, TicketStatus::CALLED, 'agent-123');
        $this->assertEquals(TicketStatus::CALLED, $updated->status);
        $this->assertNotNull($updated->called_at);
    }

    public function test_fake_checkin_service_fulfills_contract(): void
    {
        $repo = new FakeTicketRepository();
        $service = new FakeTicketCheckInService($repo);
        $this->assertInstanceOf(TicketCheckInServiceInterface::class, $service);

        $ticket = $repo->create(new CreateTicketData(
            queueId: (string) Str::uuid(),
            source: TicketSource::ONLINE
        ));

        $result1 = $service->checkInByTrackingCode($ticket->tracking_code, 'host-1');
        $this->assertTrue($result1->success);
        $this->assertFalse($result1->presenceConfirmed);

        // Deuxième scan idempotent
        $result2 = $service->checkInByTrackingCode($ticket->tracking_code, 'host-1');
        $this->assertTrue($result2->success);
        $this->assertTrue($result2->alreadyCheckedIn);
    }
}
