<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Service applicatif gérant les comptes d'hôtes d'accueil de l'organisation

namespace App\Services\Access;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

/**
 * HostManagementService - Création, modification et cycle de vie des comptes Hôtes.
 *
 * RÈGLE FONDAMENTALE :
 * L'organisation de l'hôte créé est SYSTÉMATIQUEMENT verrouillée sur l'organisation de l'agent créateur.
 */
class HostManagementService
{
    /**
     * Récupère tous les comptes hôtes de l'organisation.
     */
    public function getHostsForOrganization(string $organizationId): Collection
    {
        return User::where('organization_id', $organizationId)
            ->where('role', UserRole::HOST)
            ->with(['establishment'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Recherche un compte hôte par son identifiant.
     */
    public function findHost(string $id): ?User
    {
        return User::where('role', UserRole::HOST)->with(['organization', 'establishment'])->find($id);
    }

    /**
     * Crée un nouveau compte Hôte pour l'organisation de l'agent créateur.
     *
     * @param User $creator Agent créateur
     * @param array $data Données validées (name, email, password, establishment_id)
     * @return User
     */
    public function createHost(User $creator, array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            // Hachage sécurisé du mot de passe
            'password' => Hash::make($data['password']),
            'role' => UserRole::HOST,
            // Isolation stricte : assignation automatique à l'organisation de l'agent
            'organization_id' => $creator->organization_id,
            // Établissement d'accueil assigné
            'establishment_id' => $data['establishment_id'],
            'is_active' => true,
        ]);
    }

    /**
     * Met à jour les informations d'un compte hôte.
     */
    public function updateHost(User $host, array $data): User
    {
        $updateData = [
            'name' => $data['name'] ?? $host->name,
            'email' => $data['email'] ?? $host->email,
            'establishment_id' => $data['establishment_id'] ?? $host->establishment_id,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        if (isset($data['is_active'])) {
            $updateData['is_active'] = (bool) $data['is_active'];
        }

        $host->update($updateData);

        return $host;
    }

    /**
     * Active ou désactive un compte hôte.
     */
    public function toggleHostActive(User $host): User
    {
        $host->update([
            'is_active' => !$host->is_active,
        ]);

        return $host;
    }
}
