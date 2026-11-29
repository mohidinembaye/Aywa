<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Service applicatif de gestion des comptes agents d'une organisation

namespace App\Services\Access;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

/**
 * AgentManagementService - Gestion des comptes collaborateurs (Agents).
 */
class AgentManagementService
{
    /**
     * Liste tous les agents d'une organisation.
     */
    public function getAgentsForOrganization(string $organizationId): Collection
    {
        return User::where('organization_id', $organizationId)
            ->where('role', UserRole::AGENT)
            ->with('establishment')
            ->orderBy('name')
            ->get();
    }

    /**
     * Crée un compte Agent pour l'organisation spécifiée.
     */
    public function createAgent(string $organizationId, array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => UserRole::AGENT,
            'organization_id' => $organizationId,
            'establishment_id' => $data['establishment_id'] ?? null,
            'is_active' => true,
        ]);
    }

    /**
     * Active ou désactive un compte agent.
     */
    public function toggleAgentActive(User $agent): User
    {
        $agent->update([
            'is_active' => ! $agent->is_active,
        ]);

        return $agent;
    }
}
