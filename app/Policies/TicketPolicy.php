<?php

namespace App\Policies;

use App\Models\Queue;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * TicketPolicy - Contrôle d'accès strict sur les tickets et le cycle de service.
 * Combine les règles RBAC multi-tenant (I04) et les actions du guichet de cycle de vie (I07).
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
        if (! $establishment) {
            return false;
        }

        if ($user->isAgent()) {
            return (string) $establishment->organization_id === (string) $user->organization_id;
        }

        if ($user->isHost()) {
            if (! empty($user->establishment_id)) {
                return (string) $establishment->id === (string) $user->establishment_id;
            }

            return (string) $establishment->organization_id === (string) $user->organization_id;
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
        if (! $establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut appeler le prochain ticket (callNext / call).
     * Accepte Ticket, Queue, ou le nom de classe Ticket::class.
     */
    public function callNext(User $user, Ticket|Queue|string|null $target = null): bool
    {
        // 1. Interdiction formelle et absolue pour le rôle Hôte
        if ($user->isHost()) {
            return false;
        }

        // 2. Administrateur autorisé
        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isAgent()) {
            return false;
        }

        // 3. Appel générique (Ticket::class ou null)
        if ($target === null || is_string($target)) {
            return true;
        }

        // 4. Contrôle tenant si une instance spécifique est transmise
        $establishment = $target instanceof Ticket
            ? $target->queue?->service?->establishment
            : ($target instanceof Queue ? $target->service?->establishment : null);

        if (! $establishment) {
            return true;
        }

        return (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Alias I07 pour callNext.
     */
    public function call(User $user, Ticket|Queue|string|null $target = null): bool
    {
        return $this->callNext($user, $target);
    }

    /**
     * Détermine si l'utilisateur peut commencer la prise en charge d'un ticket.
     */
    public function startServing(User $user, Ticket $ticket): bool
    {
        if ($user->isHost()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $ticket->queue?->service?->establishment;
        if (! $establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Alias I07 pour startServing.
     */
    public function start(User $user, Ticket $ticket): bool
    {
        return $this->startServing($user, $ticket);
    }

    /**
     * Détermine si l'utilisateur peut terminer le traitement d'un ticket.
     */
    public function completeServing(User $user, Ticket $ticket): bool
    {
        if ($user->isHost()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $ticket->queue?->service?->establishment;
        if (! $establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Alias I07 pour completeServing.
     */
    public function finish(User $user, Ticket $ticket): bool
    {
        return $this->completeServing($user, $ticket);
    }

    /**
     * Détermine si l'utilisateur peut marquer un usager comme absent.
     */
    public function markAbsent(User $user, Ticket $ticket): bool
    {
        if ($user->isHost()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $ticket->queue?->service?->establishment;
        if (! $establishment) {
            return false;
        }

        return $user->isAgent() && (string) $establishment->organization_id === (string) $user->organization_id;
    }

    /**
     * Alias I07 pour markAbsent.
     */
    public function absent(User $user, Ticket $ticket): bool
    {
        return $this->markAbsent($user, $ticket);
    }

    /**
     * Détermine si l'utilisateur peut valider la présence de l'usager (pointage / scan QR).
     */
    public function checkIn(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        $establishment = $ticket->queue?->service?->establishment;
        if (! $establishment) {
            return false;
        }

        if ($user->isHost()) {
            if (! empty($user->establishment_id)) {
                return (string) $establishment->id === (string) $user->establishment_id;
            }

            return (string) $establishment->organization_id === (string) $user->organization_id;
        }

        if ($user->isAgent()) {
            return (string) $establishment->organization_id === (string) $user->organization_id;
        }

        return false;
    }
}
