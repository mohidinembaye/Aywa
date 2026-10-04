<?php

namespace App\Services;

use App\Data\CreateTicketData;
use App\Data\QueueSnapshotData;
use App\Models\Queue;
use App\Models\Ticket;
use Illuminate\Support\Collection;

/**
 * Gestionnaire unifié pour la façade AywaQueue.
 * Orchestre les opérations de files d'attente et tickets en déléguant
 * strictement aux services métiers existants (TicketService & QueueService).
 */
class AywaQueueManager
{
    public function __construct(
        protected TicketService $ticketService,
        protected QueueService $queueService,
    ) {}

    /**
     * Appelle le prochain ticket en attente dans la file.
     */
    public function callNext(string $queueId, ?string $agentUserId = null): ?Ticket
    {
        return $this->ticketService->callNext($queueId, $agentUserId);
    }

    /**
     * Enregistre la prise d'un nouveau ticket.
     */
    public function takeTicket(CreateTicketData $data): Ticket
    {
        return $this->ticketService->takeTicket($data);
    }

    /**
     * Recherche un ticket par son identifiant UUID ou son code de suivi (tracking_code).
     */
    public function findTicket(string $identifier): ?Ticket
    {
        return $this->ticketService->findTicket($identifier);
    }

    /**
     * Génère un snapshot immuable de l'état actuel de la file d'attente.
     */
    public function getSnapshot(string $queueId): ?QueueSnapshotData
    {
        return $this->queueService->getSnapshot($queueId);
    }

    /**
     * Calcule la position en direct et le temps d'attente estimé pour un ticket.
     *
     * @return array<string, mixed>
     */
    public function calculatePosition(Ticket $ticket): array
    {
        return $this->ticketService->calculatePosition($ticket);
    }

    /**
     * Démarre la prise en charge d'un ticket.
     */
    public function serve(Ticket $ticket, ?string $agentUserId = null): Ticket
    {
        return $this->ticketService->serve($ticket, $agentUserId);
    }

    /**
     * Clôture un ticket servi.
     */
    public function complete(Ticket $ticket, ?string $agentUserId = null): Ticket
    {
        return $this->ticketService->complete($ticket, $agentUserId);
    }

    /**
     * Marque un ticket comme absent.
     */
    public function markAbsent(Ticket $ticket, ?string $agentUserId = null, ?string $reason = null): Ticket
    {
        return $this->ticketService->markAbsent($ticket, $agentUserId, $reason);
    }

    /**
     * Récupère la liste des tickets actifs pour une file.
     *
     * @return Collection<int, Ticket>
     */
    public function getActiveTickets(string $queueId): Collection
    {
        return $this->ticketService->getActiveTickets($queueId);
    }

    /**
     * Recherche une file d'attente par son identifiant UUID.
     */
    public function findQueue(string $id): ?Queue
    {
        return $this->queueService->findById($id);
    }
}
