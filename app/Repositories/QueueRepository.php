<?php

namespace App\Repositories;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Models\Queue;
use Illuminate\Support\Collection;

class QueueRepository implements QueueRepositoryInterface
{
    public function findById(string $id): ?Queue
    {
        return Queue::find($id);
    }

    public function findForServiceAndDate(string $serviceId, string $date): ?Queue
    {
        return Queue::query()
            ->where('service_id', $serviceId)
            ->whereDate('date', $date)
            ->first();
    }

    public function createForService(string $serviceId, string $date): Queue
    {
        return Queue::query()->firstOrCreate(
            [
                'service_id' => $serviceId,
                'date' => $date,
            ],
            [
                'status' => 'open',
                'opened_at' => now('UTC'),
            ]
        );
    }

    public function getOpenQueuesForDate(string $date): Collection
    {
        return Queue::query()
            ->whereDate('date', $date)
            ->where('status', 'open')
            ->get();
    }

    public function getQueuesForOrganization(?string $organizationId): Collection
    {
        $query = Queue::with(['service.establishment.organization']);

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
}
