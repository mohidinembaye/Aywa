<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\TicketService;
use Illuminate\View\View;

/**
 * Contrôleur Web pour le suivi de ticket en direct (Temps Réel + Polling Fallback).
 */
class TicketWebTrackingController extends Controller
{
    /**
     * Page de suivi public d'un ticket par son tracking_code ou son UUID.
     */
    public function show(string $identifier, TicketService $ticketService): View
    {
        $ticket = $ticketService->findByTrackingCode($identifier);

        if (! $ticket) {
            abort(404, 'Ticket introuvable.');
        }

        $positionData = $ticketService->calculatePosition($ticket);

        return view('tickets.track', [
            'ticket' => $ticket,
            'positionData' => $positionData,
            'queue' => $ticket->queue,
            'service' => $ticket->queue?->service,
            'establishment' => $ticket->queue?->service?->establishment,
            'organization' => $ticket->queue?->service?->establishment?->organization,
        ]);
    }
}
