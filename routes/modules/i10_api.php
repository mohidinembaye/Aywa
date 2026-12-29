<?php

use App\Http\Controllers\Api\AgentDashboardController;
use App\Http\Controllers\Api\QueueController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Modulaires API v1 — Incrément I10 (Tickets, Position, Files, Agent)
|--------------------------------------------------------------------------
| Découvertes automatiquement par ModuleServiceProvider sans modifier
| routes/web.php conformément aux règles de modularité du projet.
*/
Route::prefix('api/v1')->group(function () {
    // Endpoints Tickets & Position
    Route::get('/tickets/{identifier}/position', [TicketController::class, 'position'])->name('api.v1.tickets.position');

    // Endpoints Files & Snapshot
    Route::get('/queues/{id}', [QueueController::class, 'show'])->name('api.v1.queues.show');
    Route::get('/queues/{id}/snapshot', [QueueController::class, 'snapshot'])->name('api.v1.queues.snapshot');

    // Endpoints Tableau de Bord Agent (authentification + cloisonnement organisation)
    Route::middleware(['auth:web,api', 'role:agent', 'same.org'])
        ->prefix('agent')
        ->group(function () {
            Route::get('/queues/{queueId}/dashboard', [AgentDashboardController::class, 'dashboard'])->name('api.v1.agent.dashboard');
            Route::post('/queues/{queueId}/call-next', [AgentDashboardController::class, 'callNext'])->name('api.v1.agent.call-next');
            Route::post('/tickets/{ticketId}/serve', [AgentDashboardController::class, 'serve'])->name('api.v1.agent.serve');
            Route::post('/tickets/{ticketId}/complete', [AgentDashboardController::class, 'complete'])->name('api.v1.agent.complete');
            Route::post('/tickets/{ticketId}/mark-absent', [AgentDashboardController::class, 'markAbsent'])->name('api.v1.agent.mark-absent');
        });
});
