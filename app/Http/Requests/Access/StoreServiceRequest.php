<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation de création d'un service/guichet pour un établissement de l'organisation

namespace App\Http\Requests\Access;

use App\Models\Establishment;
use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreServiceRequest - Valide et autorise la création d'un guichet/service métier.
 */
class StoreServiceRequest extends FormRequest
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

        // L'établissement cible doit impérativement faire partie de l'organisation de l'agent
        $establishmentId = $this->input('establishment_id');
        if ($establishmentId) {
            $establishment = Establishment::find($establishmentId);
            if (! $establishment || (string) $establishment->organization_id !== (string) $user->organization_id) {
                return false;
            }
        }

        return true;
    }

    /**
     * Règles de validation pour un service.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'establishment_id' => ['required', 'string', 'exists:establishments,id'],
            'name' => ['required', 'string', 'max:255'],
            'prefix' => ['required', 'string', 'max:5'],
            'description' => ['nullable', 'string', 'max:1000'],
            'default_duration_minutes' => ['required', 'integer', 'min:1', 'max:240'],
        ];
    }

    /**
     * Messages personnalisés en français.
     */
    public function messages(): array
    {
        return [
            'establishment_id.required' => 'Veuillez sélectionner un établissement valide.',
            'name.required' => 'Le nom du service est obligatoire.',
            'prefix.required' => 'Le préfixe de ticket (ex: C, M, O) est obligatoire.',
            'default_duration_minutes.required' => 'La durée estimée par usager est obligatoire.',
        ];
    }
}
