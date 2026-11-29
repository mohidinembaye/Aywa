<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation de création/ouverture d'une file d'attente du jour

namespace App\Http\Requests\Access;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;

/**
 * CreateDailyQueueRequest - Valide et autorise l'ouverture d'une file pour la date courante.
 */
class CreateDailyQueueRequest extends FormRequest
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
     * Règles de validation pour la file du jour.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'service_id' => ['required', 'string', 'exists:services,id'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['required', 'string', 'in:open,paused,closed'],
        ];
    }
}
