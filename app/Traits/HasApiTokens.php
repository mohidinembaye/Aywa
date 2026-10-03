<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Trait HasApiTokens pour l'authentification par jetons API, compatible Sanctum & UUID

namespace App\Traits;

use App\Models\PersonalAccessToken;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

/**
 * Trait HasApiTokens - Permet à un modèle Authenticatable (User) de générer et révoquer des jetons API.
 *
 * Implémente le comportement standard de Laravel Sanctum avec un support direct des UUIDs
 * pour éviter toute dépendance cassante ou anomalie lors des migrations.
 */
trait HasApiTokens
{
    /**
     * Jeton d'accès actif pour la requête en cours.
     *
     * @var \App\Models\PersonalAccessToken|null
     */
    protected ?PersonalAccessToken $currentAccessToken = null;

    /**
     * Relation polymorphique vers tous les jetons associés à cet utilisateur.
     */
    public function tokens(): MorphMany
    {
        return $this->morphMany(PersonalAccessToken::class, 'tokenable');
    }

    /**
     * Crée un nouveau jeton d'accès pour l'utilisateur.
     *
     * @param string $name Nom identifiant le jeton ou l'appareil
     * @param array<string> $abilities Liste des capacités accordées (défaut : toutes '*')
     * @param DateTimeInterface|null $expiresAt Date d'expiration optionnelle
     * @return object Objet contenant le modèle persistant et le jeton secret en clair
     */
    public function createToken(string $name, array $abilities = ['*'], ?DateTimeInterface $expiresAt = null): object
    {
        // Génération d'une chaîne aléatoire cryptographiquement sûre de 40 caractères
        $plainTextToken = Str::random(40);

        // Hachage SHA-256 pour stockage sécurisé en base de données
        $hashedToken = hash('sha256', $plainTextToken);

        // Création et enregistrement du jeton dans la table personal_access_tokens
        $token = $this->tokens()->create([
            'name' => $name,
            'token' => $hashedToken,
            'abilities' => $abilities,
            'expires_at' => $expiresAt,
            'last_used_at' => null,
        ]);

        // Format conforme Sanctum : "ID|plainTextToken" ou "plainTextToken"
        $formattedToken = "{$token->id}|{$plainTextToken}";

        return (object) [
            'accessToken' => $token,
            'plainTextToken' => $formattedToken,
        ];
    }

    /**
     * Récupère le jeton ayant servi à authentifier la requête courante.
     */
    public function currentAccessToken(): ?PersonalAccessToken
    {
        return $this->currentAccessToken;
    }

    /**
     * Définit le jeton d'accès courant pour la requête.
     */
    public function withAccessToken(PersonalAccessToken $accessToken): static
    {
        $this->currentAccessToken = $accessToken;

        return $this;
    }
}
