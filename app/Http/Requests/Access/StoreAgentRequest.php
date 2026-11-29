<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation d'ajout d'un nouvel agent au sein de l'organisation

namespace App\Http\Requests\Access;

use App\Models\Establishment;
use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreAgentRequest - Valide et autorise la création d'un compte Agent.
 */
class StoreAgentRequest extends FormRequest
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

        // Seuls les admins et agents de l'organisation peuvent ajouter un agent
        if (! $user->isAdmin() && ! $user->isAgent()) {
            return false;
        }

        // Si un établissement optionnel est rattaché à l'agent, il doit appartenir à l'organisation
        $establishmentId = $this->input('establishment_id');
        if ($establishmentId && ! $user->isAdmin()) {
            $establishment = Establishment::find($establishmentId);
            if (! $establishment || (string) $establishment->organization_id !== (string) $user->organization_id) {
                return false;
            }
        }

        return true;
    }

    /**
     * Règles de validation pour un compte Agent.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'establishment_id' => ['nullable', 'string', 'exists:establishments,id'],
        ];
    }
}
