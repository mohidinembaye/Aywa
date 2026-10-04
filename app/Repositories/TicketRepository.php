<?php

namespace App\Repositories;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Data\CreateTicketData;
use App\Enums\TicketStatus;
use App\Models\Queue;
use App\Models\Ticket;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class TicketRepository implements TicketRepositoryInterface
{
    public function create(CreateTicketData $data): Ticket
    {
        $queue = Queue::query()->findOrFail($data->queueId);

        $number = $this->nextNumberForQueue($queue->id);

        $ticket = Ticket::query()->create([
            'queue_id' => $queue->id,
            'number' => $number,
            'tracking_code' => 'AYWA-' . $number . '-' . strtoupper(Str::random(3)),
            'source' => $data->source,
            'status' => TicketStatus::WAITING,
            'joined_at' => Carbon::now('UTC'),
            'created_by' => $data->createdByUserId,
        ]);

        return $ticket->fresh();
    }

    public function findById(string $id): ?Ticket
    {
        return Ticket::query()->find($id);
    }

    public function findByTrackingCode(string $trackingCode): ?Ticket
    {
        return Ticket::query()->where('tracking_code', $trackingCode)->first();
    }

    public function getNextWaitingTicket(string $queueId): ?Ticket
    {
        return Ticket::query()
            ->where('queue_id', $queueId)
            ->where('status', TicketStatus::WAITING)
            ->orderBy('joined_at')
            ->orderBy('id')
            ->first();
    }

    public function updateStatus(Ticket $ticket, TicketStatus $newStatus, ?string $userId = null): Ticket
    {
        if (! $ticket->status->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException('Transition de statut non autorisée.');
        }

        $ticket->status = $newStatus;

        if ($newStatus === TicketStatus::CALLED) {
            $ticket->called_at = Carbon::now('UTC');
            $ticket->called_by = $userId;
        }

        if ($newStatus === TicketStatus::SERVING) {
            $ticket->serving_at = Carbon::now('UTC');
        }

        if ($newStatus === TicketStatus::SERVED) {
            $ticket->served_at = Carbon::now('UTC');
        }

        $ticket->save();

        return $ticket->fresh();
    }

    public function countWaitingBefore(string $queueId, CarbonInterface $joinedAt, string $ticketId): int
    {
        return Ticket::query()
            ->where('queue_id', $queueId)
            ->whereIn('status', [
                TicketStatus::WAITING,
                TicketStatus::CALLED,
                TicketStatus::SERVING,
            ])
            ->where(function ($query) use ($joinedAt, $ticketId) {
                $query->where('joined_at', '<', $joinedAt)
                    ->orWhere(function ($inner) use ($joinedAt, $ticketId) {
                        $inner->where('joined_at', $joinedAt)
                            ->where('id', '<', $ticketId);
                    });
            })
            ->count();
    }

    public function getActiveTicketsForQueue(string $queueId): Collection
    {
        return Ticket::query()
            ->where('queue_id', $queueId)
            ->whereIn('status', [
                TicketStatus::WAITING,
                TicketStatus::CALLED,
                TicketStatus::SERVING,
            ])
            ->orderBy('joined_at')
            ->orderBy('id')
            ->get();
    }

    protected function nextNumberForQueue(string $queueId): string
    {
        $last = Ticket::query()
            ->where('queue_id', $queueId)
            ->orderByDesc('number')
            ->value('number');

        if (! $last) {
            return 'A1';
        }

        preg_match('/^(\D+)(\d+)$/', $last, $matches);
        $prefix = $matches[1] ?? 'A';
        $sequence = (int) ($matches[2] ?? 1);

        return $prefix . ($sequence + 1);
    }

    public function findByQrCodeToken(string $qrCodeToken): ?Ticket
    {
        return Ticket::query()
            ->where('tracking_code', $qrCodeToken)
            ->orWhere('qr_code_token', $qrCodeToken)
            ->first();
    }

    public function getCalledTicketsForQueue(string $queueId): Collection
    {
        return Ticket::query()
            ->where('queue_id', $queueId)
            ->where('status', TicketStatus::CALLED)
            ->orderByDesc('called_at')
            ->get();
    }

    public function getServingTicketsForQueue(string $queueId): Collection
    {
        return Ticket::query()
            ->where('queue_id', $queueId)
            ->where('status', TicketStatus::SERVING)
            ->orderByDesc('serving_at')
            ->get();
    }

    public function getRecentActivityForQueue(string $queueId, int $limit = 30): Collection
    {
        return Ticket::query()
            ->where('queue_id', $queueId)
            ->whereIn('status', [TicketStatus::CALLED, TicketStatus::SERVING, TicketStatus::SERVED, TicketStatus::ABSENT])
            ->orderByDesc('updated_at')
            ->limit($limit)
            ->get();
    }

    public function getCountsByStatusForQueue(string $queueId): array
    {
        return [
            'waiting' => Ticket::query()->where('queue_id', $queueId)->where('status', TicketStatus::WAITING)->count(),
            'called' => Ticket::query()->where('queue_id', $queueId)->where('status', TicketStatus::CALLED)->count(),
            'serving' => Ticket::query()->where('queue_id', $queueId)->where('status', TicketStatus::SERVING)->count(),
        ];
    }

    public function getRecentlyServedTickets(string $queueId, int $limit = 10): Collection
    {
        return Ticket::query()
            ->where('queue_id', $queueId)
            ->where('status', TicketStatus::SERVED->value)
            ->whereNotNull('serving_at')
            ->whereNotNull('served_at')
            ->orderByDesc('served_at')
            ->limit($limit)
            ->get();
    }

    public function getWaitingTicketsForQueue(string $queueId): Collection
    {
        return Ticket::query()
            ->where('queue_id', $queueId)
            ->where('status', TicketStatus::WAITING->value)
            ->orderBy('joined_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();
    }

    public function getCalledTicketsExceedingGracePeriod(int $defaultGraceSeconds = 300): Collection
    {
        $calledTickets = Ticket::with(['queue.setting'])
            ->where('status', TicketStatus::CALLED->value)
            ->whereNotNull('called_at')
            ->get();

        $now = Carbon::now('UTC');

        return $calledTickets->filter(function (Ticket $ticket) use ($now, $defaultGraceSeconds) {
            $grace = $ticket->queue?->setting?->presence_grace_period_seconds ?? $defaultGraceSeconds;
            return $ticket->called_at->copy()->addSeconds($grace)->lessThanOrEqualTo($now);
        })->values();
    }

    public function getDailyMetricsForQueue(string $queueId, string $date): array
    {
        $tickets = Ticket::where('queue_id', $queueId)
            ->whereDate('joined_at', $date)
            ->get();

        $total = $tickets->count();
        $waiting = $tickets->where('status', TicketStatus::WAITING)->count();
        $called = $tickets->where('status', TicketStatus::CALLED)->count();
        $serving = $tickets->where('status', TicketStatus::SERVING)->count();
        $served = $tickets->where('status', TicketStatus::SERVED)->count();
        $absent = $tickets->where('status', TicketStatus::ABSENT)->count();
        $cancelled = $tickets->where('status', TicketStatus::CANCELLED)->count();
        $expired = $tickets->where('status', TicketStatus::EXPIRED)->count();

        // Temps moyen d'attente (joined_at -> called_at) en minutes
        $waitTimes = $tickets->filter(fn ($t) => $t->called_at && $t->joined_at)
            ->map(fn ($t) => $t->joined_at->diffInMinutes($t->called_at));
        $avgWaitMinutes = $waitTimes->isNotEmpty() ? round($waitTimes->avg(), 1) : 0;

        // Temps moyen de traitement au guichet (serving_at -> served_at) en minutes
        $serviceTimes = $tickets->filter(fn ($t) => $t->served_at && $t->serving_at)
            ->map(fn ($t) => $t->serving_at->diffInMinutes($t->served_at));
        $avgServiceMinutes = $serviceTimes->isNotEmpty() ? round($serviceTimes->avg(), 1) : 0;

        return [
            'total' => $total,
            'waiting' => $waiting,
            'called' => $called,
            'serving' => $serving,
            'served' => $served,
            'absent' => $absent,
            'cancelled' => $cancelled,
            'expired' => $expired,
            'avg_wait_minutes' => $avgWaitMinutes,
            'avg_service_minutes' => $avgServiceMinutes,
        ];
    }

    public function getHourlyArrivalsForQueue(string $queueId, string $date): array
    {
        $tickets = Ticket::where('queue_id', $queueId)
            ->whereDate('joined_at', $date)
            ->get();

        $hourly = [];
        for ($h = 8; $h <= 18; $h++) {
            $key = sprintf('%02dh', $h);
            $hourly[$key] = 0;
        }

        foreach ($tickets as $ticket) {
            if ($ticket->joined_at) {
                $h = (int) $ticket->joined_at->format('H');
                $key = sprintf('%02dh', $h);
                if (isset($hourly[$key])) {
                    $hourly[$key]++;
                } else {
                    $hourly[$key] = 1;
                }
            }
        }

        return $hourly;
    }

    public function expireWaitingTicketsForQueue(string $queueId): int
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::WAITING->value)
            ->update([
                'status' => TicketStatus::EXPIRED->value,
                'updated_at' => Carbon::now('UTC'),
            ]);
    }
}

