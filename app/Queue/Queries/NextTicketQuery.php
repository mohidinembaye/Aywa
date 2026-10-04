<?php

namespace App\Queue\Queries;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Models\Ticket;

final class NextTicketQuery
{
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
    ) {}

    public function forQueue(string $queueId): ?Ticket
    {
        return $this->ticketRepository->getNextWaitingTicket($queueId);
    }

    public function __invoke(string $queueId): ?Ticket
    {
        return $this->forQueue($queueId);
    }
}
