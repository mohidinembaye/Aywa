<?php

namespace Tests\Support\Fakes;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Models\Queue;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class FakeQueueRepository implements QueueRepositoryInterface
{
    /** @var array<string, Queue> */
    protected array $queues = [];

    public function findById(string $id): ?Queue
    {
        return $this->queues[$id] ?? null;
    }

    public function findForServiceAndDate(string $serviceId, string $date): ?Queue
    {
        foreach ($this->queues as $queue) {
            $queueDate = $queue->date instanceof Carbon ? $queue->date->format('Y-m-d') : (string) $queue->date;
            if ($queue->service_id === $serviceId && $queueDate === $date) {
                return $queue;
            }
        }

        return null;
    }

    public function createForService(string $serviceId, string $date): Queue
    {
        $queue = new Queue;
        $queue->id = (string) Str::uuid();
        $queue->service_id = $serviceId;
        $queue->date = Carbon::parse($date);
        $queue->status = 'open';
        $queue->opened_at = Carbon::now('UTC');

        $this->queues[$queue->id] = $queue;

        return $queue;
    }

    public function getOpenQueuesForDate(string $date): Collection
    {
        return collect($this->queues)
            ->filter(function (Queue $q) use ($date) {
                $qDate = $q->date instanceof Carbon ? $q->date->format('Y-m-d') : (string) $q->date;

                return $qDate === $date && $q->status === 'open';
            })
            ->values();
    }

    public function getQueuesForOrganization(?string $organizationId): Collection
    {
        return collect($this->queues)->values();
    }

    public function getPresenceTimeoutMinutes(string $queueId, int $default = 5): int
    {
        return $default;
    }

    public function getServiceDefaultDurationMinutes(string $queueId, int $default = 15): int
    {
        $queue = $this->findById($queueId);

        return (int) ($queue?->service?->default_duration_minutes ?? $default);
    }

    public function getAllActiveServices(): Collection
    {
        return collect();
    }

    public function closeQueuesOlderThan(string $date): int
    {
        $count = 0;
        foreach ($this->queues as $queue) {
            $qDate = $queue->date instanceof Carbon ? $queue->date->format('Y-m-d') : (string) $queue->date;
            if ($qDate < $date && $queue->status === 'open') {
                $queue->status = 'closed';
                $count++;
            }
        }

        return $count;
    }

    public function closeAllActiveQueuesForDate(string $date): int
    {
        $count = 0;
        foreach ($this->queues as $queue) {
            $qDate = $queue->date instanceof Carbon ? $queue->date->format('Y-m-d') : (string) $queue->date;
            if ($qDate === $date && $queue->status === 'open') {
                $queue->status = 'closed';
                $count++;
            }
        }

        return $count;
    }

    public function openDailyQueueForService(string $serviceId, string $date): Queue
    {
        $existing = $this->findForServiceAndDate($serviceId, $date);
        if ($existing) {
            $existing->status = 'open';

            return $existing;
        }

        return $this->createForService($serviceId, $date);
    }
}
