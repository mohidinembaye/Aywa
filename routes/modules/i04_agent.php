<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Déclaration des routes de l'Espace Agent avec isolation stricte par organisation

use App\Http\Controllers\Agent\AgentDashboardController;
use App\Http\Controllers\Agent\AgentEstablishmentController;
use App\Http\Controllers\Agent\AgentHostController;
use App\Http\Controllers\Agent\AgentPlanningController;
use App\Http\Controllers\Agent\AgentServiceController;
use App\Http\Controllers\Agent\AgentSettingController;
use App\Http\Controllers\Agent\AgentUserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:agent', 'same.org'])
    ->prefix('agent')
    ->as('agent.')
    ->group(function () {
        // Tableau de bord opérationnel
        Route::get('/dashboard', [AgentDashboardController::class, 'index'])
            ->name('dashboard');

        // Gestion des Établissements (agences)
        Route::get('/establishments', [AgentEstablishmentController::class, 'index'])
            ->name('establishments.index');
        Route::get('/establishments/create', [AgentEstablishmentController::class, 'create'])
            ->name('establishments.create');
        Route::post('/establishments', [AgentEstablishmentController::class, 'store'])
            ->name('establishments.store');
        Route::get('/establishments/{establishment}/edit', [AgentEstablishmentController::class, 'edit'])
            ->name('establishments.edit');
        Route::put('/establishments/{establishment}', [AgentEstablishmentController::class, 'update'])
            ->name('establishments.update');

        // Gestion des Services / Guichets
        Route::get('/services', [AgentServiceController::class, 'index'])
            ->name('services.index');
        Route::get('/services/create', [AgentServiceController::class, 'create'])
            ->name('services.create');
        Route::post('/services', [AgentServiceController::class, 'store'])
            ->name('services.store');
        Route::get('/services/{service}/edit', [AgentServiceController::class, 'edit'])
            ->name('services.edit');
        Route::put('/services/{service}', [AgentServiceController::class, 'update'])
            ->name('services.update');

        // Gestion des Hôtes de l'organisation
        Route::get('/hosts', [AgentHostController::class, 'index'])
            ->name('hosts.index');
        Route::get('/hosts/create', [AgentHostController::class, 'create'])
            ->name('hosts.create');
        Route::post('/hosts', [AgentHostController::class, 'store'])
            ->name('hosts.store');
        Route::post('/hosts/{host}/toggle-status', [AgentHostController::class, 'toggleStatus'])
            ->name('hosts.toggle-status');

        // Gestion des Agents de l'organisation
        Route::get('/agents', [AgentUserController::class, 'index'])
            ->name('agents.index');
        Route::get('/agents/create', [AgentUserController::class, 'create'])
            ->name('agents.create');
        Route::post('/agents', [AgentUserController::class, 'store'])
            ->name('agents.store');
        Route::post('/agents/{agent}/toggle-status', [AgentUserController::class, 'toggleStatus'])
            ->name('agents.toggle-status');

        // Planification des files (plans hebdomadaires et files du jour)
        Route::get('/planning', [AgentPlanningController::class, 'index'])
            ->name('planning.index');
        Route::post('/planning/plans', [AgentPlanningController::class, 'storePlan'])
            ->name('planning.plans.store');
        Route::delete('/planning/plans/{plan}', [AgentPlanningController::class, 'deletePlan'])
            ->name('planning.plans.delete');
        Route::post('/planning/daily-queue', [AgentPlanningController::class, 'storeDailyQueue'])
            ->name('planning.daily-queue.store');
        Route::post('/planning/queues/{queue}/status', [AgentPlanningController::class, 'updateQueueStatus'])
            ->name('planning.queues.status');

        // Paramétrage des files (délai de grâce et seuils)
        Route::get('/settings', [AgentSettingController::class, 'index'])
            ->name('settings.index');
        Route::put('/settings/queues/{queue}', [AgentSettingController::class, 'update'])
            ->name('settings.update');
    });
