<?php

use App\Http\Controllers\Api\V1\TicketEstimationApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Incrément 8 : Estimation & Notifications API (v1)
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1/tickets')->name('api.v1.tickets.')->group(function () {
    Route::get('/{trackingCode}/estimate', [TicketEstimationApiController::class, 'estimate'])->name('estimate');
    Route::post('/{trackingCode}/preferences', [TicketEstimationApiController::class, 'updatePreferences'])->name('preferences');
});
