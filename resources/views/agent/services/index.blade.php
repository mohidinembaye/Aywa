<!-- [AJOUT I4] Fichier ajouté dans le cadre de l'incrément I4 (v0.4.0 - Connexion, droits et espaces Hôte / Agent / Admin) -->
<!-- Rôle : Ndiasse MBOW | Branche : feat/i04-auth-espaces -->
@extends('layouts.agent')

@section('title', 'Services / Guichets — Espace Agent AYWA')
@section('header_title', 'Services & Guichets')

@section('content')
<div class="aywa-page-head">
    <div>
        <h1 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; margin: 0 0 4px 0;">
            Services et Guichets
        </h1>
        <p style="color: var(--text-muted); margin: 0; font-size: 0.92rem;">
            Files d'attente configurées pour les établissements de votre organisation.
        </p>
    </div>
    <a href="{{ route('agent.services.create') }}" class="btn btn-primary btn-sm">
        <i class="ri-add-line mr-1"></i> Nouveau service
    </a>
</div>

<div class="card" style="background: white; border-radius: var(--r-md); border: 1px solid var(--border-card); overflow: hidden;">
    @if($services->isEmpty())
        <div style="padding: 40px; text-align: center; color: var(--text-muted);">
            <p>Aucun service configuré pour vos établissements.</p>
            <a href="{{ route('agent.services.create') }}" class="btn btn-primary btn-sm">Créer le premier service</a>
        </div>
    @else
        <div class="table-wrap" style="border: 0; border-radius: 0; box-shadow: none;">
        <table style="width: 100%; border-collapse: collapse; font-size: 0.92rem;">
            <thead>
                <tr style="background: var(--slate-50); border-bottom: 1px solid var(--border-subtle); text-align: left;">
                    <th style="padding: 12px 20px; color: var(--text-muted); font-weight: 600;">Service</th>
                    <th style="padding: 12px 20px; color: var(--text-muted); font-weight: 600;">Préfixe Ticket</th>
                    <th style="padding: 12px 20px; color: var(--text-muted); font-weight: 600;">Établissement</th>
                    <th style="padding: 12px 20px; color: var(--text-muted); font-weight: 600;">Durée estimée</th>
                    <th style="padding: 12px 20px; color: var(--text-muted); font-weight: 600; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $srv)
                    <tr style="border-bottom: 1px solid var(--border-subtle);">
                        <td style="padding: 14px 20px; font-weight: 600; color: var(--text-main);">
                            {{ $srv->name }}
                        </td>
                        <td style="padding: 14px 20px;">
                            <span style="background: var(--primary-light); color: var(--primary); padding: 4px 10px; border-radius: 6px; font-weight: 700; font-family: var(--font-mono);">
                                {{ $srv->prefix }}
                            </span>
                        </td>
                        <td style="padding: 14px 20px; color: var(--text-muted);">
                            {{ $srv->establishment?->name }}
                        </td>
                        <td style="padding: 14px 20px;">
                            {{ $srv->default_duration_minutes }} min / usager
                        </td>
                        <td style="padding: 14px 20px; text-align: right;">
                            <a href="{{ route('agent.services.edit', $srv) }}" class="btn btn-secondary btn-sm" style="padding: 4px 10px;">
                                Modifier
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>
@endsection
