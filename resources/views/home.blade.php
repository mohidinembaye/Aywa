@extends('layouts.app')

@section('title', 'AYWA — Votre tour approche. Le temps vous appartient.')
@section('topbar-class', 'topbar--overlay')

@section('content')

<!-- 1. LANDING VIEW (ACCUEIL & PRÉSENTATION) -->
<section class="view active" id="view-landing">
    <section class="hero landing-hero" aria-labelledby="landingHeroTitle">
        <video class="hero-media" autoplay muted loop playsinline preload="metadata"
            poster="{{ asset('assets/images/poster.jpeg') }}" aria-hidden="true">
            <source src="{{ asset('assets/videos/hero.mp4') }}" type="video/mp4">
        </video>
        <div class="hero-shade" aria-hidden="true"></div>

        <div class="landing-hero-content">
            <p class="landing-kicker"><span></span> L'attente change de rythme</p>
            <h1 id="landingHeroTitle" class="landing-title">
                <span data-hero-first>Votre tour</span>
                <em data-hero-second>approche.</em>
            </h1>
            <p class="landing-description" data-hero-description>
                Prenez votre ticket à distance et profitez de votre temps. AYWA vous prévient quand c'est à vous.
            </p>
            <div class="landing-actions">
                <button class="landing-button landing-button-primary" onclick="navigate('orgs')">
                    Trouver un service <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                </button>
                <button class="landing-button landing-button-secondary" onclick="navigate('track')">
                    Suivre mon ticket <i class="ri-arrow-right-line" aria-hidden="true"></i>
                </button>
            </div>
            <div class="landing-benefits" aria-label="Les avantages AYWA">
                <span><i class="ri-user-unfollow-line" aria-hidden="true"></i> Sans compte</span>
                <span><i class="ri-time-line" aria-hidden="true"></i> En temps réel</span>
                <span><i class="ri-smartphone-line" aria-hidden="true"></i> 100% digital</span>
            </div>
        </div>

        <div class="hero-slide-controls" role="group" aria-label="Choisir une présentation">
            <button type="button" class="hero-slide-dot is-active" data-hero-slide="0" aria-label="Présentation 1" aria-pressed="true"></button>
            <button type="button" class="hero-slide-dot" data-hero-slide="1" aria-label="Présentation 2" aria-pressed="false"></button>
            <button type="button" class="hero-slide-dot" data-hero-slide="2" aria-label="Présentation 3" aria-pressed="false"></button>
        </div>

        <div class="landing-hero-footer">
            <span>Le temps vous appartient.</span>
            <a href="#comment-ca-marche" onclick="document.getElementById('comment-ca-marche')?.scrollIntoView({behavior:'smooth'});return false;">
                Découvrir AYWA <i class="ri-arrow-down-line" aria-hidden="true"></i>
            </a>
        </div>
    </section>

    <!-- SECTION COMMENT ÇA MARCHE EN 5 ÉTAPES -->
    <div class="section flow" id="comment-ca-marche">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow" style="color:var(--primary);">Comment ça marche</span>
                <h2 class="display-lg">Cinq étapes. Zéro attente immobile.</h2>
                <p class="lead">Une expérience pensée pour que votre temps vous appartienne.</p>
            </div>
            <div class="flow-steps">
                <div class="flow-step">
                    <div class="flow-step-num">01</div>
                    <div class="flow-step-icon">
                        <i class="ri-ticket-2-line" style="font-size:22px;color:var(--primary);"></i>
                    </div>
                    <h3>Prenez</h3>
                    <p>Choisissez votre service et obtenez un ticket avec un code de suivi unique.</p>
                </div>
                <div class="flow-step">
                    <div class="flow-step-num">02</div>
                    <div class="flow-step-icon">
                        <i class="ri-time-line" style="font-size:22px;color:var(--secondary);"></i>
                    </div>
                    <h3>Suivez</h3>
                    <p>Voyez votre position et le temps estimé en temps réel sur votre écran.</p>
                </div>
                <div class="flow-step">
                    <div class="flow-step-num">03</div>
                    <div class="flow-step-icon">
                        <i class="ri-cup-line" style="font-size:22px;color:var(--emerald);"></i>
                    </div>
                    <h3>Vivez</h3>
                    <p>Café, travail, courses… Votre place est garantie dans la file.</p>
                </div>
                <div class="flow-step">
                    <div class="flow-step-num">04</div>
                    <div class="flow-step-icon">
                        <i class="ri-notification-badge-line" style="font-size:22px;color:var(--amber);"></i>
                    </div>
                    <h3>Recevez</h3>
                    <p>Nous vous prévenons par notification dès que votre tour approche.</p>
                </div>
                <div class="flow-step">
                    <div class="flow-step-num">05</div>
                    <div class="flow-step-icon">
                        <i class="ri-map-pin-user-line" style="font-size:22px;color:var(--rose);"></i>
                    </div>
                    <h3>Venez</h3>
                    <p>Présentez-vous au guichet au bon moment. Vous êtes pris en charge.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION SECTEURS D'ACTIVITÉ -->
    <div class="section" style="padding-top:0;">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow" style="color:var(--primary);">Partout avec vous</span>
                <h2 class="display-lg">Là où il y a une file, il y a AYWA.</h2>
            </div>
            <div class="orgs-grid" style="grid-template-columns:repeat(auto-fill,minmax(240px,1fr));padding:0;">
                <div class="org-card" style="aspect-ratio:4/5;">
                    <img src="https://images.unsplash.com/photo-1565514020179-026b92b84bb6?auto=format&fit=crop&w=600&q=80" alt="Banques">
                    <div class="org-card-content">
                        <div></div>
                        <div class="org-card-bottom">
                            <h3>Banques</h3>
                            <p class="small" style="color:var(--slate-200);">Opérations, retraits, crédits</p>
                        </div>
                    </div>
                </div>
                <div class="org-card" style="aspect-ratio:4/5;">
                    <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=600&q=80" alt="Cliniques & Hôpitaux">
                    <div class="org-card-content">
                        <div></div>
                        <div class="org-card-bottom">
                            <h3>Cliniques & Hôpitaux</h3>
                            <p class="small" style="color:var(--slate-200);">Consultations, analyses, urgences</p>
                        </div>
                    </div>
                </div>
                <div class="org-card" style="aspect-ratio:4/5;">
                    <img src="https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=600&q=80" alt="Administrations">
                    <div class="org-card-content">
                        <div></div>
                        <div class="org-card-bottom">
                            <h3>Administrations</h3>
                            <p class="small" style="color:var(--slate-200);">Impôts, pièces d'identité, état civil</p>
                        </div>
                    </div>
                </div>
                <div class="org-card" style="aspect-ratio:4/5;">
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600&q=80" alt="Commerces">
                    <div class="org-card-content">
                        <div></div>
                        <div class="org-card-bottom">
                            <h3>Commerces</h3>
                            <p class="small" style="color:var(--slate-200);">Boutiques, télécoms, service client</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION LIBERTÉ TOTALE -->
    <div class="section wa-section" id="liberte-totale" style="background:var(--slate-50);">
        <div class="container">
            <div class="wa-grid">
                <div class="wa-visual">
                    <div class="wa-img a">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=600&q=80" alt="Au travail">
                    </div>
                    <div class="wa-img b">
                        <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600&q=80" alt="Dans un café">
                    </div>
                    <div class="wa-progress">
                        <div class="wp-num">A42</div>
                        <div class="wp-label">Votre tour avance</div>
                        <div class="wp-bar"><div class="wp-bar-fill"></div></div>
                    </div>
                </div>
                <div class="wa-content">
                    <span class="eyebrow" style="color:var(--primary);">Liberté totale</span>
                    <h2 class="display-lg">Votre place avance. Où que vous soyez.</h2>
                    <p class="lead">Que vous soyez au bureau, en train de faire vos courses ou dans les transports, AYWA garde votre place. La file avance, vous aussi.</p>
                    <div class="wa-list">
                        <div class="wa-item">
                            <div class="check"><i class="ri-check-line"></i></div>
                            <div><strong>Aucune application à installer</strong><div class="small muted">Un simple lien web suffit</div></div>
                        </div>
                        <div class="wa-item">
                            <div class="check"><i class="ri-check-line"></i></div>
                            <div><strong>Suivi en temps réel</strong><div class="small muted">Position et estimation mises à jour en direct</div></div>
                        </div>
                        <div class="wa-item">
                            <div class="check"><i class="ri-check-line"></i></div>
                            <div><strong>Alertes SMS, email ou WhatsApp</strong><div class="small muted">Choisissez votre canal préféré</div></div>
                        </div>
                        <div class="wa-item">
                            <div class="check"><i class="ri-check-line"></i></div>
                            <div><strong>100% gratuit pour l'usager</strong><div class="small muted">Toujours. Sans inscription obligatoire.</div></div>
                        </div>
                    </div>
                    <button onclick="navigate('orgs')" class="btn btn-primary btn-lg mt-6">
                        Essayer maintenant <i class="ri-arrow-right-line ml-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- CALL TO ACTION FINAL AVEC ACCÈS PROFESSIONNELS -->
    <div class="section" style="background:var(--slate-950);color:var(--white);text-align:center;">
        <div class="container-narrow">
            <h2 class="display-lg" style="color:var(--white);margin-bottom:var(--sp-3);">Prêt à transformer l'expérience d'attente ?</h2>
            <p style="color:var(--slate-400);font-size:1.1rem;margin-bottom:var(--sp-8);">Aucune inscription requise pour les usagers. Juste un ticket, un code, et votre journée qui continue.</p>
            <div class="cluster" style="justify-content:center;gap:12px;">
                <button onclick="navigate('orgs')" class="btn btn-primary btn-lg">Prendre un ticket</button>
                <button onclick="navigate('track')" class="btn btn-outline btn-lg" style="color:var(--white);border-color:var(--slate-700);">Suivre mon ticket</button>
                @guest
                    <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="btn btn-outline btn-lg" style="color:var(--white);border-color:var(--slate-700);">Connexion Professionnels</a>
                @endguest
                @auth
                    @php
                        $userDashboard = match(Auth::user()->role ?? null) {
                            'admin' => Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin'),
                            'agent' => Route::has('agent.dashboard') ? route('agent.dashboard') : url('/agent'),
                            'vigil', 'host' => Route::has('host.dashboard') ? route('host.dashboard') : url('/host'),
                            default => url('/')
                        };
                    @endphp
                    <a href="{{ $userDashboard }}" class="btn btn-outline btn-lg" style="color:var(--white);border-color:var(--slate-700);">Accéder à mon espace</a>
                @endauth
            </div>
        </div>
    </div>
</section>

<!-- 2. ORGS DIRECTORY VIEW (CATALOGUE DES ÉTABLISSEMENTS) -->
<section class="view" id="view-orgs">
    <div class="page-hero">
        <div class="container-narrow text-center">
            <h1 class="display-lg">Où souhaitez-vous être servi ?</h1>
            <p class="muted">Sélectionnez votre établissement et rejoignez la file en un clic.</p>
            
            <div class="search-wrap mt-4">
                <i class="ri-search-line" style="font-size:18px;color:var(--slate-400);"></i>
                <input type="text" class="input" id="orgSearch" placeholder="Rechercher par nom, service ou catégorie..." oninput="renderOrgs()">
            </div>
            
            <div class="chips mt-4" id="orgChips"></div>
        </div>
    </div>

    <div class="container pb-12">
        <div class="orgs-grid" id="orgGrid">
            @foreach($organizations ?? [] as $org)
            <div class="org-card org-item" data-id="{{ $org['id'] }}" data-name="{{ strtolower($org['name']) }}" data-sector="{{ strtolower($org['sector_label'] ?? $org['sector']) }}">
                <div class="org-card-content" style="background:linear-gradient(180deg, rgba(11,15,25,0.15) 0%, rgba(11,15,25,0.9) 100%);">
                    <div class="org-card-top flex justify-between items-center w-full">
                        <span class="badge badge-ink" style="background:rgba(255,255,255,0.9);color:var(--slate-950);font-weight:700;">
                            {{ $org['sector_label'] ?? ucfirst($org['sector']) }}
                        </span>
                        @if($org['is_open'] ?? true)
                        <span class="badge badge-emerald">
                            <span class="dot"></span> Ouvert
                        </span>
                        @else
                        <span class="badge badge-coral">
                            <span class="dot"></span> Fermé
                        </span>
                        @endif
                    </div>
                    <div class="org-card-bottom">
                        <h3 style="color:var(--white);font-size:1.35rem;font-weight:700;">{{ $org['name'] }}</h3>
                        <p class="small" style="color:var(--slate-300);">📍 {{ $org['address'] }}, {{ $org['city'] }}</p>
                        <p class="small" style="color:var(--slate-300);">🕒 {{ $org['opening_hours'] ?? '08h00 - 17h00' }}</p>
                        <div class="cluster mt-4">
                            @if($org['is_open'] ?? true)
                            <button type="button" class="btn btn-primary btn-sm" data-open-org="{{ $org['id'] }}">
                                Rejoindre la file <i class="ri-arrow-right-line ml-1"></i>
                            </button>
                            @else
                            <button type="button" class="btn btn-outline btn-sm opacity-50 cursor-not-allowed" disabled style="color:var(--slate-400);border-color:var(--slate-600);">
                                Indisponible <i class="ri-lock-line ml-1"></i>
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. SINGLE ORG VIEW (DÉTAIL D'UN ÉTABLISSEMENT & SES SERVICES) -->
<section class="view" id="view-org">
    <div class="org-detail-hero">
        <div class="container">
            <div class="breadcrumb">
                <a href="#/orgs" onclick="event.preventDefault();navigate('orgs')">Organisations</a>
                <span class="sep">›</span>
                <span class="current" id="bcOrgName">Établissement</span>
            </div>
            <h1 id="orgName" class="display-lg" style="color:var(--white);margin-bottom:var(--sp-2);">Nom de l'organisation</h1>
            <div class="meta cluster" style="color:var(--slate-300);">
                <span id="orgLoc">📍 Dakar</span>
                <span class="sep">•</span>
                <span id="orgCat">Banque</span>
                <span class="sep">•</span>
                <span id="orgHours">🕒 08h00 - 16h30</span>
                <span class="sep">•</span>
                <span class="badge badge-emerald" id="orgStatusBadge"><span class="dot"></span>Ouvert</span>
            </div>
        </div>
    </div>
    
    <div class="container pb-12">
        <div style="padding:var(--sp-6) 0 var(--sp-4);">
            <h2 class="display-md">Services disponibles</h2>
            <p class="muted">Sélectionnez le service désiré pour obtenir instantanément votre ticket digital.</p>
        </div>
        <div class="services-list grid grid-cols-1 md:grid-cols-2 gap-4" id="servicesList"></div>
    </div>
</section>

<!-- 4. CREATE TICKET VIEW (FORMULAIRE DE PRISE DE TICKET) -->
<section class="view" id="view-create">
    <div class="ticket-scene">
        <div class="container-ticket">
            <div class="breadcrumb" style="margin-bottom:var(--sp-4);">
                <a href="#/orgs" onclick="event.preventDefault();navigate('orgs')">Organisations</a>
                <span class="sep">›</span>
                <a href="#orgs" id="bcCreateOrg">Organisation</a>
                <span class="sep">›</span>
                <span class="current" style="color:var(--slate-800);">Prendre un ticket</span>
            </div>
        </div>
        <div class="ticket-wrap">
            <div id="createContent" class="card p-8 bg-white border border-slate-200 rounded-2xl shadow-xl"></div>
        </div>
    </div>
</section>

<!-- 5. TICKET TRACKING VIEW (BOARDING-PASS PRO TICKET SCREEN) -->
<section class="view" id="view-ticket">
    <div class="ticket-scene">
        <div class="ticket-wrap" id="ticketContent"></div>
    </div>
</section>

<!-- 6. LOOKUP TRACK VIEW (RECHERCHE DE TICKET) -->
<section class="view" id="view-track">
    <div class="state-scene">
        <div class="state-card" style="text-align:left;">
            <div class="brand" style="justify-content:center;margin-bottom:var(--sp-6);">
                <div class="brand-mark">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                        <path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                        <circle cx="12" cy="8" r="2" fill="#38BDF8"/>
                    </svg>
                </div>
                <div class="brand-name">ayw<em>a</em> <span class="brand-badge">PRO</span></div>
            </div>
            <h2 style="font-size:1.6rem;font-weight:800;color:var(--slate-950);text-align:center;">Retrouver mon ticket</h2>
            <p class="muted" style="text-align:center;margin-bottom:var(--sp-6);">Saisissez votre code unique de suivi reçu lors de la réservation.</p>
            
            <div class="field" style="margin-bottom:var(--sp-4);">
                <label class="font-bold small">Code de suivi</label>
                <input type="text" class="input mono" id="trackCodeInput" placeholder="AYWA-A42-X7P" style="text-transform:uppercase;letter-spacing:0.1em;text-align:center;font-size:1.15rem;font-weight:700;" onkeyup="if(event.key==='Enter')lookupTicket()">
                <div class="hint" style="text-align:center;margin-top:6px;">Exemple : AYWA-A42-X7P</div>
            </div>

            <button class="btn btn-primary btn-block btn-lg" onclick="lookupTicket()">
                Accéder à mon ticket <i class="ri-arrow-right-line ml-1"></i>
            </button>
            <button class="btn btn-ghost btn-block mt-3" onclick="navigate('landing')">
                ← Retour à l'accueil
            </button>
        </div>
    </div>
</section>

<!-- 7. CALLED VIEW (C'EST VOTRE TOUR !) -->
<section class="view" id="view-called">
    <div class="state-scene called">
        <div class="state-card">
            <div class="state-icon called">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            </div>
            <h2 style="font-size:2rem;font-weight:800;color:var(--slate-950);margin-bottom:8px;">C'est votre tour !</h2>
            <div class="state-num" id="calledNum">A42</div>
            <p id="calledService" class="lead" style="font-weight:600;color:var(--slate-800);margin-bottom:16px;">Veuillez vous présenter au Guichet</p>
            
            <div class="countdown" id="calledCountdown">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                <span id="countdownText">5:00 pour vous présenter</span>
            </div>

            <div class="cluster" style="justify-content:center;gap:12px;margin-top:20px;">
                <button class="btn btn-primary btn-lg" onclick="markPresent()">
                    <i class="ri-qr-scan-2-line mr-1"></i> Présenter mon ticket à l'accueil
                </button>
                <button class="btn btn-outline btn-lg" onclick="markCannotCome()" style="color:var(--rose);border-color:var(--rose);">
                    Je ne peux pas venir
                </button>
            </div>
        </div>
    </div>
</section>

<!-- 8. LOST VIEW (TOUR PASSÉ) -->
<section class="view" id="view-lost">
    <div class="state-scene lost">
        <div class="state-card">
            <div class="state-icon lost">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <h2 style="font-size:1.8rem;font-weight:800;color:var(--slate-900);margin-bottom:8px;">Votre tour est passé</h2>
            <div class="state-num" id="lostNum" style="color:var(--slate-400);text-decoration:line-through;">A42</div>
            <p class="muted" style="margin-bottom:20px;">Le délai d'attente s'est écoulé. Veuillez vous adresser à l'hôte d'accueil ou reprendre un nouveau ticket.</p>
            <div class="cluster" style="justify-content:center;gap:12px;">
                <button class="btn btn-primary btn-lg" onclick="navigate('orgs')">Reprendre un ticket</button>
                <button class="btn btn-ghost btn-lg" onclick="navigate('landing')">Retour à l'accueil</button>
            </div>
        </div>
    </div>
</section>

<!-- 9. SERVED VIEW (TICKET SERVI) -->
<section class="view" id="view-served">
    <div class="state-scene served">
        <div class="state-card">
            <div class="state-icon served">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 style="font-size:1.85rem;font-weight:800;color:var(--slate-900);margin-bottom:8px;">Vous avez été servi</h2>
            <div class="state-num" id="servedNum" style="color:var(--emerald);">A42</div>
            <p class="muted" style="margin-bottom:20px;">Merci d'avoir utilisé AYWA pour simplifier votre attente. À très bientôt !</p>
            <button class="btn btn-primary btn-lg" onclick="navigate('landing')">Retour à l'accueil</button>
        </div>
    </div>
</section>

<section class="view" id="view-cancelled">
    <div class="state-scene">
        <div class="state-card">
            <div class="state-icon lost">
                <i class="ri-close-line" aria-hidden="true"></i>
            </div>
            <h2 style="font-size:1.8rem;font-weight:800;color:var(--slate-900);margin-bottom:8px;">Ticket annulé</h2>
            <div class="state-num" id="cancelledNum">—</div>
            <p class="muted" style="margin-bottom:20px;">Votre place a été libérée. Vous pouvez choisir un autre service à tout moment.</p>
            <div class="cluster" style="justify-content:center;gap:12px;">
                <button class="btn btn-primary btn-lg" onclick="navigate('orgs')">Trouver un service</button>
                <button class="btn btn-ghost btn-lg" onclick="navigate('landing')">Retour à l'accueil</button>
            </div>
        </div>
    </div>
</section>

@endsection
