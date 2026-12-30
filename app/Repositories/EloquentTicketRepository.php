<?php

namespace App\Repositories;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Data\CreateTicketData;
use App\Enums\NotificationChannel;
use App\Enums\TicketStatus;
use App\Models\NotificationPreference;
use App\Models\Queue;
use App\Models\Ticket;
use App\Models\TicketHistory;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentTicketRepository implements TicketRepositoryInterface
{
    /**
     * Crée un ticket au sein d'une transaction avec verrouillage pessimiste.
     * Garantit l'absence de collisions sur la numérotation par file (queue_id, number)
     * et génère un tracking_code aléatoire indépendant du numéro.
     */
    public function create(CreateTicketData $data): Ticket
    {
        return DB::transaction(function () use ($data) {
            // Verrouillage de la file pour ordonnancer strictement les écritures concurrentes
            $queue = Queue::with('service')->where('id', $data->queueId)->lockForUpdate()->first();
            $prefix = $queue?->service?->prefix ?? 'A';

            // Verrouillage des tickets existants de la file et calcul du numéro séquentiel
            $count = Ticket::where('queue_id', $data->queueId)->lockForUpdate()->count();
            $sequence = $count + 1;
            $number = $prefix.$sequence;

            while (Ticket::where('queue_id', $data->queueId)->where('number', $number)->exists()) {
                $sequence++;
                $number = $prefix.$sequence;
            }

            // Secret aléatoire de 256 bits, indépendant du numéro.
            do {
                $random = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
                $trackingCode = 'AYWA-'.$random;
            } while (Ticket::where('tracking_code', $trackingCode)->exists());

            $ticket = Ticket::create([
                'queue_id' => $data->queueId,
                'number' => $number,
                'tracking_code' => $trackingCode,
                'source' => $data->source,
                'status' => TicketStatus::WAITING,
                'joined_at' => Carbon::now('UTC'),
                'created_by' => $data->createdByUserId,
            ]);

            // Persistance de la préférence de notification si spécifiée
            if ($data->channel && $data->channel !== NotificationChannel::NONE && ! empty($data->destination)) {
                NotificationPreference::create([
                    'ticket_id' => $ticket->id,
                    'channel' => $data->channel instanceof NotificationChannel ? $data->channel->value : (string) $data->channel,
                    'destination' => $data->destination,
                ]);
            }

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'from_status' => null,
                'to_status' => TicketStatus::WAITING->value,
                'changed_by' => $data->createdByUserId,
                'reason' => 'Création du ticket',
                'created_at' => Carbon::now('UTC'),
            ]);

            return $ticket->load(['queue.service.establishment.organization', 'notificationPreference']);
        });
    }

    public function findById(string $id): ?Ticket
    {
        return Ticket::with(['queue.service.establishment.organization', 'notificationPreference'])->find($id);
    }

    public function findByTrackingCode(string $trackingCode): ?Ticket
    {
        return Ticket::with(['queue.service.establishment.organization', 'notificationPreference'])
            ->where('tracking_code', $trackingCode)
            ->first();
    }

    public function getNextWaitingTicket(string $queueId): ?Ticket
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::WAITING)
            ->orderBy('joined_at')
            ->orderBy('id')
            ->first();
    }

    public function updateStatus(Ticket $ticket, TicketStatus $newStatus, ?string $userId = null): Ticket
    {
        $fromStatus = $ticket->status;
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
            'from_status' => $fromStatus instanceof TicketStatus ? $fromStatus->value : (string) $fromStatus,
            'to_status' => $newStatus instanceof TicketStatus ? $newStatus->value : (string) $newStatus,
            'changed_by' => $userId,
            'reason' => 'Transition statut vers '.$newStatus->value,
            'created_at' => Carbon::now('UTC'),
        ]);

        return $ticket;
    }

    public function countWaitingBefore(string $queueId, CarbonInterface $joinedAt, string $ticketId): int
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::WAITING)
            ->where(function ($q) use ($joinedAt, $ticketId) {
                $q->where('joined_at', '<', $joinedAt)
                    ->orWhere(function ($sub) use ($joinedAt, $ticketId) {
                        $sub->where('joined_at', '=', $joinedAt)
                            ->where('id', '<', $ticketId);
                    });
            })
            ->count();
    }

    public function getActiveTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)->active()->orderBy('joined_at')->get();
    }

    public function findByQrCodeToken(string $qrCodeToken): ?Ticket
    {
        return Ticket::with(['queue.service.establishment.organization', 'notificationPreference'])
            ->where(function ($query) use ($qrCodeToken) {
                $query->where('tracking_code', $qrCodeToken)
                    ->orWhere('qr_code_token', $qrCodeToken);
            })
            ->first();
    }

    public function getCalledTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::CALLED)
            ->orderByDesc('called_at')
            ->get();
    }

    public function getServingTicketsForQueue(string $queueId): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->where('status', TicketStatus::SERVING)
            ->orderByDesc('serving_at')
            ->get();
    }

    public function getRecentActivityForQueue(string $queueId, int $limit = 30): Collection
    {
        return Ticket::where('queue_id', $queueId)
            ->whereIn('status', [TicketStatus::CALLED, TicketStatus::SERVING, TicketStatus::SERVED, TicketStatus::ABSENT])
            ->orderByDesc('updated_at')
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
            ->whereNull('presence_confirmed_at')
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
