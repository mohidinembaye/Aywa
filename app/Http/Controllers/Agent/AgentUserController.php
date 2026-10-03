<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur de gestion des comptes d'agents au sein de l'organisation

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\StoreAgentRequest;
use App\Models\User;
use App\Services\Access\AgentManagementService;
use App\Services\Access\EstablishmentManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AgentUserController - Permet à l'agent principal de créer d'autres agents pour son organisation.
 */
class AgentUserController extends Controller
{
    public function __construct(
        protected AgentManagementService $agentService,
        protected EstablishmentManagementService $establishmentService
    ) {}

    /**
     * Liste tous les agents de l'organisation.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $agents = $this->agentService->getAgentsForOrganization($user->organization_id);

        return view('agent.agents.index', [
            'agents' => $agents,
            'user' => $user,
        ]);
    }

    /**
     * Formulaire d'ajout d'un agent.
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        $establishments = $this->establishmentService->getEstablishmentsForOrganization($user->organization_id);

        return view('agent.agents.create', [
            'establishments' => $establishments,
        ]);
    }

    /**
     * Enregistre un agent dans l'organisation.
     */
    public function store(StoreAgentRequest $request): RedirectResponse
    {
        $user = $request->user();
        $this->agentService->createAgent($user->organization_id, $request->validated());

        return redirect()->route('agent.agents.index')
            ->with('success', 'Compte agent créé avec succès.');
    }

    /**
     * Active ou désactive un agent.
     */
    public function toggleStatus(Request $request, User $agent): RedirectResponse
    {
        $user = $request->user();

        if ((string) $agent->organization_id !== (string) $user->organization_id) {
            abort(403, 'Accès interdit : cet agent n\'appartient pas à votre organisation.');
        }

        // On ne peut pas désactiver son propre compte connecté
        if ((string) $agent->id === (string) $user->id) {
            return redirect()->route('agent.agents.index')
                ->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $this->agentService->toggleAgentActive($agent);

        $statusMsg = $agent->is_active ? 'activé' : 'désactivé';

        return redirect()->route('agent.agents.index')
            ->with('success', "Le compte agent a été {$statusMsg} avec succès.");
    }
}
