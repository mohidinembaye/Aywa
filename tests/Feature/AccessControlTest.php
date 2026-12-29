<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Suite complète de tests pour l'authentification, les rôles, les Policies et l'isolation multi-tenant

namespace Tests\Feature;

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
use App\Support\MenuRegistry;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $orgA;

    protected Organization $orgB;

    protected Establishment $estA;

    protected Establishment $estB;

    protected Service $serviceA;

    protected Service $serviceB;

    protected Queue $queueA;

    protected Queue $queueB;

    protected User $adminUser;

    protected User $agentA;

    protected User $agentB;

    protected User $hostA;

    protected User $hostB;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Création de l'Organisation A (Banque) et ses ressources
        $this->orgA = Organization::create([
            'name' => 'Banque Horizon',
            'slug' => 'banque-horizon',
            'category' => 'bank',
            'address' => 'Plateau, Dakar',
            'is_active' => true,
        ]);

        $this->estA = Establishment::create([
            'organization_id' => $this->orgA->id,
            'name' => 'Agence Plateau',
            'slug' => 'agence-plateau',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->serviceA = Service::create([
            'establishment_id' => $this->estA->id,
            'name' => 'Caisse Rapide',
            'slug' => 'caisse-rapide',
            'prefix' => 'C',
            'default_duration_minutes' => 5,
            'is_active' => true,
        ]);

        $this->queueA = Queue::create([
            'service_id' => $this->serviceA->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
        ]);

        // 2. Création de l'Organisation B (Clinique) et ses ressources
        $this->orgB = Organization::create([
            'name' => 'Clinique Horizon',
            'slug' => 'clinique-horizon',
            'category' => 'health',
            'address' => 'Fann, Dakar',
            'is_active' => true,
        ]);

        $this->estB = Establishment::create([
            'organization_id' => $this->orgB->id,
            'name' => 'Clinique Fann',
            'slug' => 'clinique-fann',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->serviceB = Service::create([
            'establishment_id' => $this->estB->id,
            'name' => 'Consultation Pédiatrie',
            'slug' => 'consultation-pediatrie',
            'prefix' => 'M',
            'default_duration_minutes' => 15,
            'is_active' => true,
        ]);

        $this->queueB = Queue::create([
            'service_id' => $this->serviceB->id,
            'date' => Carbon::today('UTC')->toDateString(),
            'status' => 'open',
        ]);

        // 3. Création des comptes utilisateurs de tests
        $this->adminUser = User::create([
            'name' => 'Admin AYWA',
            'email' => 'admin@aywa.test',
            'password' => Hash::make('password123'),
            'role' => UserRole::ADMIN,
            'is_active' => true,
        ]);

        $this->agentA = User::create([
            'name' => 'Agent Banque',
            'email' => 'agent.a@horizon.test',
            'password' => Hash::make('password123'),
            'role' => UserRole::AGENT,
            'organization_id' => $this->orgA->id,
            'establishment_id' => $this->estA->id,
            'is_active' => true,
        ]);

        $this->agentB = User::create([
            'name' => 'Agent Clinique',
            'email' => 'agent.b@clinique.test',
            'password' => Hash::make('password123'),
            'role' => UserRole::AGENT,
            'organization_id' => $this->orgB->id,
            'establishment_id' => $this->estB->id,
            'is_active' => true,
        ]);

        $this->hostA = User::create([
            'name' => 'Hôte Plateau',
            'email' => 'host.a@horizon.test',
            'password' => Hash::make('password123'),
            'role' => UserRole::HOST,
            'organization_id' => $this->orgA->id,
            'establishment_id' => $this->estA->id,
            'is_active' => true,
        ]);

        $this->hostB = User::create([
            'name' => 'Hôte Fann',
            'email' => 'host.b@clinique.test',
            'password' => Hash::make('password123'),
            'role' => UserRole::HOST,
            'organization_id' => $this->orgB->id,
            'establishment_id' => $this->estB->id,
            'is_active' => true,
        ]);
    }

    /**
     * Test 1 : Connexion Web avec identifiants valides redirige vers le bon tableau de bord.
     */
    public function test_web_login_successful_and_redirects_by_role(): void
    {
        // Test connexion Admin -> /admin/dashboard
        $responseAdmin = $this->post(route('login.post'), [
            'email' => 'admin@aywa.test',
            'password' => 'password123',
        ]);
        $responseAdmin->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->adminUser);

        // Déconnexion
        $this->post(route('logout'));
        $this->assertGuest();

        // Test connexion Agent -> /agent/dashboard
        $responseAgent = $this->post(route('login.post'), [
            'email' => 'agent.a@horizon.test',
            'password' => 'password123',
        ]);
        $responseAgent->assertRedirect(route('agent.dashboard'));
        $this->assertAuthenticatedAs($this->agentA);

        $this->post(route('logout'));

        // Test connexion Hôte -> /host/dashboard
        $responseHost = $this->post(route('login.post'), [
            'email' => 'host.a@horizon.test',
            'password' => 'password123',
        ]);
        $responseHost->assertRedirect(route('host.dashboard'));
        $this->assertAuthenticatedAs($this->hostA);
    }

    /**
     * Test 2 : Échec de connexion avec mot de passe invalide.
     */
    public function test_web_login_fails_with_invalid_credentials(): void
    {
        $response = $this->post(route('login.post'), [
            'email' => 'admin@aywa.test',
            'password' => 'mauvais_mot_de_passe',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test 3 : Refus de connexion d'un compte désactivé (is_active = false).
     */
    public function test_inactive_user_cannot_login(): void
    {
        $inactiveUser = User::create([
            'name' => 'Utilisateur Inactif',
            'email' => 'inactif@aywa.test',
            'password' => Hash::make('password123'),
            'role' => UserRole::AGENT,
            'organization_id' => $this->orgA->id,
            'is_active' => false,
        ]);

        $response = $this->post(route('login.post'), [
            'email' => 'inactif@aywa.test',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test 4 : Connexion API par jeton Bearer (Sanctum) renvoie 200, un token et le profil.
     */
    public function test_api_login_returns_token_and_user_profile(): void
    {
        $response = $this->postJson(route('api.v1.auth.login'), [
            'email' => 'agent.a@horizon.test',
            'password' => 'password123',
            'device_name' => 'phpunit-client',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'token_type',
                'access_token',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'role',
                    'organization_id',
                ],
            ]);

        // Vérification de sécurité : le mot de passe n'est jamais présent dans la réponse JSON
        $this->assertArrayNotHasKey('password', $response->json('user'));
    }

    /**
     * Test 5 : Rejet 401 sur API sans jeton, avec jeton invalide ou expiré.
     */
    public function test_api_returns_401_when_unauthenticated_or_invalid_token(): void
    {
        // 1. Sans en-tête d'autorisation
        $responseNoToken = $this->getJson(route('api.v1.auth.user'));
        $responseNoToken->assertStatus(401);

        // 2. Avec faux jeton
        $responseBadToken = $this->withHeader('Authorization', 'Bearer token_inconnu_xyz')
            ->getJson(route('api.v1.auth.user'));
        $responseBadToken->assertStatus(401);

        // 3. Avec jeton expiré
        $tokenResult = $this->agentA->createToken('test-expire', ['*'], now()->subHour());
        $responseExpired = $this->withHeader('Authorization', 'Bearer '.$tokenResult->plainTextToken)
            ->getJson(route('api.v1.auth.user'));
        $responseExpired->assertStatus(401);
    }

    /**
     * Test 6 : Déconnexion API révoque correctement le jeton.
     */
    public function test_api_logout_revokes_current_token(): void
    {
        $tokenResult = $this->agentA->createToken('temp-token');

        $response = $this->withHeader('Authorization', 'Bearer '.$tokenResult->plainTextToken)
            ->postJson(route('api.v1.auth.logout'));

        $response->assertStatus(200);

        // Vérification que le token a bien été supprimé de la base de données
        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $tokenResult->accessToken->id,
        ]);
    }

    /**
     * Test 7 : Contrôle des rôles - Un Agent tentant d'accéder aux pages Admin reçoit 403 Forbidden.
     */
    public function test_agent_cannot_access_admin_space_and_gets_403(): void
    {
        $response = $this->actingAs($this->agentA)
            ->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    /**
     * Test 8 : Contrôle des rôles - Un Hôte tentant d'accéder aux pages Agent ou Admin reçoit 403.
     */
    public function test_host_cannot_access_agent_or_admin_space_and_gets_403(): void
    {
        // Hôte sur tableau de bord Agent -> 403
        $responseAgent = $this->actingAs($this->hostA)
            ->get(route('agent.dashboard'));
        $responseAgent->assertStatus(403);

        // Hôte sur gestion des services Agent -> 403
        $responseServices = $this->actingAs($this->hostA)
            ->get(route('agent.services.index'));
        $responseServices->assertStatus(403);

        // Hôte sur espace Admin -> 403
        $responseAdmin = $this->actingAs($this->hostA)
            ->get(route('admin.dashboard'));
        $responseAdmin->assertStatus(403);
    }

    /**
     * Test 9 : Isolation Multi-tenant - L'agent de la Banque A ne voit pas et ne modifie pas les données de la Clinique B (403).
     */
    public function test_agent_of_org_a_cannot_access_or_modify_resources_of_org_b(): void
    {
        // Tentative de modification d'un établissement d'une autre organisation
        $responseEst = $this->actingAs($this->agentA)
            ->get(route('agent.establishments.edit', $this->estB));
        $responseEst->assertStatus(403);

        // Tentative d'édition d'un service d'une autre organisation
        $responseSrv = $this->actingAs($this->agentA)
            ->get(route('agent.services.edit', $this->serviceB));
        $responseSrv->assertStatus(403);

        // Tentative de suppression d'un plan hebdomadaire appartenant à la Clinique B
        $planB = QueuePlan::create([
            'service_id' => $this->serviceB->id,
            'day_of_week' => 1,
            'opens_at' => '08:00',
            'closes_at' => '17:00',
        ]);

        $responsePlan = $this->actingAs($this->agentA)
            ->delete(route('agent.planning.plans.delete', $planB));
        $responsePlan->assertStatus(403);
    }

    /**
     * Test 10 : Isolation de création - Un Agent ne peut pas créer d'hôte ou de service rattaché à une autre organisation.
     */
    public function test_agent_cannot_create_host_or_service_in_another_organization(): void
    {
        // L'Agent A essaie de créer un hôte dans l'établissement de la Clinique B
        $response = $this->actingAs($this->agentA)
            ->post(route('agent.hosts.store'), [
                'name' => 'Hôte Espion',
                'email' => 'espion@infiltre.test',
                'password' => 'secret1234',
                'establishment_id' => $this->estB->id, // Établissement de l'Organisation B
            ]);

        $response->assertStatus(403);
    }

    /**
     * Test 11 : Condition de passage I4 - L'Hôte reçoit STRICTEMENT 403 sur :
     * appeler (callNext), commencer (startServing), terminer (completeServing) et absent (markAbsent).
     */
    public function test_host_receives_403_on_call_start_complete_and_absent(): void
    {
        // Création d'un ticket de test dans la file de l'établissement de l'hôte
        $ticket = Ticket::create([
            'queue_id' => $this->queueA->id,
            'number' => 'C01',
            'tracking_code' => 'AYWA-C01-'.Str::random(4),
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => now(),
        ]);

        // 1. Tentative d'appel -> 403
        $this->actingAs($this->hostA)
            ->post(route('host.tickets.call', $ticket))
            ->assertStatus(403);

        // 2. Tentative de démarrage prise en charge -> 403
        $this->actingAs($this->hostA)
            ->post(route('host.tickets.start', $ticket))
            ->assertStatus(403);

        // 3. Tentative de clôture/terminer -> 403
        $this->actingAs($this->hostA)
            ->post(route('host.tickets.complete', $ticket))
            ->assertStatus(403);

        // 4. Tentative de marquer absent -> 403
        $this->actingAs($this->hostA)
            ->post(route('host.tickets.absent', $ticket))
            ->assertStatus(403);
    }

    /**
     * Test 12 : L'Hôte est autorisé à valider la présence (check-in) de son établissement, mais interdit sur un autre.
     */
    public function test_host_can_checkin_own_establishment_ticket_but_forbidden_on_others(): void
    {
        // Ticket dans son établissement A
        $ticketA = Ticket::create([
            'queue_id' => $this->queueA->id,
            'number' => 'C02',
            'tracking_code' => 'AYWA-C02-'.Str::random(4),
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => now(),
        ]);

        // Ticket dans l'établissement B
        $ticketB = Ticket::create([
            'queue_id' => $this->queueB->id,
            'number' => 'M01',
            'tracking_code' => 'AYWA-M01-'.Str::random(4),
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => now(),
        ]);

        // Check-in réussi sur son établissement
        $responseSuccess = $this->actingAs($this->hostA)
            ->post(route('host.tickets.check-in', $ticketA));
        $responseSuccess->assertRedirect();
        $this->assertNotNull($ticketA->fresh()->checked_in_at);

        // Check-in refusé 403 sur un ticket d'un autre établissement
        $responseForbidden = $this->actingAs($this->hostA)
            ->post(route('host.tickets.check-in', $ticketB));
        $responseForbidden->assertStatus(403);
    }

    /**
     * Test 13 : Validation unitaire des 4 Gates imposées.
     */
    public function test_gates_matrix_definitions(): void
    {
        // 1. Gate manage-platform
        $this->assertTrue(Gate::forUser($this->adminUser)->allows('manage-platform'));
        $this->assertFalse(Gate::forUser($this->agentA)->allows('manage-platform'));
        $this->assertFalse(Gate::forUser($this->hostA)->allows('manage-platform'));

        // 2. Gate manage-own-organization
        $this->assertTrue(Gate::forUser($this->agentA)->allows('manage-own-organization'));
        $this->assertFalse(Gate::forUser($this->hostA)->allows('manage-own-organization'));

        // 3. Gate view-queue
        $this->assertTrue(Gate::forUser($this->adminUser)->allows('view-queue', $this->queueA));
        $this->assertTrue(Gate::forUser($this->agentA)->allows('view-queue', $this->queueA));
        $this->assertFalse(Gate::forUser($this->agentA)->allows('view-queue', $this->queueB));
        $this->assertTrue(Gate::forUser($this->hostA)->allows('view-queue', $this->queueA));
        $this->assertFalse(Gate::forUser($this->hostA)->allows('view-queue', $this->queueB));

        // 4. Gate check-in-ticket
        $ticketA = Ticket::create([
            'queue_id' => $this->queueA->id,
            'number' => 'C99',
            'tracking_code' => 'AYWA-C99-'.Str::random(4),
            'source' => TicketSource::ONLINE,
            'status' => TicketStatus::WAITING,
            'joined_at' => now(),
        ]);

        $this->assertTrue(Gate::forUser($this->agentA)->allows('check-in-ticket', $ticketA));
        $this->assertTrue(Gate::forUser($this->hostA)->allows('check-in-ticket', $ticketA));
        $this->assertFalse(Gate::forUser($this->agentB)->allows('check-in-ticket', $ticketA));
        $this->assertFalse(Gate::forUser($this->hostB)->allows('check-in-ticket', $ticketA));
    }

    /**
     * Test 14 : MenuRegistry isole correctement les sections et s'enrichit dynamiquement.
     */
    public function test_menu_registry_isolation_and_dynamic_registration(): void
    {
        $registry = app(MenuRegistry::class);

        $agentMenus = $registry->get('agent');
        $this->assertNotEmpty($agentMenus);
        $agentKeys = array_column($agentMenus, 'key');
        $this->assertContains('dashboard', $agentKeys);
        $this->assertContains('tickets', $agentKeys);
        $this->assertContains('establishments', $agentKeys);
        $this->assertContains('services', $agentKeys);
        $this->assertContains('hosts', $agentKeys);
        $this->assertContains('agents', $agentKeys);
        $this->assertContains('planning', $agentKeys);
        $this->assertContains('settings', $agentKeys);

        $hostMenus = $registry->get('host');
        $this->assertNotEmpty($hostMenus);
        $hostKeys = array_column($hostMenus, 'key');
        $this->assertContains('onsite_tickets', $hostKeys);
        $this->assertContains('queue_status', $hostKeys);

        $adminMenus = $registry->get('admin');
        $this->assertNotEmpty($adminMenus);
        $adminKeys = array_column($adminMenus, 'key');
        $this->assertContains('dashboard', $adminKeys);
        $this->assertContains('organizations', $adminKeys);
        $this->assertContains('agents', $adminKeys);

        // Simulation d'une injection de menu par un incrément futur (I5)
        $registry->register('host', [
            'key' => 'take_ticket',
            'label' => 'Prendre un ticket',
            'url' => '/host/take-ticket',
            'order' => 20,
        ]);

        $updatedHostMenus = $registry->get('host');
        $updatedHostKeys = array_column($updatedHostMenus, 'key');
        $this->assertContains('take_ticket', $updatedHostKeys);
    }

    /**
     * Test 15 : Non-régression - Les routes publiques d'AYWA restent accessibles sans authentification (200).
     */
    public function test_public_routes_remain_accessible_without_authentication(): void
    {
        // 1. Page d'accueil publique
        $this->get('/')->assertStatus(200);

        // 2. Catalogue public
        $this->get('/catalog')->assertStatus(200);

        // 3. Health check
        $this->get('/health')->assertStatus(200);

        // 4. API publique des organisations
        $this->getJson('/api/v1/organizations')->assertStatus(200);
    }
}
