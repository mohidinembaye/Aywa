<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use App\Models\User;
use App\Support\MenuRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessAndMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_cannot_create_agent_but_can_create_host_and_admin_can_create_agent(): void
    {
        $organization = Organization::create([
            'name' => 'Organisation A',
            'slug' => 'organisation-a',
            'category' => 'banque',
            'address' => 'Dakar',
            'city' => 'Dakar',
            'is_active' => true,
        ]);
        $establishment = Establishment::create([
            'organization_id' => $organization->id,
            'name' => 'Agence A',
            'slug' => 'agence-a',
            'is_active' => true,
        ]);
        $agent = User::create([
            'name' => 'Agent A',
            'email' => 'agent-a@aywa.test',
            'password' => 'password',
            'role' => UserRole::AGENT,
            'organization_id' => $organization->id,
            'is_active' => true,
        ]);
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@aywa.test',
            'password' => 'password',
            'role' => UserRole::ADMIN,
            'is_active' => true,
        ]);

        $this->actingAs($agent)->get('/agent/agents/create')->assertStatus(404);
        $this->actingAs($agent)->post('/agent/agents', [
            'name' => 'Agent interdit',
            'email' => 'agent-interdit@aywa.test',
            'password' => 'password123',
        ])->assertStatus(404);

        $this->actingAs($agent)->get('/agent/hosts/create')->assertOk();
        $this->actingAs($admin)->get('/admin/agents/create')->assertOk();
        $this->actingAs($admin)->post('/admin/agents', [
            'organization_id' => $organization->id,
            'name' => 'Agent créé admin',
            'email' => 'agent-admin@aywa.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.agents.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'agent-admin@aywa.test',
            'role' => UserRole::AGENT->value,
            'organization_id' => $organization->id,
        ]);
    }

    public function test_menus_are_role_consistent_and_agent_menu_has_no_agents(): void
    {
        $registry = app(MenuRegistry::class);
        $agentKeys = array_column($registry->get('agent'), 'key');
        $hostKeys = array_column($registry->get('host'), 'key');
        $adminKeys = array_column($registry->get('admin'), 'key');

        $this->assertNotContains('agents', $agentKeys);
        $this->assertContains('hosts', $agentKeys);
        $this->assertContains('queue_status', $hostKeys);
        $this->assertContains('agents', $adminKeys);
    }

    public function test_agent_statistics_rejects_queue_from_another_organization(): void
    {
        $orgA = Organization::create([
            'name' => 'Organisation A', 'slug' => 'org-a', 'category' => 'banque',
            'address' => 'Dakar', 'city' => 'Dakar', 'is_active' => true,
        ]);
        $orgB = Organization::create([
            'name' => 'Organisation B', 'slug' => 'org-b', 'category' => 'clinique',
            'address' => 'Dakar', 'city' => 'Dakar', 'is_active' => true,
        ]);
        $estA = Establishment::create([
            'organization_id' => $orgA->id, 'name' => 'Agence A', 'slug' => 'agence-a', 'is_active' => true,
        ]);
        $estB = Establishment::create([
            'organization_id' => $orgB->id, 'name' => 'Agence B', 'slug' => 'agence-b', 'is_active' => true,
        ]);
        $serviceA = Service::create([
            'establishment_id' => $estA->id, 'name' => 'Service A', 'slug' => 'service-a',
            'prefix' => 'A', 'is_active' => true,
        ]);
        $serviceB = Service::create([
            'establishment_id' => $estB->id, 'name' => 'Service B', 'slug' => 'service-b',
            'prefix' => 'B', 'is_active' => true,
        ]);
        $queueA = Queue::create([
            'service_id' => $serviceA->id, 'date' => now()->toDateString(), 'status' => 'open',
        ]);
        $queueB = Queue::create([
            'service_id' => $serviceB->id, 'date' => now()->toDateString(), 'status' => 'open',
        ]);
        $agent = User::create([
            'name' => 'Agent A', 'email' => 'agent-a@aywa.test', 'password' => 'password',
            'role' => UserRole::AGENT, 'organization_id' => $orgA->id, 'is_active' => true,
        ]);

        $this->actingAs($agent)
            ->get('/agent/statistics?queue_id='.$queueB->id)
            ->assertStatus(403);
    }

    public function test_agent_api_routes_require_agent_and_same_organization(): void
    {
        $orgA = Organization::create([
            'name' => 'Organisation A', 'slug' => 'org-a', 'category' => 'banque',
            'address' => 'Dakar', 'city' => 'Dakar', 'is_active' => true,
        ]);
        $orgB = Organization::create([
            'name' => 'Organisation B', 'slug' => 'org-b', 'category' => 'clinique',
            'address' => 'Dakar', 'city' => 'Dakar', 'is_active' => true,
        ]);
        $estA = Establishment::create([
            'organization_id' => $orgA->id, 'name' => 'Agence A', 'slug' => 'agence-a', 'is_active' => true,
        ]);
        $estB = Establishment::create([
            'organization_id' => $orgB->id, 'name' => 'Agence B', 'slug' => 'agence-b', 'is_active' => true,
        ]);
        $serviceA = Service::create([
            'establishment_id' => $estA->id, 'name' => 'Service A', 'slug' => 'service-a',
            'prefix' => 'A', 'is_active' => true,
        ]);
        $serviceB = Service::create([
            'establishment_id' => $estB->id, 'name' => 'Service B', 'slug' => 'service-b',
            'prefix' => 'B', 'is_active' => true,
        ]);
        $queueA = Queue::create([
            'service_id' => $serviceA->id, 'date' => now()->toDateString(), 'status' => 'open',
        ]);
        $queueB = Queue::create([
            'service_id' => $serviceB->id, 'date' => now()->toDateString(), 'status' => 'open',
        ]);
        $agent = User::create([
            'name' => 'Agent A', 'email' => 'agent-a@aywa.test', 'password' => 'password',
            'role' => UserRole::AGENT, 'organization_id' => $orgA->id, 'is_active' => true,
        ]);

        $this->getJson('/api/v1/agent/queues/'.$queueA->id.'/dashboard')->assertStatus(401);
        $this->actingAs($agent)->getJson('/api/v1/agent/queues/'.$queueB->id.'/dashboard')->assertStatus(403);
    }
}
