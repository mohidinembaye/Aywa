<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
@extends('layouts.agent')

@section('title', 'Modifier le service — Espace Agent AYWA')
@section('header_title', 'Modifier le service')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('agent.services.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
            &larr; Retour aux services
        </a>
        <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; margin: 8px 0 0 0;">
            Modifier le service
        </h1>
    </div>

    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: clamp(16px, 4vw, 28px);">
        <form action="{{ route('agent.services.update', $service) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 18px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Nom du service *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" required style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <div class="aywa-grid-2" style="margin-bottom: 18px;">
                <div>
                    <label for="prefix" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Préfixe Ticket *</label>
                    <input type="text" id="prefix" name="prefix" value="{{ old('prefix', $service->prefix) }}" required maxlength="5" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300); text-transform: uppercase;">
                </div>
                <div>
                    <label for="default_duration_minutes" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Durée moyenne (min) *</label>
                    <input type="number" id="default_duration_minutes" name="default_duration_minutes" value="{{ old('default_duration_minutes', $service->default_duration_minutes) }}" required min="1" max="240" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <label for="description" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Description</label>
                <textarea id="description" name="description" rows="3" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">{{ old('description', $service->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">
                Mettre à jour le service
            </button>
        </form>
    </div>
</div>
@endsection
