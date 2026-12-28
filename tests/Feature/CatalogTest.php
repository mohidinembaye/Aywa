<?php

namespace Tests\Feature;

use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Organization::create([
            'name' => 'CBAO Agence Kermel',
            'slug' => 'cbao-agence-kermel',
            'category' => 'banque',
            'category_label' => 'Banque & Finance',
            'address' => 'Place Kermel',
            'city' => 'Dakar',
            'is_active' => true,
            'active_tickets_count' => 5,
            'estimated_wait_time' => 12,
        ]);

        Organization::create([
            'name' => 'Hôpital Principal de Dakar',
            'slug' => 'hopital-principal-dakar',
            'category' => 'sante',
            'category_label' => 'Santé & Soins',
            'address' => '1 Avenue Nelson Mandela',
            'city' => 'Dakar',
            'is_active' => true,
            'active_tickets_count' => 12,
            'estimated_wait_time' => 25,
        ]);
    }

    /**
     * Vérifie l'affichage du catalogue avec la liste des établissements.
     */
    public function test_catalog_page_renders_with_organizations(): void
    {
        $response = $this->get('/catalog');

        $response->assertStatus(200);
        $response->assertSee('CBAO Agence Kermel');
        $response->assertSee('Hôpital Principal de Dakar');
        $response->assertSee('Fermé');
        $response->assertSee('Voir les services');
    }

    public function test_open_service_can_be_selected_from_catalog(): void
    {
        $organization = Organization::where('slug', 'cbao-agence-kermel')->firstOrFail();
        $establishment = Establishment::factory()->for($organization)->create();
        $service = Service::factory()->for($establishment)->create();
        Queue::factory()->for($service)->create([
            'date' => now()->toDateString(),
        ]);

        $response = $this->get('/catalog');

        $response->assertStatus(200);
        $response->assertSee('Ouvert');
        $response->assertSee(route('tickets.create', ['service_id' => $service->id]), false);
    }

    /**
     * Vérifie le filtrage par mot-clé de recherche.
     */
    public function test_catalog_can_filter_by_search_term(): void
    {
        $response = $this->get('/catalog?search=CBAO');

        $response->assertStatus(200);
        $response->assertSee('CBAO Agence Kermel');
        $response->assertDontSee('Hôpital Principal de Dakar');
    }

    /**
     * Vérifie le filtrage par secteur/catégorie.
     */
    public function test_catalog_can_filter_by_category(): void
    {
        $response = $this->get('/catalog?category=sante');

        $response->assertStatus(200);
        $response->assertSee('Hôpital Principal de Dakar');
        $response->assertDontSee('CBAO Agence Kermel');
    }
}
