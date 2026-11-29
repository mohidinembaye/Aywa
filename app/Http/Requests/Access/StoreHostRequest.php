<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Validation et autorisation de création d'un compte hôte par un agent de son organisation

namespace App\Http\Requests\Access;

use App\Models\Establishment;
use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreHostRequest - Valide et autorise la création d'un compte Hôte.
 *
 * RÈGLE DE SÉCURITÉ FORMELLE :
 * L'établissement auquel l'hôte est affecté doit impérativement appartenir
 * à la même organisation que l'agent connecté.
 */
class StoreHostRequest extends FormRequest
{
    /**
     * Premier filtre de sécurité au niveau de la requête HTTP.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        // L'administrateur peut créer un hôte
        if ($user->isAdmin()) {
            return true;
        }

        // Seul un agent de l'organisation peut créer un hôte
        if (! $user->isAgent()) {
            return false;
        }

        // Vérification stricte que l'établissement cible appartient bien à l'organisation de l'agent
        $establishmentId = $this->input('establishment_id');
        if ($establishmentId) {
            $establishment = Establishment::find($establishmentId);
            if (! $establishment || (string) $establishment->organization_id !== (string) $user->organization_id) {
                // Refus catégorique si l'établissement est externe ou inexistant (renvoie 403)
                return false;
            }
        }

        return true;
    }

    /**
     * Règles de validation des données d'un compte Hôte.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            // Nom complet de l'hôte
            'name' => ['required', 'string', 'max:255'],
            // Adresse e-mail unique dans la table users
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            // Mot de passe initial (au moins 8 caractères)
            'password' => ['required', 'string', 'min:8'],
            // Établissement d'affectation obligatoire
            'establishment_id' => ['required', 'string', 'exists:establishments,id'],
        ];
    }

    /**
     * Messages de validation clairs en français.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de l\'hôte est obligatoire.',
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.required' => 'Le mot de passe initial est obligatoire.',
            'password.min' => 'Le mot de passe doit comporter au moins 8 caractères.',
            'establishment_id.required' => 'Veuillez sélectionner un établissement pour cet hôte.',
            'establishment_id.exists' => 'L\'établissement sélectionné n\'existe pas.',
        ];
    }
}
