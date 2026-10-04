<?php

namespace App\Events;

use App\Models\Ticket;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketCalled
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string|int|null $agentId = null;

    public function __construct(
        public Ticket $ticket,
        string|int|null $agentId = null,
        public ?string $counterName = null,
    ) {
        $this->agentId = $agentId;
    }

    public function __get(string $name)
    {
        if ($name === 'agentUserId') {
            return (string) $this->agentId;
        }
        return null;
    }
}
