<?php

use App\Http\Controllers\Estimation\TicketTrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Incrément 8 : Estimation dynamique & Suivi Usager
|--------------------------------------------------------------------------
*/

Route::prefix('tickets')->name('tickets.')->group(function () {
    // Écran de suivi en direct et estimation
    Route::get('/tracking/{trackingCode}', [TicketTrackingController::class, 'show'])->name('tracking.show');

    // Sauvegarde des préférences de notification multicanale
    Route::post('/tracking/{trackingCode}/preferences', [TicketTrackingController::class, 'updatePreferences'])->name('tracking.preferences');
});
