<?php

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Models\Queue;
use App\Models\QueueSetting;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class QueueRepository implements QueueRepositoryInterface
{
    public function findById(string $id): ?Queue
    {
        return Queue::with(['service.establishment.organization', 'setting'])->find($id);
    }

    public function findForServiceAndDate(string $serviceId, string $date): ?Queue
    {
        return Queue::with(['service.establishment.organization', 'setting'])
            ->where('service_id', $serviceId)
            ->whereDate('date', $date)
            ->first();
    }

    public function createForService(string $serviceId, string $date): Queue
    {
        return Queue::create([
            'service_id' => $serviceId,
            'date' => Carbon::parse($date)->toDateString(),
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
        ]);
    }

    public function getOpenQueuesForDate(string $date): Collection
    {
        return Queue::with(['service.establishment.organization', 'setting'])
            ->whereDate('date', $date)
            ->where('status', 'open')
            ->get();
    }

    public function getQueuesForOrganization(?string $organizationId): Collection
    {
        $query = Queue::with(['service.establishment.organization', 'setting']);

        if ($organizationId) {
            $query->whereHas('service.establishment', function ($q) use ($organizationId) {
                $q->where('organization_id', $organizationId);
            });
        }

        return $query->get();
    }

    public function getPresenceTimeoutMinutes(string $queueId, int $default = 5): int
    {
        $queue = $this->findById($queueId);

        return (int) ($queue?->setting?->presence_timeout_minutes ?? $default);
    }

    public function getServiceDefaultDurationMinutes(string $queueId, int $default = 15): int
    {
        $queue = $this->findById($queueId);

        return (int) ($queue?->service?->default_duration_minutes ?? $default);
    }

    public function getAllActiveServices(): Collection
    {
        return Service::with(['establishment.organization', 'queuePlans'])
            ->where('is_active', true)
            ->get();
    }

    public function closeQueuesOlderThan(string $date): int
    {
        return Queue::whereDate('date', '<', $date)
            ->where('status', 'open')
            ->update([
                'status' => 'closed',
                'closed_at' => Carbon::now('UTC'),
            ]);
    }

    public function closeAllActiveQueuesForDate(string $date): int
    {
        return Queue::whereDate('date', $date)
            ->where('status', 'open')
            ->update([
                'status' => 'closed',
                'closed_at' => Carbon::now('UTC'),
            ]);
    }

    public function openDailyQueueForService(string $serviceId, string $date): Queue
    {
        $parsedDate = Carbon::parse($date)->toDateString();

        $queue = Queue::firstOrCreate(
            [
                'service_id' => $serviceId,
                'date' => $parsedDate,
            ],
            [
                'status' => 'open',
                'opened_at' => Carbon::now('UTC'),
            ]
        );

        // Si la file existait déjà et était fermée, on s'assure qu'elle est bien réouverte
        if ($queue->status !== 'open') {
            $queue->status = 'open';
            $queue->opened_at = $queue->opened_at ?? Carbon::now('UTC');
            $queue->closed_at = null;
            $queue->save();
        }

        if (! $queue->setting) {
            QueueSetting::firstOrCreate(
                ['queue_id' => $queue->id],
                [
                    'presence_grace_period_seconds' => 300,
                    'alert_threshold_approaching' => 20,
                    'alert_threshold_preparing' => 5,
                    'alert_threshold_imminent' => 1,
                ]
            );
        }

        return $queue->loadMissing(['service.establishment.organization', 'setting']);
    }
}
