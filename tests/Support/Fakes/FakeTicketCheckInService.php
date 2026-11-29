<?php

namespace Tests\Support\Fakes;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\TicketCheckInServiceInterface;
use App\Data\TicketCheckInResult;
use App\Enums\TicketStatus;
use Carbon\Carbon;

class FakeTicketCheckInService implements TicketCheckInServiceInterface
{
    public function __construct(protected ?TicketRepositoryInterface $ticketRepository = null) {}

    public function checkInByTrackingCode(string $trackingCode, string $hostUserId): TicketCheckInResult
    {
        if (! $this->ticketRepository) {
            return new TicketCheckInResult(false, 'Service non configuré');
        }

        $ticket = $this->ticketRepository->findByTrackingCode($trackingCode);
        if (! $ticket) {
            return new TicketCheckInResult(false, 'Ticket introuvable');
        }

        if ($ticket->isFinal()) {
            return new TicketCheckInResult(false, 'Ce ticket est déjà clôturé ou expiré', $ticket);
        }

        if ($ticket->checked_in_at !== null) {
            return new TicketCheckInResult(true, 'Arrivée déjà enregistrée', $ticket, $ticket->presence_confirmed_at !== null, true);
        }

        $ticket->checked_in_at = Carbon::now('UTC');
        $ticket->checked_in_by = $hostUserId;

        $presenceConfirmed = false;
        if ($ticket->status === TicketStatus::CALLED) {
            $ticket->presence_confirmed_at = Carbon::now('UTC');
            $presenceConfirmed = true;
        }

        return new TicketCheckInResult(true, 'Arrivée enregistrée avec succès', $ticket, $presenceConfirmed, false);
    }

    public function checkInByTicketId(string $ticketId, string $hostUserId): TicketCheckInResult
    {
        if (! $this->ticketRepository) {
            return new TicketCheckInResult(false, 'Service non configuré');
        }

        $ticket = $this->ticketRepository->findById($ticketId);
        if (! $ticket) {
            return new TicketCheckInResult(false, 'Ticket introuvable');
        }

        return $this->checkInByTrackingCode($ticket->tracking_code, $hostUserId);
    }
}
