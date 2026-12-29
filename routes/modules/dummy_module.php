<?php

use Illuminate\Support\Facades\Route;

/**
 * Module factice d'exemple (Dummy Module).
 *
 * Démontre l'auto-découverte des routes sans ajouter d'entrée de démonstration
 * au menu opérationnel des agents.
 */
Route::get('/modules/dummy', function () {
    return response()->json([
        'module' => 'dummy',
        'status' => 'active',
        'message' => 'Extension modulaire opérationnelle sans modification des fichiers centraux',
    ]);
})->name('modules.dummy');
