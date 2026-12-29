<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
@extends('layouts.agent')

@section('title', 'Modifier l\'établissement — Espace Agent AYWA')
@section('header_title', 'Modifier l\'établissement')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('agent.establishments.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
            &larr; Retour aux établissements
        </a>
        <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; margin: 8px 0 0 0;">
            Modifier l'établissement
        </h1>
    </div>

    <div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); padding: clamp(16px, 4vw, 28px);">
        <form action="{{ route('agent.establishments.update', $establishment) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 18px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Nom de l'établissement *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $establishment->name) }}" required style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <div style="margin-bottom: 18px;">
                <label for="city" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Ville</label>
                <input type="text" id="city" name="city" value="{{ old('city', $establishment->city) }}" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <div style="margin-bottom: 18px;">
                <label for="address" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Adresse complète</label>
                <input type="text" id="address" name="address" value="{{ old('address', $establishment->address) }}" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
            </div>

            <div class="aywa-grid-2" style="margin-bottom: 24px;">
                <div>
                    <label for="phone" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">Téléphone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $establishment->phone) }}" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
                </div>
                <div>
                    <label for="email" style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem;">E-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $establishment->email) }}" style="width: 100%; padding: 10px 12px; border-radius: var(--r-sm); border: 1px solid var(--slate-300);">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">
                Mettre à jour
            </button>
        </form>
    </div>
</div>
@endsection
