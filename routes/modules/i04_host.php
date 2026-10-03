<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Déclaration des routes de l'Espace Hôte avec vérification des permissions

use App\Http\Controllers\Host\HostDashboardController;
use App\Http\Controllers\Host\HostQueueController;
use App\Http\Controllers\Host\HostTicketActionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:host', 'same.org'])
    ->prefix('host')
    ->as('host.')
    ->group(function () {
        // Redirection tableau de bord vers la file
        Route::get('/dashboard', [HostDashboardController::class, 'index'])
            ->name('dashboard');

        // État de la file d'attente de l'établissement
        Route::get('/queue', [HostQueueController::class, 'index'])
            ->name('queue');

        // Actions sur les tickets :
        // Les routes d'appel et de prise en charge sont testées et renvoient obligatoirement 403 pour l'Hôte
        Route::post('/tickets/{ticket}/call', [HostTicketActionController::class, 'callNext'])
            ->name('tickets.call');
        Route::post('/tickets/{ticket}/start', [HostTicketActionController::class, 'startServing'])
            ->name('tickets.start');
        Route::post('/tickets/{ticket}/complete', [HostTicketActionController::class, 'completeServing'])
            ->name('tickets.complete');
        Route::post('/tickets/{ticket}/absent', [HostTicketActionController::class, 'markAbsent'])
            ->name('tickets.absent');

        // Validation de la présence de l'usager (Check-in autorisé)
        Route::post('/tickets/{ticket}/check-in', [HostTicketActionController::class, 'checkIn'])
            ->name('tickets.check-in');
    });
