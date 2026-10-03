<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Policy d'autorisation pour les files d'attente journalières (Queues)

namespace App\Policies;

use App\Models\Queue;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * QueuePolicy - Règle les autorisations sur les files d'attente quotidiennes.
 */
class QueuePolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut visualiser la liste des files d'attente.
     */
    public function viewAny(User $user): bool
    {
        // Tous les rôles authentifiés ont un espace pour visualiser les files (selon leur périmètre)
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

        // Récupération de l'établissement auquel la file est rattachée via le service
        $establishment = $queue->service?->establishment;
        if (!$establishment) {
            return false;
        }

        // Un agent ne peut voir que les files de son organisation
        if ($user->isAgent()) {
            return (string) $establishment->organization_id === (string) $user->organization_id;
        }

        // Un hôte ne peut voir STRICTEMENT que la file de son établissement d'affectation
        if ($user->isHost()) {
            return (string) $establishment->id === (string) $user->establishment_id;
        }

        return false;
    }

    /**
     * Détermine si l'utilisateur peut créer ou ouvrir une nouvelle file d'attente journalière.
     */
    public function create(User $user): bool
    {
        // L'hôte n'a AUCUN droit de création de file : seuls l'agent et l'admin peuvent le faire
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
        if (!$establishment) {
            return false;
        }

        // Un agent peut modifier les files de sa propre organisation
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
        if (!$establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }
}
