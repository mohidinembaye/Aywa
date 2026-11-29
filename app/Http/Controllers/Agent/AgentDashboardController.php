<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur du Tableau de bord de l'Espace Agent

namespace App\Http\Controllers\Agent;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Establishment;
use App\Models\Queue;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AgentDashboardController - Vue d'ensemble opérationnelle pour l'agent de l'organisation.
 */
class AgentDashboardController extends Controller
{
    /**
     * Affiche le tableau de bord principal de l'agent.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $orgId = $user->organization_id;
        $today = Carbon::today('UTC')->toDateString();

        // Récupération des compteurs propres à l'organisation de l'agent
        $stats = [
            'establishments_count' => Establishment::where('organization_id', $orgId)->count(),
            'services_count' => Service::whereHas('establishment', fn ($q) => $q->where('organization_id', $orgId))->count(),
            'hosts_count' => User::where('organization_id', $orgId)->where('role', UserRole::HOST)->count(),
            'agents_count' => User::where('organization_id', $orgId)->where('role', UserRole::AGENT)->count(),
            'today_queues_count' => Queue::where('date', $today)->whereHas('service.establishment', fn ($q) => $q->where('organization_id', $orgId))->count(),
            'today_tickets_count' => Ticket::whereDate('created_at', $today)->whereHas('queue.service.establishment', fn ($q) => $q->where('organization_id', $orgId))->count(),
        ];

        // Dernières files ouvertes aujourd'hui
        $todayQueues = Queue::where('date', $today)
            ->whereHas('service.establishment', fn ($q) => $q->where('organization_id', $orgId))
            ->with(['service.establishment', 'tickets'])
            ->get();

        return view('agent.dashboard', [
            'user' => $user,
            'organization' => $user->organization,
            'establishment' => $user->establishment,
            'stats' => $stats,
            'todayQueues' => $todayQueues,
        ]);
    }
}
