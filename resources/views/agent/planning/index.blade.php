<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Écran de planification des files d'attente (plans hebdomadaires et état des files du jour) -->

@extends('layouts.agent')

@section('title', 'Planification des files — Espace Agent AYWA')
@section('header_title', 'Planification des files')

@section('content')
<div style="margin-bottom: 28px;">
    <h1 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; margin: 0 0 6px 0;">
        Planification & Files du jour
    </h1>
    <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">
        Gérez les horaires d'ouverture récurrents de vos guichets et pilotez l'activité des files en temps réel pour aujourd'hui ({{ now()->translatedFormat('l d F Y') }}).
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

<!-- SECTION 1 : FILES D'ATTENTE DU JOUR -->
<div style="margin-bottom: 40px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h2 style="font-size: 1.25rem; font-weight: 700; color: var(--text-main); margin: 0;">
            <i class="ri-radar-line" style="color: var(--primary); margin-right: 8px;"></i>
            Files actives aujourd'hui
        </h2>
    </div>

    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); overflow: hidden; margin-bottom: 20px;">
        @if($todayQueues->isEmpty())
            <div style="padding: 32px; text-align: center; color: var(--text-muted);">
                <i class="ri-inbox-line" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                Aucune file ouverte ou configurée pour la date d'aujourd'hui.
            </div>
        @else
            <div class="table-wrap" style="border: 0; border-radius: 0; box-shadow: none;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                <thead>
                    <tr style="background: var(--bg-surface); border-bottom: 1px solid var(--border-subtle); color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem;">
                        <th style="padding: 14px 20px;">Service</th>
                        <th style="padding: 14px 20px;">Établissement</th>
                        <th style="padding: 14px 20px;">Statut actuel</th>
                        <th style="padding: 14px 20px; text-align: right;">Changer le statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($todayQueues as $queue)
                        <tr style="border-bottom: 1px solid var(--border-subtle);">
                            <td style="padding: 16px 20px; font-weight: 600; color: var(--text-main);">
                                {{ $queue->service?->name ?? 'Service inconnu' }}
                            </td>
                            <td style="padding: 16px 20px; color: var(--text-muted);">
                                {{ $queue->service?->establishment?->name ?? 'Établissement' }}
                            </td>
                            <td style="padding: 16px 20px;">
                                @if($queue->status === 'open')
                                    <span style="display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #ECFDF5; color: #047857;">
                                        Ouverte
                                    </span>
                                @elseif($queue->status === 'paused')
                                    <span style="display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #FEF3C7; color: #B45309;">
                                        En pause
                                    </span>
                                @else
                                    <span style="display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #FEF2F2; color: #B91C1C;">
                                        Fermée
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 16px 20px; text-align: right;">
                                <form action="{{ route('agent.planning.queues.status', $queue) }}" method="POST" style="display: inline-flex; gap: 6px; align-items: center;">
                                    @csrf
                                    <select name="status" class="select" aria-label="Changer le statut de {{ $queue->service?->name }}" onchange="this.form.submit()" style="min-width: 130px;">
                                        <option value="open" @selected($queue->status === 'open')>Ouverte</option>
                                        <option value="paused" @selected($queue->status === 'paused')>En pause</option>
                                        <option value="closed" @selected($queue->status === 'closed')>Fermée</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @endif
    </div>

    <!-- Formulaire rapide pour ouvrir/configurer une file aujourd'hui -->
    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 20px;">
        <h3 style="font-size: 0.95rem; font-weight: 600; margin: 0 0 14px 0;">Ouvrir ou ajuster une file pour aujourd'hui</h3>
        <form action="{{ route('agent.planning.daily-queue.store') }}" method="POST" class="agent-planning-queue-form">
            @csrf
            <div class="agent-planning-queue-field agent-planning-queue-field--service">
                <label for="queue_service_id" style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 4px;">Service</label>
                <select id="queue_service_id" name="service_id" class="select" required>
                    <option value="">-- Choisir un service --</option>
                    @foreach($services as $srv)
                        <option value="{{ $srv->id }}" @selected(old('service_id') == $srv->id)>{{ $srv->name }} ({{ $srv->establishment?->name }})</option>
                    @endforeach
                </select>
            </div>
            <div class="agent-planning-queue-field agent-planning-queue-field--status">
                <label for="queue_status" style="display: block; font-size: 0.8rem; font-weight: 600; margin-bottom: 4px;">Statut initial</label>
                <select id="queue_status" name="status" class="select" required>
                    <option value="open" @selected(old('status', 'open') === 'open')>Ouverte</option>
                    <option value="paused" @selected(old('status') === 'paused')>En pause</option>
                    <option value="closed" @selected(old('status') === 'closed')>Fermée</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary agent-planning-queue-submit">
                Valider la file
            </button>
        </form>
    </div>
</div>

<!-- SECTION 2 : PLANS HEBDOMADAIRES RÉCURRENTS -->
<div>
    <h2 style="font-size: 1.25rem; font-weight: 700; color: var(--text-main); margin: 0 0 16px 0;">
        <i class="ri-calendar-line" style="color: var(--primary); margin-right: 8px;"></i>
        Plans journaliers hebdomadaires
    </h2>

    <div class="aywa-grid-2-1-lg">
        <!-- Liste des plans existants -->
        <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); overflow: hidden;">
            @if($plans->isEmpty())
                <div style="padding: 32px; text-align: center; color: var(--text-muted);">
                    Aucun plan journalier récurrent n'est configuré pour le moment.
                </div>
            @else
                <div class="table-wrap" style="border: 0; border-radius: 0; box-shadow: none;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                    <thead>
                        <tr style="background: var(--bg-surface); border-bottom: 1px solid var(--border-subtle); color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem;">
                            <th style="padding: 12px 18px;">Service</th>
                            <th style="padding: 12px 18px;">Jour</th>
                            <th style="padding: 12px 18px;">Plage horaire</th>
                            <th style="padding: 12px 18px; text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $jours = [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 7 => 'Dimanche'];
                        @endphp
                        @foreach($plans as $plan)
                            <tr style="border-bottom: 1px solid var(--border-subtle);">
                                <td style="padding: 14px 18px; font-weight: 600;">
                                    {{ $plan->service?->name }}
                                </td>
                                <td style="padding: 14px 18px;">
                                    <span style="font-weight: 500; color: var(--text-main);">
                                        {{ $jours[$plan->day_of_week] ?? $plan->day_of_week }}
                                    </span>
                                </td>
                                <td style="padding: 14px 18px; color: var(--text-muted);">
                                    {{ substr($plan->opens_at, 0, 5) }} &rarr; {{ substr($plan->closes_at, 0, 5) }}
                                </td>
                                <td style="padding: 14px 18px; text-align: right;">
                                    <form action="{{ route('agent.planning.plans.delete', $plan) }}" method="POST" onsubmit="return confirm('Supprimer ce créneau ?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary btn-sm" style="color: var(--rose); font-size: 0.75rem; padding: 4px 8px;">
                                            <i class="ri-delete-bin-line"></i>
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

        <!-- Formulaire d'ajout d'un plan récurrent -->
        <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 22px;">
            <h3 style="font-size: 1rem; font-weight: 600; margin: 0 0 16px 0;">Ajouter un créneau régulier</h3>
            <form action="{{ route('agent.planning.plans.store') }}" method="POST">
                @csrf
                <div style="margin-bottom: 14px;">
                    <label for="plan_service_id" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 4px;">Service *</label>
                    <select id="plan_service_id" name="service_id" class="select" required style="width: 100%; padding: 8px 10px; border-radius: var(--r-sm); border: 1px solid var(--slate-300); font-size: 1rem; background: white;">
                        <option value="">-- Choisir un service --</option>
                        @foreach($services as $srv)
                            <option value="{{ $srv->id }}" @selected(old('service_id') == $srv->id)>{{ $srv->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 14px;">
                    <label for="day_of_week" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 4px;">Jour de la semaine *</label>
                    <select id="day_of_week" name="day_of_week" class="select" required style="width: 100%; padding: 8px 10px; border-radius: var(--r-sm); border: 1px solid var(--slate-300); font-size: 1rem; background: white;">
                        <option value="1" @selected((string) old('day_of_week', '1') === '1')>Lundi</option>
                        <option value="2" @selected((string) old('day_of_week') === '2')>Mardi</option>
                        <option value="3" @selected((string) old('day_of_week') === '3')>Mercredi</option>
                        <option value="4" @selected((string) old('day_of_week') === '4')>Jeudi</option>
                        <option value="5" @selected((string) old('day_of_week') === '5')>Vendredi</option>
                        <option value="6" @selected((string) old('day_of_week') === '6')>Samedi</option>
                        <option value="7" @selected((string) old('day_of_week') === '7')>Dimanche</option>
                    </select>
                </div>

                <div class="aywa-grid-2" style="gap: 10px; margin-bottom: 18px;">
                    <div>
                        <label for="opens_at" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 4px;">Ouverture *</label>
                        <input type="text" id="opens_at" name="opens_at" value="{{ old('opens_at') }}" placeholder="08:00" required pattern="[0-2][0-9]:[0-5][0-9]" style="width: 100%; padding: 8px 10px; border-radius: var(--r-sm); border: 1px solid var(--slate-300); font-size: 1rem;">
                    </div>
                    <div>
                        <label for="closes_at" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 4px;">Fermeture *</label>
                        <input type="text" id="closes_at" name="closes_at" value="{{ old('closes_at') }}" placeholder="17:00" required pattern="[0-2][0-9]:[0-5][0-9]" style="width: 100%; padding: 8px 10px; border-radius: var(--r-sm); border: 1px solid var(--slate-300); font-size: 1rem;">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px; font-size: 0.85rem;">
                    Ajouter le créneau
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
