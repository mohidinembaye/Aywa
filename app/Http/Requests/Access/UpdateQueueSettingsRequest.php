<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation de mise à jour des paramètres de présence et seuils d'alerte

namespace App\Http\Requests\Access;

use App\Models\Queue;
use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateQueueSettingsRequest - Valide et autorise la configuration des seuils et du délai de présence.
 */
class UpdateQueueSettingsRequest extends FormRequest
{
    /**
     * Contrôle d'autorisation via QueuePolicy.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $queue = $this->route('queue');
        if (! $queue instanceof Queue) {
            $queue = Queue::find($queue);
        }

        if (! $queue) {
            return false;
        }

        return $user->can('update', $queue);
    }

    /**
     * Règles de validation pour les paramètres de file.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            // Délai de grâce pour le pointage en secondes (ex: 300 = 5 minutes)
            'presence_grace_period_seconds' => ['required', 'integer', 'min:30', 'max:3600'],
            // Seuil d'alerte : approche
            'alert_threshold_approaching' => ['required', 'integer', 'min:1', 'max:100'],
            // Seuil d'alerte : préparation
            'alert_threshold_preparing' => ['required', 'integer', 'min:1', 'max:50'],
            // Seuil d'alerte : imminent
            'alert_threshold_imminent' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }
}
