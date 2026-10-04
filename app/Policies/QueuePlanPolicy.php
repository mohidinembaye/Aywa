<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Policy d'autorisation pour la planification hebdomadaire des files (QueuePlan)

namespace App\Policies;

use App\Models\QueuePlan;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * QueuePlanPolicy - Contrôle d'accès sur les plans d'ouverture hebdomadaires des files.
 */
class QueuePlanPolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut lister les plans de files.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAgent();
    }

    /**
     * Détermine si l'utilisateur peut consulter un plan spécifique.
     */
    public function view(User $user, QueuePlan $plan): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $plan->service?->establishment;
        if (! $establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut créer un nouveau plan d'ouverture.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isAgent();
    }

    /**
     * Détermine si l'utilisateur peut mettre à jour un plan existant.
     */
    public function update(User $user, QueuePlan $plan): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $plan->service?->establishment;
        if (! $establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer un plan de file.
     */
    public function delete(User $user, QueuePlan $plan): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $plan->service?->establishment;
        if (! $establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }
}
