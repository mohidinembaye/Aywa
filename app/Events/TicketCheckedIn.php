<?php

namespace App\Events;

use App\Models\Ticket;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketCheckedIn implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public string $hostUserId,
        public bool $presenceConfirmed = false,
    ) {}

    /**
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('queues.' . $this->ticket->queue_id),
            new Channel('tickets.' . $this->ticket->tracking_code),
        ];
    }

    /**
     * Zéro PII : aucune information personnelle dans le payload diffusé.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'ticket_number' => $this->ticket->number,
            'tracking_code' => $this->ticket->tracking_code,
            'queue_id' => $this->ticket->queue_id,
            'presence_confirmed' => $this->presenceConfirmed,
            'status' => $this->ticket->status instanceof \BackedEnum ? $this->ticket->status->value : (string) $this->ticket->status,
            'status_label' => method_exists($this->ticket->status, 'label') ? $this->ticket->status->label() : null,
        ];
    }
}
