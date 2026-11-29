<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Service applicatif gérant les paramètres des files (délai de présence, seuils d'alerte)

namespace App\Services\Planning;

use App\Models\Queue;
use App\Models\QueueSetting;
use Illuminate\Database\Eloquent\Collection;

/**
 * QueueSettingsService - Paramétrage des seuils de notification et de présence.
 */
class QueueSettingsService
{
    /**
     * Récupère ou crée les paramètres d'une file d'attente.
     */
    public function getSettingsForQueue(Queue $queue): QueueSetting
    {
        return $queue->settings ?: QueueSetting::create([
            'queue_id' => $queue->id,
            'presence_grace_period_seconds' => 300,
            'alert_threshold_approaching' => 15,
            'alert_threshold_preparing' => 5,
            'alert_threshold_imminent' => 1,
        ]);
    }

    /**
     * Met à jour les paramètres d'une file d'attente.
     */
    public function updateSettings(Queue $queue, array $data): QueueSetting
    {
        $settings = $this->getSettingsForQueue($queue);

        $settings->update([
            'presence_grace_period_seconds' => (int) $data['presence_grace_period_seconds'],
            'alert_threshold_approaching' => (int) $data['alert_threshold_approaching'],
            'alert_threshold_preparing' => (int) $data['alert_threshold_preparing'],
            'alert_threshold_imminent' => (int) $data['alert_threshold_imminent'],
        ]);

        return $settings;
    }

    /**
     * Liste tous les paramètres des files du jour de l'organisation.
     */
    public function getSettingsForOrganization(string $organizationId): Collection
    {
        return QueueSetting::whereHas('queue.service.establishment', function ($q) use ($organizationId) {
            $q->where('organization_id', $organizationId);
        })
            ->with('queue.service.establishment')
            ->get();
    }
}
