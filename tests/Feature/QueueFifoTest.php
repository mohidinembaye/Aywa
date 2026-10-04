<?php

namespace Tests\Feature;

use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use App\Policies\QueuePolicy;
use App\Services\QueueService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class QueueFifoTest extends TestCase
{
    use RefreshDatabase;

    protected function makeQueueForTest(): array
    {
        $organization = Organization::create([
            'name' => 'Org FIFO',
            'slug' => 'org-fifo',
            'category' => 'sante',
            'address' => 'Dakar',
        ]);

        $establishment = Establishment::create([
            'organization_id' => $organization->id,
            'name' => 'Agence FIFO',
            'slug' => 'agence-fifo',
        ]);

        $service = Service::create([
            'establishment_id' => $establishment->id,
            'name' => 'Consultation',
            'slug' => 'consultation',
        ]);

        $queue = Queue::create([
            'service_id' => $service->id,
            'date' => '2026-10-03',
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
        ]);

        return [$organization, $establishment, $service, $queue];
    }

    public function test_queue_orders_tickets_by_joined_at_then_uid(): void
    {
        [, , , $queue] = $this->makeQueueForTest();

        $agent = User::factory()->create([
            'role' => UserRole::AGENT,
            'organization_id' => $queue->service->establishment->organization_id,
        ]);

        $a42 = Ticket::create([
            'queue_id' => $queue->id,
            'number' => 'A42',
            'tracking_code' => 'AYWA-A42-001',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::parse('2026-10-03 09:00:00', 'UTC'),
        ]);

        $a43 = Ticket::create([
            'queue_id' => $queue->id,
            'number' => 'A43',
            'tracking_code' => 'AYWA-A43-001',
            'source' => TicketSource::ONSITE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::parse('2026-10-03 09:02:00', 'UTC'),
        ]);

        $a44 = Ticket::create([
            'queue_id' => $queue->id,
            'number' => 'A44',
            'tracking_code' => 'AYWA-A44-001',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::parse('2026-10-03 09:04:00', 'UTC'),
        ]);

        $queueService = app(QueueService::class);

        $this->assertSame($a42->id, $queueService->callNext($queue->id, $agent->id)->id);
        $this->assertSame($a43->id, $queueService->callNext($queue->id, $agent->id)->id);
        $this->assertSame($a44->id, $queueService->callNext($queue->id, $agent->id)->id);
    }

    public function test_queue_position_decreases_when_ticket_in_front_is_served(): void
    {
        [, , , $queue] = $this->makeQueueForTest();

        $ticketOne = Ticket::create([
            'queue_id' => $queue->id,
            'number' => 'A42',
            'tracking_code' => 'AYWA-A42-010',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::parse('2026-10-03 08:00:00', 'UTC'),
        ]);

        $ticketTwo = Ticket::create([
            'queue_id' => $queue->id,
            'number' => 'A43',
            'tracking_code' => 'AYWA-A43-010',
            'source' => TicketSource::ONSITE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::parse('2026-10-03 08:01:00', 'UTC'),
        ]);

        $ticketThree = Ticket::create([
            'queue_id' => $queue->id,
            'number' => 'A44',
            'tracking_code' => 'AYWA-A44-010',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::parse('2026-10-03 08:02:00', 'UTC'),
        ]);

        $queueService = app(QueueService::class);

        $this->assertSame(2, $queueService->positionOf($queue->id, $ticketThree->id));

        $ticketOne->status = TicketStatus::SERVED;
        $ticketOne->save();

        $this->assertSame(1, $queueService->positionOf($queue->id, $ticketThree->id));
        $this->assertSame(0, $queueService->positionOf($queue->id, $ticketTwo->id));
    }

    public function test_two_agents_cannot_call_the_same_ticket_concurrently(): void
    {
        if (! function_exists('pcntl_fork')) {
            $this->markTestSkipped('PCNTL extension is required for this concurrency test.');
        }

        if (config('database.default') === 'sqlite' && str_contains((string) config('database.connections.sqlite.database'), ':memory:')) {
            $this->markTestSkipped('Concurrency must be validated against a shared MySQL database, not a per-process SQLite memory database.');
        }

        [, , , $queue] = $this->makeQueueForTest();

        $agentOne = User::factory()->create([
            'role' => UserRole::AGENT,
            'organization_id' => $queue->service->establishment->organization_id,
        ]);

        $agentTwo = User::factory()->create([
            'role' => UserRole::AGENT,
            'organization_id' => $queue->service->establishment->organization_id,
        ]);

        $first = Ticket::create([
            'queue_id' => $queue->id,
            'number' => 'A42',
            'tracking_code' => 'AYWA-A42-020',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::parse('2026-10-03 09:00:00', 'UTC'),
        ]);

        \Illuminate\Support\Facades\DB::commit();

        $pids = [];

        foreach ([$agentOne->id, $agentTwo->id] as $agentId) {
            $pid = pcntl_fork();

            if ($pid === -1) {
                $this->fail('Impossible de créer le processus pour le test de concurrence.');
            }

            if ($pid === 0) {
                \Illuminate\Support\Facades\DB::purge();
                \Illuminate\Support\Facades\DB::reconnect();
                $service = app(QueueService::class);
                $service->callNext($queue->id, $agentId);
                exit(0);
            }

            $pids[] = $pid;
        }

        foreach ($pids as $pid) {
            $status = 0;
            pcntl_waitpid($pid, $status);
        }

        \Illuminate\Support\Facades\DB::purge();
        \Illuminate\Support\Facades\DB::reconnect();

        $calledTickets = Ticket::query()
            ->where('queue_id', $queue->id)
            ->where('status', TicketStatus::CALLED)
            ->get();

        $this->assertCount(1, $calledTickets);
        $this->assertTrue(
            in_array($first->id, $calledTickets->pluck('id')->all(), true)
            || in_array($second->id, $calledTickets->pluck('id')->all(), true),
            'Un seul ticket doit avoir été appelé.'
        );
    }

    public function test_host_cannot_call_next_ticket_but_can_view_queue(): void
    {
        Gate::policy(Queue::class, QueuePolicy::class);

        [, , , $queue] = $this->makeQueueForTest();

        $host = User::factory()->create([
            'role' => UserRole::HOST,
            'organization_id' => $queue->service->establishment->organization_id,
        ]);

        $agent = User::factory()->create([
            'role' => UserRole::AGENT,
            'organization_id' => $queue->service->establishment->organization_id,
        ]);

        $this->assertTrue($host->can('view', $queue));
        $this->assertTrue($agent->can('callNext', $queue));
        $this->assertFalse($host->can('callNext', $queue));
    }
}
