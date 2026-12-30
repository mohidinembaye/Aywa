<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Fournisseur de services central pour l'accès, l'authentification, les Gates, Policies et menus I4

namespace App\Providers\Modules;

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureSameOrganization;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\PersonalAccessToken;
use App\Models\Queue;
use App\Models\QueuePlan;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use App\Policies\EstablishmentPolicy;
use App\Policies\HostPolicy;
use App\Policies\OrganizationPolicy;
use App\Policies\QueuePlanPolicy;
use App\Policies\QueuePolicy;
use App\Policies\ServicePolicy;
use App\Policies\TicketPolicy;
use App\Support\MenuRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

/**
 * AccessServiceProvider - Point central d'initialisation de la sécurité d'AYWA pour l'Incrément I4.
 *
 * Découvert et enregistré automatiquement par ModuleServiceProvider.
 * Configure :
 * 1. L'authentification API par jeton Bearer (Sanctum compat).
 * 2. L'association des modèles Eloquent à leurs Policies.
 * 3. La définition des 4 Gates applicatives requises.
 * 4. L'enregistrement des alias de middlewares ('role' et 'same.org').
 * 5. L'alimentation dynamique du MenuRegistry pour les espaces Hôte, Agent et Admin.
 */
class AccessServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les liaisons de conteneur.
     */
    public function register(): void
    {
        // Enregistrements de dépendances et services applicatifs si nécessaire
    }

    /**
     * Démarre les services de sécurité et de navigation.
     */
    public function boot(): void
    {
        // 1. Enregistrement des alias de middlewares pour le routage
        $this->registerMiddlewareAliases();

        // 2. Configuration du pilote d'authentification API par jeton (Sanctum)
        $this->registerApiTokenGuard();

        // 3. Liaison explicite des Policies de sécurité
        $this->registerPolicies();

        // 4. Déclaration des Gates fondamentales du cahier des charges
        $this->registerGates();

        // 5. Inscription des entrées de navigation dans le MenuRegistry
        // IMPORTANT : fait dans boot() pour survivre à la commande `php artisan route:cache`
        $this->registerMenus();
    }

    /**
     * Enregistre les alias de middleware 'role' et 'same.org' auprès du routeur Laravel.
     */
    protected function registerMiddlewareAliases(): void
    {
        $router = $this->app['router'];

        // Alias 'role' pour filtrer par un ou plusieurs rôles (admin, agent, host)
        $router->aliasMiddleware('role', EnsureRole::class);

        // Alias 'same.org' pour cloisonner l'accès aux données de la même organisation
        $router->aliasMiddleware('same.org', EnsureSameOrganization::class);
    }

    /**
     * Configure la résolution de l'utilisateur authentifié pour le guard 'api' via Bearer token.
     */
    protected function registerApiTokenGuard(): void
    {
        Auth::viaRequest('api', function (Request $request) {
            // Extraction du jeton Bearer depuis l'en-tête Authorization
            $token = $request->bearerToken();
            if (empty($token)) {
                return null;
            }

            // Prise en charge du format standard Sanctum : ID|plainText ou plainText direct
            if (str_contains($token, '|')) {
                [$id, $plainToken] = explode('|', $token, 2);
            } else {
                $plainToken = $token;
            }

            // Calcul du hash SHA-256 du jeton secret
            $hashedToken = hash('sha256', $plainToken);

            // Recherche du jeton correspondant en base de données
            $accessToken = PersonalAccessToken::where('token', $hashedToken)->first();

            // Si le jeton n'existe pas en base, échec de l'authentification
            if (! $accessToken) {
                return null;
            }

            // Vérification de la date d'expiration si définie
            if ($accessToken->expires_at && $accessToken->expires_at->isPast()) {
                return null;
            }

            // Récupération de l'utilisateur associé au jeton
            $user = $accessToken->tokenable;

            // Si l'utilisateur n'existe plus ou est désactivé, refus immédiat
            if (! $user || ! $user->is_active) {
                return null;
            }

            // Mise à jour de l'horodatage de dernière utilisation pour audit
            $accessToken->forceFill(['last_used_at' => now()])->save();

            // Raccordement du jeton au modèle User
            if (method_exists($user, 'withAccessToken')) {
                $user->withAccessToken($accessToken);
            }

            return $user;
        });
    }

    /**
     * Lie les modèles Eloquent aux Policies correspondantes.
     */
    protected function registerPolicies(): void
    {
        Gate::policy(Service::class, ServicePolicy::class);
        Gate::policy(Queue::class, QueuePolicy::class);
        Gate::policy(Ticket::class, TicketPolicy::class);
        Gate::policy(QueuePlan::class, QueuePlanPolicy::class);
        Gate::policy(Establishment::class, EstablishmentPolicy::class);
        Gate::policy(Organization::class, OrganizationPolicy::class);
        Gate::policy(User::class, HostPolicy::class);
    }

    /**
     * Déclare les quatre Gates applicatives imposées par le cahier des charges.
     */
    protected function registerGates(): void
    {
        // 1. Gate manage-platform : réservée exclusivement à l'administrateur
        Gate::define('manage-platform', function (User $user): bool {
            return $user->isAdmin() && $user->is_active;
        });

        // 2. Gate manage-own-organization : réservée à l'agent pour piloter son organisation
        Gate::define('manage-own-organization', function (User $user): bool {
            return $user->isAgent() && $user->is_active && ! empty($user->organization_id);
        });

        // 3. Gate view-queue : accessible à l'hôte et à l'agent dans leur périmètre respectif
        Gate::define('view-queue', function (User $user, ?Queue $queue = null): bool {
            if (! $user->is_active) {
                return false;
            }

            if ($user->isAdmin()) {
                return true;
            }

            // Si une file spécifique est transmise, vérification via la Policy
            if ($queue !== null) {
                return app(QueuePolicy::class)->view($user, $queue);
            }

            // Sans file spécifique, l'agent et l'hôte ont tous deux le droit général de visualiser des files
            return $user->isAgent() || $user->isHost();
        });

        // 4. Gate check-in-ticket : accessible uniquement à l'hôte et à l'agent pour valider l'arrivée d'un usager
        Gate::define('check-in-ticket', function (User $user, ?Ticket $ticket = null): bool {
            if (! $user->is_active) {
                return false;
            }

            // Si un ticket spécifique est passé, contrôle par la Policy Ticket
            if ($ticket !== null) {
                return app(TicketPolicy::class)->checkIn($user, $ticket);
            }

            return $user->isAgent() || $user->isHost();
        });
    }

    /**
     * Enregistre les éléments de navigation dans le MenuRegistry.
     */
    protected function registerMenus(): void
    {
        if (! $this->app->bound(MenuRegistry::class)) {
            return;
        }

        $registry = $this->app->make(MenuRegistry::class);

        // ==========================================
        // 1. ESPACE AGENT (Menu du prototype initial)
        // ==========================================
        $registry->register('agent', [
            'key' => 'dashboard',
            'label' => 'Tableau de bord',
            'url' => '/agent/dashboard',
            'icon' => 'ri-dashboard-3-line',
            'order' => 10,
            'active_routes' => ['agent.dashboard'],
        ]);

        $registry->register('agent', [
            'key' => 'tickets',
            'label' => 'Guichet & Tickets',
            'route' => 'agent.tickets.index',
            'icon' => 'ri-ticket-line',
            'order' => 20,
            'active_routes' => ['agent.tickets.*'],
        ]);

        $registry->register('agent', [
            'key' => 'checkin',
            'label' => 'Pointage QR',
            'route' => 'tickets.checkin.scan',
            'icon' => 'ri-qr-scan-line',
            'order' => 25,
            'active_routes' => ['tickets.checkin.*'],
        ]);

        $registry->register('agent', [
            'key' => 'establishments',
            'label' => 'Établissements',
            'url' => '/agent/establishments',
            'icon' => 'ri-building-line',
            'order' => 40,
            'active_routes' => ['agent.establishments.*'],
        ]);

        $registry->register('agent', [
            'key' => 'services',
            'label' => 'Services',
            'url' => '/agent/services',
            'icon' => 'ri-customer-service-line',
            'order' => 50,
            'active_routes' => ['agent.services.*'],
        ]);

        $registry->register('agent', [
            'key' => 'hosts',
            'label' => 'Hôtes',
            'url' => '/agent/hosts',
            'icon' => 'ri-user-shared-line',
            'order' => 60,
            'active_routes' => ['agent.hosts.*'],
        ]);

        $registry->register('agent', [
            'key' => 'planning',
            'label' => 'Planification',
            'url' => '/agent/planning',
            'icon' => 'ri-calendar-schedule-line',
            'order' => 80,
            'active_routes' => ['agent.planning.*'],
        ]);

        $registry->register('agent', [
            'key' => 'statistics',
            'label' => 'Statistiques',
            'route' => 'agent.statistics',
            'icon' => 'ri-pulse-line',
            'order' => 85,
            'active_routes' => ['agent.statistics'],
        ]);

        $registry->register('agent', [
            'key' => 'settings',
            'label' => 'Paramètres',
            'url' => '/agent/settings',
            'icon' => 'ri-settings-3-line',
            'order' => 90,
            'active_routes' => ['agent.settings.*'],
        ]);

        // ==========================================
        // 2. ESPACE HÔTE
        // ==========================================
        $registry->register('host', [
            'key' => 'queue_status',
            'label' => 'État de la file',
            'url' => '/host/queue',
            'icon' => 'ri-list-check',
            'order' => 10,
            'permission' => 'view-queue',
            'active_routes' => ['host.queue', 'host.dashboard'],
        ]);

        $registry->register('host', [
            'key' => 'onsite_tickets',
            'label' => 'Ticket sur place',
            'route' => 'host.tickets.create',
            'icon' => 'ri-ticket-line',
            'order' => 3,
            'permission' => 'view-queue',
            'active_routes' => ['host.tickets.*'],
        ]);

        $registry->register('host', [
            'key' => 'checkin',
            'label' => 'Pointage QR',
            'route' => 'tickets.checkin.scan',
            'icon' => 'ri-qr-scan-line',
            'order' => 20,
            'permission' => 'check-in-ticket',
            'active_routes' => ['tickets.checkin.*'],
        ]);

        // ==========================================
        // 3. ESPACE ADMIN (Plateforme)
        // ==========================================
        $registry->register('admin', [
            'key' => 'organizations',
            'label' => 'Organisations',
            'url' => '/admin/organizations',
            'icon' => 'ri-building-4-line',
            'order' => 20,
            'permission' => 'manage-platform',
            'active_routes' => ['admin.organizations.*'],
        ]);

        $registry->register('admin', [
            'key' => 'agents',
            'label' => 'Agents',
            'url' => '/admin/agents',
            'icon' => 'ri-shield-user-line',
            'order' => 30,
            'permission' => 'manage-platform',
            'active_routes' => ['admin.agents.*'],
        ]);
    }
}
