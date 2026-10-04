<?php

namespace App\Jobs;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\NotificationGatewayInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendTicketNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     */
    public array $backoff = [10, 30, 60];

    /**
     * @param string $ticketId
     * @param string $thresholdKey 'approaching', 'preparing', 'imminent', 'called'
     * @param array $data Contextual information (position, estimated_wait_minutes, counter_name, etc.)
     */
    public function __construct(
        public string $ticketId,
        public string $thresholdKey,
        public array $data = []
    ) {}

    /**
     * Execute the job.
     */
    public function handle(
        TicketRepositoryInterface $ticketRepository,
        NotificationGatewayInterface $notificationGateway
    ): void {
        $ticket = $ticketRepository->findById($this->ticketId);

        if (! $ticket) {
            Log::warning("SendTicketNotificationJob: Ticket introuvable", [
                'ticket_id' => $this->ticketId,
                'threshold' => $this->thresholdKey,
            ]);
            return;
        }

        $notificationGateway->send($ticket, $this->thresholdKey, $this->data);
    }
}
