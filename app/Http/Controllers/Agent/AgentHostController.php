<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur de gestion des comptes d'hôtes d'accueil de l'organisation

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\StoreHostRequest;
use App\Http\Requests\Access\UpdateHostRequest;
use App\Models\User;
use App\Services\Access\EstablishmentManagementService;
use App\Services\Access\HostManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AgentHostController - Gestion des comptes Hôtes créés par l'Agent de l'organisation.
 */
class AgentHostController extends Controller
{
    public function __construct(
        protected HostManagementService $hostService,
        protected EstablishmentManagementService $establishmentService
    ) {}

    /**
     * Liste tous les hôtes de l'organisation.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $hosts = $this->hostService->getHostsForOrganization($user->organization_id);

        return view('agent.hosts.index', [
            'hosts' => $hosts,
            'user' => $user,
        ]);
    }

    /**
     * Formulaire d'ajout d'un nouvel hôte.
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        // L'agent ne peut sélectionner que les établissements de son organisation
        $establishments = $this->establishmentService->getEstablishmentsForOrganization($user->organization_id);

        return view('agent.hosts.create', [
            'establishments' => $establishments,
        ]);
    }

    /**
     * Enregistre un nouvel hôte rattaché à l'organisation de l'agent.
     */
    public function store(StoreHostRequest $request): RedirectResponse
    {
        $user = $request->user();
        $this->hostService->createHost($user, $request->validated());

        return redirect()->route('agent.hosts.index')
            ->with('success', 'Compte hôte créé avec succès.');
    }

    /**
     * Active ou désactive le compte d'un hôte.
     */
    public function toggleStatus(Request $request, User $host): RedirectResponse
    {
        $user = $request->user();

        // Contrôle de sécurité : l'hôte doit appartenir à l'organisation de l'agent
        if ((string) $host->organization_id !== (string) $user->organization_id) {
            abort(403, 'Accès interdit : cet hôte n\'appartient pas à votre organisation.');
        }

        $this->hostService->toggleHostActive($host);

        $statusMsg = $host->is_active ? 'activé' : 'désactivé';

        return redirect()->route('agent.hosts.index')
            ->with('success', "Le compte hôte a été {$statusMsg} avec succès.");
    }
}
