<?php

namespace App\Providers\Modules;

use App\Models\Organization;
use App\Models\QueueSetting;
use App\Models\Ticket;
use App\Models\User;
use App\Policies\OrganizationPolicy;
use App\Policies\QueueSettingPolicy;
use App\Policies\TicketPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthorizationServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Amorce les Policies et Gates de sécurité de l'application.
     */
    public function boot(): void
    {
        // 1. Déclaration des Policies modèles
        Gate::policy(Ticket::class, TicketPolicy::class);
        Gate::policy(Organization::class, OrganizationPolicy::class);
        Gate::policy(QueueSetting::class, QueueSettingPolicy::class);

        // 2. Déclaration des Gates transverses de rôles et privilèges
        Gate::define('manage-platform', function (User $user): bool {
            return $user->isAdmin();
        });

        Gate::define('manage-own-organization', function (User $user, ?Organization $organization = null): bool {
            if ($user->isAdmin()) {
                return true;
            }

            if (! $user->isAgent() || empty($user->organization_id)) {
                return false;
            }

            if ($organization) {
                return $user->organization_id === $organization->id;
            }

            return true;
        });

        Gate::define('operate-counter', function (User $user): bool {
            return $user->isAdmin() || ($user->isAgent() && ! empty($user->organization_id));
        });

        Gate::define('host-desk', function (User $user): bool {
            return $user->isAdmin() || ($user->isHost() && ! empty($user->establishment_id)) || ($user->isAgent() && ! empty($user->organization_id));
        });
    }
}
