<?php

namespace App\Providers;

use App\Support\MenuRegistry;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * ModuleServiceProvider - Point d'entrée d'auto-découverte modulaire d'AYWA.
 *
 * Découvre et enregistre automatiquement :
 * 1. Le singleton MenuRegistry.
 * 2. Les fournisseurs de services modulaires (app/Providers/Modules/*.php).
 * 3. Les fichiers de routes modulaires (routes/modules/*.php).
 *
 * Évite d'avoir à modifier routes/web.php ou bootstrap/providers.php lors de l'ajout d'un module.
 */
class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les services dans le conteneur.
     */
    public function register(): void
    {
        // Enregistrement du registre de menus en singleton
        $this->app->singleton(MenuRegistry::class, function () {
            return new MenuRegistry();
        });

        // Découverte automatique des ServiceProviders modulaires
        $this->registerModuleProviders();
    }

    /**
     * Démarre les services de l'application.
     */
    public function boot(): void
    {
        // Découverte automatique des fichiers de routes modulaires
        $this->bootModuleRoutes();
    }

    /**
     * Découvre et enregistre tous les ServiceProviders situés dans app/Providers/Modules/
     */
    protected function registerModuleProviders(): void
    {
        $modulesProviderPath = app_path('Providers/Modules');

        if (!File::isDirectory($modulesProviderPath)) {
            return;
        }

        $files = File::files($modulesProviderPath);

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $class = 'App\\Providers\\Modules\\' . $file->getFilenameWithoutExtension();

            if (class_exists($class)) {
                $this->app->register($class);
            }
        }
    }

    /**
     * Découvre et charge tous les fichiers de routes situés dans routes/modules/
     */
    protected function bootModuleRoutes(): void
    {
        $modulesRoutePath = base_path('routes/modules');

        if (!File::isDirectory($modulesRoutePath)) {
            return;
        }

        $files = File::files($modulesRoutePath);

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $middleware = str_contains($file->getFilename(), '.api.') ? 'api' : 'web';

            Route::middleware($middleware)
                ->group($file->getRealPath());
        }
    }
}
