<?php

use App\Http\Controllers\Agent\AgentStatisticsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Incrément 9 : Traitements de Fond & Statistiques Agent
|--------------------------------------------------------------------------
*/

Route::middleware(['web', 'auth', 'role:agent', 'same.org'])->group(function () {
    Route::get('/agent/statistics', [AgentStatisticsController::class, 'index'])->name('agent.statistics');
});
