<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Policy d'autorisation pour les établissements de l'organisation

namespace App\Policies;

use App\Models\Establishment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * EstablishmentPolicy - Contrôle d'accès sur les établissements d'une organisation.
 */
class EstablishmentPolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut lister les établissements.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAgent();
    }

    /**
     * Détermine si l'utilisateur peut consulter un établissement.
     */
    public function view(User $user, Establishment $establishment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAgent()) {
            return (string) $establishment->organization_id === (string) $user->organization_id;
        }

        if ($user->isHost()) {
            return (string) $establishment->id === (string) $user->establishment_id;
        }

        return false;
    }

    /**
     * Détermine si l'utilisateur peut créer un établissement.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isAgent();
    }

    /**
     * Détermine si l'utilisateur peut modifier un établissement.
     */
    public function update(User $user, Establishment $establishment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer un établissement.
     */
    public function delete(User $user, Establishment $establishment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }
}
