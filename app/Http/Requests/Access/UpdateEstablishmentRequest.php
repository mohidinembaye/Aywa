<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation de modification d'un établissement

namespace App\Http\Requests\Access;

use App\Models\Establishment;
use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateEstablishmentRequest - Valide et autorise la mise à jour d'un établissement.
 */
class UpdateEstablishmentRequest extends FormRequest
{
    /**
     * Contrôle d'autorisation via EstablishmentPolicy.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $establishment = $this->route('establishment');
        if (! $establishment instanceof Establishment) {
            $establishment = Establishment::find($establishment);
        }

        if (! $establishment) {
            return false;
        }

        return $user->can('update', $establishment);
    }

    /**
     * Règles de validation pour la mise à jour.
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
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
