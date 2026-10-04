<?php

namespace Tests\Feature;

use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\QueueSetting;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthorizationPoliciesTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $orgA;

    protected Organization $orgB;

    protected Establishment $establishmentA;

    protected Establishment $establishmentB;

    protected Service $serviceA;

    protected Service $serviceB;

    protected Queue $queueA;

    protected Queue $queueB;

    protected Ticket $ticketA;

    protected Ticket $ticketB;

    protected User $admin;

    protected User $agentA;

    protected User $agentB;

    protected User $hostA;

    protected User $hostB;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Organisation A
        $this->orgA = Organization::create([
            'name' => 'CBAO Banque',
            'slug' => 'cbao-banque',
            'category' => 'banque',
            'address' => 'Place de l\'Indépendance',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->establishmentA = Establishment::create([
            'organization_id' => $this->orgA->id,
            'name' => 'Agence Kermel',
            'slug' => 'agence-kermel',
            'is_active' => true,
        ]);

        $this->serviceA = Service::create([
            'establishment_id' => $this->establishmentA->id,
            'name' => 'Opérations Caisses',
            'slug' => 'operations-caisses',
            'prefix' => 'C',
            'is_active' => true,
        ]);

        $this->queueA = Queue::create([
            'service_id' => $this->serviceA->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
        ]);

        $this->ticketA = Ticket::create([
            'queue_id' => $this->queueA->id,
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-ABCD',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        // 2. Organisation B (Distincte et isolée)
        $this->orgB = Organization::create([
            'name' => 'Banque de l\'Habitat du Sénégal',
            'slug' => 'bhs',
            'category' => 'banque',
            'address' => 'Boulevard Djily Mbaye',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->establishmentB = Establishment::create([
            'organization_id' => $this->orgB->id,
            'name' => 'Agence Almadies',
            'slug' => 'agence-almadies',
            'is_active' => true,
        ]);

        $this->serviceB = Service::create([
            'establishment_id' => $this->establishmentB->id,
            'name' => 'Crédits Immobiliers',
            'slug' => 'credits-immobiliers',
            'prefix' => 'H',
            'is_active' => true,
        ]);

        $this->queueB = Queue::create([
            'service_id' => $this->serviceB->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
        ]);

        $this->ticketB = Ticket::create([
            'queue_id' => $this->queueB->id,
            'number' => 'H01',
            'tracking_code' => 'AYWA-H01-WXYZ',
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
        ]);

        // 3. Utilisateurs avec rôles
        $this->admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@aywa.sn',
            'password' => bcrypt('password'),
            'role' => UserRole::ADMIN,
        ]);

        $this->agentA = User::create([
            'name' => 'Agent CBAO',
            'email' => 'agent.cbao@aywa.sn',
            'password' => bcrypt('password'),
            'role' => UserRole::AGENT,
            'organization_id' => $this->orgA->id,
            'establishment_id' => $this->establishmentA->id,
        ]);

        $this->agentB = User::create([
            'name' => 'Agent BHS',
            'email' => 'agent.bhs@aywa.sn',
            'password' => bcrypt('password'),
            'role' => UserRole::AGENT,
            'organization_id' => $this->orgB->id,
            'establishment_id' => $this->establishmentB->id,
        ]);

        $this->hostA = User::create([
            'name' => 'Hôte Kermel',
            'email' => 'hote.kermel@aywa.sn',
            'password' => bcrypt('password'),
            'role' => UserRole::HOST,
            'organization_id' => $this->orgA->id,
            'establishment_id' => $this->establishmentA->id,
        ]);

        $this->hostB = User::create([
            'name' => 'Hôte Almadies',
            'email' => 'hote.almadies@aywa.sn',
            'password' => bcrypt('password'),
            'role' => UserRole::HOST,
            'organization_id' => $this->orgB->id,
            'establishment_id' => $this->establishmentB->id,
        ]);

        // 4. Routes d'essais protégées par les autorisations
        Route::post('/test/auth/tickets/{ticketId}/call', function (string $ticketId) {
            $ticket = Ticket::findOrFail($ticketId);
            Gate::authorize('callNext', $ticket);

            return response()->json(['status' => 'called', 'ticket_id' => $ticket->id]);
        });

        Route::post('/test/auth/tickets/{ticketId}/checkin', function (string $ticketId) {
            $ticket = Ticket::findOrFail($ticketId);
            Gate::authorize('checkIn', $ticket);

            return response()->json(['status' => 'checked_in']);
        });

        Route::put('/test/auth/organizations/{orgId}', function (string $orgId) {
            $organization = Organization::findOrFail($orgId);
            Gate::authorize('update', $organization);

            return response()->json(['status' => 'updated']);
        });
    }

    /**
     * 6. Vérifie qu'un utilisateur autorisé (Agent de l'organisation) peut appeler le ticket.
     */
    public function test_authorized_agent_can_call_ticket_in_same_organization(): void
    {
        $response = $this->actingAs($this->agentA)
            ->postJson("/test/auth/tickets/{$this->ticketA->id}/call");

        $response->assertStatus(200);
        $response->assertJson(['status' => 'called']);
        $this->assertTrue(Gate::forUser($this->agentA)->allows('callNext', $this->ticketA));
    }

    /**
     * 7. Vérifie qu'un Hôte ne peut PAS appeler un ticket (réservé aux agents au guichet) -> 403 Forbidden.
     */
    public function test_host_cannot_call_tickets_and_receives_403(): void
    {
        $response = $this->actingAs($this->hostA)
            ->postJson("/test/auth/tickets/{$this->ticketA->id}/call");

        $response->assertStatus(403);
        $this->assertFalse(Gate::forUser($this->hostA)->allows('callNext', $this->ticketA));
    }

    /**
     * 8. Vérifie l'étanchéité multi-organisation : un Agent d'une autre organisation ne peut pas toucher aux tickets d'autrui.
     */
    public function test_agent_from_different_organization_is_denied_access(): void
    {
        // L'agent BHS tente d'appeler un ticket de la CBAO
        $response = $this->actingAs($this->agentB)
            ->postJson("/test/auth/tickets/{$this->ticketA->id}/call");

        $response->assertStatus(403);
        $this->assertFalse(Gate::forUser($this->agentB)->allows('callNext', $this->ticketA));
        $this->assertFalse(Gate::forUser($this->agentB)->allows('view', $this->ticketA));
    }

    /**
     * Vérifie que le scan / check-in est permis à l'Hôte du même établissement mais interdit à un Hôte tiers.
     */
    public function test_check_in_authorized_for_establishment_host_and_denied_for_others(): void
    {
        // Hôte de l'établissement A : autorisé
        $responseAllowed = $this->actingAs($this->hostA)
            ->postJson("/test/auth/tickets/{$this->ticketA->id}/checkin");
        $responseAllowed->assertStatus(200);

        // Hôte de l'établissement B : refusé avec 403
        $responseDenied = $this->actingAs($this->hostB)
            ->postJson("/test/auth/tickets/{$this->ticketA->id}/checkin");
        $responseDenied->assertStatus(403);
    }

    /**
     * 9. Vérifie qu'une tentative d'accès sans authentification est formellement refusée (403/401).
     */
    public function test_unauthenticated_request_is_denied(): void
    {
        $response = $this->postJson("/test/auth/tickets/{$this->ticketA->id}/call");

        $this->assertContains($response->getStatusCode(), [401, 403]);
    }

    /**
     * 10. Vérifie qu'un organization_id fourni par le client ne permet JAMAIS de contourner la Policy.
     */
    public function test_client_supplied_organization_id_cannot_bypass_policy(): void
    {
        // L'agent B injecte l'ID de l'organisation A dans la requête (URL query, header ou body)
        $response = $this->actingAs($this->agentB)
            ->putJson("/test/auth/organizations/{$this->orgA->id}", [
                'organization_id' => $this->orgA->id,
                'client_target_org' => $this->orgA->id,
            ]);

        // La Policy doit ignorer ces paramètres et se fonder strictement sur les relations DB du User -> 403
        $response->assertStatus(403);
        $this->assertFalse(Gate::forUser($this->agentB)->allows('update', $this->orgA));
    }

    /**
     * Vérifie la Policy sur les paramètres sensibles de file (QueueSettingPolicy).
     */
    public function test_queue_setting_policy_protects_sensitive_parameters(): void
    {
        $setting = QueueSetting::create([
            'queue_id' => $this->queueA->id,
            'presence_grace_period_seconds' => 120,
            'alert_threshold_approaching' => 5,
            'alert_threshold_preparing' => 3,
            'alert_threshold_imminent' => 1,
        ]);

        // Agent CBAO : autorisé à modifier les paramètres de sa file
        $this->assertTrue(Gate::forUser($this->agentA)->allows('update', $setting));

        // Hôte : INTERDIT de modifier les paramètres
        $this->assertFalse(Gate::forUser($this->hostA)->allows('update', $setting));

        // Agent BHS : INTERDIT de modifier les paramètres d'une autre organisation
        $this->assertFalse(Gate::forUser($this->agentB)->allows('update', $setting));
    }

    /**
     * Vérifie le fonctionnement des Gates transverses de l'application.
     */
    public function test_application_gates_enforce_role_boundaries(): void
    {
        // 1. Gate manage-platform (Super Admin uniquement)
        $this->assertTrue(Gate::forUser($this->admin)->allows('manage-platform'));
        $this->assertFalse(Gate::forUser($this->agentA)->allows('manage-platform'));
        $this->assertFalse(Gate::forUser($this->hostA)->allows('manage-platform'));

        // 2. Gate manage-own-organization
        $this->assertTrue(Gate::forUser($this->agentA)->allows('manage-own-organization', $this->orgA));
        $this->assertFalse(Gate::forUser($this->agentA)->allows('manage-own-organization', $this->orgB));

        // 3. Gate operate-counter (Agents uniquement)
        $this->assertTrue(Gate::forUser($this->agentA)->allows('operate-counter'));
        $this->assertFalse(Gate::forUser($this->hostA)->allows('operate-counter'));
    }
}
