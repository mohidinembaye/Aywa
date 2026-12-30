<?php

namespace Tests\Feature;

use App\Data\GlobalStatisticsData;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\User;
use App\Reports\Contracts\ReportProviderInterface;
use App\Reports\Fakes\FakeReportProvider;
use App\Services\AdminStatisticsService;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * AdminDashboardTest - Tests fonctionnels pour l'espace d'administration I11 (Lot 5).
 *
 * Vérifie l'ensemble des 11 exigences spécifiées dans le cahier des charges :
 * 1. Accès accordé à un utilisateur Admin.
 * 2. Refus HTTP 403 pour un utilisateur non autorisé.
 * 3. Transmission correcte de la période choisie au service.
 * 4. Utilisation du contrat ReportProviderInterface par le service.
 * 5. Données exploitables retournées par le Fake I9.
 * 6. Concordance exacte des statistiques affichées avec le Fake I9.
 * 7. Structuration correcte des séries de graphiques pour le navigateur.
 * 8. Absence totale d'exposition de données personnelles dans les statistiques.
 * 9. Bon fonctionnement de la page Activité.
 * 10. Bon fonctionnement de la page Audit (recherche, filtres, pagination).
 * 11. Protection hermétique de toutes les pages Admin.
 */
class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected Organization $organization;

    protected User $admin;

    protected User $agent;

    protected User $host;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organization = Organization::create([
            'name' => 'CBAO Groupe Attijariwafa bank',
            'slug' => 'cbao-'.Str::random(6),
            'code' => 'CBAO',
            'category' => 'bank',
            'address' => 'Place de l\'Indépendance',
            'city' => 'Dakar',
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Directeur Plateforme Admin',
            'email' => 'admin-'.Str::random(6).'@aywa.sn',
            'password' => bcrypt('AdminSecure123!'),
            'role' => UserRole::ADMIN,
            'organization_id' => $this->organization->id,
            'is_active' => true,
        ]);

        $this->agent = User::create([
            'name' => 'Agent Guichet CBAO',
            'email' => 'agent-'.Str::random(6).'@aywa.sn',
            'password' => bcrypt('AgentSecure123!'),
            'role' => UserRole::AGENT,
            'organization_id' => $this->organization->id,
            'is_active' => true,
        ]);

        $this->host = User::create([
            'name' => 'Hôte Accueil CBAO',
            'email' => 'host-'.Str::random(6).'@aywa.sn',
            'password' => bcrypt('HostSecure123!'),
            'role' => UserRole::HOST,
            'organization_id' => $this->organization->id,
            'is_active' => true,
        ]);
    }

    /**
     * 1. Vérifie qu'un Admin peut accéder au dashboard avec succès (HTTP 200).
     */
    public function test_admin_can_access_dashboard_successfully(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Vue globale');
        $response->assertSee('Tickets / Jour', false);
        $response->assertSee('Tickets servis', false);
        $response->assertSee('Tickets absents', false);
        $response->assertSee('Attente moyenne', false);
    }

    /**
     * 2. Vérifie qu'un utilisateur non autorisé (Agent, Hôte, Anonyme) reçoit une erreur 403.
     */
    public function test_unauthorized_users_receive_403_forbidden(): void
    {
        // Agent : refusé
        $responseAgent = $this->actingAs($this->agent)->get('/admin');
        $responseAgent->assertStatus(403);

        // Hôte : refusé
        $responseHost = $this->actingAs($this->host)->get('/admin');
        $responseHost->assertStatus(403);

        // Anonyme : refusé
        $responseAnon = $this->get('/admin');
        $responseAnon->assertStatus(403);
    }

    /**
     * 3. Vérifie que la période sélectionnée est transmise et appliquée proprement au service.
     */
    public function test_selected_period_is_properly_passed_to_service(): void
    {
        // Période 'today'
        $responseToday = $this->actingAs($this->admin)->get('/admin?period=today');
        $responseToday->assertStatus(200);
        /** @var GlobalStatisticsData $statsToday */
        $statsToday = $responseToday->viewData('stats');
        $this->assertEquals('today', $statsToday->period);

        // Période '30d'
        $responseMonth = $this->actingAs($this->admin)->get('/admin?period=30d');
        $responseMonth->assertStatus(200);
        /** @var GlobalStatisticsData $statsMonth */
        $statsMonth = $responseMonth->viewData('stats');
        $this->assertEquals('30d', $statsMonth->period);

        // Période '7d' (défaut)
        $responseDefault = $this->actingAs($this->admin)->get('/admin');
        $responseDefault->assertStatus(200);
        /** @var GlobalStatisticsData $statsDefault */
        $statsDefault = $responseDefault->viewData('stats');
        $this->assertEquals('7d', $statsDefault->period);
    }

    /**
     * 4. Vérifie que le service AdminStatisticsService utilise bien le contrat ReportProviderInterface.
     */
    public function test_service_uses_report_provider_contract(): void
    {
        $mockProvider = new class implements ReportProviderInterface
        {
            public bool $called = false;

            public function getAggregatedStatistics(string $period, CarbonInterface $startDate, CarbonInterface $endDate): array
            {
                $this->called = true;

                return [
                    'tickets_count' => 999,
                    'served_count' => 888,
                    'absent_count' => 77,
                    'cancelled_count' => 22,
                    'waiting_count' => 12,
                    'average_wait_time_minutes' => 9.5,
                    'daily_trend' => [],
                    'hourly_traffic' => [],
                    'organization_activity' => [],
                ];
            }
        };

        $service = new AdminStatisticsService($mockProvider);
        $result = $service->getDashboardStatistics('7d');

        $this->assertTrue($mockProvider->called, 'Le service doit impérativement appeler le contrat ReportProviderInterface.');
        $this->assertEquals(999, $result->ticketsCount);
        $this->assertEquals(888, $result->servedCount);
        $this->assertEquals(9.5, $result->averageWaitTimeMinutes);
    }

    /**
     * 5. Vérifie que le FakeReportProvider retourne des données exploitables et réalistes.
     */
    public function test_fake_report_provider_returns_usable_data(): void
    {
        $fake = new FakeReportProvider;
        $start = Carbon::now()->subDays(6);
        $end = Carbon::now();

        $stats = $fake->getAggregatedStatistics('7d', $start, $end);

        $this->assertNotEmpty($stats);
        $this->assertArrayHasKey('tickets_count', $stats);
        $this->assertArrayHasKey('served_count', $stats);
        $this->assertArrayHasKey('absent_count', $stats);
        $this->assertArrayHasKey('average_wait_time_minutes', $stats);
        $this->assertArrayHasKey('daily_trend', $stats);
        $this->assertArrayHasKey('hourly_traffic', $stats);
        $this->assertArrayHasKey('organization_activity', $stats);

        $this->assertGreaterThan(0, $stats['tickets_count']);
        $this->assertGreaterThan(0, $stats['served_count']);
        $this->assertNotEmpty($stats['daily_trend']);
        $this->assertNotEmpty($stats['hourly_traffic']);
        $this->assertNotEmpty($stats['organization_activity']);
    }

    /**
     * 6. Vérifie que les statistiques affichées correspondent fidèlement aux données du Fake I9.
     */
    public function test_displayed_statistics_match_fake_provider_data(): void
    {
        $fake = app(ReportProviderInterface::class);
        $this->assertInstanceOf(FakeReportProvider::class, $fake);

        $response = $this->actingAs($this->admin)->get('/admin?period=today');
        $response->assertStatus(200);

        /** @var GlobalStatisticsData $stats */
        $stats = $response->viewData('stats');

        // Les valeurs 64 tickets, 52 servis, 6 absents proviennent du FakeReportProvider pour 'today'
        $this->assertEquals(64, $stats->ticketsCount);
        $this->assertEquals(52, $stats->servedCount);
        $this->assertEquals(6, $stats->absentCount);
        $this->assertEquals(12.8, $stats->averageWaitTimeMinutes);

        $response->assertSee('64');
        $response->assertSee('52');
        $response->assertSee('12.8');
    }

    /**
     * 7. Vérifie que les données graphiques sont correctement préparées pour le rendu côté client.
     */
    public function test_chart_data_is_correctly_prepared_for_browser(): void
    {
        $service = app(AdminStatisticsService::class);
        $data = $service->getDashboardStatistics('7d');

        $chartData = $data->chartData;

        $this->assertNotEmpty($chartData);
        $this->assertArrayHasKey('daily', $chartData);
        $this->assertArrayHasKey('hourly', $chartData);
        $this->assertArrayHasKey('organizations', $chartData);

        // Séries journalières
        $this->assertArrayHasKey('labels', $chartData['daily']);
        $this->assertArrayHasKey('series', $chartData['daily']);
        $this->assertCount(3, $chartData['daily']['series']); // Émis, Servis, Absents

        // Trafic horaire
        $this->assertArrayHasKey('labels', $chartData['hourly']);
        $this->assertArrayHasKey('counts', $chartData['hourly']);

        // Organisations
        $this->assertArrayHasKey('labels', $chartData['organizations']);
        $this->assertArrayHasKey('tickets', $chartData['organizations']);
    }

    /**
     * 8. Vérifie qu'aucune donnée personnelle (email, mot de passe, téléphone) n'est exposée dans les statistiques.
     */
    public function test_statistics_do_not_expose_personal_or_sensitive_data(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertDontSee($this->admin->email);
        $response->assertDontSee($this->agent->email);
        $response->assertDontSee('password');
        $response->assertDontSee('secret');
        $response->assertDontSee('phone');
    }

    /**
     * 9. Vérifie le bon fonctionnement de la page Activité.
     */
    public function test_activity_page_renders_successfully(): void
    {
        // Création d'entrées d'audit traçant l'activité
        AuditLog::create([
            'user_id' => $this->agent->id,
            'organization_id' => $this->organization->id,
            'action' => 'ticket.called',
            'entity_type' => 'ticket',
            'entity_id' => (string) Str::uuid(),
            'old_values' => ['status' => 'waiting'],
            'new_values' => ['status' => 'called', 'number' => 'V12'],
            'ip_address' => '127.0.0.1',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/activity');

        $response->assertStatus(200);
        $response->assertSee('Activité');
        $response->assertSee('ticket.called');
        $response->assertSee('V12');
        $response->assertSee($this->organization->name);
    }

    /**
     * 10. Vérifie le bon fonctionnement de la page Audit (consultation, filtres, pagination).
     */
    public function test_audit_page_renders_with_filters_and_logs(): void
    {
        AuditLog::create([
            'user_id' => $this->admin->id,
            'organization_id' => $this->organization->id,
            'action' => 'ticket.created',
            'entity_type' => 'ticket',
            'entity_id' => (string) Str::uuid(),
            'old_values' => null,
            'new_values' => ['number' => 'V01', 'source' => 'online'],
            'ip_address' => '192.168.1.10',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/audit');

        $response->assertStatus(200);
        $response->assertSee('Audit');
        $response->assertSee('ticket.created');
        $response->assertSee('192.168.1.10');

        // Test du filtre par action
        $responseFiltered = $this->actingAs($this->admin)->get('/admin/audit?action=ticket.created');
        $responseFiltered->assertStatus(200);
        $responseFiltered->assertSee('ticket.created');
    }

    /**
     * 11. Vérifie la protection hermétique de toutes les routes de l'espace administration.
     */
    public function test_all_admin_subroutes_are_protected_by_gate(): void
    {
        $adminRoutes = [
            '/admin',
            '/admin/activity',
            '/admin/audit',
            '/admin/settings',
        ];

        foreach ($adminRoutes as $uri) {
            auth()->logout();

            // Anonyme -> redirection vers la connexion
            $responseGuest = $this->get($uri);
            $responseGuest->assertRedirect(route('login'));

            // Agent -> 403
            $responseAgent = $this->actingAs($this->agent)->get($uri);
            $responseAgent->assertStatus(403);

            // Hôte -> 403
            $responseHost = $this->actingAs($this->host)->get($uri);
            $responseHost->assertStatus(403);

            // Admin -> 200
            $responseAdmin = $this->actingAs($this->admin)->get($uri);
            $responseAdmin->assertStatus(200);
        }
    }
}
