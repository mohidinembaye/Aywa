<?php

namespace App\Policies;

use App\Models\Queue;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * QueuePolicy - Règle les autorisations sur les files d'attente quotidiennes.
 * Combine le contrôle d'accès RBAC multi-tenant (I04) et la gestion FIFO (I06).
 */
class QueuePolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut visualiser la liste des files d'attente.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAgent() || $user->isHost();
    }

    /**
     * Détermine si l'utilisateur peut consulter l'état d'une file d'attente spécifique.
     */
    public function view(User $user, Queue $queue): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $queue->service?->establishment;
        if (! $establishment) {
            return false;
        }

        // Un agent peut voir les files de son organisation
        if ($user->isAgent()) {
            return (string) $establishment->organization_id === (string) $user->organization_id;
        }

        // Un hôte peut voir les files de son établissement (ou de son organisation si non affecté)
        if ($user->isHost()) {
            if (! empty($user->establishment_id)) {
                return (string) $establishment->id === (string) $user->establishment_id;
            }

            return (string) $establishment->organization_id === (string) $user->organization_id;
        }

        return false;
    }

    /**
     * Détermine si l'utilisateur peut appeler le ticket suivant dans la file (Action FIFO).
     */
    public function callNext(User $user, Queue $queue): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Seul un agent est habilité à appeler le ticket suivant
        if (! $user->isAgent()) {
            return false;
        }

        $establishment = $queue->service?->establishment;
        if (! $establishment) {
            return true;
        }

        return (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut créer ou ouvrir une nouvelle file d'attente journalière.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isAgent();
    }

    /**
     * Détermine si l'utilisateur peut modifier ou changer le statut d'une file (open, paused, closed).
     */
    public function update(User $user, Queue $queue): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Un hôte ne peut jamais modifier le statut d'une file
        if ($user->isHost()) {
            return false;
        }

        $establishment = $queue->service?->establishment;
        if (! $establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer une file d'attente.
     */
    public function delete(User $user, Queue $queue): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $queue->service?->establishment;
        if (! $establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }
}
