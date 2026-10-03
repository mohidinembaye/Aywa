<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Policy d'autorisation pour les organisations (multi-tenant)

namespace App\Policies;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * OrganizationPolicy - Régit l'accès aux fiches des organisations de la plateforme.
 */
class OrganizationPolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut voir la liste complète des organisations.
     */
    public function viewAny(User $user): bool
    {
        // Seul l'administrateur de la plateforme a une vue d'ensemble sur toutes les organisations
        return $user->isAdmin();
    }

    /**
     * Détermine si l'utilisateur peut consulter les détails d'une organisation.
     */
    public function view(User $user, Organization $organization): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Un utilisateur (agent ou hôte) ne peut voir que sa propre organisation
        return (string) $organization->id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut créer une nouvelle organisation.
     */
    public function create(User $user): bool
    {
        // Seul l'administrateur de la plateforme peut onboarder une nouvelle organisation
        return $user->isAdmin();
    }

    /**
     * Détermine si l'utilisateur peut mettre à jour une organisation.
     */
    public function update(User $user, Organization $organization): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // L'agent peut mettre à jour les coordonnées de sa propre organisation
        return $user->isAgent() && (string) $organization->id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer une organisation.
     */
    public function delete(User $user, Organization $organization): bool
    {
        return $user->isAdmin();
    }
}
