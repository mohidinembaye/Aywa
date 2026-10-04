<?php

namespace App\Listeners\Notifications;

use App\Contracts\Services\TicketAlertServiceInterface;
use App\Events\TicketCalled;

class DispatchTicketCalledNotification
{
    public function __construct(
        protected TicketAlertServiceInterface $alertService
    ) {}

    /**
     * Handle the TicketCalled event.
     */
    public function handle(TicketCalled $event): void
    {
        $this->alertService->dispatchCalledAlert($event->ticket, $event->counterName);
    }
}
