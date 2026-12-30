<!DOCTYPE html>
<html lang="fr" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>@yield('title', 'AYWA — Votre tour avance. Votre journée aussi.')</title>
  <meta name="description" content="@yield('description', 'AYWA : prenez un ticket, quittez la file physique, suivez votre rang en direct et revenez au bon moment. Sans compte, sans installation.')">
  <meta name="theme-color" content="#0F151D">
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
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">
  <link rel="stylesheet" href="/css/aywa.css?v={{ filemtime(public_path('css/aywa.css')) }}">

  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
  <script src="https://unpkg.com/lenis@1.3.4/dist/lenis.min.js" defer></script>
  <script src="/js/aywa-ui.js" defer></script>
  <script src="/js/aywa-motion.js" defer></script>
  @yield('styles')
  @stack('styles')
</head>
@php
  $topbarDark = trim($__env->yieldContent('topbar', 'light')) === 'dark';
  $isHomePage = request()->routeIs('home');
  $isPublicLogin = request()->routeIs('login');

  $spaceAction = null;
  if (auth()->check()) {
      $authUser = auth()->user();
      if ($authUser->isAdmin()) {
          $spaceAction = ['route' => 'admin.dashboard', 'label' => 'Administration', 'icon' => 'shield-check', 'btn' => 'btn-secondary'];
      } elseif ($authUser->isHost()) {
          $spaceAction = ['route' => 'host.queue', 'label' => 'Espace Hôte', 'icon' => 'user-check', 'btn' => 'btn-secondary'];
      } elseif ($authUser->isAgent()) {
          $spaceAction = ['route' => 'agent.dashboard', 'label' => 'Espace Agent', 'icon' => 'ticket', 'btn' => 'btn-primary'];
      }
  }
@endphp
<body class="{{ $isPublicLogin ? '' : 'has-bottom-nav' }}">
  <a class="skip-link" href="#contenu">Aller au contenu principal</a>

  <header class="topbar {{ $topbarDark ? '' : 'topbar-light' }} {{ $isHomePage ? 'topbar-home' : '' }}" id="topbar">
    <div class="topbar-inner">
      <a class="brand" href="{{ route('home') }}" aria-label="AYWA, retour à l'accueil">
        <span class="brand-mark" aria-hidden="true">A</span>
        <span class="brand-name">AYW<span class="accent">A</span></span>
        @if ($isPublicLogin)<span class="brand-tag">Pro</span>@endif
      </a>

      @if ($isHomePage)
        <nav class="nav-links home-nav hide-mobile" aria-label="Navigation principale">
          <a class="nav-item" href="#concept">Le concept</a>
          <a class="nav-item" href="#distance">À distance</a>
          <a class="nav-item" href="{{ route('catalog.index') }}">Catalogue</a>
          @if ($spaceAction)
            <a class="btn btn-glass btn-sm home-login-link" href="{{ route($spaceAction['route']) }}">
              <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#{{ $spaceAction['icon'] }}"></use></svg>
              {{ $spaceAction['label'] }}
            </a>
          @else
            <a class="btn btn-glass btn-sm home-login-link" href="{{ route('login') }}">
              <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#key-round"></use></svg>
              Connexion
            </a>
          @endif
        </nav>

        <div class="topbar-actions">
          <span class="lang-menu" id="langMenu">
            <button type="button" class="lang-trigger" onclick="toggleLangMenu(event)" aria-haspopup="true" aria-expanded="false">
              <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#volume-2"></use></svg>
              <span data-lang-current>Français</span>
              <svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#chevron-down"></use></svg>
            </button>
            <div class="lang-panel" role="menu" aria-label="Langue des annonces vocales">
              <button type="button" class="lang-option active" role="menuitem" data-lang="fr" onclick="chooseLanguage('fr', 'Français')"><span>Français</span><svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#check"></use></svg></button>
              <button type="button" class="lang-option" role="menuitem" data-lang="wo" onclick="chooseLanguage('wo', 'Wolof')"><span>Wolof</span><svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#check"></use></svg></button>
              <button type="button" class="lang-option" role="menuitem" data-lang="both" onclick="chooseLanguage('both', 'Bilingue')"><span>Bilingue</span><svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#check"></use></svg></button>
            </div>
          </span>
          <a class="btn btn-signal btn-sm home-header-cta" href="{{ route('tickets.create') }}">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#ticket"></use></svg>
            Prendre un ticket
          </a>
        </div>
      @elseif ($isPublicLogin)
        <a class="btn btn-ghost btn-sm public-login-return" href="{{ route('home') }}">
          <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#arrow-left"></use></svg>
          Retour au site public
        </a>
      @else
      <nav class="nav-links public-primary-nav hide-mobile" aria-label="Navigation principale">
        <a class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Accueil</a>
        <a class="nav-item {{ request()->routeIs('catalog.index') ? 'active' : '' }}" href="{{ route('catalog.index') }}" @if (request()->routeIs('catalog.index')) aria-current="page" @endif>Catalogue</a>
        <a class="nav-item {{ request()->routeIs('tickets.create') ? 'active' : '' }}" href="{{ route('tickets.create') }}" @if (request()->routeIs('tickets.create')) aria-current="page" @endif>Prendre un ticket</a>
        <button type="button" class="nav-item" onclick="openTrackModal()">Suivre mon ticket</button>

        <span class="lang-menu" id="langMenu">
          <button type="button" class="lang-trigger" onclick="toggleLangMenu(event)" aria-haspopup="true">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#languages"></use></svg>
            <span data-lang-current>Français</span>
            <svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#chevron-down"></use></svg>
          </button>
          <div class="lang-panel" role="menu" aria-label="Langue des annonces vocales">
            <button type="button" class="lang-option active" role="menuitem" data-lang="fr" onclick="chooseLanguage('fr', 'Français')">
              <span>Français</span>
              <svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#check"></use></svg>
            </button>
            <button type="button" class="lang-option" role="menuitem" data-lang="wo" onclick="chooseLanguage('wo', 'Wolof')">
              <span>Wolof</span>
              <svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#check"></use></svg>
            </button>
            <button type="button" class="lang-option" role="menuitem" data-lang="both" onclick="chooseLanguage('both', 'Bilingue')">
              <span>Bilingue</span>
              <svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#check"></use></svg>
            </button>
          </div>
        </span>

        <button type="button" class="btn btn-ghost btn-icon sound-toggle" data-action="toggle-sound" aria-pressed="false" title="Activer ou couper les carillons d'appel">
          <span class="u-sr-only" data-sound-label>Notifications sonores actives</span>
          <svg class="icon" data-icon="on" aria-hidden="true"><use href="/icons.svg#volume-2"></use></svg>
          <svg class="icon" data-icon="off" aria-hidden="true"><use href="/icons.svg#volume-x"></use></svg>
        </button>

        @if ($spaceAction)
          <a class="btn {{ $spaceAction['btn'] }} btn-sm" href="{{ route($spaceAction['route']) }}">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#{{ $spaceAction['icon'] }}"></use></svg>
            {{ $spaceAction['label'] }}
          </a>
        @else
          <a class="btn btn-primary btn-sm" href="{{ route('login') }}">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#briefcase"></use></svg>
            Accès professionnel
          </a>
        @endif
      </nav>

      @endif
    </div>
  </header>

  <main id="contenu" data-view-enter>
    @yield('content')
  </main>

  @unless ($isPublicLogin)
  <footer class="site-foot">
    <div class="container">
      <div class="site-foot-grid">
        <div class="site-foot-brand">
          <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark" aria-hidden="true">A</span>
            <span class="brand-name">AYW<span class="accent">A</span></span>
          </a>
          <p>Une seule file, deux portes d'entrée. Le ticket pris en ligne et le ticket remis sur place rejoignent la même file FIFO.</p>
        </div>

        <div>
          <h4>Usagers</h4>
          <div class="site-foot-links">
            <a href="{{ route('catalog.index') }}"><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#building-2"></use></svg> Catalogue des lieux</a>
            <a href="{{ route('tickets.create') }}"><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#ticket"></use></svg> Prendre un ticket</a>
            <a href="#" onclick="openTrackModal(); return false;"><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#search"></use></svg> Suivre mon ticket</a>
          </div>
        </div>

        <div>
          <h4>Professionnels</h4>
          <div class="site-foot-links">
            @if ($spaceAction)
              <a href="{{ route($spaceAction['route']) }}"><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#{{ $spaceAction['icon'] }}"></use></svg> {{ $spaceAction['label'] }}</a>
            @else
              <a href="{{ route('login') }}"><svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#briefcase"></use></svg> Connexion professionnelle</a>
            @endif
          </div>
        </div>
      </div>

      <div class="site-foot-bottom">
        <span>&copy; {{ date('Y') }} AYWA — Gestion universelle des files d'attente</span>
        <span class="mono small">FIFO · Sans compte · Multicanal</span>
      </div>
    </div>
  </footer>
  @endunless

  @unless ($isPublicLogin)
  <nav class="bottom-nav" aria-label="Navigation mobile">
    <div class="bottom-nav-inner">
      <a class="bnav-item {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>
        <svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#house"></use></svg>
        Accueil
      </a>
      <a class="bnav-item {{ request()->routeIs('catalog.index') ? 'active' : '' }}" href="{{ route('catalog.index') }}" @if (request()->routeIs('catalog.index')) aria-current="page" @endif>
        <svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#building-2"></use></svg>
        Lieux
      </a>
      <a class="bnav-item {{ request()->routeIs('tickets.create') ? 'active' : '' }}" href="{{ route('tickets.create') }}" @if (request()->routeIs('tickets.create')) aria-current="page" @endif>
        <svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#ticket"></use></svg>
        Prendre
      </a>
      <button type="button" class="bnav-item" onclick="openTrackModal()">
        <svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#search"></use></svg>
        Suivre
      </button>
      @if ($spaceAction)
        <a class="bnav-item {{ request()->routeIs('admin.*', 'host.*', 'agent.*') ? 'active' : '' }}" href="{{ route($spaceAction['route']) }}">
          <svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#briefcase"></use></svg>
          Espace
        </a>
      @else
        <a class="bnav-item {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
          <svg class="icon icon-24" aria-hidden="true"><use href="/icons.svg#user"></use></svg>
          Pro
        </a>
      @endif
    </div>
  </nav>
  @endunless

  <div class="toast-stack" role="status" aria-live="polite">
    @if (session('success'))
      <div class="toast success">
        <svg class="icon" aria-hidden="true"><use href="/icons.svg#check-circle"></use></svg>
        <div><strong>Succès</strong><p>{{ session('success') }}</p></div>
      </div>
    @endif
    @if (session('info'))
      <div class="toast info">
        <svg class="icon" aria-hidden="true"><use href="/icons.svg#info"></use></svg>
        <div><strong>Information</strong><p>{{ session('info') }}</p></div>
      </div>
    @endif
    @if (session('warning'))
      <div class="toast warn">
        <svg class="icon" aria-hidden="true"><use href="/icons.svg#alert-triangle"></use></svg>
        <div><strong>Avertissement</strong><p>{{ session('warning') }}</p></div>
      </div>
    @endif
    @if (session('error'))
      <div class="toast error">
        <svg class="icon" aria-hidden="true"><use href="/icons.svg#circle-alert"></use></svg>
        <div><strong>Erreur</strong><p>{{ session('error') }}</p></div>
      </div>
    @endif
    @if (isset($errors) && $errors->any())
      <div class="toast error">
        <svg class="icon" aria-hidden="true"><use href="/icons.svg#circle-alert"></use></svg>
        <div>
          <strong>Vérifiez le formulaire</strong>
          <p>{{ $errors->first() }}</p>
        </div>
      </div>
    @endif
  </div>

  <div class="modal-overlay" id="modalOverlay" aria-hidden="true">
    <div class="modal" id="modalBox" role="dialog" aria-modal="true" aria-labelledby="modalTitle"></div>
  </div>

  <template id="tpl-track-modal">
    <div class="modal-head">
      <h3 id="modalTitle">Suivre mon ticket</h3>
      <button type="button" class="btn btn-ghost btn-icon" data-close="modal" aria-label="Fermer la fenêtre">
        <svg class="icon" aria-hidden="true"><use href="/icons.svg#x"></use></svg>
      </button>
    </div>
    <p>Saisissez le code de suivi reçu lors de la prise de ticket.</p>
    <form onsubmit="handleTrackSubmit(event)" class="stack u-mt-6">
      <div class="field">
        <label class="field-label" for="modalTrackingInput">Code de suivi</label>
        <input class="input mono" id="modalTrackingInput" name="code" type="text" required
               autocomplete="off" spellcheck="false" placeholder="AYWA-A42-X7P">
        <span class="hint">Le code est transmis lors de votre prise de ticket (ou par e-mail).</span>
      </div>
      <button type="submit" class="btn btn-primary btn-block">
        <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#search"></use></svg>
        Accéder au suivi en direct
      </button>
    </form>
  </template>

  @yield('scripts')
  @stack('scripts')
</body>
</html>
