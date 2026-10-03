<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Routes d'authentification Web (session) et API (jetons Sanctum)

use App\Http\Controllers\Api\Auth\ApiAuthController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes d'Authentification Web (Session)
|--------------------------------------------------------------------------
*/

// Affichage du formulaire de connexion
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

// Soumission des identifiants (POST)
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post');

// Déconnexion de la session utilisateur
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Routes d'Authentification API v1 (Tokens Sanctum)
|--------------------------------------------------------------------------
*/
Route::prefix('api/v1/auth')->group(function () {
    // Connexion API et obtention d'un jeton Bearer
    Route::post('/login', [ApiAuthController::class, 'login'])
        ->name('api.v1.auth.login');

    // Déconnexion API et révocation du jeton (requiert un jeton valide)
    Route::post('/logout', [ApiAuthController::class, 'logout'])
        ->middleware('auth:api')
        ->name('api.v1.auth.logout');

    // Récupération des informations du profil connecté
    Route::get('/user', [ApiAuthController::class, 'user'])
        ->middleware('auth:api')
        ->name('api.v1.auth.user');
});
