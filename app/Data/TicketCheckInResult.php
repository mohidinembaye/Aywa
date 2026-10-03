<?php

namespace App\Data;

use App\Models\Ticket;

readonly class TicketCheckInResult
{
    public function __construct(
        public bool $success,
        public string $message,
        public ?Ticket $ticket = null,
        public bool $presenceConfirmed = false,
        public bool $alreadyCheckedIn = false,
    ) {}
}
