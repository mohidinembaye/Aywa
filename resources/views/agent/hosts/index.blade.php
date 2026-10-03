<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Vue de liste des comptes Hôtes de l'organisation pour l'Agent -->

@extends('layouts.agent')

@section('title', 'Gestion des Hôtes — Espace Agent AYWA')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; margin: 0 0 6px 0;">
            Hôtes d'accueil
        </h1>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">
            Comptes dédiés à l'accueil physique et à l'orientation des usagers dans vos établissements.
        </p>
    </div>
    <!-- Bouton de création d'un nouvel hôte -->
    <a href="{{ route('agent.hosts.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
        <i class="ri-user-add-line"></i>
        <span>Ajouter un hôte</span>
    </a>
</div>

<!-- Tableau des comptes hôtes -->
<div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); overflow: hidden;">
    @if($hosts->isEmpty())
        <div style="text-align: center; padding: 48px 20px;">
            <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--bg-surface); color: var(--text-muted); display: inline-flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 16px;">
                <i class="ri-user-shared-line"></i>
            </div>
            <h3 style="font-size: 1.1rem; font-weight: 600; margin: 0 0 8px 0;">Aucun hôte configuré</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; max-width: 440px; margin: 0 auto 20px auto;">
                Créez des comptes hôtes pour permettre à vos agents d'accueil de pointer les tickets et orienter les visiteurs.
            </p>
            <a href="{{ route('agent.hosts.create') }}" class="btn btn-primary btn-sm">
                Créer le premier hôte
            </a>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                <thead>
                    <tr style="background: var(--bg-surface); border-bottom: 1px solid var(--border-subtle); color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">
                        <th style="padding: 14px 20px;">Nom & Email</th>
                        <th style="padding: 14px 20px;">Établissement affecté</th>
                        <th style="padding: 14px 20px;">Statut</th>
                        <th style="padding: 14px 20px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hosts as $host)
                        <tr style="border-bottom: 1px solid var(--border-subtle);">
                            <td style="padding: 16px 20px;">
                                <div style="font-weight: 600; color: var(--text-main);">{{ $host->name }}</div>
                                <div style="font-size: 0.82rem; color: var(--text-muted);">{{ $host->email }}</div>
                            </td>
                            <td style="padding: 16px 20px;">
                                <span style="display: inline-flex; align-items: center; gap: 6px; color: var(--text-main); font-weight: 500;">
                                    <i class="ri-map-pin-2-line" style="color: var(--primary);"></i>
                                    {{ $host->establishment?->name ?? 'Non assigné' }}
                                </span>
                            </td>
                            <td style="padding: 16px 20px;">
                                @if($host->is_active)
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
                                <form action="{{ route('agent.hosts.toggle-status', $host) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm" style="font-size: 0.8rem; padding: 4px 10px;">
                                        {{ $host->is_active ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
