<?php

namespace Tests\Support\Fakes;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Data\CreateTicketData;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class FakeTicketRepository implements TicketRepositoryInterface
{
    /** @var array<string, Ticket> */
    protected array $tickets = [];

    protected int $autoNumber = 40;

    public function create(CreateTicketData $data): Ticket
    {
        $this->autoNumber++;
        $ticket = new Ticket;
        $ticket->id = (string) Str::uuid();
        $ticket->queue_id = $data->queueId;
        $ticket->number = 'A'.$this->autoNumber;
        $ticket->tracking_code = 'AYWA-'.$ticket->number.'-'.strtoupper(Str::random(3));
        $ticket->source = $data->source;
        $ticket->status = TicketStatus::WAITING;
        $ticket->joined_at = Carbon::now('UTC');
        $ticket->created_by = $data->createdByUserId;

        $this->tickets[$ticket->id] = $ticket;

        return $ticket;
    }

    public function findById(string $id): ?Ticket
    {
        return $this->tickets[$id] ?? null;
    }

    public function findByTrackingCode(string $trackingCode): ?Ticket
    {
        foreach ($this->tickets as $ticket) {
            if ($ticket->tracking_code === $trackingCode) {
                return $ticket;
            }
        }

        return null;
    }

    public function getNextWaitingTicket(string $queueId): ?Ticket
    {
        $waiting = collect($this->tickets)
            ->filter(fn (Ticket $t) => $t->queue_id === $queueId && $t->status === TicketStatus::WAITING)
            ->sortBy('joined_at')
            ->first();

        return $waiting;
    }

    public function updateStatus(Ticket $ticket, TicketStatus $newStatus, ?string $userId = null): Ticket
    {
        $ticket->status = $newStatus;
        if ($newStatus === TicketStatus::CALLED) {
            $ticket->called_at = Carbon::now('UTC');
            $ticket->called_by = $userId;
        } elseif ($newStatus === TicketStatus::SERVING) {
            $ticket->serving_at = Carbon::now('UTC');
        } elseif ($newStatus === TicketStatus::SERVED) {
            $ticket->served_at = Carbon::now('UTC');
        }

        $this->tickets[$ticket->id] = $ticket;

        return $ticket;
    }

    public function countWaitingBefore(string $queueId, CarbonInterface $joinedAt, string $ticketId): int
    {
        return collect($this->tickets)
            ->filter(function (Ticket $t) use ($queueId, $joinedAt, $ticketId) {
                if ($t->queue_id !== $queueId || $t->status !== TicketStatus::WAITING) {
                    return false;
                }

                return $t->joined_at->lessThan($joinedAt) || ($t->joined_at->equalTo($joinedAt) && $t->id < $ticketId);
            })
            ->count();
    }

    public function getActiveTicketsForQueue(string $queueId): Collection
    {
        return collect($this->tickets)
            ->filter(fn (Ticket $t) => $t->queue_id === $queueId && in_array($t->status, [TicketStatus::WAITING, TicketStatus::CALLED, TicketStatus::SERVING]))
            ->values();
    }

    public function findByQrCodeToken(string $qrCodeToken): ?Ticket
    {
        foreach ($this->tickets as $ticket) {
            if ($ticket->tracking_code === $qrCodeToken || ($ticket->qr_code_token ?? null) === $qrCodeToken) {
                return $ticket;
            }
        }

        return null;
    }

    public function getCalledTicketsForQueue(string $queueId): Collection
    {
        return collect($this->tickets)
            ->filter(fn (Ticket $t) => $t->queue_id === $queueId && $t->status === TicketStatus::CALLED)
            ->sortByDesc('called_at')
            ->values();
    }

    public function getServingTicketsForQueue(string $queueId): Collection
    {
        return collect($this->tickets)
            ->filter(fn (Ticket $t) => $t->queue_id === $queueId && $t->status === TicketStatus::SERVING)
            ->sortByDesc('serving_at')
            ->values();
    }

    public function getRecentActivityForQueue(string $queueId, int $limit = 30): Collection
    {
        return collect($this->tickets)
            ->filter(fn (Ticket $t) => $t->queue_id === $queueId && in_array($t->status, [TicketStatus::CALLED, TicketStatus::SERVING, TicketStatus::SERVED, TicketStatus::ABSENT]))
            ->values()
            ->take($limit);
    }

    public function getCountsByStatusForQueue(string $queueId): array
    {
        return [
            'waiting' => collect($this->tickets)->filter(fn (Ticket $t) => $t->queue_id === $queueId && $t->status === TicketStatus::WAITING)->count(),
            'called' => collect($this->tickets)->filter(fn (Ticket $t) => $t->queue_id === $queueId && $t->status === TicketStatus::CALLED)->count(),
            'serving' => collect($this->tickets)->filter(fn (Ticket $t) => $t->queue_id === $queueId && $t->status === TicketStatus::SERVING)->count(),
        ];
    }

    public function getRecentlyServedTickets(string $queueId, int $limit = 10): Collection
    {
        return collect($this->tickets)
            ->filter(fn (Ticket $t) => $t->queue_id === $queueId && $t->status === TicketStatus::SERVED && ! empty($t->serving_at) && ! empty($t->served_at))
            ->sortByDesc('served_at')
            ->values()
            ->take($limit);
    }

    public function getWaitingTicketsForQueue(string $queueId): Collection
    {
        return collect($this->tickets)
            ->filter(fn (Ticket $t) => $t->queue_id === $queueId && $t->status === TicketStatus::WAITING)
            ->sortBy('joined_at')
            ->values();
    }

    public function getCalledTicketsExceedingGracePeriod(int $defaultGraceSeconds = 300): Collection
    {
        $now = Carbon::now('UTC');

        return collect($this->tickets)
            ->filter(function (Ticket $t) use ($now, $defaultGraceSeconds) {
                if ($t->status !== TicketStatus::CALLED || empty($t->called_at)) {
                    return false;
                }
                $calledAt = $t->called_at instanceof Carbon ? $t->called_at : Carbon::parse($t->called_at);

                return $calledAt->copy()->addSeconds($defaultGraceSeconds)->lessThanOrEqualTo($now);
            })
            ->values();
    }

    public function getDailyMetricsForQueue(string $queueId, string $date): array
    {
        $queueTickets = collect($this->tickets)->filter(fn (Ticket $t) => $t->queue_id === $queueId);

        return [
            'total' => $queueTickets->count(),
            'waiting' => $queueTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::WAITING)->count(),
            'called' => $queueTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::CALLED)->count(),
            'serving' => $queueTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::SERVING)->count(),
            'served' => $queueTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::SERVED)->count(),
            'absent' => $queueTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::ABSENT)->count(),
            'cancelled' => $queueTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::CANCELLED)->count(),
            'expired' => $queueTickets->filter(fn (Ticket $t) => $t->status === TicketStatus::EXPIRED)->count(),
            'avg_wait_minutes' => 5.0,
            'avg_service_minutes' => 10.0,
        ];
    }

    public function getHourlyArrivalsForQueue(string $queueId, string $date): array
    {
        $hourly = [];
        for ($h = 8; $h <= 18; $h++) {
            $key = sprintf('%02dh', $h);
            $hourly[$key] = 0;
        }

        return $hourly;
    }

    public function expireWaitingTicketsForQueue(string $queueId): int
    {
        $count = 0;
        foreach ($this->tickets as $ticket) {
            if ($ticket->queue_id === $queueId && $ticket->status === TicketStatus::WAITING) {
                $ticket->status = TicketStatus::EXPIRED;
                $count++;
            }
        }

        return $count;
    }
}
