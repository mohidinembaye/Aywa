<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Service applicatif gérant les connexions, sessions Web et jetons API

namespace App\Services\Access;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * AuthService - Encapsule toute la logique d'authentification Web (session) et API (Sanctum).
 */
class AuthService
{
    /**
     * Tente la connexion Web d'un utilisateur par session.
     *
     * @param array{email: string, password: string} $credentials Identifiants
     * @param bool $remember Conserver la session
     * @return User Utilisateur authentifié
     * @throws ValidationException
     */
    public function attemptWebLogin(array $credentials, bool $remember = false): User
    {
        // 1. Recherche de l'utilisateur par e-mail
        $user = User::where('email', $credentials['email'])->first();

        // 2. Vérification de l'existence et concordance du mot de passe
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Ces identifiants ne correspondent à aucun compte enregistré.',
            ]);
        }

        // 3. Vérification du statut actif du compte
        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => 'Votre compte est désactivé. Veuillez contacter votre administrateur.',
            ]);
        }

        // 4. Authentification de l'utilisateur sur le guard Web
        Auth::guard('web')->login($user, $remember);

        return $user;
    }

    /**
     * Tente la connexion API et émet un jeton Bearer (Sanctum).
     *
     * @param string $email
     * @param string $password
     * @param string|null $deviceName
     * @return array{user: User, token: string}
     * @throws ValidationException
     */
    public function attemptApiLogin(string $email, string $password, ?string $deviceName = null): array
    {
        $user = User::where('email', $email)->first();

        // Si l'utilisateur n'existe pas ou le mot de passe est invalide
        if (!$user || !Hash::check($password, $user->password)) {
            abort(401, 'Identifiants invalides.');
        }

        // Si le compte est désactivé
        if (!$user->is_active) {
            abort(403, 'Compte désactivé.');
        }

        // Création du jeton d'accès personnel
        $tokenName = $deviceName ?: 'api-token';
        $tokenResult = $user->createToken($tokenName);

        return [
            'user' => $user,
            'token' => $tokenResult->plainTextToken,
        ];
    }

    /**
     * Déconnecte l'utilisateur Web et régénère les identifiants de session et le jeton CSRF.
     */
    public function logoutWeb(Request $request): void
    {
        Auth::guard('web')->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }

    /**
     * Révoque le jeton API de la requête courante ou tous les jetons de l'utilisateur.
     */
    public function logoutApi(User $user): void
    {
        $currentToken = $user->currentAccessToken();

        if ($currentToken) {
            $currentToken->delete();
        } else {
            // Révocation de sécurité de tous les jetons de l'utilisateur
            $user->tokens()->delete();
        }
    }
}
