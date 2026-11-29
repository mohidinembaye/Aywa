<?php

// [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin)
// Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces
// Objectif : Service métier pour l'espace administration plateforme (vue globale, organisations, agents)

namespace App\Services\Access;

use App\Enums\UserRole;
use App\Models\Establishment;
use App\Models\Organization;
use App\Models\Queue;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * AdminManagementService - Fournit les agrégations de la vue globale et la gestion des organisations et agents.
 */
class AdminManagementService
{
    /**
     * Calcule les chiffres simples pour la Vue Globale de l'administrateur.
     *
     * @return array<string, int>
     */
    public function getGlobalMetrics(): array
    {
        $today = Carbon::today('UTC')->toDateString();

        return [
            // Nombre total d'organisations clientes sur la plateforme
            'total_organizations' => Organization::count(),
            // Nombre d'organisations actives
            'active_organizations' => Organization::where('is_active', true)->count(),
            // Nombre total d'établissements (agences, cliniques, guichets centraux)
            'total_establishments' => Establishment::count(),
            // Nombre total d'agents déployés
            'total_agents' => User::where('role', UserRole::AGENT)->count(),
            // Nombre total d'hôtes en activité
            'total_hosts' => User::where('role', UserRole::HOST)->count(),
            // Nombre de files d'attente ouvertes aujourd'hui
            'today_queues' => Queue::where('date', $today)->where('status', 'open')->count(),
            // Nombre total de tickets enregistrés pour la journée
            'today_tickets' => Ticket::whereDate('created_at', $today)->count(),
        ];
    }

    /**
     * Récupère la liste de toutes les organisations avec leurs compteurs.
     */
    public function getAllOrganizations(): Collection
    {
        return Organization::withCount(['establishments', 'users'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Crée une organisation et provisionne immédiatement son premier agent gestionnaire.
     * Transactionnelle pour éviter une organisation sans agent référent.
     *
     * @param  array  $orgData  Données de l'organisation
     * @param  array  $agentData  Données du premier compte agent
     * @return array{organization: Organization, agent: User}
     */
    public function createOrganizationWithAgent(array $orgData, array $agentData): array
    {
        return DB::transaction(function () use ($orgData, $agentData) {
            $slug = Str::slug($orgData['name']);
            if (Organization::where('slug', $slug)->exists()) {
                $slug .= '-'.Str::random(4);
            }

            // 1. Création de l'organisation
            $org = Organization::create([
                'name' => $orgData['name'],
                'slug' => $slug,
                'category' => $orgData['category'],
                'category_label' => $orgData['category_label'] ?? ucfirst($orgData['category']),
                'address' => $orgData['address'] ?? null,
                'city' => $orgData['city'] ?? 'Dakar',
                'phone' => $orgData['phone'] ?? null,
                'email' => $orgData['email'] ?? null,
                'description' => $orgData['description'] ?? null,
                'is_active' => true,
            ]);

            // 2. Création automatique d'un premier établissement par défaut (ex: Siège)
            $establishment = Establishment::create([
                'organization_id' => $org->id,
                'name' => $org->name.' — Siège',
                'slug' => Str::slug($org->name.'-siege'),
                'city' => $org->city ?: 'Dakar',
                'address' => $org->address,
                'phone' => $org->phone,
                'email' => $org->email,
                'is_active' => true,
            ]);

            // 3. Création du compte Agent initial
            $agent = User::create([
                'name' => $agentData['name'],
                'email' => $agentData['email'],
                'password' => Hash::make($agentData['password']),
                'role' => UserRole::AGENT,
                'organization_id' => $org->id,
                'establishment_id' => $establishment->id,
                'is_active' => true,
            ]);

            return [
                'organization' => $org,
                'agent' => $agent,
            ];
        });
    }

    /**
     * Active ou désactive une organisation.
     */
    public function toggleOrganizationActive(Organization $organization): Organization
    {
        $organization->update([
            'is_active' => ! $organization->is_active,
        ]);

        return $organization;
    }

    /**
     * Récupère tous les agents de la plateforme avec leur organisation de rattachement.
     */
    public function getAllAgents(): Collection
    {
        return User::where('role', UserRole::AGENT)
            ->with(['organization', 'establishment'])
            ->orderBy('name')
            ->get();
    }
}
