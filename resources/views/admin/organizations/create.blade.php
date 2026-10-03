<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
<!-- Objectif : Formulaire d'onboarding dynamique d'une organisation et de son premier agent par l'Admin -->

@extends('layouts.admin')

@section('title', 'Onboarder une Organisation — Administration AYWA')

@section('content')
<div style="max-width: 720px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.organizations.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
            &larr; Retour aux organisations
        </a>
        <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; margin: 8px 0 0 0;">
            Onboarder une nouvelle organisation
        </h1>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
            Crée la structure, son siège par défaut et provisionne les accès de son tout premier compte Agent gestionnaire.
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

    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: 32px;">
        <form action="{{ route('admin.organizations.store') }}" method="POST">
            @csrf

            <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--text-main); margin: 0 0 16px 0; border-bottom: 1px solid var(--border-subtle); padding-bottom: 8px;">
                1. Informations de l'organisation
            </h3>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Raison sociale / Nom *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ex: Banque Centrale ou Clinique Horizon" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
                </div>
                <div>
                    <label for="category" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Catégorie *</label>
                    <select id="category" name="category" required style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300); background: white;">
                        <option value="bank" {{ old('category') == 'bank' ? 'selected' : '' }}>Banque / Finance</option>
                        <option value="health" {{ old('category') == 'health' ? 'selected' : '' }}>Santé / Clinique</option>
                        <option value="public" {{ old('category') == 'public' ? 'selected' : '' }}>Service Public</option>
                        <option value="telecom" {{ old('category') == 'telecom' ? 'selected' : '' }}>Télécommunications</option>
                        <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Autre secteur</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label for="city" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Ville / Région</label>
                    <input type="text" id="city" name="city" value="{{ old('city', 'Dakar') }}" placeholder="Dakar, Thiès..." style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
                </div>
                <div>
                    <label for="phone" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Téléphone professionnel</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+221 33 000 00 00" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
                </div>
            </div>

            <div style="margin-bottom: 28px;">
                <label for="description" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Description synthétique</label>
                <textarea id="description" name="description" rows="2" placeholder="Brève présentation..." style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">{{ old('description') }}</textarea>
            </div>

            <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--text-main); margin: 0 0 16px 0; border-bottom: 1px solid var(--border-subtle); padding-bottom: 8px;">
                2. Premier compte Agent gestionnaire
            </h3>

            <div style="margin-bottom: 16px;">
                <label for="agent_name" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Nom complet de l'agent référent *</label>
                <input type="text" id="agent_name" name="agent_name" value="{{ old('agent_name') }}" required placeholder="Ex: Cheikh Diop" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 28px;">
                <div>
                    <label for="agent_email" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Email de connexion Agent *</label>
                    <input type="email" id="agent_email" name="agent_email" value="{{ old('agent_email') }}" required placeholder="agent@organisation.sn" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
                </div>
                <div>
                    <label for="agent_password" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.88rem;">Mot de passe initial *</label>
                    <input type="password" id="agent_password" name="agent_password" required minlength="8" placeholder="Au moins 8 caractères" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-weight: 600;">
                Valider l'onboarding de l'organisation
            </button>
        </form>
    </div>
</div>
@endsection
