<?php

namespace App\Http\Controllers\Lifecycle;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lifecycle\CheckInTicketRequest;
use App\Services\Lifecycle\CheckIn\TicketCheckInService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketCheckInController extends Controller
{
    public function __construct(
        protected TicketCheckInService $checkInService
    ) {}

    /**
     * Interface de scan et de saisie pour l'enregistrement de l'arrivée physique.
     * ZÉRO requête query dans le contrôleur.
     */
    public function showForm(): View
    {
        return view('tickets.checkin.scan');
    }

    /**
     * Enregistre l'arrivée physique par scan QR code ou code de suivi.
     * ZÉRO requête query dans le contrôleur : délégation exclusive au Service.
     */
    public function checkIn(CheckInTicketRequest $request): RedirectResponse
    {
        $operator = auth()->user();

        $result = $this->checkInService->checkIn($request->validated('token'), $operator);

        if (! $result->success) {
            return back()->with('error', $result->message);
        }

        $type = $result->alreadyCheckedIn ? 'info' : 'success';

        return back()
            ->with($type, $result->message)
            ->with('scanned_ticket', $result->ticket);
    }
}
