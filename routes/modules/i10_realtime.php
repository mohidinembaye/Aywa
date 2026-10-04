<?php

use App\Http\Controllers\Web\TicketWebTrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Web Modulaire — Suivi de Ticket en Temps Réel (Groupe 2)
|--------------------------------------------------------------------------
| Découverte automatiquement par ModuleServiceProvider sans modifier
| routes/web.php conformément aux règles d'architecture AYWA.
*/
Route::get('/tickets/{identifier}', [TicketWebTrackingController::class, 'show'])
    ->name('tickets.track')
    ->where('identifier', '^(?!create$|checkin$).+');
