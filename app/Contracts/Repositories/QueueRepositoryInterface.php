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
 
    public function getQueuesForOrganization(?string $organizationId): Collection;

    public function getPresenceTimeoutMinutes(string $queueId, int $default = 5): int;

    public function getServiceDefaultDurationMinutes(string $queueId, int $default = 15): int;

    public function getAllActiveServices(): Collection;

    public function closeQueuesOlderThan(string $date): int;

    public function closeAllActiveQueuesForDate(string $date): int;

    public function openDailyQueueForService(string $serviceId, string $date): Queue;
}
