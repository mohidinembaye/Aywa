<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Formulaire de création d'un Agent par l'Admin avec rattachement organisationnel -->

@extends('layouts.admin')

@section('title', 'Créer un Agent — Administration AYWA')
@section('header_title', 'Nouvel Agent')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.agents.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
            &larr; Retour aux agents
        </a>
        <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; margin: 8px 0 0 0;">
            Créer un compte Agent
        </h1>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
            L'administrateur peut rattacher un agent à n'importe quelle organisation enregistrée sur la plateforme.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error" style="margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: clamp(16px, 4vw, 28px);">
        <form action="{{ route('admin.agents.store') }}" method="POST">
            @csrf

            <!-- Sélection de l'organisation -->
            <div style="margin-bottom: 18px;">
                <label for="organization_id" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Organisation de rattachement *</label>
                <select id="organization_id" name="organization_id" class="select" required style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300); background: white;">
                    <option value="">-- Sélectionnez une organisation --</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}" {{ old('organization_id') == $org->id ? 'selected' : '' }}>
                            {{ $org->name }} ({{ $org->category_label ?? $org->category }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Nom de l'agent -->
            <div style="margin-bottom: 18px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Nom complet *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ex: Fatou Sow" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <!-- Email de l'agent -->
            <div style="margin-bottom: 18px;">
                <label for="email" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Adresse email *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="agent@organisation.sn" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <!-- Mot de passe -->
            <div style="margin-bottom: 24px;">
                <label for="password" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Mot de passe initial *</label>
                <input type="password" id="password" name="password" required minlength="8" placeholder="Au moins 8 caractères" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-weight: 600;">
                Créer l'agent
            </button>
        </form>
    </div>
</div>
@endsection
