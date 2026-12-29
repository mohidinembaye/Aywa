<?php

namespace App\Http\Controllers\Agent;

use App\Contracts\Repositories\QueueRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgentStatisticsController extends Controller
{
    public function __construct(
        protected QueueRepositoryInterface $queueRepository,
        protected TicketRepositoryInterface $ticketRepository
    ) {}

    /**
     * Affiche le tableau de bord des statistiques et affluence journalière.
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = auth()->user();

        // En accès web, l'authentification agent ou admin est requise
        if (! $request->is('api/*') && ! $request->wantsJson()) {
            if (! $user) {
                abort(401, 'Accès réservé aux agents authentifiés.');
            }
            if (! $user->isAgent() && ! $user->isAdmin()) {
                abort(403, 'Accès interdit : rôle insuffisant.');
            }
        }

        $organizationId = $user?->organization_id ?? $request->query('organization_id');
        $queues = $this->queueRepository->getQueuesForOrganization($organizationId);

        $selectedQueueId = $request->query('queue_id', $queues->first()?->id);
        $date = $request->query('date', Carbon::today('UTC')->toDateString());

        $selectedQueue = $selectedQueueId ? $this->queueRepository->findById($selectedQueueId) : null;

        if ($selectedQueue && $organizationId
            && (string) $selectedQueue->service?->establishment?->organization_id !== (string) $organizationId) {
            abort(403, 'Accès interdit : file d\'attente hors organisation.');
        }

        $metrics = $selectedQueue
            ? $this->ticketRepository->getDailyMetricsForQueue($selectedQueue->id, $date)
            : [
                'total' => 0, 'waiting' => 0, 'called' => 0, 'serving' => 0,
                'served' => 0, 'absent' => 0, 'cancelled' => 0, 'expired' => 0,
                'avg_wait_minutes' => 0, 'avg_service_minutes' => 0,
            ];

        $hourlyArrivals = $selectedQueue
            ? $this->ticketRepository->getHourlyArrivalsForQueue($selectedQueue->id, $date)
            : [];

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'date' => $date,
                    'queue' => $selectedQueue ? [
                        'id' => $selectedQueue->id,
                        'service' => $selectedQueue->service?->name,
                        'date' => $selectedQueue->date?->toDateString(),
                    ] : null,
                    'metrics' => $metrics,
                    'hourly_arrivals' => $hourlyArrivals,
                ],
            ]);
        }

        return view('agent.statistics', [
            'user' => $user,
            'queues' => $queues,
            'selectedQueue' => $selectedQueue,
            'selectedDate' => $date,
            'metrics' => $metrics,
            'hourlyArrivals' => $hourlyArrivals,
        ]);
    }
}
