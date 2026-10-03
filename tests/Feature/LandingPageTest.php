<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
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
        $response->assertSee('L\'attente change de rythme', false);
        $response->assertSee('Prenez');
        $response->assertSee('Suivez');
        $response->assertSee('Vivez');
        $response->assertSee('Recevez');
        $response->assertSee('Venez');
        $response->assertSee('Liberté totale');
        $response->assertSee('Prêt à transformer', false);
    }
}
