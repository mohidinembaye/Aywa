<?php

namespace Tests\Feature;

use App\Models\Organization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiOrganizationTest extends TestCase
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
    }

    /**
     * Vérifie la sonde de santé API v1.
     */
    public function test_api_v1_health_check(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'version' => 'v1',
                'service' => 'AYWA Queue Management API',
            ]);
    }

    /**
     * Vérifie la récupération de la liste des organisations via l'API v1.
     */
    public function test_api_v1_organizations_list(): void
    {
        $response = $this->getJson('/api/v1/organizations');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'count',
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'slug',
                        'category',
                        'address',
                        'city',
                    ],
                ],
            ]);
    }

    /**
     * Vérifie la récupération d'une organisation par son ID.
     */
    public function test_api_v1_organization_show(): void
    {
        $org = Organization::first();

        $response = $this->getJson("/api/v1/organizations/{$org->id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'id' => $org->id,
                    'name' => 'CBAO Agence Kermel',
                ],
            ]);
    }

    /**
     * Vérifie qu'un ID inconnu retourne une erreur 404 JSON.
     */
    public function test_api_v1_organization_not_found(): void
    {
        $response = $this->getJson('/api/v1/organizations/999999');

        $response->assertStatus(404)
            ->assertJson([
                'status' => 'error',
                'message' => 'Établissement non trouvé.',
            ]);
    }
}
