<?php

namespace App\Listeners\Notifications;

use App\Contracts\Services\TicketAlertServiceInterface;

class TriggerQueueProgressiveAlerts
{
    public function __construct(
        protected TicketAlertServiceInterface $alertService
    ) {}

    /**
     * Handle queue progression events (called, served, absent, cancelled, created).
     *
     * @param object $event
     */
    public function handle(object $event): void
    {
        if (isset($event->ticket) && ! empty($event->ticket->queue_id)) {
            $this->alertService->checkAndDispatchProgressiveAlerts($event->ticket->queue_id);
        }
    }
}
