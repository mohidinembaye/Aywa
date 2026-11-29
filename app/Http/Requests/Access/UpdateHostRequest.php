<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation de modification d'un compte hôte

namespace App\Http\Requests\Access;

use App\Models\Establishment;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateHostRequest - Valide et autorise la modification d'un compte Hôte.
 */
class UpdateHostRequest extends FormRequest
{
    /**
     * Premier filtre au niveau de la requête HTTP.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $host = $this->route('host');
        if (! $host instanceof User) {
            $host = User::find($host);
        }

        if (! $host) {
            return false;
        }

        // Vérification par la Policy HostPolicy
        if (! $user->can('update', $host)) {
            return false;
        }

        // Si l'établissement est modifié, il doit appartenir à l'organisation de l'agent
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
     * Règles de validation pour la mise à jour d'un hôte.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $hostId = $this->route('host') instanceof User
            ? $this->route('host')->id
            : $this->route('host');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', "unique:users,email,{$hostId}"],
            'establishment_id' => ['required', 'string', 'exists:establishments,id'],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
