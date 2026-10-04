<?php

namespace App\Contracts\Services;

/**
 * Contrat d'abstraction de stockage pour isoler le code métier de Storage::disk().
 */
interface StorageServiceInterface
{
    /**
     * Enregistre un contenu dans le stockage.
     */
    public function put(string $path, string $contents, ?string $disk = null): bool;

    /**
     * Récupère le contenu d'un fichier.
     */
    public function get(string $path, ?string $disk = null): ?string;

    /**
     * Vérifie si un fichier existe.
     */
    public function exists(string $path, ?string $disk = null): bool;

    /**
     * Supprime un fichier du stockage.
     */
    public function delete(string $path, ?string $disk = null): bool;

    /**
     * Retourne l'URL publique ou de stockage d'un fichier.
     */
    public function url(string $path, ?string $disk = null): string;

    /**
     * Retourne le nom du disque par défaut utilisé (ex: 'minio').
     */
    public function defaultDisk(): string;
}
