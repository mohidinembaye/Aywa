<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Suivi du ticket {{ $ticket->number }} · AYWA</title>
    <meta name="theme-color" content="#0B3D5C">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="AYWA">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
          navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
      }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">
    <link rel="stylesheet" href="{{ asset('css/aywa.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
      .trk{--ink:#111a2e;--muted:#5d667a;--line:#e6e8ee;--accent:#ff6a55;--accent-soft:#fff0ed;--ok:#12805c;--ok-soft:#e3f6ee;--wait:#a15c00;--wait-soft:#fff3dc;--danger:#c8372d;max-width:560px;margin:0 auto;padding:32px 20px 56px;display:grid;gap:20px;color:var(--ink);font-family:"Plus Jakarta Sans",system-ui,sans-serif;line-height:1.5}
      .trk *{box-sizing:border-box}
      .trk-card{background:#fff;border:1px solid var(--line);border-radius:20px}
      .trk-ticket{display:grid;grid-template-columns:auto 1fr;overflow:hidden;position:relative}
      .trk-stub{background:var(--ink);color:#fff;padding:28px 26px;min-width:132px;display:flex;flex-direction:column;align-items:center;justify-content:center;position:relative}
      .trk-stub small{font-size:.8rem;opacity:.7}
      .trk-stub strong{font-size:3.2rem;font-weight:800;letter-spacing:-.04em;line-height:1}
      .trk-stub::after{content:"";position:absolute;right:-1px;top:14px;bottom:14px;border-right:2px dashed rgba(255,255,255,.35)}
      .trk-ticket::before,.trk-ticket::after{content:"";position:absolute;left:122px;width:20px;height:20px;border-radius:50%;background:#fff;border:1px solid var(--line);z-index:1}
      .trk-ticket::before{top:-11px}.trk-ticket::after{bottom:-11px}
      .trk-info{padding:24px 24px 24px 28px;display:flex;flex-direction:column;gap:10px;justify-content:center}
      .trk-badge{align-self:flex-start;display:inline-flex;align-items:center;gap:8px;background:var(--wait-soft);color:var(--wait);font-weight:700;font-size:.85rem;padding:5px 12px;border-radius:999px}
      .trk-badge::before{content:"";width:8px;height:8px;border-radius:50%;background:currentColor;animation:trk-pulse 1.8s ease-in-out infinite}
      .trk-badge.is-waiting{background:var(--wait-soft);color:var(--wait)}
      .trk-badge.is-called{background:var(--accent-soft);color:var(--accent)}
      .trk-badge.is-serving{background:var(--ok-soft);color:var(--ok)}
      .trk-badge.is-served{background:var(--line);color:var(--muted)}
      .trk-badge.is-cancelled,.trk-badge.is-absent,.trk-badge.is-expired{background:#fdecea;color:var(--danger)}
      @keyframes trk-pulse{50%{opacity:.25}}
      .trk-code{font-weight:700;letter-spacing:.02em;font-family:'JetBrains Mono',monospace;}
      .trk-since{color:var(--muted);font-size:.92rem}
      .trk-stats{display:grid;grid-template-columns:repeat(3,1fr);padding:6px}
      .trk-stat{padding:18px 8px;text-align:center}
      .trk-stat+.trk-stat{border-left:1px solid var(--line)}
      .trk-stat span{display:block;color:var(--muted);font-size:.82rem;font-weight:500}
      .trk-stat b{display:block;font-size:1.7rem;font-weight:800;letter-spacing:-.02em}
      .trk-stat.hot b{color:var(--ok)}
      .trk-meta{display:flex;flex-wrap:wrap;gap:8px 24px;justify-content:space-between;padding:16px 22px;border-top:1px solid var(--line);font-size:.95rem}
      .trk-note{margin:0;padding:0 22px 18px;color:var(--muted);font-size:.85rem}
      .trk-alerts{padding:26px 24px}
      .trk-alerts h2{margin:0 0 4px;font-size:1.25rem;font-weight:800;display:flex;align-items:center;gap:10px}
      .trk-alerts h2 svg{width:22px;height:22px;stroke:var(--accent)}
      .trk-lead{margin:0 0 18px;color:var(--muted);font-size:.95rem}
      .trk-opts{display:grid;gap:10px;border:0;padding:0;margin:0}
      .trk-opt{display:flex;align-items:center;gap:14px;padding:14px 16px;border:1.5px solid var(--line);border-radius:14px;cursor:pointer;transition:border-color .15s,background .15s}
      .trk-opt:hover{border-color:var(--muted)}
      .trk-opt input{appearance:none;width:20px;height:20px;border-radius:50%;border:2px solid var(--muted);margin:0;flex:none;display:grid;place-items:center}
      .trk-opt input::after{content:"";width:10px;height:10px;border-radius:50%;background:var(--accent);transform:scale(0);transition:transform .15s}
      .trk-opt input:checked{border-color:var(--accent)}
      .trk-opt input:checked::after{transform:scale(1)}
      .trk-opt:has(input:checked){border-color:var(--accent);background:var(--accent-soft)}
      .trk-opt:has(input:focus-visible){outline:3px solid rgba(255,106,85,.5);outline-offset:2px}
      .trk-opt span{flex:1;font-weight:600}
      .trk-opt.is-off{opacity:.55;cursor:not-allowed}
      .trk-tag{font-size:.75rem;font-weight:700;font-style:normal;padding:3px 10px;border-radius:999px;background:var(--ok-soft);color:var(--ok)}
      .trk-tag.soon{background:var(--line);color:var(--muted)}
      .trk-field{margin-top:22px;display:grid;gap:6px}
      .trk-field label{font-weight:600;font-size:.95rem}
      .trk-field input{font:inherit;font-size:16px;padding:13px 14px;border:1.5px solid var(--line);border-radius:12px;background:#fff;color:var(--ink);width:100%}
      .trk-field input:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 4px rgba(255,106,85,.22)}
      .trk-btn{font:inherit;font-weight:700;cursor:pointer;border:0;border-radius:12px;padding:14px 20px;min-height:44px;width:100%;margin-top:18px;background:var(--ink);color:#fff;transition:filter .15s,transform .1s}
      .trk-btn:hover{filter:brightness(1.2)}.trk-btn:active{transform:scale(.98)}
      .trk-cancel{font:inherit;font-weight:600;background:none;border:1.5px solid var(--line);color:var(--danger);border-radius:12px;padding:13px 20px;min-height:44px;width:100%;cursor:pointer;transition:background .15s,border-color .15s}
      .trk-cancel:hover{background:rgba(200,55,45,.08);border-color:var(--danger)}
      .trk-btn:focus-visible,.trk-cancel:focus-visible{outline:3px solid rgba(255,106,85,.6);outline-offset:2px}
      .tracking-header{background:#fff;border-bottom:1px solid #e6e8ee;padding:12px 16px;position:sticky;top:0;z-index:20}
      .tracking-header-inner{max-width:1120px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
      .tracking-brand{display:inline-flex;align-items:center;gap:10px;text-decoration:none;color:#111a2e;min-height:44px}
      .tracking-logo-square{width:38px;height:38px;border-radius:10px;background:#0B3D5C;display:grid;place-items:center;flex-shrink:0}
      .tracking-brand-text{font-weight:800;font-size:1.25rem;letter-spacing:-.03em}
      .tracking-brand-dot{color:#FF6B5B}
      .tracking-nav{display:flex;align-items:center;gap:12px}
      .tracking-nav-links-desktop{display:none;align-items:center}
      .tracking-nav-link{color:#5d667a;text-decoration:none;font-weight:600;font-size:.92rem}
      .tracking-nav-link:hover{color:#111a2e}
      .btn-pill-coral{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:10px 18px;border-radius:999px;background:#FF6B5B;color:#fff;font-weight:700;font-size:.9rem;text-decoration:none;white-space:nowrap}
      .btn-pill-coral:hover{filter:brightness(1.06)}
      .tracking-footer-strip{background:#111a2e;color:rgba(255,255,255,.78);min-height:64px;padding:16px 20px;display:flex;align-items:center;justify-content:center;text-align:center;font-size:.85rem}
      @media(min-width:768px){.tracking-nav-links-desktop{display:flex}}
      @media(max-width:480px){.trk-ticket{grid-template-columns:1fr}.trk-stub{min-width:0;padding:20px}.trk-stub::after,.trk-ticket::before,.trk-ticket::after{display:none}.trk-stat b{font-size:1.35rem}}
      @media(prefers-reduced-motion:reduce){.trk *{animation:none!important;transition:none!important}}
    </style>
</head>
<body style="background:#ffffff;margin:0;min-height:100vh;display:flex;flex-direction:column;">

    <!-- HEADER AYWA (BLANC AVEC BORDURE BASSE) -->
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

    <!-- CONTENU PRINCIPAL CENTRÉ 560PX -->
    <main style="flex:1;background:#ffffff;">
        <div class="trk">

            {{-- Message Flash Succès --}}
            @if(session('success'))
                <div style="background:var(--ok-soft);border:1.5px solid var(--ok);color:var(--ok);border-radius:14px;padding:14px 18px;display:flex;align-items:center;gap:10px;font-weight:600;">
                    <i class="ri-checkbox-circle-fill" style="font-size:1.3rem;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Alerte si le ticket a été appelé --}}
            @if($ticket->status->value === 'called')
                <div style="background:var(--accent-soft);border:2px solid var(--accent);border-radius:18px;padding:20px;text-align:center;">
                    <div style="font-weight:800;font-size:1.25rem;color:var(--accent);margin-bottom:6px;">🔔 C'EST VOTRE TOUR !</div>
                    <p style="margin:0 0 12px;color:var(--ink);font-size:0.95rem;">Votre ticket a été appelé. Veuillez vous diriger vers le guichet indiqué.</p>
                    <a href="{{ route('tickets.presence.your_turn', $ticket->tracking_code) }}" class="trk-btn" style="display:inline-block;width:auto;text-decoration:none;padding:10px 24px;margin-top:0;">
                        Accéder à l'écran de présence
                    </a>
                </div>
            @endif

            {{-- 1. CARTE TICKET : TALON BLEU NUIT + PERFORATION + INFOS --}}
            @php
                $statusVal = $ticket->status->value;
                $statusClass = match($statusVal) {
                    'waiting' => 'waiting',
                    'called' => 'called',
                    'serving' => 'serving',
                    'served' => 'served',
                    'absent' => 'absent',
                    'cancelled' => 'cancelled',
                    'expired' => 'expired',
                    default => 'waiting',
                };
                $statusLabel = $ticket->status->label();
                $joinedTime = $ticket->joined_at ? $ticket->joined_at->format('H:i') : ($ticket->created_at ? $ticket->created_at->format('H:i') : '--:--');
            @endphp
            <section class="trk-card trk-ticket">
                <div class="trk-stub">
                    <small>Ticket</small>
                    <strong>{{ $ticket->number }}</strong>
                </div>
                <div class="trk-info">
                    <span class="trk-badge is-{{ $statusClass }}">{{ $statusLabel }}</span>
                    <div class="trk-code">{{ $ticket->tracking_code }}</div>
                    <div class="trk-since">Inscrit dans la file à {{ $joinedTime }}</div>
                </div>
            </section>

            {{-- 2. CARTE CHIFFRES CLÉS --}}
            @php
                $pos = $estimate->position;
                $posLabel = $pos . ($pos === 1 ? 'er' : 'ème');
                $ahead = $estimate->waitingBefore;
                $waitMinutes = $estimate->estimatedWaitMinutes;
                $eta = $estimate->estimatedCallTime ? $estimate->estimatedCallTime->format('H:i') : '--:--';
                $activeCounters = $estimate->activeCountersCount;
                $avgMinutes = $estimate->averageServiceDurationMinutes;
            @endphp
            <section class="trk-card">
                <div class="trk-stats">
                    <div class="trk-stat hot">
                        <span>Position</span>
                        <b>{{ $posLabel }}</b>
                    </div>
                    <div class="trk-stat">
                        <span>Devant vous</span>
                        <b>{{ $ahead }}</b>
                    </div>
                    <div class="trk-stat">
                        <span>Attente est.</span>
                        <b>~{{ $waitMinutes }} min</b>
                    </div>
                </div>
                <div class="trk-meta">
                    <span>Heure estimée d'appel : <b>{{ $eta }}</b></span>
                    <span>Guichets actifs : <b>{{ $activeCounters }}</b></span>
                </div>
                <p class="trk-note">
                    @if($estimate->confidenceLevel === 'high')
                        Estimation haute précision basée sur le temps moyen réel de {{ $avgMinutes }} min.
                    @else
                        Estimation indicative basée sur le temps moyen théorique de {{ $avgMinutes }} min.
                    @endif
                </p>
            </section>

            {{-- 3. CARTE ALERTES AUTOMATIQUES PAR MESSAGE --}}
            @php
                $selectedChannel = old('channel', $preference?->channel?->value ?? 'none');
                $destinationVal = old('destination', $preference?->destination ?? '');
            @endphp
            <form class="trk-card trk-alerts" method="POST" action="{{ route('tickets.tracking.preferences', $ticket->tracking_code) }}">
                @csrf
                <h2>
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                        <path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/>
                    </svg>
                    Alertes automatiques par message
                </h2>
                <p class="trk-lead">Recevez des alertes progressives lorsque votre tour approche (à 20, 5 et 1 usager avant vous).</p>
                <fieldset class="trk-opts">
                    <label class="trk-opt">
                        <input type="radio" name="channel" value="email" {{ $selectedChannel === 'email' ? 'checked' : '' }}>
                        <span>E-mail</span>
                        <em class="trk-tag">Conseillé</em>
                    </label>
                    <label class="trk-opt">
                        <input type="radio" name="channel" value="none" {{ $selectedChannel === 'none' ? 'checked' : '' }}>
                        <span>Aucun (suivi à l'écran uniquement)</span>
                    </label>
                </fieldset>
                <div class="trk-field">
                    <label for="contact">Adresse e-mail de notification</label>
                    <input id="contact" name="destination" type="email" value="{{ $destinationVal }}" placeholder="Adresse email (ex: usager@domaine.sn)">
                    @error('destination')
                        <div style="color:var(--danger);font-size:.85rem;margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>
                <button class="trk-btn" type="submit">Enregistrer mes préférences</button>
            </form>

            {{-- 4. BOUTON SECONDAIRE D'ANNULATION --}}
            @if(in_array($ticket->status->value, ['waiting', 'called']))
                <form method="POST" action="{{ route('tickets.presence.cancel', $ticket->tracking_code) }}" onsubmit="return confirm('Annuler ma place ?');">
                    @csrf
                    <button class="trk-cancel" type="submit">Je ne peux pas venir (Annuler ma place)</button>
                </form>
            @endif

        </div>
    </main>

    <!-- PIED DE PAGE : BANDE BLEU NUIT 64PX -->
    <footer class="tracking-footer-strip">
        <span>&copy; {{ date('Y') }} AYWA — Réinventer l'attente avec sérénité.</span>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const radios = document.querySelectorAll('input[name="channel"]');
        const contactField = document.querySelector('.trk-field');
        const contactInput = document.getElementById('contact');

        function updateContactUI() {
            const selected = document.querySelector('input[name="channel"]:checked')?.value;
            if (selected === 'none') {
                if (contactField) contactField.style.display = 'none';
            } else {
                if (contactField) contactField.style.display = 'grid';
                if (contactInput) {
                    contactInput.placeholder = selected === 'email'
                        ? 'Adresse email (ex: usager@domaine.sn)'
                        : 'Numéro WhatsApp (ex: +221770000000)';
                }
            }
        }
        radios.forEach(r => r.addEventListener('change', updateContactUI));
        updateContactUI();

        @if($ticket->status->value === 'waiting')
        const initialDestination = contactInput ? contactInput.value : '';
        setInterval(async () => {
            if (document.hidden) return;
            const active = document.activeElement;
            if (active && ['INPUT', 'TEXTAREA', 'SELECT'].includes(active.tagName)) return;
            if (contactInput && contactInput.value !== initialDestination) return;

            try {
                const res = await fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'fetch' },
                    cache: 'no-store'
                });
                if (!res.ok) return;
                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextCards = doc.querySelectorAll('.trk > section.trk-card');
                const currCards = document.querySelectorAll('.trk > section.trk-card');
                if (nextCards.length === currCards.length) {
                    nextCards.forEach((nextCard, idx) => {
                        currCards[idx].innerHTML = nextCard.innerHTML;
                    });
                } else {
                    window.location.reload();
                }
            } catch (_) {
                // Ignore transient network errors
            }
        }, 20000);
        @endif
    });
    </script>
</body>
</html>
