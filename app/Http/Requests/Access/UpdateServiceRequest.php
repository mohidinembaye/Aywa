<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation de modification d'un service existant

namespace App\Http\Requests\Access;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateServiceRequest - Valide et autorise la modification d'un guichet/service.
 */
class UpdateServiceRequest extends FormRequest
{
    /**
     * Contrôle d'autorisation via ServicePolicy.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $service = $this->route('service');
        if (! $service instanceof Service) {
            $service = Service::find($service);
        }

        if (! $service) {
            return false;
        }

        return $user->can('update', $service);
    }

    /**
     * Règles de validation pour la modification d'un service.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'prefix' => ['required', 'string', 'max:5'],
            'description' => ['nullable', 'string', 'max:1000'],
            'default_duration_minutes' => ['required', 'integer', 'min:1', 'max:240'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
