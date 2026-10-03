<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur de gestion et onboarding des organisations par l'administrateur

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\StoreAdminOrganizationRequest;
use App\Models\Organization;
use App\Services\Access\AdminManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AdminOrganizationController - Gestion des organisations par l'administrateur plateforme.
 */
class AdminOrganizationController extends Controller
{
    public function __construct(
        protected AdminManagementService $adminService
    ) {}

    /**
     * Liste toutes les organisations enregistrées.
     */
    public function index(Request $request): View
    {
        $organizations = $this->adminService->getAllOrganizations();

        return view('admin.organizations.index', [
            'organizations' => $organizations,
            'user' => $request->user(),
        ]);
    }

    /**
     * Formulaire d'onboarding d'une nouvelle organisation.
     */
    public function create(): View
    {
        return view('admin.organizations.create');
    }

    /**
     * Enregistre l'organisation et provisionne son premier agent.
     */
    public function store(StoreAdminOrganizationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $orgData = [
            'name' => $validated['name'],
            'category' => $validated['category'],
            'category_label' => $validated['category_label'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'description' => $validated['description'] ?? null,
        ];

        $agentData = [
            'name' => $validated['agent_name'],
            'email' => $validated['agent_email'],
            'password' => $validated['agent_password'],
        ];

        $this->adminService->createOrganizationWithAgent($orgData, $agentData);

        return redirect()->route('admin.organizations.index')
            ->with('success', 'Organisation et compte agent créés avec succès.');
    }

    /**
     * Active ou désactive une organisation.
     */
    public function toggleStatus(Organization $organization): RedirectResponse
    {
        $this->adminService->toggleOrganizationActive($organization);

        $statusMsg = $organization->is_active ? 'activée' : 'désactivée';

        return redirect()->route('admin.organizations.index')
            ->with('success', "L'organisation {$organization->name} a été {$statusMsg}.");
    }
}
