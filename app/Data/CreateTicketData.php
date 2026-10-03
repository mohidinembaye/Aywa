<?php

namespace App\Data;

use App\Enums\NotificationChannel;
use App\Enums\TicketSource;

readonly class CreateTicketData
{
    public function __construct(
        public string $queueId,
        public TicketSource $source,
        public ?NotificationChannel $channel = NotificationChannel::NONE,
        public ?string $destination = null,
        public ?string $createdByUserId = null,
    ) {}
}
