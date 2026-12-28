<?php

namespace Tests\Feature;

use Tests\TestCase;

class DemoLoginTest extends TestCase
{
    public function test_production_login_can_show_all_demo_accounts_when_enabled(): void
    {
        config([
            'app.env' => 'production',
            'app.demo_login_enabled' => true,
            'app.demo_admin_password' => 'demo-admin-password',
        ]);

        $this->get('/login')
            ->assertOk()
            ->assertSee('admin@aywa.sn')
            ->assertSee('demo-admin-password')
            ->assertSee('agent.banque@horizon.sn')
            ->assertSee('hote.plateau@horizon.sn')
            ->assertSee('agent.clinique@clinique.sn')
            ->assertSee('hote.clinique@clinique.sn');
    }

    public function test_demo_accounts_are_hidden_when_disabled(): void
    {
        config(['app.demo_login_enabled' => false]);

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('Comptes de test rapide')
            ->assertDontSee('admin@aywa.sn');
    }
}
