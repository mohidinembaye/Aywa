@extends('layouts.app')

@section('title', "Traitement Guichet · Ticket {$ticket->number}")

@section('content')
<div style="max-width: 900px; margin: 32px auto; padding: 0 20px;">

    <!-- Bouton retour -->
    <a href="{{ route('agent.tickets.index', ['queue_id' => $ticket->queue_id]) }}" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem; font-weight: 700; color: #64748B; text-decoration: none; margin-bottom: 24px;">
        ← Retour aux tickets
    </a>

    <!-- Alertes Flash -->
    @if(session('success'))
        <div style="margin-bottom: 24px; padding: 16px; border-radius: 12px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; font-size: 0.9rem; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    @php
        $stVal = $ticket->status instanceof \BackedEnum ? $ticket->status->value : (string) $ticket->status;
    @endphp

    <div style="background: #ffffff; border-radius: 24px; border: 1px solid #E2E8F0; padding: 32px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); margin-bottom: 32px;">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; padding-bottom: 24px; border-bottom: 1px solid #F1F5F9; gap: 16px;">
            <div>
                <span style="font-size: 0.75rem; text-transform: uppercase; font-weight: 800; letter-spacing: 0.05em; color: #94A3B8;">Guichet d'accueil</span>
                <h1 style="font-size: 3rem; font-weight: 900; color: #0F172A; margin: 4px 0 0 0; line-height: 1;">{{ $ticket->number }}</h1>
                <p style="font-size: 0.85rem; font-family: monospace; color: #64748B; margin: 6px 0 0 0;">Code de suivi : {{ $ticket->tracking_code }}</p>
            </div>
            <div>
                <span style="padding: 8px 16px; border-radius: 12px; font-size: 0.8rem; font-weight: 800; text-transform: uppercase;
                    @if($stVal === 'serving') background: #DBEAFE; color: #1E40AF;
                    @elseif($stVal === 'called') background: #FEF3C7; color: #92400E;
                    @elseif($stVal === 'served') background: #D1FAE5; color: #065F46;
                    @elseif($stVal === 'absent') background: #FFE4E6; color: #9F1239;
                    @else background: #F1F5F9; color: #475569; @endif">
                    Statut : {{ $stVal }}
                </span>
            </div>
        </div>

        <!-- Détails du ticket -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; padding: 24px 0; border-bottom: 1px solid #F1F5F9; font-size: 0.85rem;">
            <div>
                <span style="color: #94A3B8; display: block; font-size: 0.75rem; margin-bottom: 2px;">Origine</span>
                <span style="font-weight: 700; color: #1E293B; text-transform: uppercase;">{{ $ticket->source instanceof \BackedEnum ? $ticket->source->value : $ticket->source }}</span>
            </div>
            <div>
                <span style="color: #94A3B8; display: block; font-size: 0.75rem; margin-bottom: 2px;">Arrivée sur site</span>
                <span style="font-weight: 700; color: {{ $ticket->checked_in_at ? '#059669' : '#64748B' }};">
                    {{ $ticket->checked_in_at ? $ticket->checked_in_at->format('H:i:s') : 'Non pointé' }}
                </span>
            </div>
            <div>
                <span style="color: #94A3B8; display: block; font-size: 0.75rem; margin-bottom: 2px;">Appelé à</span>
                <span style="font-weight: 700; color: #1E293B;">
                    {{ $ticket->called_at ? $ticket->called_at->format('H:i:s') : '-' }}
                </span>
            </div>
            <div>
                <span style="color: #94A3B8; display: block; font-size: 0.75rem; margin-bottom: 2px;">Présence confirmée</span>
                <span style="font-weight: 700; color: {{ $ticket->presence_confirmed_at ? '#059669' : '#64748B' }};">
                    {{ $ticket->presence_confirmed_at ? $ticket->presence_confirmed_at->format('H:i:s') : '-' }}
                </span>
            </div>
        </div>

        <!-- Actions de Guichet -->
        <div style="padding-top: 24px;">
            <h3 style="font-size: 0.75rem; text-transform: uppercase; font-weight: 800; letter-spacing: 0.05em; color: #64748B; margin: 0 0 16px 0;">Actions autorisées au guichet</h3>

            @if($stVal === 'called')
                <div style="display: flex; flex-wrap: wrap; gap: 16px;">
                    <form method="POST" action="{{ route('agent.tickets.start', $ticket->id) }}" style="flex: 1;">
                        @csrf
                        <button type="submit" style="width: 100%; padding: 14px; border-radius: 12px; background: #2563EB; color: #FFFFFF; font-weight: 700; font-size: 0.95rem; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);">
                            Démarrer la prise en charge (Serving)
                        </button>
                    </form>

                    <form method="POST" action="{{ route('agent.tickets.absent', $ticket->id) }}" onsubmit="return confirm('Marquer cet usager absent ? Son tour sera définitivement perdu.');">
                        @csrf
                        <button type="submit" style="padding: 14px 24px; border-radius: 12px; border: 1px solid #FECDD3; color: #E11D48; font-weight: 700; font-size: 0.95rem; background: #FFF1F2; cursor: pointer;">
                            Marquer absent (Tour perdu)
                        </button>
                    </form>
                </div>
            @elseif($stVal === 'serving')
                <form method="POST" action="{{ route('agent.tickets.complete', $ticket->id) }}">
                    @csrf
                    <button type="submit" style="width: 100%; padding: 16px; border-radius: 12px; background: #059669; color: #FFFFFF; font-weight: 800; font-size: 1rem; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);">
                        Terminer le service (Served)
                    </button>
                </form>
            @else
                <p style="font-size: 0.85rem; color: #94A3B8; font-style: italic; margin: 0;">Ce ticket est dans un état final ({{ $stVal }}). Aucune action supplémentaire n'est requise.</p>
            @endif
        </div>
    </div>

    <!-- Historique des transitions -->
    <div style="background: #ffffff; border-radius: 16px; border: 1px solid #E2E8F0; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <h3 style="font-size: 0.95rem; font-weight: 800; color: #0F172A; margin: 0 0 16px 0;">Traçabilité & Historique du ticket</h3>

        @if($ticket->histories->isEmpty())
            <p style="font-size: 0.8rem; color: #94A3B8; margin: 0;">Aucun historique disponible.</p>
        @else
            <div style="display: flex; flex-direction: column; gap: 12px; font-size: 0.85rem;">
                @foreach($ticket->histories as $history)
                    <div style="padding: 12px; border-radius: 8px; background: #F8FAFC; border: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <span style="font-weight: 700; color: #1E293B;">{{ $history->from_status ?? 'création' }} → {{ $history->to_status }}</span>
                            @if($history->reason)
                                <span style="color: #64748B; display: block; font-size: 0.75rem; margin-top: 2px;">{{ $history->reason }}</span>
                            @endif
                        </div>
                        <span style="color: #94A3B8; font-family: monospace; font-size: 0.75rem;">
                            {{ $history->created_at->format('d/m/Y H:i:s') }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
