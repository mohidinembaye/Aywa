<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation d'un plan d'ouverture hebdomadaire de file

namespace App\Http\Requests\Access;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreQueuePlanRequest - Valide et autorise la création d'un plan journalier de file.
 */
class StoreQueuePlanRequest extends FormRequest
{
    /**
     * Contrôle d'autorisation initial.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isAgent()) {
            return false;
        }

        // Le service cible doit appartenir à l'organisation de l'agent
        $serviceId = $this->input('service_id');
        if ($serviceId) {
            $service = Service::with('establishment')->find($serviceId);
            if (! $service || ! $service->establishment || (string) $service->establishment->organization_id !== (string) $user->organization_id) {
                return false;
            }
        }

        return true;
    }

    /**
     * Règles de validation pour un plan journalier.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'service_id' => ['required', 'string', 'exists:services,id'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'opens_at' => ['required', 'date_format:H:i'],
            'closes_at' => ['required', 'date_format:H:i', 'after:opens_at'],
        ];
    }
}
