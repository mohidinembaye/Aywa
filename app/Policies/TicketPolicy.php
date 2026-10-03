<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Policy d'autorisation pour les tickets (view, update, callNext, checkIn, start, complete, absent)

namespace App\Policies;

use App\Models\Queue;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * TicketPolicy - Contrôle d'accès strict sur les tickets et le cycle de service.
 *
 * RÈGLE FONDAMENTALE DE SÉCURITÉ AYWA :
 * Un compte hôte n'a JAMAIS accès aux actions de traitement de guichet :
 * - callNext (appeler) -> Refusé (403)
 * - startServing (commencer) -> Refusé (403)
 * - completeServing (terminer) -> Refusé (403)
 * - markAbsent (marquer absent) -> Refusé (403)
 * En revanche, l'hôte PEUT valider la présence :
 * - checkIn (pointer / valider l'arrivée) -> Autorisé pour son établissement.
 */
class TicketPolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut consulter les détails d'un ticket.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $ticket->queue?->service?->establishment;
        if (!$establishment) {
            return false;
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
     * Détermine si l'utilisateur peut modifier un ticket.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // L'hôte ne peut pas modifier un ticket
        if ($user->isHost()) {
            return false;
        }

        $establishment = $ticket->queue?->service?->establishment;
        if (!$establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut appeler le prochain ticket de la file (callNext).
     *
     * @param User $user Utilisateur connecté
     * @param Ticket|Queue $target Ticket ciblé ou file d'attente
     * @return bool
     */
    public function callNext(User $user, Ticket|Queue $target): bool
    {
        // 1. Interdiction formelle et absolue pour le rôle Hôte
        if ($user->isHost()) {
            return false;
        }

        // 2. L'administrateur de la plateforme est autorisé
        if ($user->isAdmin()) {
            return true;
        }

        // 3. Récupération de l'établissement concerné
        $establishment = $target instanceof Ticket
            ? $target->queue?->service?->establishment
            : $target->service?->establishment;

        if (!$establishment) {
            return false;
        }

        // 4. L'agent ne peut appeler que pour les services de sa propre organisation
        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut commencer la prise en charge d'un ticket.
     */
    public function startServing(User $user, Ticket $ticket): bool
    {
        // Un hôte ne peut jamais commencer la prise en charge d'un ticket
        if ($user->isHost()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $ticket->queue?->service?->establishment;
        if (!$establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut terminer le traitement d'un ticket (servi).
     */
    public function completeServing(User $user, Ticket $ticket): bool
    {
        // Un hôte ne peut jamais terminer le traitement d'un ticket
        if ($user->isHost()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $ticket->queue?->service?->establishment;
        if (!$establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut marquer un usager comme absent.
     */
    public function markAbsent(User $user, Ticket $ticket): bool
    {
        // Un hôte ne peut jamais marquer un ticket absent
        if ($user->isHost()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $ticket->queue?->service?->establishment;
        if (!$establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut valider la présence de l'usager (check-in / pointage).
     * Les hôtes (pour leur établissement) et les agents (pour leur organisation) ont ce droit.
     */
    public function checkIn(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $ticket->queue?->service?->establishment;
        if (!$establishment) {
            return false;
        }

        // Pour un hôte : autorisé strictement sur les tickets de son établissement
        if ($user->isHost()) {
            return (string) $establishment->id === (string) $user->establishment_id;
        }

        // Pour un agent : autorisé sur les tickets de toute son organisation
        if ($user->isAgent()) {
            return (string) $establishment->organization_id === (string) $user->organization_id;
        }

        return false;
    }
}
