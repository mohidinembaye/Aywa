<?php

namespace App\Repositories;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Models\Queue;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class EloquentQueueRepository extends QueueRepository
{
    public function findById(string $id): ?Queue
    {
        return Queue::with(['service.establishment.organization', 'setting', 'tickets'])->find($id);
    }

    public function findForServiceAndDate(string $serviceId, string $date): ?Queue
    {
        return Queue::with(['service.establishment.organization', 'setting'])
            ->where('service_id', $serviceId)
            ->where('date', $date)
            ->first();
    }

    public function createForService(string $serviceId, string $date): Queue
    {
        return Queue::create([
            'service_id' => $serviceId,
            'date' => $date,
            'status' => 'open',
            'opened_at' => Carbon::now('UTC'),
        ]);
    }

    public function getOpenQueuesForDate(string $date): Collection
    {
        return Queue::with(['service.establishment.organization', 'setting'])
            ->where('date', $date)
            ->open()
            ->get();
    }
}
