<?php

namespace App\Services;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Data\QueueSnapshotData;
use App\Enums\TicketStatus;
use App\Models\Queue;
use App\Models\Ticket;
use App\Queue\Queries\NextTicketQuery;
use App\Queue\Queries\QueuePositionQuery;
use Illuminate\Support\Facades\DB;

class QueueService
{
    public function __construct(
        protected QueueRepositoryInterface $queueRepository,
        protected TicketRepositoryInterface $ticketRepository,
        protected NextTicketQuery $nextTicketQuery,
        protected QueuePositionQuery $queuePositionQuery,
    ) {}

    public function callNext(string $queueId, ?string $agentId = null): ?Ticket
    {
        $queue = $this->queueRepository->findById($queueId);

        if (! $queue) {
            return null;
        }

        return DB::transaction(function () use ($queueId, $agentId) {
            $ticket = Ticket::query()
                ->where('queue_id', $queueId)
                ->where('status', TicketStatus::WAITING)
                ->orderBy('joined_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                return null;
            }

            $this->ticketRepository->updateStatus($ticket, TicketStatus::CALLED, $agentId);

            return $ticket->fresh();
        }, 3);
    }

    public function positionOf(string $queueId, string $ticketId): int
    {
        return $this->queuePositionQuery->forTicket($queueId, $ticketId);
    }

    public function snapshot(string $queueId): QueueSnapshotData
    {
        $queue = $this->queueRepository->findById($queueId);

        if (! $queue) {
            throw new \RuntimeException('Queue introuvable.');
        }

        $activeTickets = $this->ticketRepository->getActiveTicketsForQueue($queueId)
            ->sortBy(fn (Ticket $ticket) => [$ticket->joined_at->timestamp, $ticket->id]);

        $nextTicket = $this->nextTicketQuery->forQueue($queueId);
        $currentlyCalled = $activeTickets->first(fn (Ticket $ticket) => $ticket->status === TicketStatus::CALLED);
        $currentlyServing = $activeTickets->first(fn (Ticket $ticket) => $ticket->status === TicketStatus::SERVING);

        return new QueueSnapshotData(
            queueId: $queue->id,
            serviceName: $queue->service?->name ?? 'Service',
            organizationName: $queue->service?->establishment?->organization?->name ?? 'Organisation',
            waitingCount: $activeTickets->filter(fn (Ticket $ticket) => $ticket->status === TicketStatus::WAITING)->count(),
            currentlyCalledNumber: $currentlyCalled?->number,
            currentlyServingNumber: $currentlyServing?->number,
            nextTickets: $activeTickets->take(5)->map(fn (Ticket $ticket) => $ticket->number)->all(),
        );
    }
}
