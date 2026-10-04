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

    public function findByQrCodeToken(string $qrCodeToken): ?Ticket;

    public function getCalledTicketsForQueue(string $queueId): Collection;

    public function getServingTicketsForQueue(string $queueId): Collection;

    public function getRecentActivityForQueue(string $queueId, int $limit = 30): Collection;

    public function getCountsByStatusForQueue(string $queueId): array;

    public function getRecentlyServedTickets(string $queueId, int $limit = 10): Collection;

    public function getWaitingTicketsForQueue(string $queueId): Collection;

    public function getCalledTicketsExceedingGracePeriod(int $defaultGraceSeconds = 300): Collection;

    public function getDailyMetricsForQueue(string $queueId, string $date): array;

    public function getHourlyArrivalsForQueue(string $queueId, string $date): array;

    public function expireWaitingTicketsForQueue(string $queueId): int;
}
