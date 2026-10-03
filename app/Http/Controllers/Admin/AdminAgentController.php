<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur de supervision et création des agents par l'administrateur

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\StoreAdminAgentRequest;
use App\Models\User;
use App\Services\Access\AdminManagementService;
use App\Services\Access\AgentManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AdminAgentController - Supervision et ajout d'agents par l'administrateur de la plateforme.
 */
class AdminAgentController extends Controller
{
    public function __construct(
        protected AdminManagementService $adminService,
        protected AgentManagementService $agentService
    ) {}

    /**
     * Liste tous les agents de la plateforme.
     */
    public function index(Request $request): View
    {
        $agents = $this->adminService->getAllAgents();

        return view('admin.agents.index', [
            'agents' => $agents,
            'user' => $request->user(),
        ]);
    }

    /**
     * Formulaire de création d'un agent.
     */
    public function create(): View
    {
        $organizations = $this->adminService->getAllOrganizations();

        return view('admin.agents.create', [
            'organizations' => $organizations,
        ]);
    }

    /**
     * Enregistre un nouvel agent.
     */
    public function store(StoreAdminAgentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $this->agentService->createAgent($validated['organization_id'], $validated);

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent créé avec succès.');
    }

    /**
     * Active ou désactive un compte agent.
     */
    public function toggleStatus(User $agent): RedirectResponse
    {
        $this->agentService->toggleAgentActive($agent);

        $statusMsg = $agent->is_active ? 'activé' : 'désactivé';

        return redirect()->route('admin.agents.index')
            ->with('success', "Le compte de {$agent->name} a été {$statusMsg}.");
    }
}
