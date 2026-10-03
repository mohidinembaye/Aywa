<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur de gestion des établissements au sein de l'organisation

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\StoreEstablishmentRequest;
use App\Http\Requests\Access\UpdateEstablishmentRequest;
use App\Models\Establishment;
use App\Services\Access\EstablishmentManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AgentEstablishmentController - Gestion des établissements de l'organisation.
 */
class AgentEstablishmentController extends Controller
{
    public function __construct(
        protected EstablishmentManagementService $establishmentService
    ) {}

    /**
     * Liste les établissements de l'organisation de l'agent connecté.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $establishments = $this->establishmentService->getEstablishmentsForOrganization($user->organization_id);

        return view('agent.establishments.index', [
            'establishments' => $establishments,
            'user' => $user,
        ]);
    }

    /**
     * Affiche le formulaire de création d'un établissement.
     */
    public function create(): View
    {
        return view('agent.establishments.create');
    }

    /**
     * Enregistre un nouvel établissement.
     */
    public function store(StoreEstablishmentRequest $request): RedirectResponse
    {
        $user = $request->user();
        $this->establishmentService->createEstablishment($user->organization_id, $request->validated());

        return redirect()->route('agent.establishments.index')
            ->with('success', 'Établissement créé avec succès.');
    }

    /**
     * Affiche le formulaire d'édition.
     */
    public function edit(Establishment $establishment): View
    {
        return view('agent.establishments.edit', [
            'establishment' => $establishment,
        ]);
    }

    /**
     * Met à jour l'établissement.
     */
    public function update(UpdateEstablishmentRequest $request, Establishment $establishment): RedirectResponse
    {
        $this->establishmentService->updateEstablishment($establishment, $request->validated());

        return redirect()->route('agent.establishments.index')
            ->with('success', 'Établissement mis à jour avec succès.');
    }
}
