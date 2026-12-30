@extends('layouts.app')

@section('title', 'AYWA — Quittez la file. Gardez votre place.')
@section('description', "AYWA distribue votre ticket, suit votre rang en direct et vous prévient au bon moment. Sans compte, sans installation, dans tous les secteurs.")
@section('topbar', 'dark')

@section('content')
@php
  // Photographies d'illustration par secteur (banque d'images libre de droits).
  $photos = [
      'finance' => [
          'url' => 'https://images.pexels.com/photos/19893582/pexels-photo-19893582.jpeg?auto=compress&cs=tinysrgb&w=800&h=1000&fit=crop',
          'alt' => "Comptoir d'accueil moderne — photo achraf borkadi (Pexels)",
      ],
      'sante' => [
          'url' => 'https://images.pexels.com/photos/10829709/pexels-photo-10829709.jpeg?auto=compress&cs=tinysrgb&w=800&h=1000&fit=crop',
          'alt' => 'Salle attente lumineuse de clinique — photo Cecilia Castaño (Pexels)',
      ],
      'education' => [
          'url' => 'https://images.unsplash.com/photo-1576495199011-eb94736d05d6?crop=entropy&cs=srgb&fm=jpg&ixid=M3w3NTAwNDR8MHwxfHNlYXJjaHwxfHxoYWxsJTIwdW5pdmVyc2l0ZSUyMGV0dWRpYW50cyUyMGZpbGUlMjBhZG1pbmlzdHJhdGl2ZXxlbnwwfHx8fDE3OTExMjkzMDl8MA&ixlib=rb-4.1.0&q=85&w=800&h=1000&fit=crop',
          'alt' => 'Étudiants dans un hall universitaire — photo Wonderlane (Unsplash)',
      ],
      'public' => [
          'url' => 'https://images.pexels.com/photos/8465066/pexels-photo-8465066.jpeg?auto=compress&cs=tinysrgb&w=800&h=1000&fit=crop',
          'alt' => 'Agent recevant un usager au guichet — photo cottonbro studio (Pexels)',
      ],
  ];

  $photoFor = function (?string $sector) use ($photos): array {
      $s = mb_strtolower((string) $sector);

      return match (true) {
          (bool) preg_match('/banqu|financ|assur|micro|caisse/', $s) => $photos['finance'],
          (bool) preg_match('/sant|clin|h[ôo]pit|pharma|m[ée]dic/', $s) => $photos['sante'],
          (bool) preg_match('/[ée]duc|univ|[ée]col|formation|campus/', $s) => $photos['education'],
          default => $photos['public'],
      };
  };

@endphp

{{-- ================================================================= HÉRO ———— --}}
<section class="hero home-hero" data-media-gate>
  <div class="hero-media" data-kenburns>
    <img class="hero-poster" src="/assets/images/poster.jpeg" width="1344" height="768" alt="">
    <video class="hero-video" id="heroVideo" autoplay muted loop playsinline preload="metadata"
           poster="/assets/images/poster.jpeg">
      <source src="/assets/videos/hero.mp4" type="video/mp4">
    </video>
  </div>

  <div class="hero-scrim" aria-hidden="true"></div>
  <div class="hero-body">
    <div class="container home-hero-content">
      <div class="hero-copy home-hero-copy">
        <p class="hero-eyebrow"><span class="dot" aria-hidden="true"></span> AYWA · Gestion intelligente de file d’attente</p>
        <h1 class="hero-title" data-split>
          <span class="line-mask"><span class="line">Votre tour</span></span>
          <span class="line-mask"><span class="line"><span class="em">approche.</span></span></span>
        </h1>
        <p class="hero-desc">AYWA vous prévient au bon moment, où que vous soyez.</p>
        <div class="hero-cta">
          <a class="btn btn-signal btn-lg" href="{{ route('tickets.create') }}">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#ticket"></use></svg>
            Prendre un ticket
            <svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#arrow-right"></use></svg>
          </a>
          <button type="button" class="btn btn-glass btn-lg" onclick="openTrackModal()">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#search"></use></svg>
            Suivre mon ticket
          </button>
        </div>
      </div>
    </div>
  </div>

  <span class="home-hero-progress" aria-hidden="true"></span>

  <div class="hero-foot">
    <div class="container hero-foot-inner">
      <span>AYWA · Attendez moins. Vivez plus.</span>
      <span class="cluster u-gap-4">
        @if (auth()->check() && auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}">Administration</a>
        @elseif (auth()->check() && auth()->user()->isHost())
          <a href="{{ route('host.queue') }}">Espace Hôte</a>
        @elseif (auth()->check() && auth()->user()->isAgent())
          <a href="{{ route('agent.dashboard') }}">Espace Agent</a>
        @else
          <a href="{{ route('login') }}">Espace Hôte</a>
        @endif
      </span>
    </div>
  </div>
</section>

{{-- ========================================================== BANDE SECTEURS —— --}}
<div class="marquee strip" data-marquee>
  <div class="marquee-track">
    @foreach ($organizations as $org)
      <span class="strip-item">
        <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#landmark"></use></svg>
        {{ $org->name }}
        @if ($org->category_label || $org->category)
          <span class="tiny muted">· {{ $org->category_label ?: ucfirst($org->category) }}</span>
        @endif
      </span>
    @endforeach
  </div>
</div>

{{-- =========================================================== CINQ ÉTAPES —— --}}
<section class="section" id="concept">
  <div class="scene" aria-hidden="true">
    <svg class="scene-svg" viewBox="0 0 1440 220" fill="none" preserveAspectRatio="none">
      <path class="scene-arch" d="M-40 190 C 320 60, 760 230, 1480 70" />
      <path class="scene-path" d="M60 200 C 400 120, 700 190, 1080 90 C 1240 46, 1340 60, 1420 40" />
    </svg>
  </div>

  <div class="container">
    <div class="section-head">
      <span class="eyebrow">
        <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#activity"></use></svg>
        Parcours fluide
      </span>
      <h2 class="display-lg">Cinq étapes. Aucune minute debout.</h2>
      <p class="muted">Une file unique, deux portes d'entrée : en ligne depuis votre téléphone, ou à la borne tenue par l'hôte d'accueil.</p>
    </div>

    <div class="flow-steps" data-reveal-group>
      <article class="flow-step" data-reveal>
        <p class="flow-step-num">01</p>
        <span class="flow-step-icon"><svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#ticket-plus"></use></svg></span>
        <h3>Prenez</h3>
        <p>Choisissez l'établissement et le service. Votre numéro et votre code secret sont émis immédiatement.</p>
      </article>
      <article class="flow-step" data-reveal>
        <p class="flow-step-num">02</p>
        <span class="flow-step-icon"><svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#search"></use></svg></span>
        <h3>Suivez</h3>
        <p>Le lien de suivi affiche votre rang et le temps estimé, recalculés à chaque mouvement de la file.</p>
      </article>
      <article class="flow-step" data-reveal>
        <p class="flow-step-num">03</p>
        <span class="flow-step-icon"><svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#coffee"></use></svg></span>
        <h3>Vivez</h3>
        <p>Café, courses, bureau : votre position est garantie par la règle FIFO, en ligne comme sur place.</p>
      </article>
      <article class="flow-step" data-reveal>
        <p class="flow-step-num">04</p>
        <span class="flow-step-icon"><svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#bell"></use></svg></span>
        <h3>Recevez</h3>
        <p>Deux alertes vous préviennent : « préparez-vous », puis « c'est votre tour », sur le canal choisi.</p>
      </article>
      <article class="flow-step" data-reveal>
        <p class="flow-step-num">05</p>
        <span class="flow-step-icon"><svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#qr-code"></use></svg></span>
        <h3>Venez</h3>
        <p>Scannez votre QR code à l'accueil : l'hôte confirme votre présence et le guichet vous appelle.</p>
      </article>
    </div>
  </div>
</section>

{{-- ================================================ VIDÉO PILOTÉE PAR LE SCROLL --}}
<section class="section section-tight" id="distance">
  <div class="container scrub">
    <div class="scrub-media" data-media-gate>
      <video data-video-scrub muted playsinline preload="metadata" poster="/assets/images/poster.jpeg"
             width="1344" height="768" aria-hidden="true">
        <source src="/assets/videos/hero.mp4" type="video/mp4">
      </video>
    </div>

    <div class="scrub-steps">
      <div class="scrub-step" data-reveal>
        <p class="scrub-step-num">Le principe</p>
        <h3>La file avance sans vous faire attendre debout.</h3>
        <p>Le rang est une donnée partagée : l'agent appelle, la file défile, votre position se met à jour sur tous les canaux en même temps.</p>
      </div>
      <div class="scrub-step" data-reveal>
        <p class="scrub-step-num">L'estimation</p>
        <h3>Un temps calculé sur la vitesse réelle des guichets.</h3>
        <p>Chaque prise en charge terminée affine la moyenne du service. Vous ne voyez pas une estimation théorique, mais la cadence du jour.</p>
      </div>
      <div class="scrub-step" data-reveal>
        <p class="scrub-step-num">Le moment</p>
        <h3>Deux signaux, jamais plus.</h3>
        <p>Une alerte d'approche, une alerte d'appel, une annonce vocale au guichet. Entre les deux, rien ne vous sollicite.</p>
      </div>
    </div>
  </div>
</section>

{{-- ================================================================ SECTEURS —— --}}
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">
        <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#map-pin"></use></svg>
        Partout avec vous
      </span>
      <h2 class="display-lg">Là où il y a une file, il y a AYWA.</h2>
      <p class="muted">Banque, santé, éducation, service public : le même contrat, une file unique et traçable.</p>
    </div>

    @if ($organizations->isEmpty())
      <div class="empty surface">
        <span class="empty-icon"><svg class="icon icon-32" aria-hidden="true"><use href="/icons.svg#building-2"></use></svg></span>
        <h3>Aucune organisation ouverte pour le moment</h3>
        <p>Les établissements apparaîtront ici dès leur activation par un administrateur.</p>
      </div>
    @else
      <div class="orgs-grid" data-reveal-group>
        @foreach ($organizations as $org)
          @php
            $sectorName = $org->category_label ?: ucfirst($org->category);
            $photo = $photoFor($sectorName);
            $sites = $org->establishments->count();
            $organizationServices = $org->establishments->flatMap->services;
            $services = $organizationServices->count();
            $hasOpenService = $queuesAvailable && $organizationServices->contains(fn ($service) => $service->is_active
                && $service->queues->contains(fn ($queue) => $queue->date?->toDateString() === now('UTC')->toDateString() && $queue->isOpen()));
          @endphp
          <article class="org-card" data-reveal>
            <img src="{{ $photo['url'] }}" width="800" height="1000" loading="lazy" decoding="async" alt="{{ $photo['alt'] }}">
            <div class="org-card-content">
              <div class="org-card-top">
                <span class="org-card-cat">{{ $sectorName ?: 'Service' }}</span>
                <span class="org-card-status {{ $hasOpenService ? '' : 'closed' }}"><span class="dot" aria-hidden="true"></span> {{ $hasOpenService ? 'Ouvert' : 'Fermé' }}</span>
              </div>
              <div class="org-card-bottom">
                <h3>{{ $org->name }}</h3>
                <p class="org-card-loc">
                  <svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#building"></use></svg>
                  {{ $sites }} établissement{{ $sites > 1 ? 's' : '' }} · {{ $services }} service{{ $services > 1 ? 's' : '' }}
                </p>
                <div class="org-card-stats">
                  <div><strong>{{ $sites }}</strong><span>Sites</span></div>
                  <div><strong>{{ $services }}</strong><span>Services</span></div>
                </div>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    @endif

    <div class="u-center u-mt-12">
      <a class="btn btn-secondary" href="{{ route('catalog.index') }}">
        <svg class="icon icon-20" aria-hidden="true"><use href="/icons.svg#arrow-up-right"></use></svg>
        Voir tous les lieux et services
      </a>
    </div>
  </div>
</section>

{{-- ==================================================== VOIX & CANAUX D'ALERTE —— --}}
<section class="section" id="voix">
  <div class="container proof">
    <div>
      <span class="eyebrow">
        <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#radio"></use></svg>
        Prévention multicanale
      </span>
      <h2 class="display-lg u-mt-2">Votre canal, votre langue.</h2>
      <p class="lead u-mt-4">Vous choisissez comment être prévenu et dans quelle langue l'annonce est lue au guichet.</p>

      <div class="wa-list u-mt-8">
        <div class="wa-item">
          <span class="check"><svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#check"></use></svg></span>
          <div>
            <strong>E-mail, SMS ou WhatsApp</strong>
            <p>Un seul canal actif par ticket, modifiable depuis la page de suivi.</p>
          </div>
        </div>
        <div class="wa-item">
          <span class="check"><svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#check"></use></svg></span>
          <div>
            <strong>Annonces bilingues</strong>
            <p>Appel du ticket en français, en wolof ou en bilingue, avec le numéro du guichet.</p>
          </div>
        </div>
        <div class="wa-item">
          <span class="check"><svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#check"></use></svg></span>
          <div>
            <strong>Écran de salle d'attente</strong>
            <p>Chaque établissement dispose d'un lien d'affichage plein écran pour son hall.</p>
          </div>
        </div>
      </div>

      <div class="cluster u-mt-8">
        <span class="badge badge-ink"><svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#mail"></use></svg> E-mail</span>
        <span class="badge badge-ink"><svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#smartphone"></use></svg> SMS</span>
        <span class="badge badge-ink"><svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#message-square"></use></svg> WhatsApp</span>
        <span class="badge badge-ink"><svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#volume-x"></use></svg> Aucun</span>
      </div>
    </div>

    <div class="surface-dark" data-reveal="scale">
      <div class="stack u-gap-6">
        <div class="u-between">
          <span class="station-label">Appel en cours</span>
          <span class="badge badge-signal"><span class="dot" aria-hidden="true"></span> Guichet 2</span>
        </div>
        <p class="station-ticket hot">A42</p>
        <div class="waveform" aria-hidden="true">
          <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
        </div>
        <p class="station-service">« Ticket A42, présentez-vous au guichet 2. » — français &amp; wolof</p>
        <div class="station-timer">
          <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#timer"></use></svg>
          Délai de présentation 05:00
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ==================================================== RÔLES (PILE DE CARTES) —— --}}
<section class="section band-dark" data-spotlight>
  <span class="spotlight" aria-hidden="true"></span>
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">
        <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#users"></use></svg>
        Quatre espaces étanches
      </span>
      <h2 class="display-lg">Chaque profil ne voit que ce qui le concerne.</h2>
      <p class="muted">Aucune fuite entre organisations : un agent ne pilote que les files de son établissement.</p>
    </div>

    <div class="deck">
      <article class="deck-card">
        <span class="deck-icon"><svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#users"></use></svg></span>
        <div>
          <h3>Usager</h3>
          <p>Sans compte et sans installation : un numéro, un code de suivi, un lien en direct.</p>
          <ul>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> Ticket en ligne ou à la borne</li>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> Rang et temps estimé en direct</li>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> Annulation et report autonomes</li>
          </ul>
          <a class="deck-link" href="{{ route('tickets.create') }}">Prendre un ticket <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#arrow-right"></use></svg></a>
        </div>
      </article>

      <article class="deck-card">
        <span class="deck-icon"><svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#user-check"></use></svg></span>
        <div>
          <h3>Hôte d'accueil</h3>
          <p>Le point d'entrée physique : il émet les tickets sur place et valide les arrivées.</p>
          <ul>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> État de la file en lecture seule</li>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> Émission pour une personne présente</li>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> Scan du QR code d'accès</li>
          </ul>
          <a class="deck-link" href="{{ route('login') }}">Espace Hôte <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#arrow-right"></use></svg></a>
        </div>
      </article>

      <article class="deck-card">
        <span class="deck-icon"><svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#ticket"></use></svg></span>
        <div>
          <h3>Agent guichetier</h3>
          <p>Le pupitre d'appel : appeler, servir, terminer, marquer absent, rappeler.</p>
          <ul>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> File en direct et appel suivant</li>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> Statistiques du jour par service</li>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> Services, guichets, hôtes, seuils</li>
          </ul>
          <a class="deck-link" href="{{ route('login') }}">Poste guichetier <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#arrow-right"></use></svg></a>
        </div>
      </article>

      <article class="deck-card">
        <span class="deck-icon"><svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#shield-check"></use></svg></span>
        <div>
          <h3>Administrateur</h3>
          <p>Le pilotage de la plateforme et la preuve de conformité.</p>
          <ul>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> Vue globale des organisations</li>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> Journal d'audit horodaté</li>
            <li><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#check"></use></svg> Paramètres généraux et canaux</li>
          </ul>
          <a class="deck-link" href="{{ route('login') }}">Administration <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#arrow-right"></use></svg></a>
        </div>
      </article>
    </div>
  </div>
</section>

{{-- =============================================================== CTA FINAL —— --}}
<section class="section">
  <div class="container-narrow">
    <div class="card u-text-c" data-reveal="scale">
      <span class="eyebrow">
        <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#sparkles"></use></svg>
        Prêt en une minute
      </span>
      <h2 class="display-lg u-mt-2">Rejoignez la file sans y entrer.</h2>
      <p class="lead u-mt-4">Choisissez un établissement, obtenez votre numéro, suivez votre rang. Aucun compte à créer.</p>
      <div class="cluster u-center u-mt-8">
        <a class="btn btn-primary btn-lg" href="{{ route('tickets.create') }}">
          <svg class="icon icon-20" aria-hidden="true"><use href="/icons.svg#ticket-plus"></use></svg>
          Prendre un ticket
        </a>
        <a class="btn btn-secondary btn-lg" href="{{ route('catalog.index') }}">
          <svg class="icon icon-20" aria-hidden="true"><use href="/icons.svg#building-2"></use></svg>
          Parcourir les lieux
        </a>
      </div>
    </div>
  </div>
</section>
@endsection
