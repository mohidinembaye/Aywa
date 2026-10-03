<?php

namespace App\Data;

readonly class QueueSnapshotData
{
    public function __construct(
        public string $queueId,
        public string $serviceName,
        public string $organizationName,
        public int $waitingCount,
        public ?string $currentlyCalledNumber = null,
        public ?string $currentlyServingNumber = null,
        public array $nextTickets = [],
        public int $estimatedWaitTimeMinutes = 0,
    ) {}
}
