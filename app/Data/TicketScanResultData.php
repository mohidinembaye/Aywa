<?php

namespace App\Data;

use App\Models\Ticket;

readonly class TicketScanResultData
{
    public function __construct(
        public bool $success,
        public ?Ticket $ticket = null,
        public string $message = '',
        public bool $alreadyCheckedIn = false,
        public bool $presenceConfirmed = false,
    ) {}
}
