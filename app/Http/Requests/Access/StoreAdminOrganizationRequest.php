<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation de création d'une nouvelle organisation et de son premier agent par l'admin

namespace App\Http\Requests\Access;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreAdminOrganizationRequest - Valide et autorise l'onboarding d'une organisation et de son administrateur délégué (agent initial).
 */
class StoreAdminOrganizationRequest extends FormRequest
{
    /**
     * Seul l'administrateur de la plateforme est autorisé.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && $user->isAdmin();
    }

    /**
     * Règles de validation pour la création de l'organisation et de son agent initial.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            // Données de l'organisation
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'category_label' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],

            // Données du premier compte Agent créé dynamiquement
            'agent_name' => ['required', 'string', 'max:255'],
            'agent_email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'agent_password' => ['required', 'string', 'min:8'],
        ];
    }
}
