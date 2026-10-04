<?php

use App\Http\Controllers\Web\QueueDisplayController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Modulaire Web — Écran d'Affichage Public TV / Kiosk (Lot 2 Groupe 4)
|--------------------------------------------------------------------------
| Découverte automatiquement par ModuleServiceProvider sans modifier
| routes/web.php conformément aux règles d'architecture AYWA.
*/
Route::get('/queues/{queue}/display', [QueueDisplayController::class, 'show'])->name('queues.display');
