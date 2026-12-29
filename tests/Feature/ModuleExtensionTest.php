<?php

namespace Tests\Feature;

use App\Support\MenuRegistry;
use Tests\TestCase;

class ModuleExtensionTest extends TestCase
{
    /**
     * Vérifie que la route déclarée dans routes/modules/dummy_module.php
     * est automatiquement découverte et accessible via HTTP.
     */
    public function test_dummy_module_route_is_auto_discovered(): void
    {
        $response = $this->get('/modules/dummy');

        $response->assertStatus(200)
            ->assertJson([
                'module' => 'dummy',
                'status' => 'active',
            ]);

        $this->assertFalse(app(MenuRegistry::class)->has('agent', 'dummy_module'));
    }

    /**
     * Vérifie le fonctionnement du registre de menus (MenuRegistry).
     */
    public function test_menu_registry_stores_and_sorts_items(): void
    {
        $registry = app(MenuRegistry::class);
        $registry->clear();

        $registry->register('host', [
            'key' => 'settings',
            'label' => 'Paramètres',
            'url' => '/host/settings',
            'order' => 100,
        ]);

        $registry->register('host', [
            'key' => 'scanner',
            'label' => 'Scanner QR',
            'url' => '/host/scanner',
            'order' => 10,
        ]);

        $registry->register('host', [
            'key' => 'queue',
            'label' => 'File d\'attente',
            'url' => '/host/queue',
            'order' => 20,
        ]);

        $items = $registry->get('host');

        $this->assertCount(3, $items);
        $this->assertSame('scanner', $items[0]['key']);
        $this->assertSame('queue', $items[1]['key']);
        $this->assertSame('settings', $items[2]['key']);
    }

    /**
     * Vérifie la méthode has et all de MenuRegistry.
     */
    public function test_menu_registry_has_and_all(): void
    {
        $registry = app(MenuRegistry::class);
        $registry->clear();

        $registry->register('admin', [
            'key' => 'stats',
            'label' => 'Statistiques',
            'url' => '/admin/stats',
        ]);

        $this->assertTrue($registry->has('admin', 'stats'));
        $this->assertFalse($registry->has('admin', 'non_existing'));

        $all = $registry->all();
        $this->assertArrayHasKey('admin', $all);
        $this->assertCount(1, $all['admin']);
    }

    /**
     * Vérifie l'exécution du DatabaseSeeder avec l'auto-découverte modulaire.
     */
    public function test_database_seeder_runs_modular_seeders(): void
    {
        $this->artisan('db:seed')
            ->assertSuccessful();
    }
}
