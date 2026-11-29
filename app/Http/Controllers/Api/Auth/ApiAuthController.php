<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur API pour l'authentification par jeton Sanctum (login, logout, profil)

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Services\Access\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ApiAuthController - Délivre et révoque les jetons d'accès API (Sanctum) avec codes HTTP stricts.
 */
class ApiAuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Authentifie un utilisateur par e-mail et mot de passe et émet un jeton Bearer.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $result = $this->authService->attemptApiLogin(
            $validated['email'],
            $validated['password'],
            $validated['device_name'] ?? null
        );

        $user = $result['user'];

        return response()->json([
            'status' => 'success',
            'message' => 'Connexion API réussie',
            'token' => $result['token'],
            'access_token' => $result['token'],
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'organization_id' => $user->organization_id,
                'establishment_id' => $user->establishment_id,
                'is_active' => $user->is_active,
            ],
        ], 200);
    }

    /**
     * Révoque le jeton d'accès courant.
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Non authentifié',
            ], 401);
        }

        $this->authService->logoutApi($user);

        return response()->json([
            'status' => 'success',
            'message' => 'Jeton d\'accès révoqué avec succès',
        ], 200);
    }

    /**
     * Retourne les informations de l'utilisateur authentifié.
     */
    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Non authentifié',
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'organization_id' => $user->organization_id,
                'establishment_id' => $user->establishment_id,
                'is_active' => $user->is_active,
                'organization' => $user->organization ? [
                    'id' => $user->organization->id,
                    'name' => $user->organization->name,
                    'slug' => $user->organization->slug,
                ] : null,
                'establishment' => $user->establishment ? [
                    'id' => $user->establishment->id,
                    'name' => $user->establishment->name,
                    'slug' => $user->establishment->slug,
                ] : null,
            ],
        ], 200);
    }
}
