@extends('layouts.app')

@section('title', 'AYWA — Votre tour approche. Le temps vous appartient.')
@section('topbar-class', 'topbar--overlay')

@section('content')

<!-- 1. LANDING VIEW (ACCUEIL & PRÉSENTATION AYWA) -->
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
                <a href="{{ url('/catalog') }}" class="landing-button landing-button-primary">
                    Trouver un service <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                </a>
                <a href="{{ url('/catalog') }}" class="landing-button landing-button-secondary">
                    Suivre mon ticket <i class="ri-arrow-right-line" aria-hidden="true"></i>
                </a>
            </div>
            <div class="landing-benefits" aria-label="Les avantages AYWA">
                <span><i class="ri-user-unfollow-line" aria-hidden="true"></i> Sans compte</span>
                <span><i class="ri-time-line" aria-hidden="true"></i> En temps réel</span>
                <span><i class="ri-smartphone-line" aria-hidden="true"></i> 100% digital</span>
            </div>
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
                    <p class="lead" style="text-align:left;margin-inline:0;">Que vous soyez au bureau, en train de faire vos courses ou dans les transports, AYWA garde votre place. La file avance, vous aussi.</p>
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
                    <a href="{{ url('/catalog') }}" class="btn btn-primary btn-lg mt-6">
                        Essayer maintenant <i class="ri-arrow-right-line ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- CALL TO ACTION FINAL -->
    <div class="section" style="background:var(--slate-950);color:var(--white);text-align:center;">
        <div class="container-narrow">
            <h2 class="display-lg" style="color:var(--white);margin-bottom:1rem;">Prêt à transformer l'expérience d'attente ?</h2>
            <p style="color:var(--slate-400);font-size:1.1rem;margin-bottom:2rem;">Aucune inscription requise pour les usagers. Juste un ticket, un code, et votre journée qui continue.</p>
            <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:12px;">
                <a href="{{ url('/catalog') }}" class="btn btn-primary btn-lg">Prendre un ticket</a>
                <a href="{{ url('/catalog') }}" class="btn btn-outline btn-lg" style="color:var(--white);border-color:var(--slate-700);">Suivre mon ticket</a>
            </div>
        </div>
    </div>
</section>

@endsection
