<?php

namespace App\Providers\Modules;

use App\Reports\Contracts\ReportProviderInterface;
use App\Reports\Fakes\FakeReportProvider;
use App\Support\MenuRegistry;
use Illuminate\Support\ServiceProvider;

/**
 * AdminServiceProvider - Fournisseur de services pour l'espace d'administration I11.
 *
 * Découvert et amorcé automatiquement par App\Providers\ModuleServiceProvider.
 * Lie le contrat de rapport ReportProviderInterface à son implémentation temporaire FakeReportProvider
 * et enregistre les entrées de navigation dans le MenuRegistry.
 */
class AdminServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les liaisons de conteneur.
     */
    public function register(): void
    {
        // Liaison du contrat de rapport statistique I9 (remplaçable lors de la livraison de I9)
        $this->app->bind(ReportProviderInterface::class, FakeReportProvider::class);
    }

    /**
     * Amorce les fonctionnalités du module d'administration.
     */
    public function boot(): void
    {
        if ($this->app->bound(MenuRegistry::class)) {
            /** @var MenuRegistry $menu */
            $menu = $this->app->make(MenuRegistry::class);

            $menu->register('admin', [
                'key' => 'dashboard',
                'label' => 'Vue globale',
                'url' => '/admin',
                'icon' => 'ri-dashboard-line',
                'order' => 10,
                'active_routes' => ['admin.dashboard'],
            ]);

            $menu->register('admin', [
                'key' => 'admin_activity',
                'label' => 'Activité',
                'url' => '/admin/activity',
                'icon' => 'ri-pulse-line',
                'order' => 40,
                'active_routes' => ['admin.activity*'],
            ]);

            $menu->register('admin', [
                'key' => 'admin_audit',
                'label' => 'Audit',
                'url' => '/admin/audit',
                'icon' => 'ri-file-list-3-line',
                'order' => 50,
                'active_routes' => ['admin.audit*'],
            ]);

            $menu->register('admin', [
                'key' => 'admin_settings',
                'label' => 'Paramètres',
                'url' => '/admin/settings',
                'icon' => 'ri-settings-4-line',
                'order' => 60,
                'active_routes' => ['admin.settings*'],
            ]);
        }
    }
}
