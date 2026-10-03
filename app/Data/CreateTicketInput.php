<?php

namespace App\Data;

use App\Enums\NotificationChannel;
use App\Enums\TicketSource;

readonly class CreateTicketInput
{
    public function __construct(
        public string $serviceId,
        public TicketSource $source = TicketSource::ONLINE,
        public ?NotificationChannel $channel = NotificationChannel::NONE,
        public ?string $destination = null,
        public ?string $createdByUserId = null,
    ) {}
}
