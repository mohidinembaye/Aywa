@extends('layouts.app')

@section('title', ($title ?? 'Opération impossible') . ' — AYWA')

@section('content')
<main class="content-container" style="min-height: 70vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;">
    <div style="max-width: 540px; width: 100%; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2.5rem; text-align: center; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);">
        <div style="width: 64px; height: 64px; background: #FEF2F2; color: #EF4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto; font-size: 2rem;">
            <i class="ri-alert-line"></i>
        </div>

        <h1 style="font-size: 1.5rem; font-weight: 700; color: #0F172A; margin-bottom: 0.75rem;">
            {{ $title ?? 'Opération non autorisée' }}
        </h1>

        <p style="font-size: 1rem; color: #64748B; line-height: 1.6; margin-bottom: 2rem;">
            {{ $message ?? 'Une anomalie métier est survenue. Veuillez vérifier votre demande ou contacter le responsable.' }}
        </p>

        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="{{ url()->previous() ?: url('/') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #0F172A; color: #FFFFFF; border-radius: 0.5rem; font-weight: 600; text-decoration: none;">
                <i class="ri-arrow-left-line"></i> Retour
            </a>
            <a href="{{ url('/') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #F1F5F9; color: #334155; border-radius: 0.5rem; font-weight: 600; text-decoration: none;">
                Accueil
            </a>
        </div>
    </div>
</main>
@endsection
