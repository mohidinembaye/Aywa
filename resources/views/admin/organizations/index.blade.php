<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Vue de liste de toutes les organisations de la plateforme pour l'Administrateur -->

@extends('layouts.admin')

@section('title', 'Organisations — Administration AYWA')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; margin: 0 0 6px 0;">
            Organisations clientes
        </h1>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">
            Liste des banques, cliniques, services publics et entreprises abonnés à AYWA.
        </p>
    </div>
    <a href="{{ route('admin.organizations.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
        <i class="ri-add-line"></i>
        <span>Onboarder une organisation</span>
    </a>
</div>

<div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
            <thead>
                <tr style="background: var(--bg-surface); border-bottom: 1px solid var(--border-subtle); color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem;">
                    <th style="padding: 14px 20px;">Nom & Catégorie</th>
                    <th style="padding: 14px 20px;">Ville / Contact</th>
                    <th style="padding: 14px 20px;">Établissements</th>
                    <th style="padding: 14px 20px;">Utilisateurs</th>
                    <th style="padding: 14px 20px;">Statut</th>
                    <th style="padding: 14px 20px; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($organizations as $org)
                    <tr style="border-bottom: 1px solid var(--border-subtle);">
                        <td style="padding: 16px 20px;">
                            <div style="font-weight: 700; color: var(--text-main);">{{ $org->name }}</div>
                            <span style="display: inline-block; font-size: 0.75rem; background: var(--bg-surface); color: var(--text-muted); padding: 2px 6px; border-radius: 4px; margin-top: 4px;">
                                {{ $org->category_label ?? ucfirst($org->category) }}
                            </span>
                        </td>
                        <td style="padding: 16px 20px; color: var(--text-muted);">
                            <div>{{ $org->city ?? 'Sénégal' }}</div>
                            <div style="font-size: 0.8rem;">{{ $org->email ?? $org->phone ?? '—' }}</div>
                        </td>
                        <td style="padding: 16px 20px; font-weight: 600; color: var(--text-main);">
                            {{ $org->establishments_count }}
                        </td>
                        <td style="padding: 16px 20px; font-weight: 600; color: var(--text-main);">
                            {{ $org->users_count }}
                        </td>
                        <td style="padding: 16px 20px;">
                            @if($org->is_active)
                                <span style="display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #ECFDF5; color: #047857;">
                                    Active
                                </span>
                            @else
                                <span style="display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #FEF2F2; color: #B91C1C;">
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px; text-align: right;">
                            <form action="{{ route('admin.organizations.toggle-status', $org) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-sm" style="font-size: 0.8rem; padding: 4px 10px;">
                                    {{ $org->is_active ? 'Désactiver' : 'Activer' }}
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
