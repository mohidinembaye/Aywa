<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur du Tableau de bord de l'Espace Hôte

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * HostDashboardController - Point d'entrée de l'espace Hôte d'accueil.
 */
class HostDashboardController extends Controller
{
    /**
     * Redirige l'hôte directement vers l'état de la file de son établissement.
     */
    public function index(): RedirectResponse
    {
        return redirect()->route('host.queue');
    }
}
