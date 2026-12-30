<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Middleware de filtrage par rôle utilisateur (admin, agent, host) avec gestion propre des codes 401 et 403

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware EnsureRole - Portier de sécurité vérifiant le rôle de l'utilisateur connecté.
 *
 * Utilisation sur les routes :
 * ->middleware('role:admin')
 * ->middleware('role:agent')
 * ->middleware('role:host')
 * ->middleware('role:agent,host')
 */
class EnsureRole
{
    /**
     * Traite la requête entrante et vérifie que l'utilisateur possède l'un des rôles autorisés.
     *
     * @param  Request  $request  La requête HTTP en cours d'examen
     * @param  Closure  $next  Le gestionnaire suivant dans la chaîne de middlewares
     * @param  string  ...$roles  Liste des rôles autorisés ('admin', 'agent', 'host')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Vérification que l'utilisateur est bien authentifié
        $user = $request->user();

        // Si l'utilisateur n'est pas connecté, lever une erreur 401 ou rediriger vers la page de login
        if (! $user) {
            // Pour les appels d'API ou les requêtes AJAX attendant du JSON : réponse 401 claire
            if ($request->expectsJson() || $request->is('api/*')) {
                abort(401, 'Non authentifié. Veuillez vous connecter pour accéder à cette ressource.');
            }

            // Pour la navigation web normale : redirection vers la route de connexion
            return redirect()->guest(route('login'));
        }

        // 2. Vérification que le compte utilisateur est bien actif
        if ($user->is_active === false || $user->is_active === 0) {
            // Déconnexion de la session courante si le compte a été désactivé
            Auth::guard('web')->logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            // Refus strict avec code HTTP 403
            abort(403, 'Votre compte a été désactivé. Veuillez contacter votre administrateur.');
        }

        // 3. Extraction de la valeur textuelle du rôle de l'utilisateur
        $userRoleValue = $user->role instanceof UserRole
            ? $user->role->value
            : (string) $user->role;

        // 4. Contrôle de correspondance avec la liste des rôles permis
        if (! in_array($userRoleValue, $roles, true)) {
            // Si le rôle ne figure pas parmi les rôles autorisés pour cette route : 403 Forbidden immédiat
            abort(403, "Accès interdit : votre rôle '{$userRoleValue}' ne vous autorise pas à accéder à cet espace.");
        }

        // 5. L'utilisateur est actif et possède le rôle requis : poursuite de l'exécution de la requête
        return $next($request);
    }
}
