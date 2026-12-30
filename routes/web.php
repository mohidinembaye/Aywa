<?php

use App\Enums\UserRole;
use App\Http\Controllers\Api\OrganizationController as ApiOrganizationController;
use App\Http\Controllers\Api\TicketController as ApiTicketController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Host\HostTicketController;
use App\Http\Controllers\TicketController;
use App\Models\User;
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
| Routes Parcours Usager - Incrément I5
|--------------------------------------------------------------------------
*/
Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tickets', [TicketController::class, 'store'])->middleware('throttle.ticket')->name('tickets.store');
Route::get('/tickets/{tracking_code}', [TicketController::class, 'show'])->name('tickets.show');
Route::post('/tickets/{tracking_code}/cancel', [TicketController::class, 'cancel'])->name('tickets.cancel');

/*
|--------------------------------------------------------------------------
| Routes Espace Hôte - Incrément I5
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:host', 'same.org'])->prefix('host')->group(function () {
    Route::get('/tickets/create', [HostTicketController::class, 'create'])->name('host.tickets.create');
    Route::post('/tickets', [HostTicketController::class, 'store'])->middleware('throttle.ticket')->name('host.tickets.store');
});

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

    // Tickets API v1 (I5 & I10)
    Route::post('/tickets', [ApiTicketController::class, 'store'])->middleware('throttle.ticket')->name('api.v1.tickets.store');
    Route::get('/tickets/{identifier}', [ApiTicketController::class, 'show'])->name('api.v1.tickets.show');
});

/*
|--------------------------------------------------------------------------
| Routes d'Assistance Locale (Dev Only)
|--------------------------------------------------------------------------
*/
if (app()->environment('local')) {
    Route::get('/dev/login-agent', function () {
        $agent = User::where('role', UserRole::AGENT)->first();
        if ($agent) {
            auth()->login($agent);

            return redirect()->route('agent.tickets.index');
        }

        return 'Aucun agent trouvé dans la base de données. Exécutez php artisan db:seed';
    })->name('dev.login.agent');
}
