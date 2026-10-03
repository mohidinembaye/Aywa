<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur de l'état de la file d'attente pour l'établissement de l'hôte

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Services\Planning\QueuePlanningService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * HostQueueController - Affiche l'état des files de l'établissement assigné à l'hôte.
 *
 * RÈGLE D'ISOLATION STRICTE :
 * L'Hôte ne voit que son établissement d'affectation.
 */
class HostQueueController extends Controller
{
    public function __construct(
        protected QueuePlanningService $planningService
    ) {}

    /**
     * Affiche l'état de la file du jour pour l'établissement de l'hôte.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Sécurité : l'hôte doit impérativement avoir un établissement rattaché
        if (empty($user->establishment_id)) {
            abort(403, 'Accès interdit : aucun établissement n\'a été assigné à votre compte hôte.');
        }

        // Récupération stricte des files du jour appartenant uniquement à l'établissement de l'hôte
        $todayQueues = $this->planningService->getTodayQueuesForEstablishment($user->establishment_id);

        return view('host.queue', [
            'user' => $user,
            'organization' => $user->organization,
            'establishment' => $user->establishment,
            'todayQueues' => $todayQueues,
        ]);
    }
}
