<?php

use App\Http\Controllers\Api\V1\LifecycleApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Incrément 7 : Cycle de vie du ticket (v1)
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1/lifecycle')->group(function () {
    // Actions explicites de guichet (Agent uniquement + isolation organisationnelle)
    Route::middleware(['auth:web,api', 'role:agent', 'same.org'])->group(function () {
        Route::post('/queues/{queueId}/call-next', [LifecycleApiController::class, 'callNext']);
        Route::post('/tickets/{ticket}/start-serving', [LifecycleApiController::class, 'startServing']);
        Route::post('/tickets/{ticket}/complete-serving', [LifecycleApiController::class, 'completeServing']);
        Route::post('/tickets/{ticket}/mark-absent', [LifecycleApiController::class, 'markAbsent']);
    });

    // Action usager (via code de suivi unique)
    Route::post('/tickets/{ticket:tracking_code}/cancel', [LifecycleApiController::class, 'cancel']);

    // Scan d'arrivée physique (Hôte ou Agent + isolation organisationnelle)
    Route::post('/check-in', [LifecycleApiController::class, 'checkIn'])
        ->middleware(['auth:web,api', 'role:host,agent', 'same.org']);
});
