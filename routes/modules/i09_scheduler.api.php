<?php

use App\Http\Controllers\Agent\AgentStatisticsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Incrément 9 : Statistiques et Métriques d'Affluence
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1')->middleware(['api', 'auth:web,api', 'role:agent,admin', 'same.org'])->group(function () {
    Route::get('/statistics', [AgentStatisticsController::class, 'index'])->name('api.v1.statistics');
});
