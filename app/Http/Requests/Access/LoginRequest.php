<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : FormRequest de validation et limitation du débit pour l'authentification

namespace App\Http\Requests\Access;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * LoginRequest - Valide les identifiants de connexion et protège contre les attaques par force brute.
 */
class LoginRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à soumettre cette requête.
     */
    public function authorize(): bool
    {
        // Tout visiteur a le droit de soumettre le formulaire de connexion
        return true;
    }

    /**
     * Règles de validation des données transmises.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            // Adresse e-mail obligatoire et valide
            'email' => ['required', 'string', 'email'],
            // Mot de passe requis
            'password' => ['required', 'string'],
            // Mémorisation de session optionnelle
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Messages d'erreur personnalisés en français.
     */
    public function messages(): array
    {
        return [
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email' => 'L\'adresse e-mail n\'est pas valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ];
    }

    /**
     * Vérifie que la tentative de connexion ne dépasse pas le seuil de limitation de requêtes (Rate Limiting).
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Clé unique d'identification du compteur de limitation basée sur l'IP et l'email.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('email')) . '|' . $this->ip());
    }
}
