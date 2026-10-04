@extends('layouts.app')

@section('title', "Ticket annulé · Ticket {$ticket->number}")

@section('content')
<div class="state-scene cancelled" style="padding:var(--sp-12) 0; min-height: 70vh; display: flex; align-items: center; justify-content: center;">
    <div class="card p-8 text-center" style="max-width: 500px; width: 100%; border-radius: var(--radius-2xl); box-shadow: var(--shadow-xl); border: 1px solid #E2E8F0; background: #ffffff;">
        <div class="mb-4" style="width: 64px; height: 64px; border-radius: 16px; background: #FFE4E6; color: #E11D48; display: inline-flex; align-items: center; justify-content: center; font-size: 1.75rem; font-weight: 800; margin: 0 auto;">
            ✕
        </div>

        <h1 style="font-size: 1.75rem; font-weight: 800; color: #0F172A; margin-bottom: 8px;">Ticket Annulé</h1>
        <p style="font-size: 0.95rem; color: #64748B; margin-bottom: 24px;">
            Votre ticket <strong>{{ $ticket->number }}</strong> ({{ $ticket->tracking_code }}) a bien été annulé. Vous avez libéré votre place dans la file d'attente.
        </p>

        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; font-size: 0.85rem; color: #475569; margin-bottom: 24px;">
            Si vous souhaitez être servi plus tard, vous pourrez prendre un nouveau ticket à tout moment.
        </div>

        <a href="{{ url('/') }}" style="display: block; width: 100%; padding: 14px; border-radius: 12px; background: #0F172A; color: #ffffff; font-weight: 600; text-decoration: none; text-align: center;">
            Retour à l'accueil
        </a>
    </div>
</div>
@endsection
