<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Contrôleur de configuration des paramètres de présence et seuils d'alerte

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\UpdateQueueSettingsRequest;
use App\Models\Queue;
use App\Services\Planning\QueuePlanningService;
use App\Services\Planning\QueueSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * AgentSettingController - Configuration du délai de grâce et des seuils d'alerte des files.
 */
class AgentSettingController extends Controller
{
    public function __construct(
        protected QueueSettingsService $settingsService,
        protected QueuePlanningService $planningService
    ) {}

    /**
     * Affiche l'écran des paramètres pour les files de l'organisation.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $todayQueues = $this->planningService->getTodayQueuesForOrganization($user->organization_id);

        return view('agent.settings.index', [
            'todayQueues' => $todayQueues,
            'user' => $user,
        ]);
    }

    /**
     * Met à jour les paramètres d'une file d'attente (délai de présence, seuils).
     */
    public function update(UpdateQueueSettingsRequest $request, Queue $queue): RedirectResponse
    {
        $this->settingsService->updateSettings($queue, $request->validated());

        return redirect()->route('agent.settings.index')
            ->with('success', 'Paramètres de la file mis à jour avec succès.');
    }
}
