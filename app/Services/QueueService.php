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
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class QueueService
{
    public function __construct(
        protected QueueRepositoryInterface $queueRepository,
        protected TicketRepositoryInterface $ticketRepository,
        protected ?NextTicketQuery $nextTicketQuery = null,
        protected ?QueuePositionQuery $queuePositionQuery = null,
    ) {
        $this->nextTicketQuery ??= new NextTicketQuery($this->ticketRepository);
        $this->queuePositionQuery ??= new QueuePositionQuery($this->ticketRepository);
    }

    public function findById(string $id): ?Queue
    {
        return $this->queueRepository->findById($id);
    }

    /**
     * Génère le snapshot immuable de l'état d'une file d'attente via les repositories.
     */
    public function getSnapshot(string $queueId): ?QueueSnapshotData
    {
        $queue = $this->findById($queueId);
        if (! $queue) {
            return null;
        }

        $service = $queue->service;
        $organization = $service?->establishment?->organization;

        // Délégation exclusive au contrat TicketRepositoryInterface
        $activeTickets = $this->ticketRepository->getActiveTicketsForQueue($queueId);

        $waitingTickets = $activeTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::WAITING)->values();
        $currentlyCalled = $activeTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::CALLED)->sortByDesc('called_at')->first();
        $currentlyServing = $activeTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::SERVING)->sortByDesc('serving_at')->first();

        $durationPerTicket = $service?->default_duration_minutes ?? 5;
        $estimatedWaitTime = $waitingTickets->count() * $durationPerTicket;

        return new QueueSnapshotData(
            queueId: $queue->id,
            serviceName: $service?->name ?? 'Service',
            organizationName: $organization?->name ?? 'Organisation',
            waitingCount: $waitingTickets->count(),
            currentlyCalledNumber: $currentlyCalled?->number,
            currentlyServingNumber: $currentlyServing?->number,
            nextTickets: $waitingTickets->take(5)->pluck('number')->all(),
            estimatedWaitTimeMinutes: $estimatedWaitTime,
        );
    }

    /**
     * Retourne les données brutes (modèles, métriques et collections) du tableau de bord agent via les repositories.
     *
     * @return array{queue: Queue, metrics: array<string, int>, currently_called: ?Ticket, currently_serving: ?Ticket, waiting_tickets: Collection<int, Ticket>} | null
     */
    public function getAgentDashboardData(string $queueId): ?array
    {
        $queue = $this->findById($queueId);
        if (! $queue) {
            return null;
        }

        // Délégation exclusive au contrat TicketRepositoryInterface
        $activeTickets = $this->ticketRepository->getActiveTicketsForQueue($queueId);

        $waitingTickets = $activeTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::WAITING)->values();
        $calledTickets = $activeTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::CALLED)->values();
        $servingTickets = $activeTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::SERVING)->values();

        return [
            'queue' => $queue,
            'metrics' => [
                'waiting_count' => $waitingTickets->count(),
                'called_count' => $calledTickets->count(),
                'serving_count' => $servingTickets->count(),
                'total_active' => $activeTickets->count(),
            ],
            'currently_called' => $calledTickets->first(),
            'currently_serving' => $servingTickets->first(),
            'waiting_tickets' => $waitingTickets,
        ];
    }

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
