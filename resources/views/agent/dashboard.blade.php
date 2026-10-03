<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
@extends('layouts.agent')

@section('title', 'Tableau de bord — Espace Agent AYWA')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px;">
    <div>
        <h1 style="font-family: var(--font-display); font-size: 1.8rem; font-weight: 700; margin: 0 0 6px 0;">
            Tableau de bord de l'organisation
        </h1>
        <p style="color: var(--text-muted); margin: 0;">
            Supervision et gestion centralisée des agences, guichets, collaborateurs et files d'attente.
        </p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('agent.hosts.create') }}" class="btn btn-primary btn-sm">
            <i class="ri-user-add-line mr-1"></i> Nouvel hôte
        </a>
        <a href="{{ route('agent.planning.index') }}" class="btn btn-secondary btn-sm">
            <i class="ri-calendar-event-line mr-1"></i> Gérer la planification
        </a>
    </div>
</div>

<!-- CARTES DE MÉTRIQUES SIMPLES -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 32px;">
    <div class="card" style="background: white; padding: 20px; border-radius: var(--r-md); border: 1px solid var(--border-card);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Établissements</span>
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center;">
                <i class="ri-building-line" style="font-size: 1.2rem;"></i>
            </div>
        </div>
        <div style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">{{ $stats['establishments_count'] }}</div>
        <div style="margin-top: 6px; font-size: 0.82rem; color: var(--text-muted);"><a href="{{ route('agent.establishments.index') }}" style="color: var(--primary); text-decoration: none;">Voir les agences &rarr;</a></div>
    </div>

    <div class="card" style="background: white; padding: 20px; border-radius: var(--r-md); border: 1px solid var(--border-card);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Services / Guichets</span>
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #F0FDF4; color: #16A34A; display: flex; align-items: center; justify-content: center;">
                <i class="ri-customer-service-line" style="font-size: 1.2rem;"></i>
            </div>
        </div>
        <div style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">{{ $stats['services_count'] }}</div>
        <div style="margin-top: 6px; font-size: 0.82rem; color: var(--text-muted);"><a href="{{ route('agent.services.index') }}" style="color: var(--primary); text-decoration: none;">Voir les services &rarr;</a></div>
    </div>

    <div class="card" style="background: white; padding: 20px; border-radius: var(--r-md); border: 1px solid var(--border-card);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Hôtes d'accueil</span>
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #ECFDF5; color: #059669; display: flex; align-items: center; justify-content: center;">
                <i class="ri-user-shared-line" style="font-size: 1.2rem;"></i>
            </div>
        </div>
        <div style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">{{ $stats['hosts_count'] }}</div>
        <div style="margin-top: 6px; font-size: 0.82rem; color: var(--text-muted);"><a href="{{ route('agent.hosts.index') }}" style="color: var(--primary); text-decoration: none;">Gérer les hôtes &rarr;</a></div>
    </div>

    <div class="card" style="background: white; padding: 20px; border-radius: var(--r-md); border: 1px solid var(--border-card);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Files ouvertes aujourd'hui</span>
            <div style="width: 36px; height: 36px; border-radius: 8px; background: #FFF7ED; color: #EA580C; display: flex; align-items: center; justify-content: center;">
                <i class="ri-list-check" style="font-size: 1.2rem;"></i>
            </div>
        </div>
        <div style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">{{ $stats['today_queues_count'] }}</div>
        <div style="margin-top: 6px; font-size: 0.82rem; color: var(--text-muted);"><a href="{{ route('agent.planning.index') }}" style="color: var(--primary); text-decoration: none;">Voir les files &rarr;</a></div>
    </div>
</div>

<!-- SECTION FILES DU JOUR DE L'ORGANISATION -->
<div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); overflow: hidden;">
    <div style="padding: 20px 24px; border-bottom: 1px solid var(--border-subtle); display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-family: var(--font-display); font-size: 1.2rem; font-weight: 700; margin: 0;">
            Files actives du jour ({{ \Carbon\Carbon::today('UTC')->translatedFormat('d F Y') }})
        </h2>
        <a href="{{ route('agent.planning.index') }}" class="btn btn-secondary btn-sm">
            <i class="ri-add-line mr-1"></i> Ajouter une file du jour
        </a>
    </div>

    @if($todayQueues->isEmpty())
        <div style="padding: 40px; text-align: center; color: var(--text-muted);">
            <i class="ri-inbox-line" style="font-size: 2.5rem; color: var(--slate-300); display: block; margin-bottom: 12px;"></i>
            <p style="margin: 0 0 12px 0;">Aucune file n'est ouverte aujourd'hui pour votre organisation.</p>
            <a href="{{ route('agent.planning.index') }}" class="btn btn-primary btn-sm">Ouvrir une file maintenant</a>
        </div>
    @else
        <table style="width: 100%; border-collapse: collapse; font-size: 0.92rem;">
            <thead>
                <tr style="background: var(--slate-50); border-bottom: 1px solid var(--border-subtle); text-align: left;">
                    <th style="padding: 12px 24px; color: var(--text-muted); font-weight: 600;">Service</th>
                    <th style="padding: 12px 24px; color: var(--text-muted); font-weight: 600;">Établissement</th>
                    <th style="padding: 12px 24px; color: var(--text-muted); font-weight: 600;">Statut</th>
                    <th style="padding: 12px 24px; color: var(--text-muted); font-weight: 600;">Tickets du jour</th>
                    <th style="padding: 12px 24px; color: var(--text-muted); font-weight: 600; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($todayQueues as $q)
                    <tr style="border-bottom: 1px solid var(--border-subtle);">
                        <td style="padding: 16px 24px; font-weight: 600;">
                            <span style="background: var(--primary-light); color: var(--primary); padding: 2px 6px; border-radius: 4px; font-size: 0.78rem; margin-right: 8px;">
                                {{ $q->service?->prefix }}
                            </span>
                            {{ $q->service?->name }}
                        </td>
                        <td style="padding: 16px 24px; color: var(--text-muted);">
                            {{ $q->service?->establishment?->name }}
                        </td>
                        <td style="padding: 16px 24px;">
                            @if($q->status === 'open')
                                <span style="background: #ECFDF5; color: #047857; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 0.8rem;">Ouverte</span>
                            @elseif($q->status === 'paused')
                                <span style="background: #FFFBEB; color: #B45309; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 0.8rem;">En pause</span>
                            @else
                                <span style="background: #FEF2F2; color: #B91C1C; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 0.8rem;">Fermée</span>
                            @endif
                        </td>
                        <td style="padding: 16px 24px;">
                            <span style="font-weight: 700;">{{ $q->tickets->count() }}</span> tickets
                        </td>
                        <td style="padding: 16px 24px; text-align: right;">
                            <form action="{{ route('agent.planning.queues.status', $q) }}" method="POST" style="display: inline-flex; gap: 6px;">
                                @csrf
                                @if($q->status === 'open')
                                    <input type="hidden" name="status" value="paused">
                                    <button type="submit" class="btn btn-secondary btn-sm" style="padding: 4px 8px;">Mettre en pause</button>
                                @elseif($q->status === 'paused')
                                    <input type="hidden" name="status" value="open">
                                    <button type="submit" class="btn btn-primary btn-sm" style="padding: 4px 8px;">Rouvrir</button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
