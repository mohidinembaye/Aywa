<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    /**
     * Teste que la route /health répond 200 avec le message officiel d'AYWA.
     */
    public function test_health_check_returns_ok_and_aywa_operationnel(): void
    {
        $response = $this->get('/health');

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'ok',
            'message' => 'AYWA est opérationnel',
        ]);
        $response->assertJsonStructure([
            'status',
            'message',
            'timestamp',
        ]);
    }
}
