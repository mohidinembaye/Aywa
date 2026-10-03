<?php

namespace App\Contracts\Repositories;

use App\Data\CreateTicketData;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

interface TicketRepositoryInterface
{
    public function create(CreateTicketData $data): Ticket;

    public function findById(string $id): ?Ticket;

    public function findByTrackingCode(string $trackingCode): ?Ticket;

    public function getNextWaitingTicket(string $queueId): ?Ticket;

    public function updateStatus(Ticket $ticket, TicketStatus $newStatus, ?string $userId = null): Ticket;

    public function countWaitingBefore(string $queueId, CarbonInterface $joinedAt, string $ticketId): int;

    public function getActiveTicketsForQueue(string $queueId): Collection;
}
