@extends('layouts.app')

@section('title', "Guichet & Tickets · Espace Agent")

@section('content')
<div style="max-width: 1200px; margin: 32px auto; padding: 0 20px;">

    <!-- En-tête -->
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 32px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; color: #0F172A; margin: 0 0 4px 0;">Guichet & Gestion des Tickets</h1>
            <p style="font-size: 0.9rem; color: #64748B; margin: 0;">
                File active : <strong>{{ $queue->service?->name ?? ($queue->name ?? 'File principale') }}</strong>
            </p>
        </div>

        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('agent.statistics') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 12px 18px; border-radius: 12px; background: #F1F5F9; color: #1E293B; font-weight: 700; font-size: 0.9rem; text-decoration: none; border: 1.5px solid #CBD5E1;">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Statistiques
            </a>

            @if($queue)
            <form method="POST" action="{{ route('agent.tickets.call-next') }}">
                @csrf
                <input type="hidden" name="queue_id" value="{{ $queue->id }}">
                <button type="submit" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 12px; background: #059669; color: #FFFFFF; font-weight: 700; font-size: 0.95rem; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);">
                    <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    Appeler le suivant
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Alertes Flash -->
    @if(session('success'))
        <div style="margin-bottom: 24px; padding: 16px; border-radius: 12px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; font-size: 0.9rem; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('warning'))
        <div style="margin-bottom: 24px; padding: 16px; border-radius: 12px; background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E; font-size: 0.9rem; font-weight: 600;">
            {{ session('warning') }}
        </div>
    @endif
    @if(session('info'))
        <div style="margin-bottom: 24px; padding: 16px; border-radius: 12px; background: #EFF6FF; border: 1px solid #BFDBFE; color: #1E40AF; font-size: 0.9rem; font-weight: 600;">
            {{ session('info') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
        <!-- Colonne 1 : En cours de service -->
        <div style="background: #ffffff; border-radius: 16px; border: 1px solid #E2E8F0; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <h2 style="font-size: 1.1rem; font-weight: 800; color: #0F172A; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                <span style="width: 10px; height: 10px; border-radius: 50%; background: #2563EB; display: inline-block;"></span>
                En cours de service (Serving : {{ $servingCount }})
            </h2>

            @if($servingTickets->isEmpty())
                <p style="font-size: 0.85rem; color: #94A3B8; text-align: center; padding: 24px 0;">Aucun ticket en cours de prise en charge.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach($servingTickets as $servingTicket)
                        <div style="padding: 16px; border-radius: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <span style="font-size: 1.5rem; font-weight: 900; color: #0F172A;">{{ $servingTicket->number }}</span>
                                <span style="font-size: 0.8rem; color: #64748B; font-family: monospace; margin-left: 8px;">{{ $servingTicket->tracking_code }}</span>
                                <p style="font-size: 0.75rem; color: #94A3B8; margin: 4px 0 0 0;">Démarré à : {{ $servingTicket->serving_at?->format('H:i') ?? '-' }}</p>
                            </div>
                            <a href="{{ route('agent.tickets.show', $servingTicket->id) }}" style="padding: 8px 16px; border-radius: 8px; background: #0F172A; color: #FFFFFF; font-size: 0.8rem; font-weight: 700; text-decoration: none;">
                                Gérer
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Colonne 2 : Appelés -->
        <div style="background: #ffffff; border-radius: 16px; border: 1px solid #E2E8F0; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <h2 style="font-size: 1.1rem; font-weight: 800; color: #0F172A; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                <span style="width: 10px; height: 10px; border-radius: 50%; background: #D97706; display: inline-block;"></span>
                Tickets appelés (Called : {{ $calledCount }})
            </h2>

            @if($calledTickets->isEmpty())
                <p style="font-size: 0.85rem; color: #94A3B8; text-align: center; padding: 24px 0;">Aucun ticket appelé en attente de présentation.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach($calledTickets as $calledTicket)
                        <div style="padding: 16px; border-radius: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <span style="font-size: 1.5rem; font-weight: 900; color: #0F172A;">{{ $calledTicket->number }}</span>
                                <span style="font-size: 0.8rem; color: #64748B; font-family: monospace; margin-left: 8px;">{{ $calledTicket->tracking_code }}</span>
                                <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                                    <span style="font-size: 0.75rem; color: #64748B;">Appelé à {{ $calledTicket->called_at?->format('H:i') ?? '-' }}</span>
                                    @if($calledTicket->presence_confirmed_at)
                                        <span style="padding: 2px 6px; border-radius: 4px; background: #D1FAE5; color: #065F46; font-size: 0.7rem; font-weight: 700;">Présent sur site</span>
                                    @else
                                        <span style="padding: 2px 6px; border-radius: 4px; background: #E2E8F0; color: #475569; font-size: 0.7rem;">Non pointé accueil</span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('agent.tickets.show', $calledTicket->id) }}" style="padding: 8px 16px; border-radius: 8px; background: #059669; color: #FFFFFF; font-size: 0.8rem; font-weight: 700; text-decoration: none;">
                                Traiter
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Colonne 3 : Activité récente -->
        <div style="background: #ffffff; border-radius: 16px; border: 1px solid #E2E8F0; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <h2 style="font-size: 1.1rem; font-weight: 800; color: #0F172A; margin: 0 0 16px 0;">Activité récente du guichet</h2>

            @if($tickets->isEmpty())
                <p style="font-size: 0.85rem; color: #94A3B8; text-align: center; padding: 24px 0;">Aucun historique récent.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @foreach($tickets as $t)
                        @php
                            $stVal = $t->status instanceof \BackedEnum ? $t->status->value : (string) $t->status;
                        @endphp
                        <div style="padding: 12px; border-radius: 10px; background: #F8FAFC; border: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <span style="font-weight: 800; font-size: 0.95rem; color: #0F172A;">{{ $t->number }}</span>
                                <span style="font-size: 0.75rem; color: #64748B; font-family: monospace; display: block;">{{ $t->tracking_code }}</span>
                            </div>
                            <span style="padding: 4px 8px; border-radius: 6px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase;
                                @if($stVal === 'served') background: #D1FAE5; color: #065F46;
                                @elseif($stVal === 'absent') background: #FFE4E6; color: #9F1239;
                                @elseif($stVal === 'serving') background: #DBEAFE; color: #1E40AF;
                                @else background: #FEF3C7; color: #92400E; @endif">
                                {{ $stVal }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
