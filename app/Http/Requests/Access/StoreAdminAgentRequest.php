<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation d'attribution d'un agent à une organisation par l'administrateur

namespace App\Http\Requests\Access;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreAdminAgentRequest - Valide et autorise la création d'un compte agent par l'administrateur plateforme.
 */
class StoreAdminAgentRequest extends FormRequest
{
    /**
     * Seul l'administrateur a le droit global de créer des agents sur n'importe quelle organisation.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && $user->isAdmin();
    }

    /**
     * Règles de validation.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'organization_id' => ['required', 'string', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'establishment_id' => ['nullable', 'string', 'exists:establishments,id'],
        ];
    }
}
