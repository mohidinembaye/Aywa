<?php

namespace App\Http\Controllers\Lifecycle;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Lifecycle\CallNextTicketRequest;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Lifecycle\TicketLifecycleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AgentTicketController extends Controller
{
    public function __construct(
        protected TicketLifecycleService $lifecycleService,
        protected TicketRepositoryInterface $ticketRepository,
        protected QueueRepositoryInterface $queueRepository
    ) {}

    /**
     * S'assure que l'utilisateur est authentifié et dispose des droits agent ou admin.
     */
    protected function ensureAuthenticatedAgent(): User
    {
        if (empty(auth()->id())) {
            abort(401, 'Accès réservé aux agents authentifiés.');
        }

        /** @var User $user */
        $user = auth()->user();

        if (! $user->isAgent() && ! $user->isAdmin()) {
            abort(403, 'Accès interdit : rôle insuffisant');
        }

        return $user;
    }

    /**
     * Tableau de bord agent : affiche la liste des tickets concernés.
     * ZÉRO requête query dans le contrôleur : délégation exclusive aux Repositories.
     */
    public function index(Request $request): View
    {
        $user = $this->ensureAuthenticatedAgent();

        $queues = $this->queueRepository->getQueuesForOrganization($user->organization_id);

        $queueId = $request->query('queue_id');
        $queue = null;

        if ($queueId) {
            $queue = $this->queueRepository->findById($queueId);
            if (! $queue) {
                abort(404, 'File d\'attente introuvable.');
            }
            if ($user->organization_id && $queue->service?->establishment?->organization_id !== $user->organization_id) {
                abort(403, 'Accès interdit : file d\'attente hors organisation');
            }
        } else {
            $queue = $queues->first();
        }

        $counts = $queue
            ? $this->ticketRepository->getCountsByStatusForQueue($queue->id)
            : ['waiting' => 0, 'called' => 0, 'serving' => 0];

        $tickets = $queue
            ? $this->ticketRepository->getRecentActivityForQueue($queue->id, 30)
            : collect();

        $calledTickets = $queue
            ? $this->ticketRepository->getCalledTicketsForQueue($queue->id)
            : collect();

        $servingTickets = $queue
            ? $this->ticketRepository->getServingTicketsForQueue($queue->id)
            : collect();

        return view('agent.tickets.index', [
            'queue' => $queue,
            'queues' => $queues,
            'waitingCount' => $counts['waiting'],
            'calledCount' => $counts['called'],
            'servingCount' => $counts['serving'],
            'tickets' => $tickets,
            'calledTickets' => $calledTickets,
            'servingTickets' => $servingTickets,
        ]);
    }

    /**
     * Vue détaillée d'un ticket au guichet avec boutons d'action.
     */
    public function show(Ticket $ticket): View|JsonResponse
    {
        $this->ensureAuthenticatedAgent();

        Gate::authorize('view', $ticket);

        if (request()->wantsJson() || request()->is('api/*')) {
            $status = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;

            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $ticket->id,
                    'number' => $ticket->number,
                    'status' => $status,
                ],
            ]);
        }

        $ticket->loadMissing(['queue.service', 'histories.user']);

        return view('agent.tickets.show', [
            'ticket' => $ticket,
            'histories' => $ticket->histories,
        ]);
    }

    /**
     * Action métier explicite : L'agent appelle le prochain ticket en attente.
     */
    public function callNext(CallNextTicketRequest $request): RedirectResponse|JsonResponse
    {
        $user = $this->ensureAuthenticatedAgent();
        $agentId = (string) $user->id;

        $queue = $this->queueRepository->findById($request->validated('queue_id'));
        if (! $queue) {
            abort(404, 'File d\'attente introuvable.');
        }

        if ($user->organization_id && $queue->service?->establishment?->organization_id !== $user->organization_id) {
            abort(403, 'Accès interdit : file d\'attente hors organisation');
        }

        Gate::authorize('callNext', Ticket::class);

        $ticket = $this->lifecycleService->callNext($queue->id, $agentId);

        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => $ticket ? "Ticket {$ticket->number} appelé au guichet." : "Aucun ticket en attente dans cette file d'attente.",
                'data' => $ticket,
            ]);
        }

        if (! $ticket) {
            return back()->with('info', "Aucun ticket en attente dans cette file d'attente.");
        }

        return redirect()
            ->route('agent.tickets.show', $ticket->id)
            ->with('success', "Ticket {$ticket->number} appelé au guichet.");
    }

    /**
     * Action métier explicite : L'agent démarre la prise en charge de l'usager présent.
     */
    public function startServing(Ticket $ticket): RedirectResponse|JsonResponse
    {
        $user = $this->ensureAuthenticatedAgent();
        $agentId = (string) $user->id;

        Gate::authorize('start', $ticket);

        $this->lifecycleService->startServing($ticket, $agentId);

        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Service démarré',
                'data' => $ticket->fresh(),
            ]);
        }

        return redirect()
            ->route('agent.tickets.show', $ticket->id)
            ->with('success', "Prise en charge démarrée pour le ticket {$ticket->number}.");
    }

    /**
     * Action métier explicite : L'agent termine le service au guichet.
     */
    public function completeServing(Ticket $ticket): RedirectResponse|JsonResponse
    {
        $user = $this->ensureAuthenticatedAgent();
        $agentId = (string) $user->id;

        Gate::authorize('finish', $ticket);

        $this->lifecycleService->completeServing($ticket, $agentId);

        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Service terminé',
                'data' => $ticket->fresh(),
            ]);
        }

        return redirect()
            ->route('agent.tickets.index', ['queue_id' => $ticket->queue_id])
            ->with('success', "Service terminé pour le ticket {$ticket->number}.");
    }

    /**
     * Action métier explicite : L'agent constate l'absence de l'usager appelé.
     */
    public function markAbsent(Ticket $ticket): RedirectResponse|JsonResponse
    {
        $user = $this->ensureAuthenticatedAgent();
        $agentId = (string) $user->id;

        Gate::authorize('absent', $ticket);

        $this->lifecycleService->markAbsent($ticket, $agentId);

        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Ticket marqué absent',
                'data' => $ticket->fresh(),
            ]);
        }

        return redirect()
            ->route('agent.tickets.index', ['queue_id' => $ticket->queue_id])
            ->with('warning', "Ticket {$ticket->number} marqué absent. Tour perdu.");
    }
}
