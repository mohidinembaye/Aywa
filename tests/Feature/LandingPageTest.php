<?php

namespace Tests\Feature;

use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Vérifie que la page d'accueil (Landing page) répond avec un code HTTP 200
     * et contient les éléments clés de la vue de présentation AYWA.
     */
    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Votre tour');
        $response->assertSee('approche.');
        $response->assertSee('Cinq étapes. Aucune minute debout.');
        $response->assertSee('Prenez');
        $response->assertSee('Suivez');
        $response->assertSee('Vivez');
        $response->assertSee('Recevez');
        $response->assertSee('Venez');
        $response->assertSee('Votre canal, votre langue.');
    }

    public function test_landing_page_marks_organizations_without_an_open_queue_as_closed(): void
    {
        $organization = Organization::factory()->create(['name' => 'Organisation fermée']);
        $establishment = Establishment::factory()->for($organization)->create();
        $service = Service::factory()->for($establishment)->create();

        Queue::factory()->for($service)->create([
            'status' => 'closed',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('class="org-card-status closed"', false);
        $response->assertSee('Fermé');
    }
}
