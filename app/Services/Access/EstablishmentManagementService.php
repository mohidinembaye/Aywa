<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Service métier gérant les établissements d'une organisation

namespace App\Services\Access;

use App\Models\Establishment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

/**
 * EstablishmentManagementService - Gestion isolée des agences et sites d'une organisation.
 */
class EstablishmentManagementService
{
    /**
     * Liste tous les établissements d'une organisation donnée.
     */
    public function getEstablishmentsForOrganization(string $organizationId): Collection
    {
        return Establishment::where('organization_id', $organizationId)
            ->withCount(['services', 'users'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Recherche un établissement par son identifiant.
     */
    public function findEstablishment(string $id): ?Establishment
    {
        return Establishment::with(['organization', 'services'])->find($id);
    }

    /**
     * Crée un nouvel établissement pour l'organisation.
     */
    public function createEstablishment(string $organizationId, array $data): Establishment
    {
        $slug = Str::slug($data['name']);
        // Vérification de collision de slug
        $count = Establishment::where('slug', $slug)->count();
        if ($count > 0) {
            $slug .= '-' . Str::random(4);
        }

        return Establishment::create([
            'organization_id' => $organizationId,
            'name' => $data['name'],
            'slug' => $slug,
            'city' => $data['city'] ?? 'Dakar',
            'address' => $data['address'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'is_active' => true,
        ]);
    }

    /**
     * Met à jour un établissement existant.
     */
    public function updateEstablishment(Establishment $establishment, array $data): Establishment
    {
        $establishment->update([
            'name' => $data['name'] ?? $establishment->name,
            'city' => $data['city'] ?? $establishment->city,
            'address' => $data['address'] ?? $establishment->address,
            'phone' => $data['phone'] ?? $establishment->phone,
            'email' => $data['email'] ?? $establishment->email,
            'is_active' => isset($data['is_active']) ? (bool) $data['is_active'] : $establishment->is_active,
        ]);

        return $establishment;
    }
}
