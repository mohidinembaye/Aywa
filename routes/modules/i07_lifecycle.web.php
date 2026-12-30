<?php

use App\Http\Controllers\Lifecycle\AgentTicketController;
use App\Http\Controllers\Lifecycle\TicketCheckInController;
use App\Http\Controllers\Lifecycle\UserPresenceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Incrément 7 : Cycle de vie du ticket
|--------------------------------------------------------------------------
*/

// Parcours Usager : Présence & Cycle de vie
Route::prefix('tickets')->name('tickets.')->group(function () {
    // Écran « C'est votre tour ! »
    Route::get('/presence/{ticket:tracking_code}', [UserPresenceController::class, 'yourTurn'])->name('presence.your_turn');

    // Action usager : « Je ne peux pas venir » (annulation)
    Route::post('/presence/{ticket:tracking_code}/cancel', [UserPresenceController::class, 'cancel'])->name('presence.cancel');

    // Écran usager : Confirmation de l'annulation
    Route::get('/presence/{ticket:tracking_code}/cancelled', [UserPresenceController::class, 'cancelled'])->name('presence.cancelled');

    // Écran usager : « Votre tour est passé »
    Route::get('/presence/{ticket:tracking_code}/turn-passed', [UserPresenceController::class, 'turnPassed'])->name('presence.turn_passed');

    // Écran usager : « Vous avez été servi »
    Route::get('/presence/{ticket:tracking_code}/served', [UserPresenceController::class, 'served'])->name('presence.served');

    // Accueil / Hôte / Agent : Enregistrement de présence (Scan QR / Code)
    Route::middleware(['auth', 'role:host,agent', 'same.org'])->group(function () {
        Route::get('/checkin/scan', [TicketCheckInController::class, 'showForm'])->name('checkin.scan');
        Route::post('/checkin/process', [TicketCheckInController::class, 'checkIn'])->name('checkin.process');
    });
});

// Espace Agent : Guichet & Actions sur tickets
Route::middleware(['auth', 'role:agent', 'same.org'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/tickets', [AgentTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [AgentTicketController::class, 'show'])->name('tickets.show');

    // Actions métier explicites
    Route::post('/tickets/call-next', [AgentTicketController::class, 'callNext'])->name('tickets.call-next');
    Route::post('/tickets/{ticket}/start', [AgentTicketController::class, 'startServing'])->name('tickets.start');
    Route::post('/tickets/{ticket}/complete', [AgentTicketController::class, 'completeServing'])->name('tickets.complete');
    Route::post('/tickets/{ticket}/absent', [AgentTicketController::class, 'markAbsent'])->name('tickets.absent');
});
