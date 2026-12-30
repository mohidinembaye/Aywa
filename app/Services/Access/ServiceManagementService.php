<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Service applicatif gérant les guichets et services pour une organisation

namespace App\Services\Access;

use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

/**
 * ServiceManagementService - Gestion des services au sein d'une organisation.
 */
class ServiceManagementService
{
    /**
     * Récupère tous les services des établissements d'une organisation.
     */
    public function getServicesForOrganization(string $organizationId): Collection
    {
        return Service::whereHas('establishment', function ($q) use ($organizationId) {
            $q->where('organization_id', $organizationId);
        })
            ->with('establishment')
            ->orderBy('name')
            ->get();
    }

    /**
     * Recherche un service par son ID.
     */
    public function findService(string $id): ?Service
    {
        return Service::with(['establishment.organization', 'queuePlans'])->find($id);
    }

    /**
     * Crée un nouveau service dans un établissement de l'organisation.
     */
    public function createService(array $data): Service
    {
        $slug = Str::slug($data['name']);
        $count = Service::where('slug', $slug)->count();
        if ($count > 0) {
            $slug .= '-'.Str::random(4);
        }

        return Service::create([
            'establishment_id' => $data['establishment_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'prefix' => strtoupper($data['prefix']),
            'description' => $data['description'] ?? null,
            'default_duration_minutes' => (int) $data['default_duration_minutes'],
            'is_active' => true,
        ]);
    }

    /**
     * Met à jour les paramètres d'un service.
     */
    public function updateService(Service $service, array $data): Service
    {
        $service->update([
            'name' => $data['name'] ?? $service->name,
            'prefix' => isset($data['prefix']) ? strtoupper($data['prefix']) : $service->prefix,
            'description' => $data['description'] ?? $service->description,
            'default_duration_minutes' => isset($data['default_duration_minutes']) ? (int) $data['default_duration_minutes'] : $service->default_duration_minutes,
            'is_active' => isset($data['is_active']) ? (bool) $data['is_active'] : $service->is_active,
        ]);

        return $service;
    }
}
