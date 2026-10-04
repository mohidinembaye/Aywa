<?php

use App\Http\Controllers\Api\V1\LifecycleApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Incrément 7 : Cycle de vie du ticket (v1)
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1/lifecycle')->group(function () {
    // Actions explicites de guichet
    Route::post('/queues/{queueId}/call-next', [LifecycleApiController::class, 'callNext']);
    Route::post('/tickets/{ticket}/start-serving', [LifecycleApiController::class, 'startServing']);
    Route::post('/tickets/{ticket}/complete-serving', [LifecycleApiController::class, 'completeServing']);
    Route::post('/tickets/{ticket}/mark-absent', [LifecycleApiController::class, 'markAbsent']);

    // Action usager
    Route::post('/tickets/{ticket:tracking_code}/cancel', [LifecycleApiController::class, 'cancel']);

    // Scan d'arrivée physique
    Route::post('/check-in', [LifecycleApiController::class, 'checkIn']);
});
