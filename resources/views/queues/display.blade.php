<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Affichage File — {{ $snapshot->serviceName ?? 'AYWA' }}</title>
    <meta name="theme-color" content="#080C12">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="AYWA">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
          navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
      }
    </script>
    
    <!-- Polices Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-kiosk: #080C12;
            --surface-kiosk: #151D27;
            --surface-elevated: #1B2530;
            --border-kiosk: rgba(195, 203, 212, 0.16);
            --primary: #E17052;
            --emerald: #4FBE9F;
            --text-light: #F8FAFC;
            --text-muted: #94A3B8;
            --font-display: 'Sora', system-ui, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
            --font-body: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-kiosk);
            color: var(--text-light);
            font-family: var(--font-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            user-select: none;
        }

        /* HEADER TV / KIOSK */
        .kiosk-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 3rem;
            background: rgba(22, 31, 48, 0.8);
            border-bottom: 2px solid var(--border-kiosk);
            backdrop-filter: blur(10px);
        }

        .kiosk-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .brand-logo {
            font-family: var(--font-display);
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -0.04em;
            color: var(--text-light);
        }

        .brand-dot {
            color: var(--primary);
        }

        .kiosk-service-title {
            text-align: center;
        }

        .kiosk-service-title h1 {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text-light);
            letter-spacing: -0.02em;
        }

        .kiosk-service-title p {
            font-size: 1.1rem;
            color: var(--primary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .kiosk-clock {
            font-family: var(--font-mono);
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 0.05em;
        }

        /* MAIN CONTENT LAYOUT */
        .kiosk-main {
            flex: 1;
            display: grid;
            grid-template-columns: 1.35fr 0.9fr;
            gap: 2.5rem;
            padding: 2.5rem 3rem;
            align-items: stretch;
        }

        /* CARTE TICKET APPELÉ (GAUCHE) */
        .current-call-card {
            background: linear-gradient(145deg, var(--surface-kiosk), #111827);
            border: 2px solid var(--border-kiosk);
            border-radius: 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }

        .current-call-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(90deg, var(--primary), #F1A894);
        }

        .call-tag {
            font-size: 1.4rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .current-ticket-number {
            font-family: var(--font-display);
            font-size: clamp(4.5rem, 11vw, 9rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.04em;
            color: #FFFFFF;
            text-shadow: 0 0 40px rgba(225, 112, 82, 0.4);
            margin: 1rem 0;
            transition: all 0.3s ease;
        }

        .counter-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            background: var(--surface-elevated);
            border: 1px solid var(--border-kiosk);
            padding: 1rem 2.5rem;
            border-radius: 9999px;
            margin-top: 1.5rem;
        }

        .counter-label {
            font-size: 1.25rem;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 600;
        }

        .counter-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--emerald);
            font-family: var(--font-display);
        }

        /* COLONNE DE DROITE : PROCHAINS TICKETS & MÉTRIQUES */
        .kiosk-sidebar {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .sidebar-card {
            background: var(--surface-kiosk);
            border: 2px solid var(--border-kiosk);
            border-radius: 1.5rem;
            padding: 2rem;
        }

        .card-header-title {
            font-size: 1.15rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .next-tickets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 1rem;
        }

        .next-ticket-badge {
            background: var(--surface-elevated);
            border: 1px solid var(--border-kiosk);
            border-radius: 1rem;
            padding: 1.25rem 0.75rem;
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 800;
            text-align: center;
            color: var(--text-light);
            transition: transform 0.2s ease;
        }

        .next-empty {
            color: var(--text-muted);
            font-size: 1.2rem;
            padding: 1.5rem 0;
            text-align: center;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .metric-box {
            background: var(--surface-elevated);
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid var(--border-kiosk);
        }

        .metric-value {
            font-size: 3.2rem;
            font-weight: 800;
            font-family: var(--font-display);
            color: var(--text-light);
            line-height: 1.1;
        }

        .metric-label {
            font-size: 1rem;
            color: var(--text-muted);
            font-weight: 600;
            margin-top: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* FOOTER / TICKER */
        .kiosk-footer {
            background: rgba(22, 31, 48, 0.9);
            border-top: 2px solid var(--border-kiosk);
            padding: 1rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1rem;
            color: var(--text-muted);
        }

        .live-status {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            color: var(--emerald);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .pulse-dot {
            width: 12px;
            height: 12px;
            background-color: var(--emerald);
            border-radius: 50%;
            box-shadow: 0 0 12px var(--emerald);
            animation: pulse-glow 2s infinite ease-in-out;
        }

        @keyframes pulse-glow {
            0% { transform: scale(0.9); opacity: 0.7; }
            50% { transform: scale(1.2); opacity: 1; }
            100% { transform: scale(0.9); opacity: 0.7; }
        }

        .pulse-call {
            animation: call-flash 1.2s ease-in-out;
        }

        @keyframes call-flash {
            0% { transform: scale(1); filter: brightness(1); }
            50% { transform: scale(1.08); filter: brightness(1.6); color: var(--primary); }
            100% { transform: scale(1); filter: brightness(1); }
        }

        @media (max-width: 1024px) {
            .kiosk-header {
                padding: 1.25rem 1.5rem;
                gap: 1rem;
            }
            .kiosk-main {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                padding: 1.5rem;
            }
            .current-ticket-number {
                font-size: clamp(4rem, 12vw, 6.5rem);
            }
            .kiosk-footer {
                gap: 0.75rem 1.5rem;
                padding-inline: 1.5rem;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 640px) {
            .kiosk-header {
                display: grid;
                grid-template-columns: 1fr auto;
                padding: 1rem;
            }
            .brand-logo {
                font-size: 1.65rem;
            }
            .kiosk-service-title {
                grid-column: 1 / -1;
                grid-row: 2;
            }
            .kiosk-service-title h1 {
                font-size: 1.25rem;
            }
            .kiosk-service-title p {
                font-size: 0.78rem;
            }
            .kiosk-clock {
                font-size: clamp(1.1rem, 5vw, 1.5rem);
            }
            .kiosk-main {
                gap: 1rem;
                padding: 1rem;
            }
            .current-call-card {
                padding: 2rem 1rem;
                border-radius: 1.5rem;
            }
            .call-tag {
                font-size: 0.9rem;
            }
            .current-ticket-number {
                font-size: clamp(3rem, 18vw, 5rem);
            }
            .counter-badge {
                justify-content: center;
                gap: 0.5rem;
                margin-top: 1rem;
                padding: 0.8rem 1rem;
                flex-wrap: wrap;
            }
            .counter-label {
                font-size: 0.85rem;
            }
            .counter-value {
                font-size: 1.4rem;
            }
            .sidebar-card {
                padding: 1.25rem;
            }
            .metrics-grid {
                gap: 0.75rem;
            }
            .metric-box {
                padding: 1rem 0.5rem;
            }
            .metric-value {
                font-size: clamp(1.8rem, 8vw, 2.5rem);
            }
            .metric-label {
                font-size: 0.75rem;
            }
            .kiosk-footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- ENTÊTE KIOSK -->
    <header class="kiosk-header">
        <div class="kiosk-brand">
            <span class="brand-logo">aywa<span class="brand-dot">.</span></span>
        </div>

        <div class="kiosk-service-title">
            <p id="kiosk-org-name">{{ $snapshot->organizationName ?? 'AYWA' }}</p>
            <h1 id="kiosk-service-name">{{ $snapshot->serviceName ?? 'Service d\'accueil' }}</h1>
        </div>

        <div class="kiosk-clock" id="kiosk-clock">--:--:--</div>
    </header>

    <!-- ZONE PRINCIPALE -->
    <main class="kiosk-main">
        <!-- TICKET ACTUELLEMENT APPELÉ -->
        <section class="current-call-card">
            <span class="call-tag">Numéro appelé</span>
            
            <div id="current-called-number" class="current-ticket-number">
                {{ $snapshot->currentlyCalledNumber ?? ($snapshot->currentlyServingNumber ?? '—') }}
            </div>

            <div class="counter-badge">
                <span class="counter-label">Se présenter au :</span>
                <span id="current-counter-name" class="counter-value">Guichet d'accueil</span>
            </div>
        </section>

        <!-- COLONNE : PROCHAINS NUMÉROS & STATISTIQUES -->
        <aside class="kiosk-sidebar">
            <div class="sidebar-card">
                <div class="card-header-title">
                    <span>Prochains tickets</span>
                    <span id="next-count-indicator">{{ count($snapshot->nextTickets ?? []) }}</span>
                </div>

                <div id="next-tickets-list" class="next-tickets-grid">
                    @forelse($snapshot->nextTickets ?? [] as $number)
                        <div class="next-ticket-badge">{{ $number }}</div>
                    @empty
                        <div class="next-empty">Aucun ticket en attente</div>
                    @endforelse
                </div>
            </div>

            <div class="metrics-grid">
                <div class="metric-box">
                    <div id="waiting-count" class="metric-value">{{ $snapshot->waitingCount ?? 0 }}</div>
                    <div class="metric-label">En attente</div>
                </div>

                <div class="metric-box">
                    <div id="estimated-wait-time" class="metric-value">{{ $snapshot->estimatedWaitTimeMinutes ?? 0 }}'</div>
                    <div class="metric-label">Attente moy.</div>
                </div>
            </div>
        </aside>
    </main>

    <!-- PIED D'ÉCRAN -->
    <footer class="kiosk-footer">
        <div class="live-status">
            <div class="pulse-dot"></div>
            <span>Affichage en direct</span>
        </div>
        <div>Suivez votre tour en ligne sur votre mobile</div>
        <div id="sync-notice">Synchronisé</div>
    </footer>

    <!-- LOGIQUE TEMPS RÉEL & POLLING FALLBACK -->
    <script>
    (function() {
        const queueId = @json($queue->id);
        const snapshotUrl = '/api/v1/queues/' + encodeURIComponent(queueId) + '/snapshot';

        // Horloge numérique
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('fr-FR', { hour12: false });
            const clockEl = document.getElementById('kiosk-clock');
            if (clockEl) clockEl.textContent = timeStr;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Mise à jour de l'affichage avec le snapshot
        function applySnapshot(data) {
            if (!data) return;

            // Numéro appelé
            const calledEl = document.getElementById('current-called-number');
            if (calledEl) {
                const newNumber = data.currently_called_number || data.currently_serving_number || '—';
                if (calledEl.textContent.trim() !== newNumber && newNumber !== '—') {
                    calledEl.classList.remove('pulse-call');
                    void calledEl.offsetWidth; // Reflow
                    calledEl.classList.add('pulse-call');
                }
                calledEl.textContent = newNumber;
            }

            // Nombre en attente
            const waitingEl = document.getElementById('waiting-count');
            if (waitingEl && data.waiting_count !== undefined) {
                waitingEl.textContent = data.waiting_count;
            }

            // Temps estimé
            const waitTimeEl = document.getElementById('estimated-wait-time');
            if (waitTimeEl && data.estimated_wait_time_minutes !== undefined) {
                waitTimeEl.textContent = data.estimated_wait_time_minutes + "'";
            }

            // Prochains tickets
            const nextListEl = document.getElementById('next-tickets-list');
            const nextCountEl = document.getElementById('next-count-indicator');
            if (nextListEl && Array.isArray(data.next_tickets)) {
                nextListEl.innerHTML = '';
                if (nextCountEl) nextCountEl.textContent = data.next_tickets.length;

                if (data.next_tickets.length === 0) {
                    const emptyEl = document.createElement('div');
                    emptyEl.className = 'next-empty';
                    emptyEl.textContent = 'Aucun ticket en attente';
                    nextListEl.appendChild(emptyEl);
                } else {
                    data.next_tickets.forEach(function(num) {
                        const badge = document.createElement('div');
                        badge.className = 'next-ticket-badge';
                        badge.textContent = num;
                        nextListEl.appendChild(badge);
                    });
                }
            }
        }

        // Polling Fallback (toutes les 4 secondes vers l'endpoint public API snapshot)
        async function fetchSnapshot() {
            try {
                const response = await fetch(snapshotUrl, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) return;
                const json = await response.json();
                if (json.data) {
                    applySnapshot(json.data);
                }
            } catch (e) {
                // Silencieux pour ne pas bloquer l'affichage Kiosk
            }
        }
        setInterval(fetchSnapshot, 4000);

        // Temps Réel via Laravel Echo (écoute du canal public queues.{queueId})
        if (typeof window.Echo !== 'undefined') {
            window.Echo.channel('queues.' + queueId)
                .listen('TicketCalled', function(payload) {
                    const calledEl = document.getElementById('current-called-number');
                    if (calledEl && payload.ticket_number) {
                        calledEl.textContent = payload.ticket_number;
                        calledEl.classList.remove('pulse-call');
                        void calledEl.offsetWidth;
                        calledEl.classList.add('pulse-call');
                    }

                    const counterEl = document.getElementById('current-counter-name');
                    if (counterEl && payload.counter_name) {
                        counterEl.textContent = payload.counter_name;
                    }

                    // Rafraîchir les métriques et prochains tickets
                    fetchSnapshot();
                });
        }
    })();
    </script>
</body>
</html>
