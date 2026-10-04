<?php

namespace App\Contracts\Services;

use App\Models\Ticket;

interface TicketAlertServiceInterface
{
    /**
     * Check waiting tickets in a queue and dispatch asynchronous alerts for crossed thresholds.
     *
     * @param string $queueId
     * @return int Number of dispatched alerts
     */
    public function checkAndDispatchProgressiveAlerts(string $queueId): int;

    /**
     * Dispatch an asynchronous alert when a ticket is called to a counter.
     *
     * @param Ticket $ticket
     * @param string|null $counterName
     * @return void
     */
    public function dispatchCalledAlert(Ticket $ticket, ?string $counterName = null): void;
}
