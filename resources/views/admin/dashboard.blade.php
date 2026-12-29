<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Vue globale (chiffres simples) de la plateforme AYWA pour l'Administrateur -->

@extends('layouts.admin')

@section('title', 'Vue globale — Administration AYWA')
@section('header_title', 'Vue globale')

@section('content')
<div style="margin-bottom: 28px;">
    <h1 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; margin: 0 0 6px 0;">
        Vue globale de la plateforme
    </h1>
    <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">
        Supervision globale du réseau AYWA : organisations partenaires, déploiements d'établissements et volume d'usagers.
    </p>
</div>

<!-- GRILLE DES CHIFFRES CLÉS (METRICS SIMPLES DE I4) -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 32px;">
    <!-- Organisations -->
    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 22px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
            <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">Organisations</span>
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #EFF6FF; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                <i class="ri-building-4-line"></i>
            </div>
        </div>
        <div style="font-size: 1.8rem; font-weight: 800; color: var(--text-main); font-family: var(--font-display);">
            {{ $metrics['total_organizations'] }}
        </div>
        <div style="font-size: 0.78rem; color: #059669; margin-top: 4px; font-weight: 600;">
            {{ $metrics['active_organizations'] }} active(s)
        </div>
    </div>

    <!-- Établissements -->
    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 22px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
            <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">Établissements</span>
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #F5F3FF; color: #7C3AED; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                <i class="ri-store-2-line"></i>
            </div>
        </div>
        <div style="font-size: 1.8rem; font-weight: 800; color: var(--text-main); font-family: var(--font-display);">
            {{ $metrics['total_establishments'] }}
        </div>
        <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 4px;">
            Points d'accueil déployés
        </div>
    </div>

    <!-- Agents -->
    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 22px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
            <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">Agents organisation</span>
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #ECFDF5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                <i class="ri-team-line"></i>
            </div>
        </div>
        <div style="font-size: 1.8rem; font-weight: 800; color: var(--text-main); font-family: var(--font-display);">
            {{ $metrics['total_agents'] }}
        </div>
        <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 4px;">
            Gestionnaires actifs
        </div>
    </div>

    <!-- Hôtes -->
    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 22px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
            <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">Hôtes d'accueil</span>
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFFBEB; color: #D97706; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                <i class="ri-user-shared-line"></i>
            </div>
        </div>
        <div style="font-size: 1.8rem; font-weight: 800; color: var(--text-main); font-family: var(--font-display);">
            {{ $metrics['total_hosts'] }}
        </div>
        <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 4px;">
            Accueil & pointage
        </div>
    </div>
</div>

<!-- DEUXIÈME LIGNE : ACTIVITÉ DU JOUR -->
<div class="aywa-grid-2-lg" style="margin-bottom: 32px;">
    <!-- Files ouvertes aujourd'hui -->
    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 24px;">
        <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--text-main); margin: 0 0 12px 0;">
            <i class="ri-radar-line" style="color: var(--primary); margin-right: 6px;"></i>
            Files ouvertes aujourd'hui
        </h3>
        <div style="font-size: 2.2rem; font-weight: 800; color: var(--primary); font-family: var(--font-display);">
            {{ $metrics['today_queues'] }}
        </div>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 6px 0 0 0;">
            Files d'attente en cours de traitement à travers toutes les organisations.
        </p>
    </div>

    <!-- Tickets générés aujourd'hui -->
    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 24px;">
        <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--text-main); margin: 0 0 12px 0;">
            <i class="ri-coupon-3-line" style="color: #059669; margin-right: 6px;"></i>
            Tickets émis aujourd'hui
        </h3>
        <div style="font-size: 2.2rem; font-weight: 800; color: #059669; font-family: var(--font-display);">
            {{ $metrics['today_tickets'] }}
        </div>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 6px 0 0 0;">
            Usagers pris en charge sur le réseau AYWA sur la journée en cours.
        </p>
    </div>
</div>

<!-- ACTIONS RAPIDES D'ADMINISTRATION -->
<div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 24px;">
    <h3 style="font-size: 1rem; font-weight: 700; margin: 0 0 16px 0;">Actions rapides</h3>
    <div style="display: flex; gap: 14px; flex-wrap: wrap;">
        <a href="{{ route('admin.organizations.create') }}" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="ri-add-line"></i> Onboarder une organisation
        </a>
        <a href="{{ route('admin.agents.create') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="ri-user-add-line"></i> Créer un compte agent
        </a>
        <a href="{{ route('admin.organizations.index') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="ri-list-check"></i> Voir toutes les organisations
        </a>
    </div>
</div>
@endsection
