<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Data\CreateTicketData;
use App\Enums\TicketStatus;
use App\Models\NotificationPreference;
use App\Models\Queue;
use App\Models\Ticket;
use App\Models\TicketHistory;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketRepository implements TicketRepositoryInterface
{
    public function findById(string $id): ?Ticket
    {
        return Ticket::with(['queue.service.establishment.organization', 'histories.user'])->find($id);
    }

    public function findByTrackingCode(string $trackingCode): ?Ticket
    {
        return Ticket::with(['queue.service.establishment.organization', 'histories.user'])
            ->where('tracking_code', strtoupper(trim($trackingCode)))
            ->first();
    }

    public function findByQrCodeToken(string $qrCodeToken): ?Ticket
    {
        return $this->findByTrackingCode($qrCodeToken);
    }

    public function getNextWaitingTicket(string $queueId): ?Ticket
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::WAITING->value)
            ->orderBy('joined_at', 'asc')
            ->first();
    }

    public function getCalledTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::CALLED->value)
            ->orderBy('called_at', 'desc')
            ->get();
    }

    public function getServingTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::SERVING->value)
            ->orderBy('serving_at', 'desc')
            ->get();
    }

    public function getRecentActivityForQueue(string $queueId, int $limit = 30): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->whereIn('status', [
                TicketStatus::CALLED->value,
                TicketStatus::SERVING->value,
                TicketStatus::SERVED->value,
                TicketStatus::ABSENT->value,
            ])
            ->orderBy('updated_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getCountsByStatusForQueue(string $queueId): array
    {
        return [
            'waiting' => Ticket::where('queue_id', $queueId)->where('status', TicketStatus::WAITING->value)->count(),
            'called' => Ticket::where('queue_id', $queueId)->where('status', TicketStatus::CALLED->value)->count(),
            'serving' => Ticket::where('queue_id', $queueId)->where('status', TicketStatus::SERVING->value)->count(),
        ];
    }

    public function getActiveTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->whereIn('status', [
                TicketStatus::WAITING->value,
                TicketStatus::CALLED->value,
                TicketStatus::SERVING->value,
            ])
            ->orderBy('joined_at', 'asc')
            ->get();
    }

    public function countWaitingBefore(string $queueId, CarbonInterface $joinedAt, string $ticketId): int
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::WAITING->value)
            ->where(function ($query) use ($joinedAt, $ticketId) {
                $query->where('joined_at', '<', $joinedAt)
                    ->orWhere(function ($q) use ($joinedAt, $ticketId) {
                        $q->where('joined_at', '=', $joinedAt)
                            ->where('id', '<', $ticketId);
                    });
            })
            ->count();
    }

    public function create(CreateTicketData $data): Ticket
    {
        return DB::transaction(function () use ($data) {
            $queue = Queue::whereKey($data->queueId)->lockForUpdate()->firstOrFail();

            $dayCount = Ticket::where('queue_id', $queue->id)
                ->whereDate('joined_at', Carbon::today('UTC'))
                ->count() + 1;

            $prefix = strtoupper((string) ($queue->prefix ?: 'A'));
            $number = $prefix . str_pad((string) $dayCount, 2, '0', STR_PAD_LEFT);
            $trackingCode = 'AYWA-' . $number . '-' . strtoupper(Str::random(3));

            $ticket = Ticket::create([
                'queue_id' => $queue->id,
                'number' => $number,
                'tracking_code' => $trackingCode,
                'source' => $data->source,
                'status' => TicketStatus::WAITING,
                'joined_at' => Carbon::now('UTC'),
                'created_by' => $data->createdByUserId,
            ]);

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => $data->createdByUserId,
                'from_status' => null,
                'to_status' => TicketStatus::WAITING->value,
                'reason' => 'Création du ticket',
                'created_at' => Carbon::now('UTC'),
            ]);

            if ($data->channel) {
                NotificationPreference::create([
                    'ticket_id' => $ticket->id,
                    'channel' => $data->channel,
                    'destination' => $data->destination,
                ]);
            }

            return $ticket->fresh();
        });
    }

    public function updateStatus(Ticket $ticket, TicketStatus $newStatus, ?string $userId = null): Ticket
    {
        $previousStatus = $ticket->status instanceof TicketStatus ? $ticket->status->value : (string) $ticket->status;
        $ticket->status = $newStatus;

        if ($newStatus === TicketStatus::CALLED) {
            $ticket->called_at = Carbon::now('UTC');
            $ticket->called_by = $userId;
        } elseif ($newStatus === TicketStatus::SERVING) {
            $ticket->serving_at = Carbon::now('UTC');
        } elseif ($newStatus === TicketStatus::SERVED) {
            $ticket->served_at = Carbon::now('UTC');
        }

        $ticket->save();

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'changed_by' => $userId,
            'from_status' => $previousStatus,
            'to_status' => $newStatus->value,
            'reason' => "Mise à jour statut vers {$newStatus->value}",
            'created_at' => Carbon::now('UTC'),
        ]);

        return $ticket->fresh();
    }

    public function getRecentlyServedTickets(string $queueId, int $limit = 10): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::SERVED->value)
            ->whereNotNull('serving_at')
            ->whereNotNull('served_at')
            ->orderBy('served_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getWaitingTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)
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
