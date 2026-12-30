<?php

namespace App\Http\Controllers\Host;

use App\Data\CreateTicketInput;
use App\Enums\NotificationChannel;
use App\Enums\TicketSource;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Service;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HostTicketController extends Controller
{
    public function __construct(
        protected TicketService $ticketService,
    ) {}

    /**
     * Affiche l'écran de prise de ticket sur place (Espace Hôte).
     */
    public function create(Request $request): View
    {
        $user = $request->user();

        $servicesQuery = Service::with('establishment.organization')
            ->where('is_active', true)
            ->whereHas('queues', fn ($query) => $query
                ->whereDate('date', now('UTC')->toDateString())
                ->where('status', 'open'));

        // Si l'hôte est authentifié, on filtre sur son organisation (et son établissement s'il est affecté)
        if ($user && $user->organization_id) {
            $servicesQuery->whereHas('establishment', function ($q) use ($user) {
                $q->where('organization_id', $user->organization_id);
                if ($user->establishment_id) {
                    $q->where('id', $user->establishment_id);
                }
            });
        }

        $services = $servicesQuery->orderBy('name')->get();
        $channels = NotificationChannel::cases();

        return view('host.tickets.create', compact('services', 'channels', 'user'));
    }

    /**
     * Crée un ticket sur place (source = onsite) pour une personne présente au guichet.
     * Respecte l'isolation stricte de l'organisation : 403 si l'Hôte tente de créer
     * un ticket pour une organisation qui n'est pas la sienne.
     */
    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $user = $request->user();
        $serviceId = (string) $request->input('service_id');

        $service = Service::with('establishment')->find($serviceId);

        // Contrôle strict de frontière d'organisation et d'établissement pour l'Hôte
        if ($user && $service && $service->establishment) {
            if ($service->establishment->organization_id !== $user->organization_id) {
                abort(403, 'Accès interdit : un Hôte ne peut créer un ticket que pour sa propre organisation.');
            }
            if ($user->establishment_id && $service->establishment_id !== $user->establishment_id) {
                abort(403, 'Accès interdit : un Hôte ne peut créer un ticket que pour son établissement d\'affectation.');
            }
        }

        $channelValue = $request->input('channel');
        $channel = $channelValue ? NotificationChannel::tryFrom($channelValue) ?? NotificationChannel::NONE : NotificationChannel::NONE;

        // Ticket sur place : source = ONSITE et created_by = ID de l'Hôte
        $input = new CreateTicketInput(
            serviceId: $serviceId,
            source: TicketSource::ONSITE,
            channel: $channel,
            destination: $request->input('destination'),
            createdByUserId: $user?->id,
        );

        $ticket = $this->ticketService->create($input);

        return redirect()
            ->route('tickets.show', ['tracking_code' => $ticket->tracking_code])
            ->with('success', "Ticket sur place {$ticket->number} créé avec succès pour l'usager.");
    }
}
