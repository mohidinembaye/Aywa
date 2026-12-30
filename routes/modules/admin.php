<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Modulaires — Administration AYWA (Incrément I11 / Lot 5)
|--------------------------------------------------------------------------
|
| Auto-découvert et chargé automatiquement par ModuleServiceProvider
| dans le groupe de middleware 'web' sans modifier routes/web.php.
|
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Vue globale / Dashboard statistique
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Flux chronologique d'activité
    Route::get('/activity', [AdminDashboardController::class, 'activity'])->name('activity');

    // Journal d'audit complet
    Route::get('/audit', [AdminDashboardController::class, 'audit'])->name('audit');

    // Synthèse des paramètres et politiques de sécurité
    Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
});
