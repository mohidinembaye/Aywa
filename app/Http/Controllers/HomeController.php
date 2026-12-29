<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Models\AuditLog;
use App\Models\Queue;
use App\Models\Ticket;
use App\Models\User;
use App\Services\OrganizationService;
use App\Support\MenuRegistry;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function __construct(
        protected OrganizationService $organizationService,
        protected MenuRegistry $menuRegistry
    ) {}

    /**
     * Affiche la page d'accueil d'AYWA (Landing page & Harness de test interactif).
     */
    public function index(): View
    {
        $organizations = $this->organizationService->getAll();
        $organizations->loadMissing('establishments.services');
        $queuesAvailable = Schema::hasTable('queues');
        if ($queuesAvailable) {
            $organizations->loadMissing('establishments.services.queues');
        }
        $categories = $this->organizationService->getCategories();
        $menus = $this->menuRegistry->all();

        $activeQueue = null;
        $agentUser = null;
        $hostUser = null;
        $adminUser = null;
        $recentAudits = collect();
        $stats = [
            'waiting_count' => 0,
            'serving_count' => 0,
            'served_today' => 0,
            'total_today' => 0,
        ];

        if ($queuesAvailable) {
            $activeQueue = Queue::with([
                'service.establishment.organization',
                'tickets' => fn ($q) => $q->orderBy('id', 'asc'),
            ])
                ->whereDate('date', Carbon::today('UTC')->toDateString())
                ->where('status', 'open')
                ->first();
        }

        if (Schema::hasTable('users')) {
            $agentUser = User::where('role', 'agent')->first();
            $hostUser = User::where('role', 'host')->first();
            $adminUser = User::where('role', 'admin')->first();
        }

        if (Schema::hasTable('audit_logs')) {
            $recentAudits = AuditLog::with(['user', 'organization'])->latest('id')->limit(15)->get();
        }

        if (Schema::hasTable('tickets')) {
            $stats = [
                'waiting_count' => Ticket::where('status', TicketStatus::WAITING)->count(),
                'serving_count' => Ticket::where('status', TicketStatus::SERVING)->count(),
                'served_today' => Ticket::where('status', TicketStatus::SERVED)->whereDate('created_at', Carbon::today('UTC'))->count(),
                'total_today' => Ticket::whereDate('created_at', Carbon::today('UTC'))->count(),
            ];
        }

        $queueData = [
            'id' => $activeQueue?->id ?? '01a1065f-a460-72dc-b1b7-99aceabe9511',
            'service_name' => $activeQueue?->service?->name ?? 'Caisse',
            'establishment_name' => $activeQueue?->service?->establishment?->name ?? 'Banque Horizon — Agence Dakar Plateau',
            'organization_name' => $activeQueue?->service?->establishment?->organization?->name ?? 'Banque Horizon',
        ];

        return view('home', [
            'organizations' => $organizations,
            'queuesAvailable' => $queuesAvailable,
            'categories' => $categories,
            'menus' => $menus,
            'activeQueue' => $activeQueue,
            'queueData' => $queueData,
            'agentUser' => $agentUser,
            'hostUser' => $hostUser,
            'adminUser' => $adminUser,
            'recentAudits' => $recentAudits,
            'stats' => $stats,
        ]);
    }
}
