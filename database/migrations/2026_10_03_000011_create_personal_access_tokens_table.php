<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Migration de la table personal_access_tokens pour l'authentification API par jeton (Sanctum)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute les migrations pour créer la table de stockage des jetons d'accès personnels (Sanctum).
     *
     * PARTICULARITÉ ARCHITECTURALE CRITIQUE :
     * Dans AYWA, la clé primaire de la table 'users' est un UUID v4 (Standard I3).
     * Par conséquent, la liaison polymorphique doit impérativement utiliser `uuidMorphs('tokenable')`
     * (qui génère un VARCHAR(36) pour tokenable_id) et non le `morphs('tokenable')` standard de Sanctum
     * (qui génère un BIGINT incompatible avec nos UUIDs).
     */
    public function up(): void
    {
        // Création de la table des jetons personnels d'API
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            // Identifiant numérique auto-incrémenté de l'enregistrement du jeton
            $table->id();

            // Relation polymorphique vers le porteur du jeton (tokenable_type + tokenable_id en UUID)
            // Permet d'attacher le jeton à un User dont l'id est un UUID
            $table->uuidMorphs('tokenable');

            // Nom descriptif du jeton donné lors de sa création (ex: 'mobile-app', 'cli-agent', 'api-client')
            $table->string('name');

            // Hachage cryptographique SHA-256 du jeton secret (taille fixe 64 caractères)
            // Le jeton en clair n'est jamais stocké en base de données pour éviter toute fuite en cas de dump
            $table->string('token', 64)->unique();

            // Liste sérialisée JSON des capacités (scopes/abilities) accordées au jeton (ex: ['*'], ['queue:view'])
            $table->text('abilities')->nullable();

            // Horodatage de la dernière utilisation du jeton à des fins d'audit de sécurité
            $table->timestamp('last_used_at')->nullable();

            // Horodatage optionnel d'expiration après lequel le jeton devient automatiquement invalide
            $table->timestamp('expires_at')->nullable();

            // Horodatages standards Eloquent created_at et updated_at
            $table->timestamps();
        });
    }

    /**
     * Annule la migration en supprimant la table des jetons.
     */
    public function down(): void
    {
        // Suppression sécurisée de la table si elle existe
        Schema::dropIfExists('personal_access_tokens');
    }
};
