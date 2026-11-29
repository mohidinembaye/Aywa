<?php

namespace App\Jobs;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Services\Lifecycle\TicketLifecycleService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ExpireCalledTicketsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 60, 300];

    public function __construct(
        public int $gracePeriodSeconds = 300
    ) {}

    public function handle(
        TicketRepositoryInterface $ticketRepository,
        TicketLifecycleService $lifecycleService
    ): void {
        $expiredTickets = $ticketRepository->getCalledTicketsExceedingGracePeriod($this->gracePeriodSeconds);
        $count = 0;

        foreach ($expiredTickets as $ticket) {
            $lifecycleService->expireTicket($ticket, 'Délai de présence dépassé');
            $count++;
        }

        if ($count > 0) {
            Log::info("ExpireCalledTicketsJob: {$count} ticket(s) expiré(s) pour dépassement du délai de grâce.");
        }
    }
}
