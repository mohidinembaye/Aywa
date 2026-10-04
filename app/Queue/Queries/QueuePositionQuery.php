<?php

namespace App\Queue\Queries;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Models\Ticket;

final class QueuePositionQuery
{
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
    ) {}

    public function forTicket(string $queueId, string|Ticket $ticket): int
    {
        $ticketId = $ticket instanceof Ticket ? $ticket->id : $ticket;
        $ticketModel = $this->ticketRepository->findById($ticketId);

        if (! $ticketModel || $ticketModel->queue_id !== $queueId) {
            return 0;
        }

        return $this->ticketRepository->countWaitingBefore(
            $queueId,
            $ticketModel->joined_at,
            $ticketModel->id
        );
    }

    public function forQueue(string $queueId, string|Ticket $ticket): int
    {
        return $this->forTicket($queueId, $ticket);
    }
}
