<?php

namespace Tests\Feature\Scheduler;

use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentStatisticsViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_agent_statistics(): void
    {
        $response = $this->get('/agent/statistics');
        $response->assertRedirect(route('login'));
    }

    public function test_unauthorized_role_gets_403_on_agent_statistics(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::HOST,
        ]);

        $response = $this->actingAs($user)->get('/agent/statistics');
        $response->assertStatus(403);
    }

    public function test_agent_can_view_statistics_page(): void
    {
        $organization = Organization::factory()->create();
        $establishment = Establishment::factory()->create(['organization_id' => $organization->id]);
        $service = Service::factory()->create(['establishment_id' => $establishment->id]);
        $queue = Queue::factory()->create([
            'service_id' => $service->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
        ]);
        Ticket::factory()->create([
            'queue_id' => $queue->id,
            'joined_at' => Carbon::today('UTC')->setTime(6, 30),
        ]);
        Ticket::factory()->create([
            'queue_id' => $queue->id,
            'joined_at' => Carbon::today('UTC')->setTime(7, 30),
        ]);

        $agent = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::AGENT,
        ]);

        $response = $this->actingAs($agent)->get('/agent/statistics');

        $response->assertStatus(200);
        $response->assertSee('Statistiques & Affluence');
        $response->assertSee('Répartition Horaire');

        $html = $response->getContent();
        $response->assertSee('06h : 1 ticket(s)');
        $response->assertSee('07h : 1 ticket(s)');
        $this->assertLessThan(strpos($html, '07h : 1 ticket(s)'), strpos($html, '06h : 1 ticket(s)'));
        $this->assertLessThan(strpos($html, '08h : 0 ticket(s)'), strpos($html, '07h : 1 ticket(s)'));
    }

    public function test_api_statistics_returns_json_payload(): void
    {
        $organization = Organization::factory()->create();
        $establishment = Establishment::factory()->create(['organization_id' => $organization->id]);
        $service = Service::factory()->create(['establishment_id' => $establishment->id]);
        $queue = Queue::factory()->create([
            'service_id' => $service->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
        ]);
        $agent = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => UserRole::AGENT,
        ]);

        $response = $this->actingAs($agent)->getJson("/api/v1/statistics?queue_id={$queue->id}");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'data' => [
                'date',
                'queue' => ['id', 'service', 'date'],
                'metrics' => [
                    'total', 'waiting', 'called', 'serving',
                    'served', 'absent', 'cancelled', 'expired',
                    'avg_wait_minutes', 'avg_service_minutes',
                ],
                'hourly_arrivals',
            ],
        ]);
    }
}
