<?php

use App\Http\Controllers\Api\TicketCheckInController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Modulaires API v1 — Check-in & QR Code (Incrément I10 Groupe 3)
|--------------------------------------------------------------------------
| Découvertes automatiquement par ModuleServiceProvider sans modifier routes/web.php.
*/
Route::prefix('api/v1')->group(function () {
    Route::post('/tickets/check-in', [TicketCheckInController::class, 'checkIn'])
        ->middleware(['auth:web,api', 'role:host,agent', 'same.org'])
        ->name('api.v1.tickets.check-in');
    Route::get('/tickets/{identifier}/qrcode', [TicketCheckInController::class, 'qrCode'])->name('api.v1.tickets.qrcode');
});
