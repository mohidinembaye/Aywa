<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Policy d'autorisation pour la gestion des comptes Hôtes d'accueil

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * HostPolicy - Encadre la création et la gestion des comptes d'hôtes d'accueil.
 *
 * RÈGLE MÉTIER FORMELLE :
 * Un compte Hôte est créé EXCLUSIVEMENT par un Agent de la même organisation.
 * Un agent ne peut en aucun cas créer ni modifier un hôte assigné à une autre organisation.
 */
class HostPolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut visualiser la liste des hôtes.
     */
    public function viewAny(User $user): bool
    {
        // Seuls un agent (pour son organisation) ou un admin (plateforme) peuvent voir la liste des hôtes
        return $user->isAdmin() || $user->isAgent();
    }

    /**
     * Détermine si l'utilisateur peut consulter la fiche d'un hôte spécifique.
     */
    public function view(User $user, User $targetHost): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // L'hôte cible doit appartenir à la même organisation que l'agent connecté
        return $user->isAgent() && (string) $targetHost->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur a le droit de créer un nouveau compte hôte.
     */
    public function create(User $user): bool
    {
        // Seuls les agents et les administrateurs ont le privilège de créer des hôtes
        return $user->isAdmin() || $user->isAgent();
    }

    /**
     * Détermine si l'utilisateur peut modifier un compte hôte (changement d'établissement, nom, statut).
     */
    public function update(User $user, User $targetHost): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Vérification stricte que l'agent modifie uniquement un hôte de sa propre organisation
        return $user->isAgent() && (string) $targetHost->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer ou désactiver un hôte.
     */
    public function delete(User $user, User $targetHost): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isAgent() && (string) $targetHost->organization_id === (string) $user->organization_id;
    }
}
