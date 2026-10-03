<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur du Tableau de bord de l'Espace Admin (Vue globale)

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Access\AdminManagementService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AdminDashboardController - Affiche la Vue Globale de la plateforme AYWA avec chiffres clés simples.
 */
class AdminDashboardController extends Controller
{
    public function __construct(
        protected AdminManagementService $adminService
    ) {}

    /**
     * Affiche la vue globale.
     */
    public function index(Request $request): View
    {
        $metrics = $this->adminService->getGlobalMetrics();

        return view('admin.dashboard', [
            'metrics' => $metrics,
            'user' => $request->user(),
        ]);
    }
}
