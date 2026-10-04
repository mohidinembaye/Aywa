<?php

namespace App\Policies;

use App\Models\Establishment;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * TicketPolicy - Contrôle d'accès strict sur les tickets et le cycle de service.
 * Combine les règles RBAC multi-tenant (I04), les actions guichet (I07), et les politiques de sécurité (I11).
 */
class TicketPolicy
{
    use HandlesAuthorization;

    /**
     * L'administrateur système a tous les droits transverses.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Détermine si l'utilisateur peut consulter les détails d'un ticket.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        $ticketOrgId = $this->resolveTicketOrganizationId($ticket);

        if (empty($user->organization_id) || (string) $user->organization_id !== (string) $ticketOrgId) {
            return false;
        }

        if ($user->isHost()) {
            $ticketEstId = $this->resolveTicketEstablishmentId($ticket);

            if (! empty($user->establishment_id)) {
                return (string) $user->establishment_id === (string) $ticketEstId;
            }

            return true;
        }

        return $user->isAgent();
    }

    /**
     * Détermine si l'utilisateur peut modifier un ticket.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->isHost()) {
            return false;
        }

        $ticketOrgId = $this->resolveTicketOrganizationId($ticket);

        return $user->isAgent() && ! empty($user->organization_id) && (string) $ticketOrgId === (string) $user->organization_id;
    }

    /**
     * Détermine si l'utilisateur peut appeler le prochain ticket (callNext / call).
     * Accepte Ticket, Queue, ou le nom de classe Ticket::class.
     */
    public function callNext(User $user, Ticket|Queue|string|null $target = null): bool
    {
        // Interdiction formelle et absolue pour le rôle Hôte
        if ($user->isHost()) {
            return false;
        }

        if (! $user->isAgent()) {
            return false;
        }

        // Appel générique sans instance spécifique
        if ($target === null || is_string($target)) {
            return true;
        }

        /** @var Service|null $queueService */
        $queueService = $target instanceof Queue ? $target->service : null;
        $ticketOrgId = $target instanceof Ticket
            ? $this->resolveTicketOrganizationId($target)
            : $queueService?->establishment?->organization_id;

        if (! $ticketOrgId) {
            return true;
        }

        return ! empty($user->organization_id) && (string) $user->organization_id === (string) $ticketOrgId;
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

        $ticketOrgId = $this->resolveTicketOrganizationId($ticket);

        return $user->isAgent() && ! empty($user->organization_id) && (string) $ticketOrgId === (string) $user->organization_id;
    }

    /**
     * Alias I07 pour startServing.
     */
    public function start(User $user, Ticket $ticket): bool
    {
        return $this->startServing($user, $ticket);
    }

    /**
     * Alias I11 pour startServing.
     */
    public function serve(User $user, Ticket $ticket): bool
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

        $ticketOrgId = $this->resolveTicketOrganizationId($ticket);

        return $user->isAgent() && ! empty($user->organization_id) && (string) $ticketOrgId === (string) $user->organization_id;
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

        $ticketOrgId = $this->resolveTicketOrganizationId($ticket);

        return $user->isAgent() && ! empty($user->organization_id) && (string) $ticketOrgId === (string) $user->organization_id;
    }

    /**
     * Alias I07 pour markAbsent.
     */
    public function absent(User $user, Ticket $ticket): bool
    {
        return $this->markAbsent($user, $ticket);
    }

    /**
     * Détermine si l'utilisateur peut annuler administrativement un ticket.
     */
    public function cancel(User $user, Ticket $ticket): bool
    {
        $ticketOrgId = $this->resolveTicketOrganizationId($ticket);

        return $user->isAgent() && ! empty($user->organization_id) && (string) $user->organization_id === (string) $ticketOrgId;
    }

    /**
     * Détermine si l'utilisateur peut valider la présence de l'usager (pointage / scan QR).
     */
    public function checkIn(User $user, Ticket $ticket): bool
    {
        $ticketOrgId = $this->resolveTicketOrganizationId($ticket);

        if (empty($user->organization_id) || (string) $user->organization_id !== (string) $ticketOrgId) {
            return false;
        }

        if ($user->isHost()) {
            $ticketEstId = $this->resolveTicketEstablishmentId($ticket);

            if (! empty($user->establishment_id)) {
                return (string) $user->establishment_id === (string) $ticketEstId;
            }

            return true;
        }

        return $user->isAgent();
    }

    /**
     * Résout l'identifiant de l'organisation via les relations réelles du modèle.
     */
    protected function resolveTicketOrganizationId(Ticket $ticket): ?string
    {
        $ticket->loadMissing('queue.service.establishment');

        /** @var Queue|null $queue */
        $queue = $ticket->queue;
        /** @var Service|null $service */
        $service = $queue?->service;
        /** @var Establishment|null $establishment */
        $establishment = $service?->establishment;

        return $establishment?->organization_id;
    }

    /**
     * Résout l'identifiant de l'établissement via les relations réelles du modèle.
     */
    protected function resolveTicketEstablishmentId(Ticket $ticket): ?string
    {
        $ticket->loadMissing('queue.service.establishment');

        /** @var Queue|null $queue */
        $queue = $ticket->queue;
        /** @var Service|null $service */
        $service = $queue?->service;

        return $service?->establishment_id;
    }
}
