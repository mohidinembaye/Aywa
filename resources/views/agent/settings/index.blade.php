<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Écran de configuration des paramètres de présence et des seuils d'alerte des files pour l'Agent -->

@extends('layouts.agent')

@section('title', 'Paramètres des files — Espace Agent AYWA')
@section('header_title', 'Paramètres des files')

@section('content')
<div style="margin-bottom: 28px;">
    <h1 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; margin: 0 0 6px 0;">
        Paramètres des files d'attente
    </h1>
    <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">
        Ajustez le délai de grâce de présence et les seuils d'alerte e-mail/notification pour les files actives de votre organisation.
    </p>
</div>

@if ($errors->any())
    <div class="alert alert-error" style="margin-bottom: 24px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($todayQueues->isEmpty())
    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 48px; text-align: center; color: var(--text-muted);">
        <i class="ri-settings-line" style="font-size: 2.2rem; display: block; margin-bottom: 12px;"></i>
        <h3 style="font-size: 1.1rem; font-weight: 600; color: var(--text-main); margin: 0 0 6px 0;">Aucune file active à configurer</h3>
        <p style="margin: 0 0 16px 0; font-size: 0.9rem;">Ouvrez une file dans la section Planification pour pouvoir régler ses seuils et délais.</p>
        <a href="{{ route('agent.planning.index') }}" class="btn btn-primary btn-sm">Aller à la planification</a>
    </div>
@else
    <div style="display: flex; flex-direction: column; gap: 24px;">
        @foreach($todayQueues as $queue)
            <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; border-bottom: 1px solid var(--border-subtle); padding-bottom: 14px;">
                    <div>
                        <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin: 0;">
                            {{ $queue->service?->name ?? 'File d\'attente' }}
                        </h3>
                        <span style="font-size: 0.82rem; color: var(--text-muted);">
                            Établissement : {{ $queue->service?->establishment?->name }} | Date : {{ $queue->date }}
                        </span>
                    </div>
                    @if($queue->status === 'open')
                        <span style="padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #ECFDF5; color: #047857;">
                            Ouverte
                        </span>
                    @elseif($queue->status === 'paused')
                        <span style="padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #FEF3C7; color: #B45309;">
                            En pause
                        </span>
                    @else
                        <span style="padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #FEF2F2; color: #B91C1C;">
                            Fermée
                        </span>
                    @endif
                </div>

                <form action="{{ route('agent.settings.update', $queue) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 20px;">
                        <!-- Délai de grâce de présence -->
                        <div>
                            <label for="presence_grace_period_seconds_{{ $queue->id }}" style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">
                                Délai de présence (secondes) *
                            </label>
                            <input type="number" id="presence_grace_period_seconds_{{ $queue->id }}" name="presence_grace_period_seconds" value="{{ old('presence_grace_period_seconds', $queue->settings?->presence_grace_period_seconds ?? 300) }}" required min="30" max="3600" class="input">
                            <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 4px;">Temps accordé à l'usager pour se présenter (ex: 300s = 5 min).</span>
                        </div>

                        <!-- Seuil d'alerte : Approche -->
                        <div>
                            <label for="alert_threshold_approaching_{{ $queue->id }}" style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">
                                Seuil Approche (tickets avant) *
                            </label>
                            <input type="number" id="alert_threshold_approaching_{{ $queue->id }}" name="alert_threshold_approaching" value="{{ old('alert_threshold_approaching', $queue->settings?->alert_threshold_approaching ?? 15) }}" required min="1" max="100" class="input">
                            <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 4px;">Notification de mise en route de l'usager.</span>
                        </div>

                        <!-- Seuil d'alerte : Préparation -->
                        <div>
                            <label for="alert_threshold_preparing_{{ $queue->id }}" style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">
                                Seuil Préparation (tickets avant) *
                            </label>
                            <input type="number" id="alert_threshold_preparing_{{ $queue->id }}" name="alert_threshold_preparing" value="{{ old('alert_threshold_preparing', $queue->settings?->alert_threshold_preparing ?? 5) }}" required min="1" max="50" class="input">
                            <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 4px;">Notification d'entrée dans la salle d'attente.</span>
                        </div>

                        <!-- Seuil d'alerte : Imminent -->
                        <div>
                            <label for="alert_threshold_imminent_{{ $queue->id }}" style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px;">
                                Seuil Imminent (tickets avant) *
                            </label>
                            <input type="number" id="alert_threshold_imminent_{{ $queue->id }}" name="alert_threshold_imminent" value="{{ old('alert_threshold_imminent', $queue->settings?->alert_threshold_imminent ?? 1) }}" required min="1" max="10" class="input">
                            <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 4px;">L'usager doit être debout devant le guichet.</span>
                        </div>
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" class="btn btn-primary btn-sm" style="padding: 8px 20px;">
                            Enregistrer les réglages
                        </button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
@endif
@endsection
