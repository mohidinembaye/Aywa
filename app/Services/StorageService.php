<?php

namespace App\Services;

use App\Contracts\Services\StorageServiceInterface;
use Illuminate\Contracts\Filesystem\Factory as FilesystemFactory;
use Illuminate\Contracts\Filesystem\Filesystem;

/**
 * Service d'abstraction de stockage pour les opérations I10.
 * Utilise explicitement 'minio' comme disque par défaut sans modifier filesystems.default.
 */
class StorageService implements StorageServiceInterface
{
    protected string $defaultDisk;

    public function __construct(
        protected FilesystemFactory $factory,
        ?string $defaultDisk = null,
    ) {
        // Disque par défaut explicitement fixé à 'minio' pour I10
        $this->defaultDisk = $defaultDisk ?? 'minio';
    }

    /**
     * Résout l'instance Flysystem pour le disque demandé ou le disque par défaut.
     */
    protected function disk(?string $disk = null): Filesystem
    {
        return $this->factory->disk($disk ?? $this->defaultDisk);
    }

    public function put(string $path, string $contents, ?string $disk = null): bool
    {
        return $this->disk($disk)->put($path, $contents);
    }

    public function get(string $path, ?string $disk = null): ?string
    {
        return $this->disk($disk)->get($path);
    }

    public function exists(string $path, ?string $disk = null): bool
    {
        return $this->disk($disk)->exists($path);
    }

    public function delete(string $path, ?string $disk = null): bool
    {
        return $this->disk($disk)->delete($path);
    }

    public function url(string $path, ?string $disk = null): string
    {
        return $this->disk($disk)->url($path);
    }

    public function defaultDisk(): string
    {
        return $this->defaultDisk;
    }
}
