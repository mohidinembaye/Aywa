<?php

namespace App\Contracts\Services;

use App\Models\Ticket;

interface TicketAlertServiceInterface
{
    /**
     * Check waiting tickets in a queue and dispatch asynchronous alerts for crossed thresholds.
     *
     * @return int Number of dispatched alerts
     */
    public function checkAndDispatchProgressiveAlerts(string $queueId): int;

    /**
     * Dispatch an asynchronous alert when a ticket is called to a counter.
     */
    public function dispatchCalledAlert(Ticket $ticket, ?string $counterName = null): void;
}
