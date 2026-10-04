@extends('layouts.app')

@section('title', "Scan & Enregistrement de Présence · Espace Accueil")

@section('content')
<div style="max-width: 600px; margin: 40px auto; padding: 0 16px;">
    <div style="background: #ffffff; border-radius: 24px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); border: 1px solid #E2E8F0; padding: 32px 40px;">

        <!-- En-tête -->
        <div style="text-align: center; margin-bottom: 32px;">
            <div style="width: 56px; height: 56px; border-radius: 16px; background: #D1FAE5; color: #047857; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 16px;">
                📱
            </div>
            <h1 style="font-size: 1.5rem; font-weight: 800; color: #0F172A; margin: 0 0 8px 0;">Pointage & Scan Présence</h1>
            <p style="font-size: 0.85rem; color: #64748B; margin: 0;">
                Scannez le Code QR de l'usager ou saisissez son code de suivi pour valider son arrivée sur site.
            </p>
        </div>

        <!-- Alertes Flash -->
        @if(session('success'))
            <div style="margin-bottom: 24px; padding: 16px; border-radius: 12px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; font-size: 0.85rem; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('info'))
            <div style="margin-bottom: 24px; padding: 16px; border-radius: 12px; background: #EFF6FF; border: 1px solid #BFDBFE; color: #1E40AF; font-size: 0.85rem; font-weight: 600;">
                {{ session('info') }}
            </div>
        @endif
        @if(session('error'))
            <div style="margin-bottom: 24px; padding: 16px; border-radius: 12px; background: #FFF1F2; border: 1px solid #FECDD3; color: #9F1239; font-size: 0.85rem; font-weight: 600;">
                {{ session('error') }}
            </div>
        @endif

        <!-- Formulaire de scan / saisie -->
        <form method="POST" action="{{ route('tickets.checkin.process') }}">
            @csrf

            <div style="margin-bottom: 20px;">
                <label for="token" style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #334155; margin-bottom: 8px;">
                    Code de suivi ou Jeton QR Code
                </label>
                <input 
                    type="text" 
                    id="token" 
                    name="token" 
                    required 
                    autofocus
                    placeholder="Ex: AYWA-A42-X7P ou jeton hexadécimal" 
                    style="width: 100%; box-sizing: border-box; padding: 14px 16px; border-radius: 12px; border: 1px solid #CBD5E1; font-size: 0.95rem; font-family: monospace; outline: none;"
                >
                @error('token')
                    <p style="color: #E11D48; font-size: 0.75rem; margin-top: 6px;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" style="width: 100%; padding: 14px; border-radius: 12px; background: #059669; color: #FFFFFF; font-weight: 700; font-size: 0.95rem; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);">
                Enregistrer l'arrivée physique
            </button>
        </form>

        <!-- Ticket récemment pointé -->
        @if(session('scanned_ticket'))
            @php $st = session('scanned_ticket'); @endphp
            <div style="margin-top: 32px; padding: 20px; border-radius: 16px; background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 0.85rem;">
                <p style="color: #94A3B8; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; font-size: 0.7rem; margin: 0 0 8px 0;">Dernier ticket pointé :</p>
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <span style="font-size: 1.5rem; font-weight: 900; color: #0F172A; display: block;">{{ $st->number }}</span>
                        <span style="color: #64748B; font-family: monospace; font-size: 0.8rem;">{{ $st->tracking_code }}</span>
                    </div>
                    <span style="padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; background: #D1FAE5; color: #065F46;">
                        {{ $st->status instanceof \BackedEnum ? $st->status->value : $st->status }}
                    </span>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
