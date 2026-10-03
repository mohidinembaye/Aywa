<?php

namespace App\Contracts\Repositories;

use App\Models\Queue;
use Illuminate\Support\Collection;

interface QueueRepositoryInterface
{
    public function findById(string $id): ?Queue;

    public function findForServiceAndDate(string $serviceId, string $date): ?Queue;

    public function createForService(string $serviceId, string $date): Queue;

    public function getOpenQueuesForDate(string $date): Collection;
}
