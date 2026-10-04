@extends('layouts.app')

@section('title', 'AYWA — Votre tour approche. Le temps vous appartient.')

@section('content')

<!-- ========================================================================
     1. LANDING VIEW (ACCUEIL & VITRINE AYWA)
     ======================================================================== -->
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
                <button type="button" class="landing-button landing-button-primary" onclick="navigate('orgs')">
                    Trouver un service <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                </button>
                <button type="button" class="landing-button landing-button-secondary" onclick="navigate('track')">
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

    <!-- BANDEAU CHIFFRES CLÉS & BÉNÉFICES -->
    <div style="background:#FFFFFF;border-bottom:1px solid var(--border-subtle);padding:24px 0;">
        <div class="container" style="display:flex;justify-content:space-around;flex-wrap:wrap;gap:20px;text-align:center;">
            <div>
                <div style="font-family:var(--font-display);font-size:2.2rem;font-weight:800;color:var(--primary);line-height:1;">-45 min</div>
                <div style="font-size:0.85rem;color:var(--text-subtle);margin-top:4px;">Temps d'attente sur place</div>
            </div>
            <div>
                <div style="font-family:var(--font-display);font-size:2.2rem;font-weight:800;color:var(--emerald);line-height:1;">98%</div>
                <div style="font-size:0.85rem;color:var(--text-subtle);margin-top:4px;">Usagers satisfaits</div>
            </div>
            <div>
                <div style="font-family:var(--font-display);font-size:2.2rem;font-weight:800;color:var(--text-main);line-height:1;">3 canaux</div>
                <div style="font-size:0.85rem;color:var(--text-subtle);margin-top:4px;">SMS, WhatsApp & Web direct</div>
            </div>
            <div>
                <div style="font-family:var(--font-display);font-size:2.2rem;font-weight:800;color:var(--secondary);line-height:1;">0 app</div>
                <div style="font-size:0.85rem;color:var(--text-subtle);margin-top:4px;">Aucun téléchargement requis</div>
            </div>
        </div>
    </div>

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
                <div class="org-card" style="aspect-ratio:4/5;cursor:pointer;" onclick="navigate('orgs', {category:'banque'})">
                    <img src="https://images.unsplash.com/photo-1565514020179-026b92b84bb6?auto=format&fit=crop&w=600&q=80" alt="Banques">
                    <div class="org-card-content">
                        <div></div>
                        <div class="org-card-bottom">
                            <h3>Banques & Finances</h3>
                            <p class="small" style="color:var(--slate-200);">Opérations de caisse, retraits, crédits</p>
                        </div>
                    </div>
                </div>
                <div class="org-card" style="aspect-ratio:4/5;cursor:pointer;" onclick="navigate('orgs', {category:'sante'})">
                    <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=600&q=80" alt="Cliniques & Hôpitaux">
                    <div class="org-card-content">
                        <div></div>
                        <div class="org-card-bottom">
                            <h3>Santé & Cliniques</h3>
                            <p class="small" style="color:var(--slate-200);">Consultations, analyses, urgences</p>
                        </div>
                    </div>
                </div>
                <div class="org-card" style="aspect-ratio:4/5;cursor:pointer;" onclick="navigate('orgs', {category:'administration'})">
                    <img src="https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=600&q=80" alt="Administrations">
                    <div class="org-card-content">
                        <div></div>
                        <div class="org-card-bottom">
                            <h3>Services Publics</h3>
                            <p class="small" style="color:var(--slate-200);">Impôts, pièces d'identité, état civil</p>
                        </div>
                    </div>
                </div>
                <div class="org-card" style="aspect-ratio:4/5;cursor:pointer;" onclick="navigate('orgs', {category:'commerce'})">
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=600&q=80" alt="Commerces">
                    <div class="org-card-content">
                        <div></div>
                        <div class="org-card-bottom">
                            <h3>Commerces & Télécoms</h3>
                            <p class="small" style="color:var(--slate-200);">Boutiques, forfaits, service client</p>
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
                        <div class="wp-num">C42</div>
                        <div class="wp-label">Votre tour avance</div>
                        <div class="wp-bar"><div class="wp-bar-fill" style="width:65%;"></div></div>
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
                    <button type="button" onclick="navigate('orgs')" class="btn btn-primary btn-lg mt-6">
                        Essayer maintenant <i class="ri-arrow-right-line ml-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- CALL TO ACTION FINAL -->
    <div class="section" style="background:var(--slate-950);color:var(--white);text-align:center;">
        <div class="container-narrow">
            <h2 class="display-lg" style="color:var(--white);margin-bottom:var(--sp-3);">Prêt à transformer l'expérience d'attente ?</h2>
            <p style="color:var(--slate-400);font-size:1.1rem;margin-bottom:var(--sp-8);">Aucune inscription requise pour les usagers. Juste un ticket, un code, et votre journée qui continue.</p>
            <div class="cluster" style="justify-content:center;gap:12px;flex-wrap:wrap;">
                <button type="button" onclick="navigate('orgs')" class="btn btn-primary btn-lg">Prendre un ticket</button>
                <button type="button" onclick="navigate('track')" class="btn btn-outline btn-lg" style="color:var(--white);border-color:var(--slate-700);">Suivre mon ticket</button>
                <button type="button" onclick="switchSpace('agent')" class="btn btn-outline btn-lg" style="color:var(--emerald);border-color:var(--emerald);">Tester Guichet Agent</button>
                <button type="button" onclick="switchSpace('waiting_room')" class="btn btn-outline btn-lg" style="color:#818CF8;border-color:#818CF8;">Écran TV Salle d'attente</button>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     2. ORGANIZATIONS CATALOG VIEW (CATALOGUE DES ÉTABLISSEMENTS)
     ======================================================================== -->
<section class="view" id="view-orgs">
    <div class="page-hero" style="background:#FFFFFF;border-bottom:1px solid var(--border-subtle);padding:2.5rem 0 2rem;">
        <div class="container-narrow text-center">
            <span class="badge badge-ink" style="margin-bottom:10px;">Catalogue national</span>
            <h1 class="display-lg" style="margin-bottom:8px;">Où souhaitez-vous être servi ?</h1>
            <p class="muted">Sélectionnez votre établissement et rejoignez la file en un clic.</p>
            
            <div class="search-wrap mt-4" style="max-width:540px;margin-inline:auto;">
                <i class="ri-search-line" style="font-size:18px;color:var(--slate-400);"></i>
                <input type="text" class="input" id="orgSearchInput" placeholder="Rechercher par nom, service ou ville..." oninput="filterOrgs()">
            </div>
            
            <div class="chips mt-4" id="orgCategoryChips" style="justify-content:center;display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="btn btn-sm btn-primary chip-filter active" data-cat="all" onclick="filterCategory('all', this)">Tous</button>
                <button type="button" class="btn btn-sm btn-outline chip-filter" data-cat="banque" onclick="filterCategory('banque', this)">Banque & Finance</button>
                <button type="button" class="btn btn-sm btn-outline chip-filter" data-cat="sante" onclick="filterCategory('sante', this)">Santé & Cliniques</button>
                <button type="button" class="btn btn-sm btn-outline chip-filter" data-cat="administration" onclick="filterCategory('administration', this)">Services Publics</button>
                <button type="button" class="btn btn-sm btn-outline chip-filter" data-cat="commerce" onclick="filterCategory('commerce', this)">Commerces</button>
            </div>
        </div>
    </div>

    <div class="container py-8">
        <div class="orgs-grid" id="orgsGridContainer">
            @forelse($organizations ?? [] as $org)
            <div class="org-card org-item-card" data-org-id="{{ $org->id }}" data-category="{{ strtolower($org->category ?? 'autre') }}" data-name="{{ strtolower($org->name) }}" data-city="{{ strtolower($org->city ?? '') }}">
                <div class="org-card-content" style="background:linear-gradient(180deg, rgba(11,15,25,0.2) 0%, rgba(11,15,25,0.92) 100%);padding:1.5rem;">
                    <div class="org-card-top flex justify-between items-center w-full">
                        <span class="badge badge-ink" style="background:rgba(255,255,255,0.95);color:var(--slate-950);font-weight:700;">
                            {{ $org->category_label ?? ucfirst($org->category ?? 'Établissement') }}
                        </span>
                        <span class="badge badge-emerald">
                            <span class="pulse-dot"></span> Ouvert
                        </span>
                    </div>
                    <div class="org-card-bottom">
                        <h3 style="color:var(--white);font-size:1.35rem;font-weight:700;margin-bottom:4px;">{{ $org->name }}</h3>
                        <p class="small" style="color:var(--slate-300);margin-bottom:2px;">📍 {{ $org->address ?? 'Dakar' }}, {{ $org->city ?? 'Sénégal' }}</p>
                        <p class="small" style="color:var(--slate-300);margin-bottom:12px;">🕒 {{ $org->opening_hours ?? '08h00 - 16h30' }}</p>
                        
                        <div style="background:rgba(255,255,255,0.1);backdrop-filter:blur(4px);padding:10px 12px;border-radius:12px;margin-bottom:12px;">
                            <div style="display:flex;justify-content:space-between;font-size:0.8rem;color:var(--white);font-weight:600;">
                                <span>File en direct</span>
                                <span style="color:var(--emerald);">~15 min d'attente</span>
                            </div>
                        </div>

                        <div class="cluster" style="gap:8px;">
                            <button type="button" class="btn btn-primary btn-sm w-full" onclick="openTakeTicketModal(null, '{{ $org->id }}', '{{ addslashes($org->name) }}')">
                                Prendre un ticket <i class="ri-arrow-right-line ml-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-12" style="grid-column:1/-1;">
                <p class="muted">Aucune organisation trouvée.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ========================================================================
     3. TICKET TRACKING / BOARDING PASS VIEW (SUIVI EN TEMPS RÉEL)
     ======================================================================== -->
<section class="view" id="view-ticket">
    <div style="padding:2.5rem 1rem;min-height:80vh;display:flex;align-items:center;justify-content:center;">
        <div class="ticket-card-pro" id="ticketBoardingCard" style="width:100%;">
            <!-- Header Ticket -->
            <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px dashed var(--border-subtle);padding-bottom:1.5rem;margin-bottom:1.5rem;">
                <div>
                    <span class="badge badge-ink" id="tkOrgBadge">Banque Horizon</span>
                    <h2 style="font-size:1.4rem;font-weight:800;color:var(--text-main);margin-top:6px;" id="tkServiceName">Service Caisse</h2>
                    <p class="small muted" id="tkEstablishmentName">Agence Dakar Plateau</p>
                </div>
                <div style="text-align:right;">
                    <span class="badge badge-emerald" id="tkStatusBadge"><span class="pulse-dot"></span> En attente</span>
                    <div style="font-size:0.75rem;color:var(--text-subtle);margin-top:4px;" id="tkCreatedAt">Aujourd'hui, 10:15</div>
                </div>
            </div>

            <!-- Huge Ticket Number -->
            <div style="text-align:center;margin:1.5rem 0;">
                <div style="font-size:0.8rem;text-transform:uppercase;font-weight:800;letter-spacing:0.08em;color:var(--text-subtle);">Numéro de passage</div>
                <div class="ticket-code-big" id="tkNumber">C42</div>
                <div style="font-size:0.85rem;color:var(--text-subtle);margin-top:6px;">
                    Code de suivi : <strong class="mono" id="tkTrackingCode" style="color:var(--primary);letter-spacing:0.05em;">AYWA-C42-X7P</strong>
                    <button type="button" class="btn btn-ghost btn-sm" onclick="copyTrackingCode()" title="Copier le code" style="padding:2px 6px;">
                        <i class="ri-file-copy-line"></i>
                    </button>
                </div>
            </div>

            <!-- Position & Metrics Grid -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;background:#FAF8F5;border:1px solid var(--border-subtle);border-radius:16px;padding:1rem;margin-bottom:1.5rem;text-align:center;">
                <div>
                    <div style="font-size:0.75rem;color:var(--text-subtle);font-weight:700;text-transform:uppercase;">Position dans la file</div>
                    <div style="font-family:var(--font-display);font-size:1.6rem;font-weight:800;color:var(--text-main);" id="tkPosition">2<span style="font-size:0.9rem;">ème</span></div>
                    <div class="small muted" id="tkAheadCount">1 personne devant vous</div>
                </div>
                <div style="border-left:1px solid var(--border-subtle);">
                    <div style="font-size:0.75rem;color:var(--text-subtle);font-weight:700;text-transform:uppercase;">Temps estimé</div>
                    <div style="font-family:var(--font-display);font-size:1.6rem;font-weight:800;color:var(--emerald);" id="tkEstimatedWait">~15 min</div>
                    <div class="small muted">Mise à jour en direct</div>
                </div>
            </div>

            <!-- QR Code Box -->
            <div style="background:#FFFFFF;border:1.5px dashed var(--border-subtle);border-radius:16px;padding:1.25rem;text-align:center;margin-bottom:1.5rem;">
                <div style="display:inline-block;padding:10px;background:#FFFFFF;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                    <svg width="110" height="110" viewBox="0 0 100 100" fill="none">
                        <rect width="100" height="100" fill="white"/>
                        <rect x="10" y="10" width="25" height="25" rx="3" fill="#1A1F2E"/>
                        <rect x="15" y="15" width="15" height="15" fill="white"/>
                        <rect x="19" y="19" width="7" height="7" fill="#1A1F2E"/>
                        <rect x="65" y="10" width="25" height="25" rx="3" fill="#1A1F2E"/>
                        <rect x="70" y="15" width="15" height="15" fill="white"/>
                        <rect x="74" y="19" width="7" height="7" fill="#1A1F2E"/>
                        <rect x="10" y="65" width="25" height="25" rx="3" fill="#1A1F2E"/>
                        <rect x="15" y="70" width="15" height="15" fill="white"/>
                        <rect x="19" y="74" width="7" height="7" fill="#1A1F2E"/>
                        <circle cx="50" cy="50" r="10" fill="#FF6B5B"/>
                        <rect x="42" y="15" width="8" height="20" fill="#1A1F2E"/>
                        <rect x="45" y="70" width="15" height="8" fill="#1A1F2E"/>
                        <rect x="70" y="45" width="20" height="8" fill="#1A1F2E"/>
                    </svg>
                </div>
                <div class="small muted" style="margin-top:6px;">Présentez ce QR Code ou votre code à l'accueil pour valider votre arrivée.</div>
            </div>

            <!-- Actions Ticket -->
            <div style="display:flex;flex-direction:column;gap:10px;">
                <button type="button" class="btn btn-primary btn-lg w-full" id="btnCheckinTicket" onclick="markTicketPresent()">
                    <i class="ri-qr-scan-2-line mr-1"></i> Je suis arrivé(e) sur place (Check-in)
                </button>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <button type="button" class="btn btn-outline btn-sm" onclick="simulateCallNext()" style="color:var(--primary);border-color:var(--primary);">
                        <i class="ri-flashlight-line"></i> Simuler appel
                    </button>
                    <button type="button" class="btn btn-outline btn-sm" onclick="cancelCurrentTicket()" style="color:var(--rose);border-color:var(--slate-300);">
                        <i class="ri-close-circle-line"></i> Annuler le ticket
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     4. LOOKUP TICKET VIEW (RECHERCHE DE TICKET)
     ======================================================================== -->
<section class="view" id="view-track">
    <div class="state-scene" style="min-height:75vh;display:flex;align-items:center;justify-content:center;padding:2rem 1rem;">
        <div class="state-card" style="text-align:left;max-width:480px;width:100%;background:#FFFFFF;border:1px solid var(--border-subtle);border-radius:24px;padding:2.5rem;box-shadow:var(--sh-lg);">
            <div class="brand" style="justify-content:center;margin-bottom:1.5rem;">
                <div class="brand-mark">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                        <path d="M4 16 C8 8, 16 8, 20 16" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                        <circle cx="12" cy="8" r="2" fill="#FF6B5B"/>
                    </svg>
                </div>
                <div class="brand-name">aywa<span class="brand-period">.</span></div>
            </div>
            <h2 style="font-size:1.6rem;font-weight:800;color:var(--text-main);text-align:center;margin-bottom:6px;">Retrouver mon ticket</h2>
            <p class="muted" style="text-align:center;margin-bottom:1.75rem;font-size:0.9rem;">Saisissez votre code unique de suivi reçu lors de votre inscription.</p>
            
            <div class="field" style="margin-bottom:1.5rem;">
                <label class="font-bold small" style="display:block;margin-bottom:6px;">Code de suivi</label>
                <input type="text" class="input mono" id="trackCodeInput" placeholder="AYWA-C42-X7P" style="text-transform:uppercase;letter-spacing:0.1em;text-align:center;font-size:1.2rem;font-weight:800;" onkeyup="if(event.key==='Enter')lookupTicket()">
                <div style="margin-top:10px;display:flex;gap:6px;align-items:center;justify-content:center;flex-wrap:wrap;">
                    <span style="font-size:0.75rem;color:var(--text-subtle);">Suggestions test :</span>
                    <button type="button" class="btn btn-sm btn-ghost" onclick="fillTrackCode('AYWA-C42-X7P')" style="font-size:0.75rem;padding:2px 8px;background:#FAF8F5;">C42</button>
                    <button type="button" class="btn btn-sm btn-ghost" onclick="fillTrackCode('AYWA-C43-K9L')" style="font-size:0.75rem;padding:2px 8px;background:#FAF8F5;">C43</button>
                    <button type="button" class="btn btn-sm btn-ghost" onclick="fillTrackCode('AYWA-C44-M3Q')" style="font-size:0.75rem;padding:2px 8px;background:#FAF8F5;">C44</button>
                </div>
            </div>

            <button type="button" class="btn btn-primary btn-block btn-lg" onclick="lookupTicket()">
                Accéder à mon ticket <i class="ri-arrow-right-line ml-1"></i>
            </button>
            <button type="button" class="btn btn-ghost btn-block mt-3" onclick="navigate('landing')">
                ← Retour à l'accueil
            </button>
        </div>
    </div>
</section>

<!-- ========================================================================
     5. AGENT SPACE VIEW (ESPACE GUICHET - AMADOU DIALLO)
     ======================================================================== -->
<section class="view" id="view-agent">
    <div class="space-hero">
        <div class="container space-hero-inner">
            <div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <span class="badge badge-emerald"><span class="pulse-dot"></span> Guichet Ouvert</span>
                    <span class="small muted">Portail Opérationnel Guichet</span>
                </div>
                <h1 style="font-size:1.85rem;font-weight:800;color:var(--text-main);margin-top:4px;">
                    Amadou Diallo · <span style="color:var(--primary);">Guichet 3</span>
                </h1>
                <p class="small muted">Banque Horizon — Agence Dakar Plateau (Service Caisse)</p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <button type="button" class="btn btn-outline btn-sm" onclick="switchSpace('waiting_room')">
                    <i class="ri-tv-line mr-1"></i> Voir Écran TV
                </button>
                <a href="{{ url('/agent/tickets') }}" class="btn btn-primary btn-sm" target="_blank">
                    Ouvrir Portail Agent complet <i class="ri-external-link-line ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="container pb-12">
        <!-- KPIs Agent -->
        <div class="space-kpi-grid">
            <div class="space-kpi-card">
                <div class="kpi-label">Tickets en attente</div>
                <div class="kpi-value" id="agentWaitingCount">3</div>
                <div class="kpi-sub">File active : Caisse</div>
            </div>
            <div class="space-kpi-card">
                <div class="kpi-label">Servis aujourd'hui</div>
                <div class="kpi-value" id="agentServedCount">14</div>
                <div class="kpi-sub">Moyenne : 8 min / ticket</div>
            </div>
            <div class="space-kpi-card">
                <div class="kpi-label">Statut du Guichet</div>
                <div class="kpi-value" style="font-size:1.4rem;color:var(--emerald);" id="agentCounterStatus">Disponible</div>
                <div class="kpi-sub">Prêt pour le prochain usager</div>
            </div>
        </div>

        <!-- Ticket actif au guichet -->
        <div class="agent-counter-box">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;border-bottom:1px solid var(--border-subtle);padding-bottom:1rem;margin-bottom:1.5rem;">
                <div>
                    <span style="font-size:0.75rem;font-weight:800;text-transform:uppercase;color:var(--text-subtle);">Action Guichet</span>
                    <h2 style="font-size:1.35rem;font-weight:800;">Ticket actuellement appelé / en traitement</h2>
                </div>
                <div id="agentActiveBadge">
                    <span class="badge badge-coral">Aucun ticket en cours</span>
                </div>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;">
                <div style="display:flex;align-items:center;gap:24px;">
                    <div style="font-family:var(--font-display);font-size:4rem;font-weight:900;color:var(--primary);line-height:1;" id="agentCurrentNumber">—</div>
                    <div>
                        <div style="font-size:1.15rem;font-weight:700;" id="agentCurrentClient">En attente d'appel</div>
                        <div class="small muted" id="agentCurrentTrackingCode">Cliquez sur « Appeler le ticket suivant »</div>
                        <div class="small" style="color:var(--emerald);margin-top:4px;" id="agentCurrentTiming">Guichet 3</div>
                    </div>
                </div>

                <!-- Boutons d'action agent -->
                <div class="agent-action-buttons">
                    <button type="button" class="btn-agent-call" id="btnAgentCallNext" onclick="agentCallNext()">
                        <i class="ri-megaphone-line"></i> Appeler le suivant
                    </button>
                    <button type="button" class="btn-agent-action" id="btnAgentStart" onclick="agentStartServing()" disabled>
                        <i class="ri-play-circle-line" style="color:var(--emerald);"></i> Démarrer service
                    </button>
                    <button type="button" class="btn-agent-action" id="btnAgentComplete" onclick="agentCompleteServing()" disabled>
                        <i class="ri-check-double-line" style="color:var(--secondary);"></i> Terminer service
                    </button>
                    <button type="button" class="btn-agent-action" id="btnAgentAbsent" onclick="agentMarkAbsent()" disabled style="color:var(--rose);">
                        <i class="ri-user-unfollow-line"></i> Absent
                    </button>
                </div>
            </div>
        </div>

        <!-- File d'attente en temps réel -->
        <div class="aywa-table-card">
            <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--border-subtle);display:flex;justify-content:space-between;align-items:center;">
                <h3 style="font-size:1.1rem;font-weight:700;">File d'attente active — Service Caisse</h3>
                <span class="badge badge-ink" id="agentQueueBadge">3 personnes</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="aywa-table">
                    <thead>
                        <tr>
                            <th>N° Ticket</th>
                            <th>Code Suivi</th>
                            <th>Source</th>
                            <th>Canal</th>
                            <th>Statut</th>
                            <th>Arrivée</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="agentQueueTableBody">
                        <!-- Généré dynamiquement en JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     6. HOST SPACE VIEW (ESPACE HÔTE D'ACCUEIL - MARIAMA / FATOU)
     ======================================================================== -->
<section class="view" id="view-host">
    <div class="space-hero">
        <div class="container space-hero-inner">
            <div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <span class="badge badge-emerald"><span class="pulse-dot"></span> Borne & Accueil Actif</span>
                    <span class="small muted">Espace Hôte d'accueil & Borne physique</span>
                </div>
                <h1 style="font-size:1.85rem;font-weight:800;color:var(--text-main);margin-top:4px;">
                    Mariama Ba · <span style="color:var(--secondary);">Accueil & Borne</span>
                </h1>
                <p class="small muted">Banque Horizon — Agence Dakar Plateau</p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="{{ url('/host/tickets/create') }}" class="btn btn-primary btn-sm" target="_blank">
                    Portail Hôte complet <i class="ri-external-link-line ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="container pb-12">
        <div class="aywa-tabs">
            <button type="button" class="aywa-tab-btn active" id="tabBtnHostKiosk" onclick="switchHostTab('kiosk')">
                <i class="ri-printer-line mr-1"></i> Borne sur place (+ Créer Ticket)
            </button>
            <button type="button" class="aywa-tab-btn" id="tabBtnHostScan" onclick="switchHostTab('scan')">
                <i class="ri-qr-scan-2-line mr-1"></i> Scanner & Check-in d'arrivée
            </button>
        </div>

        <!-- Onglet 1 : Borne sur place -->
        <div id="hostTabKiosk" style="display:block;">
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(320px, 1fr));gap:24px;">
                <div class="card p-6" style="background:#FFFFFF;border:1px solid var(--border-subtle);border-radius:20px;box-shadow:var(--sh-md);">
                    <h3 style="font-size:1.25rem;font-weight:800;margin-bottom:4px;">Émettre un ticket sur place</h3>
                    <p class="small muted" style="margin-bottom:1.5rem;">Pour les usagers sans smartphone ou arrivant directement en agence.</p>

                    <form id="hostTicketForm" onsubmit="hostCreateTicket(event)">
                        <div class="field mb-4">
                            <label class="font-bold small" style="display:block;margin-bottom:6px;">Service demandé</label>
                            <select class="input" id="hostServiceSelect" required>
                                <option value="caisse">Caisse & Versements (C)</option>
                                <option value="ouverture">Ouverture de compte (O)</option>
                                <option value="conseiller">Conseiller clientèle (K)</option>
                            </select>
                        </div>

                        <div class="field mb-4">
                            <label class="font-bold small" style="display:block;margin-bottom:6px;">Nom de l'usager</label>
                            <input type="text" class="input" id="hostClientName" placeholder="Ex: Ibrahima Sow" required>
                        </div>

                        <div class="field mb-4">
                            <label class="font-bold small" style="display:block;margin-bottom:6px;">Canal de notification sur place</label>
                            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                                <label style="display:flex;align-items:center;gap:6px;font-size:0.85rem;cursor:pointer;padding:8px;border:1px solid var(--border-subtle);border-radius:10px;">
                                    <input type="radio" name="hostChannel" value="sms" checked onchange="toggleHostPhoneInput(true)"> SMS
                                </label>
                                <label style="display:flex;align-items:center;gap:6px;font-size:0.85rem;cursor:pointer;padding:8px;border:1px solid var(--border-subtle);border-radius:10px;">
                                    <input type="radio" name="hostChannel" value="whatsapp" onchange="toggleHostPhoneInput(true)"> WhatsApp
                                </label>
                                <label style="display:flex;align-items:center;gap:6px;font-size:0.85rem;cursor:pointer;padding:8px;border:1px solid var(--border-subtle);border-radius:10px;">
                                    <input type="radio" name="hostChannel" value="none" onchange="toggleHostPhoneInput(false)"> Papier
                                </label>
                            </div>
                        </div>

                        <div class="field mb-4" id="hostPhoneGroup">
                            <label class="font-bold small" style="display:block;margin-bottom:6px;">Numéro de téléphone (+221)</label>
                            <input type="tel" class="input" id="hostClientPhone" placeholder="+221 77 123 45 67">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            <i class="ri-printer-line mr-1"></i> Imprimer / Émettre le ticket
                        </button>
                    </form>
                </div>

                <!-- Dernier ticket émis à la borne -->
                <div class="card p-6" style="background:#FAF8F5;border:1px solid var(--border-subtle);border-radius:20px;display:flex;flex-direction:column;justify-content:space-between;">
                    <div>
                        <span class="badge badge-ink mb-2">Aperçu du ticket imprimé</span>
                        <div style="background:#FFFFFF;border:2px dashed var(--border-subtle);border-radius:16px;padding:1.5rem;text-align:center;margin-top:12px;">
                            <div style="font-size:0.8rem;font-weight:700;color:var(--text-subtle);">BANQUE HORIZON — DAKAR</div>
                            <div style="font-family:var(--font-display);font-size:3.5rem;font-weight:900;color:var(--primary);margin:10px 0;" id="hostPreviewNumber">C45</div>
                            <div style="font-weight:700;" id="hostPreviewService">Service Caisse</div>
                            <div class="mono small" id="hostPreviewCode" style="color:var(--slate-600);margin-top:4px;">AYWA-C45-P8Z</div>
                            <div style="font-size:0.75rem;color:var(--emerald);margin-top:8px;">★ Émis par Mariama Ba (Accueil)</div>
                        </div>
                    </div>
                    <div style="margin-top:1.5rem;text-align:center;">
                        <button type="button" class="btn btn-outline btn-sm" onclick="switchSpace('waiting_room')">
                            Surveiller l'écran salle d'attente →
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglet 2 : Scanner & Check-in -->
        <div id="hostTabScan" style="display:none;">
            <div class="card p-8" style="background:#FFFFFF;border:1px solid var(--border-subtle);border-radius:20px;max-width:540px;margin-inline:auto;box-shadow:var(--sh-md);">
                <div style="text-align:center;margin-bottom:1.5rem;">
                    <div style="width:52px;height:52px;border-radius:14px;background:var(--secondary-light);color:var(--secondary);display:inline-flex;align-items:center;justify-content:center;font-size:1.6rem;margin-bottom:10px;">
                        <i class="ri-qr-scan-2-line"></i>
                    </div>
                    <h3 style="font-size:1.4rem;font-weight:800;">Scanner / Valider une arrivée</h3>
                    <p class="small muted">Saisissez le code de suivi de l'usager ou scannez son QR code.</p>
                </div>

                <form onsubmit="hostProcessCheckin(event)">
                    <div class="field mb-4">
                        <label class="font-bold small" style="display:block;margin-bottom:6px;">Code de suivi usager</label>
                        <input type="text" class="input mono" id="hostCheckinCode" placeholder="AYWA-C42-X7P" style="text-transform:uppercase;letter-spacing:0.08em;text-align:center;font-size:1.2rem;font-weight:800;" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg" style="background:var(--secondary);">
                        <i class="ri-check-line mr-1"></i> Valider l'arrivée (Check-in)
                    </button>
                </form>

                <div id="hostCheckinAlert" style="display:none;margin-top:1.25rem;padding:12px;border-radius:12px;background:#ECFDF5;border:1px solid rgba(16,185,129,0.3);color:#065F46;font-size:0.9rem;">
                    <i class="ri-checkbox-circle-fill mr-1" style="color:var(--emerald);"></i> Usager enregistré avec succès ! Présence confirmée pour l'appel au guichet.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     7. ADMIN SPACE VIEW (SUPERVISION & AUDIT TRAIL)
     ======================================================================== -->
<section class="view" id="view-admin">
    <div class="space-hero">
        <div class="container space-hero-inner">
            <div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <span class="badge badge-emerald"><span class="pulse-dot"></span> Système Opérationnel</span>
                    <span class="small muted">Pilotage & Audit Trail National</span>
                </div>
                <h1 style="font-size:1.85rem;font-weight:800;color:var(--text-main);margin-top:4px;">
                    Supervision & Journal d'Audit
                </h1>
                <p class="small muted">Traçabilité complète des événements et conformité réglementaire</p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="{{ url('/admin/dashboard') }}" class="btn btn-outline btn-sm" target="_blank">
                    Tableau de bord <i class="ri-external-link-line ml-1"></i>
                </a>
                <a href="{{ url('/admin/audit') }}" class="btn btn-primary btn-sm" target="_blank">
                    Portail Audit complet <i class="ri-external-link-line ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="container pb-12">
        <!-- 4 KPIs Admin -->
        <div class="space-kpi-grid">
            <div class="space-kpi-card">
                <div class="kpi-label">Tickets totaux émis</div>
                <div class="kpi-value" id="adminTotalTickets">{{ $stats['total_today'] ?? 18 }}</div>
                <div class="kpi-sub">Aujourd'hui</div>
            </div>
            <div class="space-kpi-card">
                <div class="kpi-label">Temps moyen d'attente</div>
                <div class="kpi-value" style="color:var(--emerald);">12 min</div>
                <div class="kpi-sub">-60% par rapport à la file physique</div>
            </div>
            <div class="space-kpi-card">
                <div class="kpi-label">Guichets actifs</div>
                <div class="kpi-value">4 / 5</div>
                <div class="kpi-sub">Taux d'activité : 80%</div>
            </div>
            <div class="space-kpi-card">
                <div class="kpi-label">Taux de présence</div>
                <div class="kpi-value" style="color:var(--primary);">94.5%</div>
                <div class="kpi-sub">Absences : 5.5%</div>
            </div>
        </div>

        <!-- Journal d'Audit en direct -->
        <div class="aywa-table-card">
            <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--border-subtle);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                <div>
                    <h3 style="font-size:1.15rem;font-weight:800;">Journal d'Audit Trail en temps réel</h3>
                    <p class="small muted">Enregistrement immuable des actions usagers, hôtes, agents et système</p>
                </div>
                <button type="button" class="btn btn-outline btn-sm" onclick="refreshAuditTrail()">
                    <i class="ri-refresh-line mr-1"></i> Actualiser le flux
                </button>
            </div>
            <div style="overflow-x:auto;">
                <table class="aywa-table">
                    <thead>
                        <tr>
                            <th>Horodatage</th>
                            <th>Action / Événement</th>
                            <th>Opérateur</th>
                            <th>Détails & Données</th>
                            <th>Adresse IP / Client</th>
                        </tr>
                    </thead>
                    <tbody id="adminAuditTableBody">
                        <!-- Rempli dynamiquement en JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     8. WAITING ROOM TV VIEW (ÉCRAN TV SALLE D'ATTENTE)
     ======================================================================== -->
<section class="view" id="view-waiting-room">
    <div style="padding:1.5rem 1rem;min-height:90vh;display:flex;flex-direction:column;justify-content:center;">
        <div class="tv-screen-wrapper">
            <!-- Top bar TV -->
            <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(255,255,255,0.15);padding-bottom:1.25rem;margin-bottom:2rem;">
                <div style="display:flex;align-items:center;gap:14px;">
                    <div style="width:42px;height:42px;border-radius:12px;background:#FF6B5B;display:flex;align-items:center;justify-content:center;color:#FFFFFF;font-weight:900;font-size:1.4rem;">A</div>
                    <div>
                        <div style="font-size:1.35rem;font-weight:800;letter-spacing:-0.02em;">BANQUE HORIZON · DAKAR PLATEAU</div>
                        <div style="font-size:0.8rem;color:rgba(255,255,255,0.65);">Affichage officiel de la salle d'attente</div>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:16px;">
                    <button type="button" class="btn btn-sm" id="btnTvAudioToggle" onclick="toggleAudioChime()" style="background:rgba(255,255,255,0.15);color:#FFFFFF;border:none;border-radius:9999px;">
                        <i class="ri-volume-up-line" id="tvAudioIcon"></i> <span id="tvAudioLabel">Son : Activé</span>
                    </button>
                    <div style="font-family:var(--font-mono);font-size:1.8rem;font-weight:700;color:var(--primary);" id="tvLiveClock">10:24:00</div>
                    <button type="button" class="btn btn-sm" onclick="navigate('landing')" style="background:rgba(255,255,255,0.1);color:#FFFFFF;border:none;border-radius:9999px;">
                        <i class="ri-close-line"></i>
                    </button>
                </div>
            </div>

            <!-- Central Content TV -->
            <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:24px;margin-bottom:2rem;">
                <!-- Main Called Box -->
                <div class="tv-called-card">
                    <div style="display:inline-block;padding:6px 16px;border-radius:9999px;background:rgba(255,107,91,0.25);color:#FF6B5B;font-weight:800;font-size:0.95rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:10px;">
                        <span class="pulse-dot" style="background:#FF6B5B;display:inline-block;margin-right:6px;"></span> TICKET APPELÉ
                    </div>
                    <div class="tv-ticket-number" id="tvCalledNumber">C42</div>
                    <div style="font-size:1.85rem;font-weight:800;color:#FFFFFF;margin-top:4px;">
                        VEUILLEZ VOUS PRÉSENTER AU
                    </div>
                    <div style="font-size:2.5rem;font-weight:900;color:var(--emerald);margin-top:6px;" id="tvCalledCounter">
                        GUICHET 3
                    </div>
                    <div style="font-size:1.1rem;color:rgba(255,255,255,0.7);margin-top:8px;" id="tvCalledService">
                        Service Caisse & Versements
                    </div>
                </div>

                <!-- Prochains tickets -->
                <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:24px;padding:2rem;display:flex;flex-direction:column;justify-content:space-between;">
                    <div>
                        <div style="font-size:0.85rem;font-weight:800;text-transform:uppercase;letter-spacing:0.08em;color:rgba(255,255,255,0.6);margin-bottom:1rem;">
                            Prochains numéros
                        </div>
                        <div style="display:flex;flex-direction:column;gap:12px;" id="tvUpcomingTicketsList">
                            <!-- Rempli en JS -->
                        </div>
                    </div>

                    <div style="border-top:1px solid rgba(255,255,255,0.1);padding-top:1rem;margin-top:1rem;">
                        <div style="font-size:0.75rem;color:rgba(255,255,255,0.5);text-transform:uppercase;">Dernier ticket servi</div>
                        <div style="font-family:var(--font-display);font-size:1.4rem;font-weight:700;color:rgba(255,255,255,0.85);" id="tvLastServedNumber">C41 · Guichet 2</div>
                    </div>
                </div>
            </div>

            <!-- Ticker bar TV -->
            <div style="background:rgba(0,0,0,0.3);border-radius:14px;padding:12px 18px;display:flex;align-items:center;gap:12px;font-size:0.95rem;color:rgba(255,255,255,0.85);">
                <span class="badge" style="background:var(--primary);color:#FFFFFF;font-weight:800;">INFO</span>
                <marquee behavior="scroll" direction="left" scrollamount="6">
                    Bienvenue à la Banque Horizon. Veuillez surveiller l'écran et préparer vos pièces d'identité lors de l'appel de votre numéro au guichet. Prenez votre ticket en ligne sur AYWA.
                </marquee>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     9. STATE VIEWS (CALLED, LOST, SERVED, CANCELLED)
     ======================================================================== -->
<section class="view" id="view-called">
    <div class="state-scene called" style="min-height:75vh;display:flex;align-items:center;justify-content:center;padding:2rem 1rem;">
        <div class="state-card" style="text-align:center;max-width:500px;width:100%;background:#FFFFFF;border:2px solid var(--primary);border-radius:24px;padding:2.5rem;box-shadow:var(--sh-xl);">
            <div class="state-icon called" style="width:64px;height:64px;border-radius:50%;background:#FAF1EE;color:var(--primary);display:inline-flex;align-items:center;justify-content:center;font-size:2rem;margin-bottom:1rem;">
                <i class="ri-notification-3-fill"></i>
            </div>
            <h2 style="font-size:2.2rem;font-weight:900;color:var(--text-main);margin-bottom:6px;">C'est votre tour !</h2>
            <div class="state-num" id="calledNum" style="font-family:var(--font-display);font-size:4.5rem;font-weight:900;color:var(--primary);line-height:1;margin:12px 0;">C42</div>
            <p id="calledService" class="lead" style="font-weight:700;color:var(--text-main);margin-bottom:1rem;">Veuillez vous présenter au Guichet 3</p>
            
            <div class="countdown" id="calledCountdown" style="display:inline-flex;align-items:center;gap:6px;background:#FAF8F5;padding:8px 16px;border-radius:9999px;font-weight:700;color:var(--primary);margin-bottom:1.5rem;">
                <i class="ri-timer-line"></i>
                <span id="countdownText">5:00 pour vous présenter</span>
            </div>

            <div class="cluster" style="justify-content:center;gap:12px;">
                <button type="button" class="btn btn-primary btn-lg" onclick="markPresent()">
                    <i class="ri-check-line mr-1"></i> Je me présente au Guichet
                </button>
            </div>
        </div>
    </div>
</section>

<section class="view" id="view-lost">
    <div class="state-scene lost" style="min-height:75vh;display:flex;align-items:center;justify-content:center;padding:2rem 1rem;">
        <div class="state-card" style="text-align:center;max-width:500px;width:100%;background:#FFFFFF;border:1px solid var(--border-subtle);border-radius:24px;padding:2.5rem;box-shadow:var(--sh-lg);">
            <div class="state-icon lost" style="width:64px;height:64px;border-radius:50%;background:#FFF0EE;color:var(--rose);display:inline-flex;align-items:center;justify-content:center;font-size:2rem;margin-bottom:1rem;">
                <i class="ri-time-line"></i>
            </div>
            <h2 style="font-size:1.85rem;font-weight:800;color:var(--text-main);margin-bottom:6px;">Votre tour est passé</h2>
            <div class="state-num" id="lostNum" style="font-family:var(--font-display);font-size:3.5rem;font-weight:900;color:var(--slate-400);text-decoration:line-through;margin:10px 0;">C42</div>
            <p class="muted" style="margin-bottom:1.5rem;">Le délai d'attente s'est écoulé. Veuillez vous adresser à l'hôte d'accueil ou reprendre un nouveau ticket.</p>
            <div class="cluster" style="justify-content:center;gap:12px;">
                <button type="button" class="btn btn-primary btn-lg" onclick="navigate('orgs')">Reprendre un ticket</button>
                <button type="button" class="btn btn-ghost btn-lg" onclick="navigate('landing')">Retour à l'accueil</button>
            </div>
        </div>
    </div>
</section>

<section class="view" id="view-served">
    <div class="state-scene served" style="min-height:75vh;display:flex;align-items:center;justify-content:center;padding:2rem 1rem;">
        <div class="state-card" style="text-align:center;max-width:500px;width:100%;background:#FFFFFF;border:1px solid var(--border-subtle);border-radius:24px;padding:2.5rem;box-shadow:var(--sh-lg);">
            <div class="state-icon served" style="width:64px;height:64px;border-radius:50%;background:#ECFDF5;color:var(--emerald);display:inline-flex;align-items:center;justify-content:center;font-size:2.2rem;margin-bottom:1rem;">
                <i class="ri-checkbox-circle-fill"></i>
            </div>
            <h2 style="font-size:2rem;font-weight:800;color:var(--text-main);margin-bottom:6px;">Vous avez été servi !</h2>
            <div class="state-num" id="servedNum" style="font-family:var(--font-display);font-size:3.5rem;font-weight:900;color:var(--emerald);margin:10px 0;">C42</div>
            <p class="muted" style="margin-bottom:1.5rem;">Merci d'avoir fait confiance à AYWA pour réinventer votre attente. À très bientôt !</p>
            <button type="button" class="btn btn-primary btn-lg" onclick="navigate('landing')">Retour à l'accueil</button>
        </div>
    </div>
</section>

<section class="view" id="view-cancelled">
    <div class="state-scene" style="min-height:75vh;display:flex;align-items:center;justify-content:center;padding:2rem 1rem;">
        <div class="state-card" style="text-align:center;max-width:500px;width:100%;background:#FFFFFF;border:1px solid var(--border-subtle);border-radius:24px;padding:2.5rem;box-shadow:var(--sh-lg);">
            <div class="state-icon lost" style="width:64px;height:64px;border-radius:50%;background:#FFF0EE;color:var(--rose);display:inline-flex;align-items:center;justify-content:center;font-size:2rem;margin-bottom:1rem;">
                <i class="ri-close-line"></i>
            </div>
            <h2 style="font-size:1.85rem;font-weight:800;color:var(--text-main);margin-bottom:6px;">Ticket annulé</h2>
            <div class="state-num" id="cancelledNum" style="font-family:var(--font-display);font-size:3.5rem;font-weight:900;color:var(--slate-400);text-decoration:line-through;margin:10px 0;">C42</div>
            <p class="muted" style="margin-bottom:1.5rem;">Votre place a été libérée pour les usagers suivants. Vous pouvez réserver un nouveau ticket à tout moment.</p>
            <div class="cluster" style="justify-content:center;gap:12px;">
                <button type="button" class="btn btn-primary btn-lg" onclick="navigate('orgs')">Trouver un service</button>
                <button type="button" class="btn btn-ghost btn-lg" onclick="navigate('landing')">Retour à l'accueil</button>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================
     MODAL RAPIDE : PRENDRE UN TICKET DIGITAL (USAGER)
     ======================================================================== -->
<div class="modal-backdrop" id="takeTicketModal" onclick="if(event.target===this)closeTakeTicketModal()">
    <div class="modal-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:1.25rem;">
            <div>
                <span class="badge badge-ink" id="modalOrgLabel">Banque Horizon</span>
                <h3 style="font-size:1.4rem;font-weight:800;color:var(--text-main);margin-top:4px;">Prendre un ticket digital</h3>
                <p class="small muted">Rejoignez la file en temps réel et recevez vos alertes.</p>
            </div>
            <button type="button" class="btn btn-ghost btn-sm" onclick="closeTakeTicketModal()" style="font-size:1.2rem;padding:4px 8px;">
                <i class="ri-close-line"></i>
            </button>
        </div>

        <form id="takeTicketForm" onsubmit="submitCreateTicket(event)">
            <input type="hidden" id="modalQueueId" value="{{ $activeQueue ? $activeQueue->id : '' }}">
            
            <div class="field mb-4">
                <label class="font-bold small" style="display:block;margin-bottom:6px;">Service souhaité</label>
                <select class="input" id="modalServiceSelect" required>
                    <option value="caisse">Caisse & Versements (C) — ~15 min d'attente</option>
                    <option value="ouverture">Ouverture de compte (O) — ~25 min</option>
                    <option value="conseiller">Conseiller clientèle (K) — ~20 min</option>
                </select>
            </div>

            <div class="field mb-4">
                <label class="font-bold small" style="display:block;margin-bottom:6px;">Votre Nom / Prénom</label>
                <input type="text" class="input" id="modalUserName" placeholder="Ex: Moussa Diop" required>
            </div>

            <div class="field mb-4">
                <label class="font-bold small" style="display:block;margin-bottom:6px;">Canal de notification souhaité</label>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                    <label style="display:flex;align-items:center;gap:6px;font-size:0.85rem;cursor:pointer;padding:8px;border:1px solid var(--border-subtle);border-radius:10px;">
                        <input type="radio" name="modalChannel" value="sms" checked onchange="updateModalDestinationField('sms')"> SMS
                    </label>
                    <label style="display:flex;align-items:center;gap:6px;font-size:0.85rem;cursor:pointer;padding:8px;border:1px solid var(--border-subtle);border-radius:10px;">
                        <input type="radio" name="modalChannel" value="whatsapp" onchange="updateModalDestinationField('whatsapp')"> WhatsApp
                    </label>
                    <label style="display:flex;align-items:center;gap:6px;font-size:0.85rem;cursor:pointer;padding:8px;border:1px solid var(--border-subtle);border-radius:10px;">
                        <input type="radio" name="modalChannel" value="email" onchange="updateModalDestinationField('email')"> Email
                    </label>
                </div>
            </div>

            <div class="field mb-4" id="modalDestinationGroup">
                <label class="font-bold small" id="modalDestinationLabel" style="display:block;margin-bottom:6px;">Numéro de téléphone (+221)</label>
                <input type="text" class="input" id="modalDestinationInput" placeholder="+221 77 000 00 00" required>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-top:1.5rem;">
                <button type="button" class="btn btn-ghost" onclick="closeTakeTicketModal()">Annuler</button>
                <button type="submit" class="btn btn-primary btn-lg" id="btnSubmitTicket">
                    Confirmer et obtenir mon ticket <i class="ri-arrow-right-line ml-1"></i>
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
/**
 * ============================================================================
 * AYWA MASTER TEST HARNESS & INTERACTIVE STATE ENGINE
 * Conforme au cahier des charges AYWA et au prototype Netlify
 * ============================================================================
 */

// Données initiales injectées depuis le backend Laravel
const INITIAL_QUEUE = {!! json_encode($queueData) !!};

const INITIAL_TICKETS = [
    {
        number: 'C42',
        tracking_code: 'AYWA-C42-X7P',
        source: 'online',
        channel: 'email',
        destination: 'usager42@example.sn',
        client_name: 'Usager Web (Awa)',
        status: 'waiting',
        joined_at: 'Il y a 25 min'
    },
    {
        number: 'C43',
        tracking_code: 'AYWA-C43-K9L',
        source: 'onsite',
        channel: 'sms',
        destination: '+221770000043',
        client_name: 'Ibrahima Sow (Borne)',
        status: 'waiting',
        joined_at: 'Il y a 18 min'
    },
    {
        number: 'C44',
        tracking_code: 'AYWA-C44-M3Q',
        source: 'online',
        channel: 'none',
        destination: null,
        client_name: 'Usager Web (Direct)',
        status: 'waiting',
        joined_at: 'Il y a 8 min'
    }
];

const INITIAL_AUDITS = [
    {
        time: '10:20:15',
        action: 'ticket_created',
        action_label: 'Ticket Créé',
        operator: 'Usager Web',
        details: 'Ticket en ligne C44 (AYWA-C44-M3Q) émis dans file Caisse',
        ip: '196.207.24.18'
    },
    {
        time: '10:14:40',
        action: 'ticket_onsite',
        action_label: 'Borne Accueil',
        operator: 'Mariama Ba (Hôte)',
        details: 'Ticket sur place C43 émis à l\'accueil pour Ibrahima (Canal SMS)',
        ip: '10.0.1.4 (Borne 1)'
    },
    {
        time: '10:05:02',
        action: 'ticket_created',
        action_label: 'Ticket Créé',
        operator: 'Usager Web',
        details: 'Ticket en ligne C42 (AYWA-C42-X7P) émis dans file Caisse',
        ip: '196.207.24.12'
    },
    {
        time: '09:58:30',
        action: 'ticket_completed',
        action_label: 'Service Terminé',
        operator: 'Amadou Diallo (Agent)',
        details: 'Ticket C41 terminé avec succès au Guichet 3',
        ip: '10.0.1.12 (Guichet 3)'
    }
];

// État global de l'application cliente
let appState = {
    currentView: 'landing',
    audioEnabled: true,
    tickets: [...INITIAL_TICKETS],
    audits: [...INITIAL_AUDITS],
    activeTicket: null,      // Ticket suivi par l'usager
    servingTicket: null,     // Ticket actuellement appelé au guichet
    lastServedNumber: 'C41',
    nextSequence: 45
};

// Synthétiseur audio Web Audio API pour chime acoustique
let audioCtx = null;
function playChime() {
    if (!appState.audioEnabled) return;
    try {
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        if (!audioCtx) audioCtx = new AudioContext();
        if (audioCtx.state === 'suspended') audioCtx.resume();

        const now = audioCtx.currentTime;
        // Bip 1 (note haute: Ré 587Hz)
        const osc1 = audioCtx.createOscillator();
        const gain1 = audioCtx.createGain();
        osc1.type = 'sine';
        osc1.frequency.setValueAtTime(587.33, now);
        gain1.gain.setValueAtTime(0.2, now);
        gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.45);
        osc1.connect(gain1);
        gain1.connect(audioCtx.destination);
        osc1.start(now);
        osc1.stop(now + 0.5);

        // Bip 2 (note basse: La 440Hz)
        const osc2 = audioCtx.createOscillator();
        const gain2 = audioCtx.createGain();
        osc2.type = 'sine';
        osc2.frequency.setValueAtTime(440, now + 0.25);
        gain2.gain.setValueAtTime(0.25, now + 0.25);
        gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.8);
        osc2.connect(gain2);
        gain2.connect(audioCtx.destination);
        osc2.start(now + 0.25);
        osc2.stop(now + 0.85);
    } catch (e) {
        console.warn('Audio chime unsupported or blocked:', e);
    }
}

function toggleAudioChime() {
    appState.audioEnabled = !appState.audioEnabled;
    const label = document.getElementById('tvAudioLabel');
    const icon = document.getElementById('tvAudioIcon');
    if (label) label.innerText = appState.audioEnabled ? 'Son : Activé' : 'Son : Muet';
    if (icon) icon.className = appState.audioEnabled ? 'ri-volume-up-line' : 'ri-volume-mute-line';
}

/**
 * Navigation SPA fluide entre les différentes vues
 */
function navigate(viewName, params = {}) {
    appState.currentView = viewName;
    document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));

    const targetView = document.getElementById('view-' + viewName);
    if (targetView) {
        targetView.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Mise à jour visuelle des liens de la topbar
    document.getElementById('navHomeLink')?.classList.toggle('active', viewName === 'landing');
    document.getElementById('navOrgsLink')?.classList.toggle('active', viewName === 'orgs');
    document.getElementById('navTrackLink')?.classList.toggle('active', ['track', 'ticket'].includes(viewName));

    const espacesLabel = document.getElementById('espacesCurrentLabel');
    if (espacesLabel) {
        if (viewName === 'agent') espacesLabel.innerText = 'Guichet 3 (Amadou)';
        else if (viewName === 'host') espacesLabel.innerText = 'Accueil (Mariama)';
        else if (viewName === 'admin') espacesLabel.innerText = 'Admin (Audit)';
        else if (viewName === 'waiting_room') espacesLabel.innerText = 'Écran TV Salle';
        else espacesLabel.innerText = 'Espaces Métier';
    }

    // Actions spécifiques au chargement de vue
    if (viewName === 'waiting_room') {
        renderWaitingRoom();
    } else if (viewName === 'agent') {
        renderAgentSpace();
    } else if (viewName === 'admin') {
        renderAdminAudit();
    } else if (viewName === 'ticket') {
        renderTicketBoarding();
    }
}
window.navigate = navigate;

/**
 * Basculement des espaces professionnels
 */
function switchSpace(spaceKey) {
    if (spaceKey === 'agent') navigate('agent');
    else if (spaceKey === 'host') navigate('host');
    else if (spaceKey === 'admin') navigate('admin');
    else if (spaceKey === 'waiting_room') navigate('waiting_room');
}
window.switchSpace = switchSpace;

/**
 * Filtres pour le catalogue des organisations
 */
function filterCategory(cat, btn) {
    document.querySelectorAll('.chip-filter').forEach(b => {
        b.classList.remove('btn-primary', 'active');
        b.classList.add('btn-outline');
    });
    if (btn) {
        btn.classList.add('btn-primary', 'active');
        btn.classList.remove('btn-outline');
    }

    const cards = document.querySelectorAll('.org-item-card');
    cards.forEach(c => {
        if (cat === 'all' || c.dataset.category === cat) {
            c.style.display = 'block';
        } else {
            c.style.display = 'none';
        }
    });
}

function filterOrgs() {
    const q = document.getElementById('orgSearchInput')?.value.toLowerCase().trim() || '';
    const cards = document.querySelectorAll('.org-item-card');
    cards.forEach(c => {
        const name = c.dataset.name || '';
        const city = c.dataset.city || '';
        const cat = c.dataset.category || '';
        if (!q || name.includes(q) || city.includes(q) || cat.includes(q)) {
            c.style.display = 'block';
        } else {
            c.style.display = 'none';
        }
    });
}

/**
 * Gestion du Modal de Prise de Ticket
 */
function openTakeTicketModal(serviceId, orgId, orgName) {
    const modal = document.getElementById('takeTicketModal');
    if (modal) {
        if (orgName) {
            const orgBadge = document.getElementById('modalOrgLabel');
            if (orgBadge) orgBadge.innerText = orgName;
        }
        modal.classList.add('open');
    }
}
window.openTakeTicketModal = openTakeTicketModal;

function closeTakeTicketModal() {
    const modal = document.getElementById('takeTicketModal');
    if (modal) modal.classList.remove('open');
}
window.closeTakeTicketModal = closeTakeTicketModal;

function updateModalDestinationField(channel) {
    const lbl = document.getElementById('modalDestinationLabel');
    const input = document.getElementById('modalDestinationInput');
    if (!lbl || !input) return;

    if (channel === 'email') {
        lbl.innerText = 'Adresse e-mail';
        input.type = 'email';
        input.placeholder = 'vous@exemple.sn';
    } else {
        lbl.innerText = 'Numéro de téléphone (+221)';
        input.type = 'tel';
        input.placeholder = '+221 77 000 00 00';
    }
}

/**
 * Création de ticket en ligne
 */
async function submitCreateTicket(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSubmitTicket');
    if (btn) btn.disabled = true;

    const userName = document.getElementById('modalUserName')?.value.trim() || 'Usager Web';
    const channel = document.querySelector('input[name="modalChannel"]:checked')?.value || 'sms';
    const destination = document.getElementById('modalDestinationInput')?.value.trim() || '+221 77 123 45 67';
    const serviceVal = document.getElementById('modalServiceSelect')?.value || 'caisse';

    const num = 'C' + appState.nextSequence++;
    const trackingCode = 'AYWA-' + num + '-' + Math.random().toString(36).substring(2, 5).toUpperCase();

    const newTicket = {
        number: num,
        tracking_code: trackingCode,
        source: 'online',
        channel: channel,
        destination: destination,
        client_name: userName,
        status: 'waiting',
        joined_at: 'À l\'instant'
    };

    // Tentative d'enregistrement API backend Laravel si disponible
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        fetch('/api/v1/tickets', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken || ''
            },
            body: JSON.stringify({
                service_id: INITIAL_QUEUE.id,
                source: 'online',
                channel: channel,
                destination: destination
            })
        }).catch(() => {});
    } catch (err) {}

    appState.tickets.push(newTicket);
    appState.activeTicket = newTicket;
    localStorage.setItem('aywa_active_ticket', JSON.stringify(newTicket));

    // Audit Log
    addAuditLog('ticket_created', 'Ticket Créé', userName, `Ticket digital ${num} (${trackingCode}) émis (Canal ${channel.toUpperCase()})`);

    closeTakeTicketModal();
    if (btn) btn.disabled = false;

    // Affichage direct du boarding pass
    navigate('ticket');
}

/**
 * Rendu du Boarding Pass Ticket
 */
function renderTicketBoarding() {
    const t = appState.activeTicket || appState.tickets[0];
    if (!t) return;

    document.getElementById('tkNumber').innerText = t.number;
    document.getElementById('tkTrackingCode').innerText = t.tracking_code;

    // Position dans la file
    const waitingList = appState.tickets.filter(x => x.status === 'waiting');
    const idx = waitingList.findIndex(x => x.number === t.number);
    const pos = idx >= 0 ? idx + 1 : 1;
    const ahead = Math.max(0, pos - 1);

    document.getElementById('tkPosition').innerHTML = pos + '<span style="font-size:0.9rem;">ème</span>';
    document.getElementById('tkAheadCount').innerText = ahead === 0 ? 'Vous êtes le prochain !' : ahead + ' personne(s) devant vous';
    document.getElementById('tkEstimatedWait').innerText = ahead === 0 ? '< 5 min' : `~${ahead * 8 + 5} min`;

    const statusBadge = document.getElementById('tkStatusBadge');
    if (statusBadge) {
        if (t.status === 'called') {
            statusBadge.className = 'badge badge-coral';
            statusBadge.innerHTML = '<span class="pulse-dot"></span> C\'est votre tour !';
        } else if (t.status === 'serving') {
            statusBadge.className = 'badge badge-emerald';
            statusBadge.innerHTML = '<span class="pulse-dot"></span> En cours de service';
        } else if (t.status === 'completed') {
            statusBadge.className = 'badge badge-ink';
            statusBadge.innerText = 'Servi';
        } else if (t.status === 'cancelled') {
            statusBadge.className = 'badge badge-rose';
            statusBadge.innerText = 'Annulé';
        } else {
            statusBadge.className = 'badge badge-emerald';
            statusBadge.innerHTML = '<span class="pulse-dot"></span> En attente';
        }
    }

    const dot = document.getElementById('navTicketDot');
    if (dot) dot.style.display = 'inline-block';
}

function copyTrackingCode() {
    const code = document.getElementById('tkTrackingCode')?.innerText;
    if (code) {
        navigator.clipboard?.writeText(code);
        alert('Code de suivi copié : ' + code);
    }
}

function markTicketPresent() {
    const t = appState.activeTicket || appState.tickets[0];
    if (!t) return;
    alert(`Arrivée confirmée pour le ticket ${t.number} (${t.tracking_code}) ! Vous êtes désormais enregistré comme présent en agence.`);
    addAuditLog('presence_confirmed', 'Check-in Usager', t.client_name || 'Usager', `Arrivée physique confirmée pour ticket ${t.number}`);
}

function cancelCurrentTicket() {
    const t = appState.activeTicket || appState.tickets[0];
    if (!t) return;
    if (!confirm(`Êtes-vous sûr de vouloir annuler votre ticket ${t.number} ? Votre place sera libérée.`)) return;

    t.status = 'cancelled';
    appState.tickets = appState.tickets.filter(x => x.number !== t.number);
    addAuditLog('ticket_cancelled', 'Ticket Annulé', t.client_name || 'Usager', `Ticket ${t.number} annulé par l'usager`);
    
    document.getElementById('cancelledNum').innerText = t.number;
    localStorage.removeItem('aywa_active_ticket');
    navigate('cancelled');
}

/**
 * Recherche de ticket par code
 */
function fillTrackCode(code) {
    const input = document.getElementById('trackCodeInput');
    if (input) input.value = code;
}

function lookupTicket() {
    const code = document.getElementById('trackCodeInput')?.value.trim().toUpperCase();
    if (!code) {
        alert('Veuillez saisir votre code de suivi.');
        return;
    }
    const found = appState.tickets.find(t => t.tracking_code === code || t.number === code);
    if (found) {
        appState.activeTicket = found;
        navigate('ticket');
    } else {
        alert(`Aucun ticket actif trouvé avec le code ${code}. Vérifiez votre saisie ou prenez un nouveau ticket.`);
    }
}

/**
 * Espace Guichet Agent
 */
function renderAgentSpace() {
    const waitingTickets = appState.tickets.filter(t => t.status === 'waiting');
    document.getElementById('agentWaitingCount').innerText = waitingTickets.length;
    document.getElementById('agentQueueBadge').innerText = waitingTickets.length + ' personne(s)';

    // Table d'attente
    const tbody = document.getElementById('agentQueueTableBody');
    if (tbody) {
        tbody.innerHTML = '';
        if (waitingTickets.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-6 muted">Aucun usager en attente dans la file.</td></tr>';
        } else {
            waitingTickets.forEach((t, i) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="font-bold" style="font-size:1.1rem;color:var(--primary);">${t.number}</td>
                    <td class="mono small">${t.tracking_code}</td>
                    <td><span class="badge ${t.source === 'onsite' ? 'badge-ink' : 'badge-emerald'}">${t.source === 'onsite' ? 'Borne' : 'Web'}</span></td>
                    <td class="small uppercase font-bold">${t.channel || 'Direct'}</td>
                    <td><span class="badge badge-emerald"><span class="pulse-dot"></span> En attente</span></td>
                    <td class="small muted">${t.joined_at}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline" onclick="agentCallSpecific('${t.number}')" style="padding:4px 10px;">
                            Appeler
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }
    }

    // Ticket en cours au guichet
    const serving = appState.servingTicket;
    const numEl = document.getElementById('agentCurrentNumber');
    const clientEl = document.getElementById('agentCurrentClient');
    const trackEl = document.getElementById('agentCurrentTrackingCode');
    const badgeEl = document.getElementById('agentActiveBadge');

    const btnStart = document.getElementById('btnAgentStart');
    const btnComp = document.getElementById('btnAgentComplete');
    const btnAbsent = document.getElementById('btnAgentAbsent');

    if (serving) {
        numEl.innerText = serving.number;
        clientEl.innerText = serving.client_name || 'Usager en cours';
        trackEl.innerText = 'Code de suivi : ' + serving.tracking_code;

        if (serving.status === 'called') {
            badgeEl.innerHTML = '<span class="badge badge-coral"><span class="pulse-dot"></span> Appelé au guichet</span>';
            if (btnStart) btnStart.disabled = false;
            if (btnComp) btnComp.disabled = true;
            if (btnAbsent) btnAbsent.disabled = false;
        } else if (serving.status === 'serving') {
            badgeEl.innerHTML = '<span class="badge badge-emerald"><span class="pulse-dot"></span> Service en cours</span>';
            if (btnStart) btnStart.disabled = true;
            if (btnComp) btnComp.disabled = false;
            if (btnAbsent) btnAbsent.disabled = false;
        }
    } else {
        numEl.innerText = '—';
        clientEl.innerText = 'Aucun ticket en traitement';
        trackEl.innerText = 'Cliquez sur « Appeler le ticket suivant »';
        badgeEl.innerHTML = '<span class="badge badge-ink">Guichet Disponible</span>';
        if (btnStart) btnStart.disabled = true;
        if (btnComp) btnComp.disabled = true;
        if (btnAbsent) btnAbsent.disabled = true;
    }
}

function agentCallNext() {
    const nextTicket = appState.tickets.find(t => t.status === 'waiting');
    if (!nextTicket) {
        alert('Aucun ticket en attente dans la file Caisse.');
        return;
    }
    agentCallSpecific(nextTicket.number);
}

function agentCallSpecific(ticketNumber) {
    const ticket = appState.tickets.find(t => t.number === ticketNumber);
    if (!ticket) return;

    ticket.status = 'called';
    appState.servingTicket = ticket;

    // Déclenchement du carillon sonore
    playChime();

    // Enregistrement de l'événement dans l'audit trail
    addAuditLog('ticket_called', 'Appel Guichet', 'Amadou Diallo (Agent)', `Ticket ${ticket.number} appelé au Guichet 3`);

    // Synchronisation avec l'écran TV et l'espace agent
    renderAgentSpace();
    renderWaitingRoom();

    // Si l'usager actif regarde son propre ticket
    if (appState.activeTicket && appState.activeTicket.number === ticket.number) {
        appState.activeTicket.status = 'called';
        document.getElementById('calledNum').innerText = ticket.number;
        navigate('called');
    }
}

function agentStartServing() {
    if (!appState.servingTicket) return;
    appState.servingTicket.status = 'serving';
    addAuditLog('ticket_serving', 'Début Service', 'Amadou Diallo (Agent)', `Prise en charge active du ticket ${appState.servingTicket.number}`);
    renderAgentSpace();
    renderWaitingRoom();
}

function agentCompleteServing() {
    if (!appState.servingTicket) return;
    const finished = appState.servingTicket;
    finished.status = 'completed';
    appState.lastServedNumber = finished.number;
    appState.servingTicket = null;
    appState.tickets = appState.tickets.filter(t => t.number !== finished.number);

    addAuditLog('ticket_completed', 'Service Terminé', 'Amadou Diallo (Agent)', `Prestation terminée pour ticket ${finished.number}`);
    renderAgentSpace();
    renderWaitingRoom();

    if (appState.activeTicket && appState.activeTicket.number === finished.number) {
        document.getElementById('servedNum').innerText = finished.number;
        navigate('served');
    }
}

function agentMarkAbsent() {
    if (!appState.servingTicket) return;
    const absent = appState.servingTicket;
    absent.status = 'absent';
    appState.servingTicket = null;
    appState.tickets = appState.tickets.filter(t => t.number !== absent.number);

    addAuditLog('ticket_absent', 'Usager Absent', 'Amadou Diallo (Agent)', `Ticket ${absent.number} marqué absent après délai`);
    renderAgentSpace();
    renderWaitingRoom();

    if (appState.activeTicket && appState.activeTicket.number === absent.number) {
        document.getElementById('lostNum').innerText = absent.number;
        navigate('lost');
    }
}

/**
 * Espace Hôte d'accueil
 */
function switchHostTab(tab) {
    document.getElementById('tabBtnHostKiosk')?.classList.toggle('active', tab === 'kiosk');
    document.getElementById('tabBtnHostScan')?.classList.toggle('active', tab === 'scan');
    document.getElementById('hostTabKiosk').style.display = tab === 'kiosk' ? 'block' : 'none';
    document.getElementById('hostTabScan').style.display = tab === 'scan' ? 'block' : 'none';
}

function toggleHostPhoneInput(show) {
    const grp = document.getElementById('hostPhoneGroup');
    if (grp) grp.style.display = show ? 'block' : 'none';
}

function hostCreateTicket(e) {
    e.preventDefault();
    const name = document.getElementById('hostClientName')?.value.trim() || 'Visiteur sur place';
    const channel = document.querySelector('input[name="hostChannel"]:checked')?.value || 'sms';
    const phone = document.getElementById('hostClientPhone')?.value.trim() || '+221 77 000 00 00';
    const srvName = document.getElementById('hostServiceSelect')?.options[document.getElementById('hostServiceSelect').selectedIndex]?.text || 'Caisse';

    const num = 'C' + appState.nextSequence++;
    const trackingCode = 'AYWA-' + num + '-' + Math.random().toString(36).substring(2, 5).toUpperCase();

    const newTicket = {
        number: num,
        tracking_code: trackingCode,
        source: 'onsite',
        channel: channel,
        destination: phone,
        client_name: name + ' (Sur place)',
        status: 'waiting',
        joined_at: 'À l\'instant'
    };

    appState.tickets.push(newTicket);
    document.getElementById('hostPreviewNumber').innerText = num;
    document.getElementById('hostPreviewService').innerText = srvName;
    document.getElementById('hostPreviewCode').innerText = trackingCode;

    addAuditLog('ticket_onsite', 'Borne Accueil', 'Mariama Ba (Hôte)', `Ticket sur place ${num} (${trackingCode}) émis pour ${name}`);
    alert(`Ticket ${num} émis avec succès pour ${name} !`);
    document.getElementById('hostTicketForm')?.reset();
    renderAgentSpace();
}

function hostProcessCheckin(e) {
    e.preventDefault();
    const code = document.getElementById('hostCheckinCode')?.value.trim().toUpperCase();
    const alertBox = document.getElementById('hostCheckinAlert');

    const ticket = appState.tickets.find(t => t.tracking_code === code || t.number === code);
    if (ticket) {
        if (alertBox) {
            alertBox.style.display = 'block';
            alertBox.innerHTML = `<i class="ri-checkbox-circle-fill mr-1" style="color:var(--emerald);"></i> Présence validée pour <strong>${ticket.client_name || ticket.number}</strong> (${ticket.number}). Prêt pour le guichet !`;
        }
        addAuditLog('presence_confirmed', 'Check-in Hôte', 'Mariama Ba (Hôte)', `Validation présence usager pour ticket ${ticket.number}`);
    } else {
        alert(`Le code ${code} n'a pas été trouvé.`);
    }
}

/**
 * Écran TV Salle d'Attente
 */
function renderWaitingRoom() {
    const serving = appState.servingTicket;
    const numEl = document.getElementById('tvCalledNumber');
    const counterEl = document.getElementById('tvCalledCounter');
    const srvEl = document.getElementById('tvCalledService');

    if (serving) {
        numEl.innerText = serving.number;
        counterEl.innerText = 'GUICHET 3';
        srvEl.innerText = 'Service Caisse & Versements';
    } else {
        numEl.innerText = appState.lastServedNumber;
        counterEl.innerText = 'GUICHET 3';
        srvEl.innerText = 'Dernier appel — Préparez vos numéros';
    }

    document.getElementById('tvLastServedNumber').innerText = `${appState.lastServedNumber} · Guichet 2`;

    // Liste des prochains numéros
    const upcomingContainer = document.getElementById('tvUpcomingTicketsList');
    if (upcomingContainer) {
        upcomingContainer.innerHTML = '';
        const waitList = appState.tickets.filter(t => t.status === 'waiting');
        if (waitList.length === 0) {
            upcomingContainer.innerHTML = '<div style="color:rgba(255,255,255,0.4);font-size:0.9rem;">Aucun ticket en attente</div>';
        } else {
            waitList.slice(0, 4).forEach((t, i) => {
                const item = document.createElement('div');
                item.style.cssText = 'display:flex;justify-content:space-between;align-items:center;background:rgba(255,255,255,0.06);padding:10px 14px;border-radius:12px;';
                item.innerHTML = `
                    <div style="font-family:var(--font-display);font-size:1.4rem;font-weight:800;color:#FFFFFF;">${t.number}</div>
                    <div style="font-size:0.8rem;color:rgba(255,255,255,0.65);">~${i * 8 + 5} min</div>
                `;
                upcomingContainer.appendChild(item);
            });
        }
    }
}

// Horloge temps réel de la TV
setInterval(() => {
    const clock = document.getElementById('tvLiveClock');
    if (clock) {
        const d = new Date();
        clock.innerText = d.toTimeString().split(' ')[0];
    }
}, 1000);

/**
 * Journal d'Audit Trail Admin
 */
function renderAdminAudit() {
    const tbody = document.getElementById('adminAuditTableBody');
    if (!tbody) return;
    tbody.innerHTML = '';

    appState.audits.forEach(a => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="mono small muted">${a.time}</td>
            <td><span class="badge ${getAuditBadgeClass(a.action)}">${a.action_label}</span></td>
            <td class="font-bold small">${a.operator}</td>
            <td class="small">${a.details}</td>
            <td class="mono small muted">${a.ip}</td>
        `;
        tbody.appendChild(tr);
    });
}

function getAuditBadgeClass(action) {
    if (action.includes('created')) return 'badge-emerald';
    if (action.includes('called')) return 'badge-coral';
    if (action.includes('serving')) return 'badge-ink';
    if (action.includes('completed')) return 'badge-emerald';
    if (action.includes('cancelled') || action.includes('absent')) return 'badge-rose';
    return 'badge-ink';
}

function addAuditLog(action, actionLabel, operator, details) {
    const d = new Date();
    const timeStr = d.toTimeString().split(' ')[0];
    const newEntry = {
        time: timeStr,
        action: action,
        action_label: actionLabel,
        operator: operator,
        details: details,
        ip: '10.0.1.' + Math.floor(Math.random() * 50 + 1)
    };
    appState.audits.unshift(newEntry);
    if (appState.audits.length > 25) appState.audits.pop();
    renderAdminAudit();
}

function refreshAuditTrail() {
    renderAdminAudit();
    alert('Flux du journal d\'audit actualisé.');
}

/**
 * Bouton Test Rapide : Simuler un appel en direct
 */
function simulateCallNext() {
    agentCallNext();
}
window.simulateCallNext = simulateCallNext;

/**
 * Initialisation au chargement de la page
 */
document.addEventListener('DOMContentLoaded', () => {
    // Vérification des paramètres d'URL (ex: ?view=agent_space ou ?simulate=1)
    const urlParams = new URLSearchParams(window.location.search);
    const viewParam = urlParams.get('view');
    const simulateParam = urlParams.get('simulate');

    // Récupération éventuelle du ticket stocké localement
    try {
        const saved = localStorage.getItem('aywa_active_ticket');
        if (saved) {
            appState.activeTicket = JSON.parse(saved);
            const dot = document.getElementById('navTicketDot');
            if (dot) dot.style.display = 'inline-block';
        }
    } catch (e) {}

    if (viewParam) {
        const clean = viewParam.replace('_space', '');
        navigate(clean);
    } else {
        renderAgentSpace();
        renderAdminAudit();
    }

    if (simulateParam === '1') {
        setTimeout(simulateCallNext, 500);
    }
});
</script>
@endpush
