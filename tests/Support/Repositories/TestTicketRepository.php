<?php

namespace Tests\Support\Repositories;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Data\CreateTicketData;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use BadMethodCallException;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Implémentation de test du contrat TicketRepositoryInterface pour l'Incrément 7.
 *
 * Résout exclusivement les méthodes de lecture autorisées pour I7.
 * Purement Eloquent, zéro SQL brut.
 */
class TestTicketRepository implements TicketRepositoryInterface
{
    public function findById(string $id): ?Ticket
    {
        return Ticket::find($id);
    }

    public function findByTrackingCode(string $trackingCode): ?Ticket
    {
        return Ticket::where('tracking_code', $trackingCode)->first();
    }

    public function findByQrCodeToken(string $qrCodeToken): ?Ticket
    {
        return $this->findByTrackingCode($qrCodeToken);
    }

    public function getNextWaitingTicket(string $queueId): ?Ticket
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::WAITING)
            ->orderBy('joined_at', 'asc')
            ->first();
    }

    public function getWaitingTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::WAITING)
            ->orderBy('joined_at', 'asc')
            ->get();
    }

    public function getActiveTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->whereIn('status', [TicketStatus::WAITING, TicketStatus::CALLED, TicketStatus::SERVING])
            ->get();
    }

    public function countWaitingBefore(string $queueId, CarbonInterface $joinedAt, string $ticketId): int
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::WAITING)
            ->where('joined_at', '<', $joinedAt)
            ->count();
    }

    public function create(CreateTicketData $data): Ticket
    {
        throw new BadMethodCallException("Responsabilité I5 non autorisée dans l'Incrément 7.");
    }

    public function updateStatus(
        Ticket $ticket,
        TicketStatus $newStatus,
        ?string $userId = null
    ): Ticket {
        throw new BadMethodCallException("Mutation interdite : TicketStateMachine est l'unique mutateur de statut.");
    }

    public function getCalledTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::CALLED)
            ->orderBy('called_at', 'desc')
            ->get();
    }

    public function getServingTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::SERVING)
            ->orderBy('serving_at', 'desc')
            ->get();
    }

    public function getRecentActivityForQueue(string $queueId, int $limit = 30): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->whereIn('status', [TicketStatus::CALLED, TicketStatus::SERVING, TicketStatus::SERVED, TicketStatus::ABSENT])
            ->orderBy('updated_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getCountsByStatusForQueue(string $queueId): array
    {
        return [
            'waiting' => Ticket::where('queue_id', $queueId)->where('status', TicketStatus::WAITING)->count(),
            'called' => Ticket::where('queue_id', $queueId)->where('status', TicketStatus::CALLED)->count(),
            'serving' => Ticket::where('queue_id', $queueId)->where('status', TicketStatus::SERVING)->count(),
        ];
    }

    public function getRecentlyServedTickets(string $queueId, int $limit = 10): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::SERVED)
            ->whereNotNull('serving_at')
            ->whereNotNull('served_at')
            ->orderBy('served_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getCalledTicketsExceedingGracePeriod(int $defaultGraceSeconds = 300): Collection
    {
        return Ticket::where('status', TicketStatus::CALLED)->get();
    }

    public function getDailyMetricsForQueue(string $queueId, string $date): array
    {
        return [];
    }

    public function getHourlyArrivalsForQueue(string $queueId, string $date): array
    {
        return [];
    }

    public function expireWaitingTicketsForQueue(string $queueId): int
    {
        return Ticket::where('queue_id', $queueId)->where('status', TicketStatus::WAITING)->update(['status' => TicketStatus::EXPIRED]);
    }
}

