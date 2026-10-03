<?php

use App\Http\Controllers\Api\OrganizationController as ApiOrganizationController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Web Socle AYWA
|--------------------------------------------------------------------------
*/

// Accueil & Présentation (Landing page)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Catalogue des établissements
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

// Sonde de santé applicative
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'AYWA est opérationnel',
        'timestamp' => now()->toIso8601String(),
    ]);
})->name('health');

/*
|--------------------------------------------------------------------------
| Routes API v1
|--------------------------------------------------------------------------
*/
Route::prefix('api/v1')->group(function () {
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'version' => 'v1',
            'service' => 'AYWA Queue Management API',
            'timestamp' => now()->toIso8601String(),
        ]);
    })->name('api.v1.health');

    Route::get('/organizations', [ApiOrganizationController::class, 'index'])->name('api.v1.organizations.index');
    Route::get('/organizations/{id}', [ApiOrganizationController::class, 'show'])->name('api.v1.organizations.show');
});
