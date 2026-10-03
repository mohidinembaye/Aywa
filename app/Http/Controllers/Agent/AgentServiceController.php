<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur de gestion des guichets/services de l'organisation

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\StoreServiceRequest;
use App\Http\Requests\Access\UpdateServiceRequest;
use App\Models\Service;
use App\Services\Access\EstablishmentManagementService;
use App\Services\Access\ServiceManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AgentServiceController - Gestion des services/guichets de l'organisation.
 */
class AgentServiceController extends Controller
{
    public function __construct(
        protected ServiceManagementService $serviceService,
        protected EstablishmentManagementService $establishmentService
    ) {}

    /**
     * Liste les services de l'organisation.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $services = $this->serviceService->getServicesForOrganization($user->organization_id);

        return view('agent.services.index', [
            'services' => $services,
            'user' => $user,
        ]);
    }

    /**
     * Affiche le formulaire de création d'un service.
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        $establishments = $this->establishmentService->getEstablishmentsForOrganization($user->organization_id);

        return view('agent.services.create', [
            'establishments' => $establishments,
        ]);
    }

    /**
     * Enregistre un nouveau service.
     */
    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $this->serviceService->createService($request->validated());

        return redirect()->route('agent.services.index')
            ->with('success', 'Service créé avec succès.');
    }

    /**
     * Formulaire d'édition d'un service.
     */
    public function edit(Service $service): View
    {
        return view('agent.services.edit', [
            'service' => $service,
        ]);
    }

    /**
     * Met à jour le service.
     */
    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $this->serviceService->updateService($service, $request->validated());

        return redirect()->route('agent.services.index')
            ->with('success', 'Service mis à jour avec succès.');
    }
}
