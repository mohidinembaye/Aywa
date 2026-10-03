<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation de création d'un établissement pour l'organisation de l'agent

namespace App\Http\Requests\Access;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreEstablishmentRequest - Valide et autorise la création d'un nouvel établissement (agence/site).
 */
class StoreEstablishmentRequest extends FormRequest
{
    /**
     * Contrôle d'autorisation : agent ou administrateur.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && ($user->isAdmin() || $user->isAgent());
    }

    /**
     * Règles de validation pour un établissement.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
        ];
    }
}
