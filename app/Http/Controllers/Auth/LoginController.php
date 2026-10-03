<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur Web gérant l'affichage du formulaire, l'authentification et la déconnexion

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\LoginRequest;
use App\Services\Access\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * LoginController - Gère le cycle d'authentification Web par session pour Hôtes, Agents et Admins.
 */
class LoginController extends Controller
{
    /**
     * Injection du service d'authentification applicatif.
     */
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Affiche l'écran de connexion AYWA.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        // Si l'utilisateur est déjà connecté, le rediriger vers son espace dédié
        if (auth()->check()) {
            return $this->redirectBasedOnRole(auth()->user());
        }

        return view('auth.login');
    }

    /**
     * Traite la soumission des identifiants et redirige vers l'espace correspondant au rôle.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        // 1. Contrôle de limitation de tentatives (Rate Limiting)
        $request->ensureIsNotRateLimited();

        // 2. Tentative d'authentification via le service applicatif
        $user = $this->authService->attemptWebLogin(
            $request->only(['email', 'password']),
            $request->boolean('remember')
        );

        // 3. Régénération de l'ID de session pour prévenir la fixation de session
        $request->session()->regenerate();

        // 4. Redirection vers l'espace correspondant au rôle de l'utilisateur
        return $this->redirectBasedOnRole($user);
    }

    /**
     * Déconnecte l'utilisateur courant, invalide la session et régénère le jeton CSRF.
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logoutWeb($request);

        return redirect()->route('login')->with('success', 'Vous avez été déconnecté avec succès.');
    }

    /**
     * Détermine la route de redirection vers l'espace réservé selon le rôle de l'utilisateur.
     */
    protected function redirectBasedOnRole($user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->isAgent()) {
            return redirect()->intended(route('agent.dashboard'));
        }

        if ($user->isHost()) {
            return redirect()->intended(route('host.dashboard'));
        }

        // Par défaut
        return redirect()->intended(route('home'));
    }
}
