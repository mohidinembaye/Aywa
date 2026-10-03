<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Vue de supervision de l'ensemble des comptes agents de la plateforme pour l'Admin -->

@extends('layouts.admin')

@section('title', 'Supervision des Agents — Administration AYWA')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; margin: 0 0 6px 0;">
            Supervision des Agents
        </h1>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">
            Ensemble des comptes agents habilités à configurer les files et piloter les organisations abonnées.
        </p>
    </div>
    <a href="{{ route('admin.agents.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
        <i class="ri-user-add-line"></i>
        <span>Créer un agent</span>
    </a>
</div>

<div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
            <thead>
                <tr style="background: var(--bg-surface); border-bottom: 1px solid var(--border-subtle); color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem;">
                    <th style="padding: 14px 20px;">Nom & Email</th>
                    <th style="padding: 14px 20px;">Organisation</th>
                    <th style="padding: 14px 20px;">Établissement</th>
                    <th style="padding: 14px 20px;">Statut</th>
                    <th style="padding: 14px 20px; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agents as $agent)
                    <tr style="border-bottom: 1px solid var(--border-subtle);">
                        <td style="padding: 16px 20px;">
                            <div style="font-weight: 600; color: var(--text-main);">{{ $agent->name }}</div>
                            <div style="font-size: 0.82rem; color: var(--text-muted);">{{ $agent->email }}</div>
                        </td>
                        <td style="padding: 16px 20px;">
                            <span style="font-weight: 600; color: var(--text-main);">
                                {{ $agent->organization?->name ?? 'Aucune (Orphelin)' }}
                            </span>
                        </td>
                        <td style="padding: 16px 20px; color: var(--text-muted);">
                            {{ $agent->establishment?->name ?? 'Tous (Siège/Global)' }}
                        </td>
                        <td style="padding: 16px 20px;">
                            @if($agent->is_active)
                                <span style="display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #ECFDF5; color: #047857;">
                                    Actif
                                </span>
                            @else
                                <span style="display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #FEF2F2; color: #B91C1C;">
                                    Désactivé
                                </span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px; text-align: right;">
                            <form action="{{ route('admin.agents.toggle-status', $agent) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-sm" style="font-size: 0.8rem; padding: 4px 10px;">
                                    {{ $agent->is_active ? 'Désactiver' : 'Activer' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
