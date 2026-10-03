<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur de gestion des plans hebdomadaires et des files du jour

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\CreateDailyQueueRequest;
use App\Http\Requests\Access\StoreQueuePlanRequest;
use App\Models\Queue;
use App\Models\QueuePlan;
use App\Services\Access\ServiceManagementService;
use App\Services\Planning\QueuePlanningService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AgentPlanningController - Gestion des créneaux d'ouverture et de l'état des files du jour.
 */
class AgentPlanningController extends Controller
{
    public function __construct(
        protected QueuePlanningService $planningService,
        protected ServiceManagementService $serviceService
    ) {}

    /**
     * Affiche l'écran de planification et les files du jour.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $orgId = $user->organization_id;

        // Récupération des plans hebdomadaires de l'organisation
        $plans = $this->planningService->getPlansForOrganization($orgId);

        // Récupération des files ouvertes pour la journée courante
        $todayQueues = $this->planningService->getTodayQueuesForOrganization($orgId);

        // Services disponibles pour créer des plans ou files
        $services = $this->serviceService->getServicesForOrganization($orgId);

        return view('agent.planning.index', [
            'plans' => $plans,
            'todayQueues' => $todayQueues,
            'services' => $services,
            'user' => $user,
        ]);
    }

    /**
     * Enregistre un nouveau plan journalier pour un service.
     */
    public function storePlan(StoreQueuePlanRequest $request): RedirectResponse
    {
        $this->planningService->createPlan($request->validated());

        return redirect()->route('agent.planning.index')
            ->with('success', 'Plan d\'ouverture hebdomadaire ajouté avec succès.');
    }

    /**
     * Supprime un plan hebdomadaire.
     */
    public function deletePlan(Request $request, QueuePlan $plan): RedirectResponse
    {
        $user = $request->user();

        // Contrôle d'appartenance organisationnelle
        if ($user->cannot('delete', $plan)) {
            abort(403, 'Accès interdit : ce plan appartient à une autre organisation.');
        }

        $this->planningService->deletePlan($plan);

        return redirect()->route('agent.planning.index')
            ->with('success', 'Plan supprimé avec succès.');
    }

    /**
     * Ouvre ou ajuste une file d'attente pour la journée courante.
     */
    public function storeDailyQueue(CreateDailyQueueRequest $request): RedirectResponse
    {
        $this->planningService->createOrUpdateDailyQueue($request->validated());

        return redirect()->route('agent.planning.index')
            ->with('success', 'File du jour configurée avec succès.');
    }

    /**
     * Modifie le statut de fonctionnement d'une file (open, paused, closed).
     */
    public function updateQueueStatus(Request $request, Queue $queue): RedirectResponse
    {
        $user = $request->user();

        // Contrôle d'accès par la Policy
        if ($user->cannot('update', $queue)) {
            abort(403, 'Accès interdit : vous ne pouvez pas modifier cette file.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:open,paused,closed'],
        ]);

        $this->planningService->updateQueueStatus($queue, $validated['status']);

        return redirect()->route('agent.planning.index')
            ->with('success', 'Statut de la file mis à jour avec succès.');
    }
}
