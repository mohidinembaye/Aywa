<?php

namespace App\Http\Controllers;

use App\Enums\NotificationChannel;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Service;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        protected TicketService $ticketService,
    ) {}

    /**
     * Affiche le formulaire public de prise de ticket en ligne.
     */
    public function create(Request $request): View
    {
        $selectedServiceId = $request->query('service_id');
        $selectedService = null;

        if ($selectedServiceId) {
            $selectedService = Service::with('establishment.organization')
                ->where('id', $selectedServiceId)
                ->where('is_active', true)
                ->first();
        }

        $services = Service::with('establishment.organization')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $channels = NotificationChannel::cases();

        return view('tickets.create', compact('services', 'selectedService', 'channels'));
    }

    /**
     * Traite la création d'un ticket en ligne.
     */
    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $input = $request->toInput();
        $ticket = $this->ticketService->create($input);

        return redirect()
            ->route('tickets.show', ['tracking_code' => $ticket->tracking_code])
            ->with('success', 'Votre ticket a été généré avec succès ! Conservez précieusement votre code de suivi.');
    }

    /**
     * Affiche la page « Suivre mon ticket » pour un usager.
     */
    public function show(string $tracking_code): View
    {
        $ticket = $this->ticketService->findByTrackingCode($tracking_code);

        if (! $ticket) {
            abort(404, 'Ticket introuvable pour le code de suivi indiqué.');
        }

        return view('tickets.show', compact('ticket'));
    }

    /**
     * Permet au propriétaire d'annuler son ticket avec son code de suivi.
     */
    public function cancel(Request $request, string $tracking_code): RedirectResponse
    {
        $ticket = $this->ticketService->cancel($tracking_code, $request->input('reason', 'Annulation par l\'usager'));

        return redirect()
            ->route('tickets.show', ['tracking_code' => $ticket->tracking_code])
            ->with('info', 'Votre ticket a été annulé avec succès.');
    }
}
