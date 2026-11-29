<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Modèle Eloquent pour les jetons d'accès API (Sanctum), compatible UUID

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Modèle PersonalAccessToken - Représentation d'un jeton d'accès API.
 *
 * Gère le stockage sécurisé (hash SHA-256) des jetons porteurs (Bearer tokens),
 * leurs capacités d'accès (abilities) et leur expiration.
 */
class PersonalAccessToken extends Model
{
    /**
     * Nom de la table associée dans la base de données.
     *
     * @var string
     */
    protected $table = 'personal_access_tokens';

    /**
     * Attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'token',
        'abilities',
        'last_used_at',
        'expires_at',
    ];

    /**
     * Attributs à masquer lors de la sérialisation en JSON (sécurité).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'token',
    ];

    /**
     * Conversions de types pour les attributs du modèle.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Décodage automatique des capacités JSON en tableau PHP
            'abilities' => 'json',
            // Conversion en instances Carbon pour la manipulation des dates
            'last_used_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Relation polymorphique vers l'utilisateur propriétaire du jeton.
     * Compatible avec l'identifiant UUID de la table users.
     */
    public function tokenable(): MorphTo
    {
        return $this->morphTo('tokenable');
    }

    /**
     * Vérifie si le jeton possède une capacité spécifique (scope).
     * Le joker '*' confère toutes les permissions possibles.
     */
    public function can(string $ability): bool
    {
        $abilities = $this->abilities ?? ['*'];

        return in_array('*', $abilities, true) || in_array($ability, $abilities, true);
    }

    /**
     * Vérifie si le jeton n'a PAS une capacité spécifique.
     */
    public function cant(string $ability): bool
    {
        return ! $this->can($ability);
    }
}
