<?php

namespace App\Data;

readonly class DailyQueueSummary
{
    public function __construct(
        public string $date,
        public int $createdQueuesCount,
        public int $closedQueuesCount,
        public int $expiredTicketsCount,
        public array $queueIds = [],
    ) {}
}
