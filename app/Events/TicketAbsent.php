<?php

namespace App\Events;

use App\Models\Ticket;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketAbsent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string|int|null $agentId = null;
    public ?string $reason = null;

    public function __construct(
        public Ticket $ticket,
        string|int|null $agentIdOrReason = null,
        ?string $reason = null,
    ) {
        if ($reason !== null) {
            $this->agentId = $agentIdOrReason;
            $this->reason = $reason;
        } elseif (is_string($agentIdOrReason) && ! str_contains($agentIdOrReason, '-') && ! is_numeric($agentIdOrReason)) {
            $this->reason = $agentIdOrReason;
        } else {
            $this->agentId = $agentIdOrReason;
        }
    }
}
