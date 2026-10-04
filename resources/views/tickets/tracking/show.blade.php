<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Suivi du ticket {{ $ticket->number }} · AYWA</title>
    
    @if($ticket->status->value === 'waiting')
        {{-- Rafraîchissement automatique toutes les 20 secondes pendant l'attente --}}
        <meta http-equiv="refresh" content="20">
    @endif

    <!-- Typographie Plus Jakarta Sans conforme au cahier des charges -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icônes RemixIcon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">

    <!-- Feuilles de style AYWA -->
    <link rel="stylesheet" href="{{ asset('css/aywa.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="tracking-view-body">

    <!-- EN-TÊTE BLANC AVEC BORDURE BASSE -->
    <header class="tracking-header">
        <div class="tracking-header-inner">
            <a href="{{ url('/') }}" class="tracking-brand" aria-label="Accueil AYWA">
                <div class="tracking-logo-square">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                        <path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                        <circle cx="12" cy="8" r="2" fill="#FF6B5B"/>
                    </svg>
                </div>
                <span class="tracking-brand-text">aywa<span class="tracking-brand-dot">.</span></span>
            </a>

            <nav class="tracking-nav">
                <div class="tracking-nav-links-desktop">
                    <a href="{{ url('/#comment-ca-marche') }}" class="tracking-nav-link" style="margin-right: 24px;">Le concept</a>
                    <a href="{{ url('/catalog') }}" class="tracking-nav-link" style="margin-right: 24px;">Établissements</a>
                    <a href="{{ url('/#liberte-totale') }}" class="tracking-nav-link">À distance</a>
                </div>
                <a href="{{ url('/catalog') }}" class="btn-pill-coral">
                    Prendre un ticket
                </a>
            </nav>
        </div>
    </header>

    <!-- CONTENU PRINCIPAL : COLONNE MAX 560PX -->
    <main class="tracking-main-content">
        <div class="tracking-container-560">

            {{-- Message Flash Succès --}}
            @if(session('success'))
                <div class="aywa-flash-success">
                    <i class="ri-checkbox-circle-fill" style="font-size: 1.25rem;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Alerte si le ticket a été appelé --}}
            @if($ticket->status->value === 'called')
                <div class="aywa-called-alert">
                    <div class="aywa-called-title">🔔 C'EST VOTRE TOUR !</div>
                    <p class="aywa-called-desc">Votre ticket a été appelé. Veuillez vous diriger immédiatement vers votre guichet.</p>
                    <a href="{{ route('tickets.presence.your_turn', $ticket->tracking_code) }}" class="btn-presence-cta">
                        Accéder à l'écran de présence
                    </a>
                </div>
            @endif

            {{-- BLOC 1 : CARTE TICKET EN DEUX PARTIES (TALON BLEU NUIT + PERFORATION + CORPS) --}}
            <section class="ticket-duo-card" aria-label="Informations sur le ticket">
                <!-- Talon gauche bleu nuit -->
                <div class="ticket-stub">
                    <span class="ticket-stub-caption">Ticket</span>
                    <h1 class="ticket-stub-number">{{ $ticket->number }}</h1>
                </div>

                <!-- Perforation en pointillés avec encoches rondes -->
                <div class="ticket-perforation-col"></div>

                <!-- Partie droite du ticket -->
                <div class="ticket-body-content">
                    <div class="status-pill @if($ticket->status->value === 'called') is-called @elseif($ticket->status->value === 'serving') is-serving @elseif($ticket->status->value === 'served') is-served @endif">
                        <span class="pulse-dot"></span>
                        <span>{{ $ticket->status->label() }}</span>
                    </div>
                    <div class="ticket-tracking-code">{{ $ticket->tracking_code }}</div>
                    <p class="ticket-joined-time">
                        Inscrit dans la file à {{ $ticket->joined_at ? $ticket->joined_at->format('H:i') : '--:--' }}
                    </p>
                </div>
            </section>

            {{-- BLOC 2 : CARTE CHIFFRES CLÉS (3 COLONNES) --}}
            <section class="aywa-card stats-card-block" aria-label="Estimation du temps d'attente">
                <div class="stats-columns-grid">
                    <!-- Colonne 1 : Position en vert -->
                    <div class="stat-cell">
                        <div class="stat-title">Position</div>
                        <div class="stat-number text-green">
                            {{ $estimate->position }}<span style="font-size: 1rem; font-weight: 700;">@if($estimate->position === 1)er @else ème @endif</span>
                        </div>
                    </div>
                    <!-- Colonne 2 : Devant vous -->
                    <div class="stat-cell">
                        <div class="stat-title">Devant vous</div>
                        <div class="stat-number">
                            {{ $estimate->waitingBefore }}
                        </div>
                    </div>
                    <!-- Colonne 3 : Attente estimée -->
                    <div class="stat-cell">
                        <div class="stat-title">Attente est.</div>
                        <div class="stat-number">
                            ~{{ $estimate->estimatedWaitMinutes }}<span style="font-size: 0.95rem; font-weight: 600; color: #5d667a;"> min</span>
                        </div>
                    </div>
                </div>

                <!-- Sous-ligne heure d'appel & guichets actifs -->
                <div class="stats-subrow">
                    <span>Heure estimée d'appel : <strong>{{ $estimate->estimatedCallTime ? $estimate->estimatedCallTime->format('H:i') : '--:--' }}</strong></span>
                    <span>Guichets actifs : <strong>{{ $estimate->activeCountersCount }}</strong></span>
                </div>

                <!-- Note explicative indicative -->
                <p class="stats-caption-note">
                    @if($estimate->confidenceLevel === 'high')
                        ✦ Calcul haute précision basé sur {{ $estimate->averageServiceDurationMinutes }} min réelles par usager.
                    @else
                        ✦ Estimation indicative basée sur le temps moyen théorique de {{ $estimate->averageServiceDurationMinutes }} min.
                    @endif
                </p>
            </section>

            {{-- BLOC 3 : CARTE ALERTES AUTOMATIQUES PAR MESSAGE --}}
            <section class="aywa-card alerts-card-block" aria-label="Préférences de notification">
                <div class="alerts-header-title">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <h2 class="alerts-heading">Alertes automatiques par message</h2>
                </div>
                <p class="alerts-explanation">
                    Recevez des alertes progressives lorsque votre tour approche (à 20, 5 et 1 usager avant vous).
                </p>

                <form method="POST" action="{{ route('tickets.tracking.preferences', $ticket->tracking_code) }}">
                    @csrf
                    @php
                        $selectedChannel = old('channel', $preference?->channel?->value ?? 'none');
                        $destinationVal = old('destination', $preference?->destination ?? '');
                    @endphp

                    <!-- Tuiles radio de sélection des canaux -->
                    <div class="channel-tiles-list">
                        <!-- Tuile WhatsApp -->
                        <label class="channel-tile-label">
                            <div class="channel-tile-left">
                                <input type="radio" name="channel" value="whatsapp" class="visually-hidden-radio" {{ $selectedChannel === 'whatsapp' ? 'checked' : '' }} onchange="toggleDestinationInput(true, 'Numéro WhatsApp (ex: +221770000000)')">
                                <span class="custom-circle-radio"></span>
                                <span class="channel-tile-name">WhatsApp</span>
                            </div>
                            <span class="badge-label-advised">Conseillé</span>
                        </label>

                        <!-- Tuile SMS (Grisé, désactivé) -->
                        <label class="channel-tile-label is-disabled">
                            <div class="channel-tile-left">
                                <input type="radio" name="channel" value="sms" class="visually-hidden-radio" disabled>
                                <span class="custom-circle-radio"></span>
                                <span class="channel-tile-name" style="color: #5d667a;">SMS</span>
                            </div>
                            <span class="badge-label-soon">Bientôt disponible</span>
                        </label>

                        <!-- Tuile E-mail -->
                        <label class="channel-tile-label">
                            <div class="channel-tile-left">
                                <input type="radio" name="channel" value="email" class="visually-hidden-radio" {{ $selectedChannel === 'email' ? 'checked' : '' }} onchange="toggleDestinationInput(true, 'Adresse email (ex: usager@domaine.sn)')">
                                <span class="custom-circle-radio"></span>
                                <span class="channel-tile-name">E-mail</span>
                            </div>
                        </label>

                        <!-- Tuile Aucun -->
                        <label class="channel-tile-label">
                            <div class="channel-tile-left">
                                <input type="radio" name="channel" value="none" class="visually-hidden-radio" {{ $selectedChannel === 'none' ? 'checked' : '' }} onchange="toggleDestinationInput(false)">
                                <span class="custom-circle-radio"></span>
                                <span class="channel-tile-name">Aucun (suivi à l'écran uniquement)</span>
                            </div>
                        </label>
                    </div>

                    {{-- BLOC 4 : CHAMP COORDONNÉE DE CONTACT --}}
                    <div id="destinationContainer" class="contact-input-block" style="{{ $selectedChannel === 'none' ? 'display: none;' : '' }}">
                        <label for="destinationInput" class="contact-field-label">
                            Coordonnée de contact (numéro ou e-mail) :
                        </label>
                        <input type="text" id="destinationInput" name="destination" value="{{ $destinationVal }}" class="contact-text-input" placeholder="{{ $selectedChannel === 'email' ? 'Adresse email (ex: usager@domaine.sn)' : 'Numéro WhatsApp (ex: +221770000000)' }}">
                        @error('destination')
                            <div class="contact-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- BLOC 5 : BOUTON PRINCIPAL ENREGISTRER --}}
                    <button type="submit" class="btn-save-submit">
                        Enregistrer mes préférences
                    </button>
                </form>
            </section>

            {{-- BLOC 6 : BOUTON SECONDAIRE ANNULATION --}}
            @if(in_array($ticket->status->value, ['waiting', 'called']))
                <form method="POST" action="{{ route('tickets.presence.cancel', $ticket->tracking_code) }}" class="cancel-form-block" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler votre ticket ? Vous perdrez définitivement votre place dans la file.');">
                    @csrf
                    <button type="submit" class="btn-cancel-seat">
                        Je ne peux pas venir (annuler ma place)
                    </button>
                </form>
            @endif

        </div>
    </main>

    <!-- PIED DE PAGE : BANDE BLEU NUIT 64PX -->
    <footer class="tracking-footer-strip">
        <span>&copy; {{ date('Y') }} AYWA — Réinventer l'attente avec sérénité.</span>
    </footer>

    <!-- SCRIPT TECHNIQUE INTERACTION CANAL -->
    <script>
    function toggleDestinationInput(show, placeholder) {
        const container = document.getElementById('destinationContainer');
        const input = document.getElementById('destinationInput');
        if (container) {
            container.style.display = show ? 'block' : 'none';
        }
        if (input && placeholder) {
            input.placeholder = placeholder;
        }
    }
    </script>
</body>
</html>
