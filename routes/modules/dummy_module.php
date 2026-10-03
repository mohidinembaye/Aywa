<?php

use App\Support\MenuRegistry;
use Illuminate\Support\Facades\Route;

/**
 * Module factice d'exemple (Dummy Module).
 *
 * Démontre l'extension dynamique du système sans modification de routes/web.php
 * ou des fichiers de configuration partagés.
 */
if (app()->bound(MenuRegistry::class)) {
    app(MenuRegistry::class)->register('agent', [
        'key' => 'dummy_module',
        'label' => 'Module Factice',
        'url' => '/modules/dummy',
        'icon' => 'ri-cpu-line',
        'order' => 99,
    ]);
}

Route::get('/modules/dummy', function () {
    return response()->json([
        'module' => 'dummy',
        'status' => 'active',
        'message' => 'Extension modulaire opérationnelle sans modification des fichiers centraux',
    ]);
})->name('modules.dummy');
