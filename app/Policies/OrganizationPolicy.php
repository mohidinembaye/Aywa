<?php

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
     * L'administrateur a un accès complet aux organisations.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Détermine si l'utilisateur peut voir la liste complète des organisations.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Détermine si l'utilisateur peut consulter les informations de l'organisation.
     */
    public function view(User $user, Organization $organization): bool
    {
        return ! empty($user->organization_id) && (string) $user->organization_id === (string) $organization->id;
    }

    /**
     * Détermine si l'utilisateur peut créer une nouvelle organisation.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Détermine si l'utilisateur peut modifier les paramètres de l'organisation.
     */
    public function update(User $user, Organization $organization): bool
    {
        return $user->isAgent() && ! empty($user->organization_id) && (string) $user->organization_id === (string) $organization->id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer une organisation.
     */
    public function delete(User $user, Organization $organization): bool
    {
        return $user->isAdmin();
    }
}
