<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Écran d'état de la file d'attente pour l'Hôte d'accueil (restreint à son établissement) -->

@extends('layouts.host')

@section('title', 'État de la file — Espace Hôte AYWA')
@section('header_title', 'État de la file')

@section('content')
<div style="margin-bottom: 28px;">
    <h1 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; margin: 0 0 6px 0;">
        État des files d'attente
    </h1>
    <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">
        Supervision de l'accueil physique à <strong>{{ $establishment?->name }}</strong> ({{ $organization?->name }}).
    </p>
</div>

<!-- Rappel du rôle de l'Hôte -->
<div class="card" style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: var(--r-md); padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 12px;">
    <i class="ri-information-line" style="color: var(--emerald); font-size: 1.3rem; margin-top: 2px;"></i>
    <div style="font-size: 0.88rem; color: #166534; line-height: 1.5;">
        <strong>Périmètre Hôte d'accueil :</strong> Votre rôle consiste à accueillir les visiteurs, les orienter et pointer leur présence (check-in). L'appel des numéros et le traitement des guichets sont strictement réservés aux agents.
    </div>
</div>

<div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); overflow: hidden;">
    @if($todayQueues->isEmpty())
        <div style="padding: 48px; text-align: center; color: var(--text-muted);">
            <i class="ri-file-list-3-line" style="font-size: 2.5rem; display: block; margin-bottom: 12px; color: var(--slate-300);"></i>
            <h3 style="font-size: 1.1rem; font-weight: 600; color: var(--text-main); margin: 0 0 6px 0;">Aucune file ouverte dans cet établissement</h3>
            <p style="font-size: 0.9rem; margin: 0;">L'agent n'a pas encore activé de file pour aujourd'hui.</p>
        </div>
    @else
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--border-subtle); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
            <span style="font-weight: 700; font-size: 0.95rem; color: var(--text-main);">
                Files opérationnelles aujourd'hui ({{ $todayQueues->count() }})
            </span>
            <span style="font-size: 0.8rem; color: var(--text-muted);">
                Mise à jour automatique
            </span>
        </div>

        <div class="table-wrap" style="border: 0; border-radius: 0; box-shadow: none;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
            <thead>
                <tr style="background: var(--bg-surface); border-bottom: 1px solid var(--border-subtle); color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem;">
                    <th style="padding: 14px 20px;">Guichet / Service</th>
                    <th style="padding: 14px 20px;">Préfixe</th>
                    <th style="padding: 14px 20px;">Statut</th>
                    <th style="padding: 14px 20px;">Tickets en attente</th>
                </tr>
            </thead>
            <tbody>
                @foreach($todayQueues as $queue)
                    <tr style="border-bottom: 1px solid var(--border-subtle);">
                        <td style="padding: 16px 20px;">
                            <div style="font-weight: 600; color: var(--text-main);">
                                {{ $queue->service?->name }}
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">
                                {{ $queue->service?->description ?? 'Service standard' }}
                            </div>
                        </td>
                        <td style="padding: 16px 20px;">
                            <span style="display: inline-block; padding: 2px 8px; border-radius: 6px; font-weight: 700; background: var(--slate-100); color: var(--slate-700); font-family: var(--font-display);">
                                {{ $queue->service?->prefix }}
                            </span>
                        </td>
                        <td style="padding: 16px 20px;">
                            @if($queue->status === 'open')
                                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #ECFDF5; color: #047857;">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #10B981;"></span>
                                    File Ouverte
                                </span>
                            @elseif($queue->status === 'paused')
                                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #FEF3C7; color: #B45309;">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #F59E0B;"></span>
                                    En pause
                                </span>
                            @else
                                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #FEF2F2; color: #B91C1C;">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #EF4444;"></span>
                                    Fermée
                                </span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            <span style="font-weight: 700; font-size: 1rem; color: var(--text-main);">
                                {{ $queue->tickets()->where('status', 'waiting')->count() }}
                            </span>
                            <span style="font-size: 0.8rem; color: var(--text-muted);">usager(s)</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>
@endsection
