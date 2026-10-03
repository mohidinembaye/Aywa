<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Déclaration des routes de l'Espace Admin (Vue globale, organisations, agents)

use App\Http\Controllers\Admin\AdminAgentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrganizationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        // Vue globale de la plateforme
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Gestion et création des organisations
        Route::get('/organizations', [AdminOrganizationController::class, 'index'])
            ->name('organizations.index');
        Route::get('/organizations/create', [AdminOrganizationController::class, 'create'])
            ->name('organizations.create');
        Route::post('/organizations', [AdminOrganizationController::class, 'store'])
            ->name('organizations.store');
        Route::post('/organizations/{organization}/toggle-status', [AdminOrganizationController::class, 'toggleStatus'])
            ->name('organizations.toggle-status');

        // Supervision et création des agents
        Route::get('/agents', [AdminAgentController::class, 'index'])
            ->name('agents.index');
        Route::get('/agents/create', [AdminAgentController::class, 'create'])
            ->name('agents.create');
        Route::post('/agents', [AdminAgentController::class, 'store'])
            ->name('agents.store');
        Route::post('/agents/{agent}/toggle-status', [AdminAgentController::class, 'toggleStatus'])
            ->name('agents.toggle-status');
    });
