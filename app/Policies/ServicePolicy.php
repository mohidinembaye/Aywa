<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Policy d'autorisation pour les guichets et services métiers

namespace App\Policies;

use App\Models\Service;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * ServicePolicy - Détermine les droits d'accès et d'administration des services/guichets.
 */
class ServicePolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut lister les services.
     */
    public function viewAny(User $user): bool
    {
        // Un agent ou un admin peut afficher la liste des services
        return $user->isAdmin() || $user->isAgent();
    }

    /**
     * Détermine si l'utilisateur peut consulter un service précis.
     */
    public function view(User $user, Service $service): bool
    {
        // L'admin de la plateforme a un accès global
        if ($user->isAdmin()) {
            return true;
        }

        // Chargement défensif de la relation établissement si nécessaire
        $establishment = $service->establishment;
        if (! $establishment) {
            return false;
        }

        // Pour un agent : doit obligatoirement être de la même organisation
        if ($user->isAgent()) {
            return (string) $establishment->organization_id === (string) $user->organization_id;
        }

        // Pour un hôte : doit obligatoirement être du même établissement
        if ($user->isHost()) {
            return (string) $establishment->id === (string) $user->establishment_id;
        }

        return false;
    }

    /**
     * Détermine si l'utilisateur peut créer un nouveau service.
     */
    public function create(User $user): bool
    {
        // Seul un agent (pour son organisation) ou un administrateur peut créer un service
        return $user->isAdmin() || $user->isAgent();
    }

    /**
     * Détermine si l'utilisateur peut mettre à jour un service.
     */
    public function update(User $user, Service $service): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $service->establishment;
        if (! $establishment) {
            return false;
        }

        // L'agent peut modifier uniquement les services de son organisation
        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer un service.
     */
    public function delete(User $user, Service $service): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $service->establishment;
        if (! $establishment) {
            return false;
        }

        // Suppression restreinte à l'agent de l'organisation
        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }
}
