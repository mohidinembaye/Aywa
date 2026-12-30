<!DOCTYPE html>
<html lang="fr" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>@yield('title', 'Espace professionnel — AYWA')</title>
  <meta name="theme-color" content="#0F151D">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="AYWA">
  <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
  <meta name="robots" content="noindex">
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
  <script src="/js/aywa-ui.js" defer></script>
  <script src="/js/aywa-motion.js" defer></script>
  @yield('styles')
</head>
@php
  $user = auth()->user();
  $space = $user->role->value ?? 'staff';
  $staffMode = trim($__env->yieldContent('staff_mode', $space));
  $isHostMode = $staffMode === 'host';

  // Les menus sont déclarés avec d'anciens noms Lucide : on les normalise vers les
  // identifiants réellement présents dans le sprite /icons.svg.
  $iconAliases = [
      'ri-dashboard-3-line' => 'layout-dashboard',
      'ri-dashboard-line' => 'layout-dashboard',
      'ri-building-line' => 'building-2',
      'ri-building-4-line' => 'building-2',
      'ri-customer-service-line' => 'briefcase',
      'ri-user-shared-line' => 'user-check',
      'ri-team-line' => 'users',
      'ri-calendar-schedule-line' => 'calendar',
      'ri-settings-3-line' => 'settings',
      'ri-settings-4-line' => 'settings',
      'ri-list-check' => 'list',
      'ri-ticket-line' => 'ticket',
      'ri-qr-scan-line' => 'qr-code',
      'ri-shield-user-line' => 'shield-check',
      'ri-pulse-line' => 'activity',
      'ri-file-list-3-line' => 'file-text',
  ];
  $menus = collect(app(\App\Support\MenuRegistry::class)->get($space))
      ->filter(fn (array $item): bool => empty($item['permission']) || \Illuminate\Support\Facades\Gate::allows($item['permission']))
      ->values()
      ->all();
  $currentPath = trim(request()->path(), '/');

  $isMenuItemActive = static function (array $item) use ($currentPath): bool {
      $activeRoutes = $item['active_routes'] ?? [];
      if ($activeRoutes !== [] && request()->routeIs(...$activeRoutes)) {
          return true;
      }

      if ($activeRoutes !== []) {
          return false;
      }

      $itemUrl = $item['url'] ?? '#';
      $itemPath = trim(parse_url($itemUrl, PHP_URL_PATH) ?? '', '/');

      return $itemPath !== ''
          && ($currentPath === $itemPath
              || ($itemPath !== 'admin' && str_starts_with($currentPath, $itemPath.'/')));
  };
@endphp
<body>
  <a class="skip-link" href="#contenu">Aller au contenu principal</a>

  <div class="shell sidebar-role-{{ $space }} {{ $isHostMode ? 'app-shell--host' : '' }}">
    <aside class="sidebar" id="sidebar" aria-label="Navigation {{ $space }}">
      <a class="brand" href="{{ route('home') }}" aria-label="AYWA, retour à l'accueil">
        <span class="brand-mark" aria-hidden="true">A</span>
        <span>
          <span class="brand-name">AYW<span class="accent">A</span></span>
          <span class="brand-tag" aria-label="Profil : {{ $user->role->label() }}">{{ $user->role->label() }}</span>
        </span>
      </a>

      <div class="sidebar-user u-mt-8">
        <div class="name">{{ $user->name }}</div>
        @if ($user->organization)
          <div class="org">{{ $user->organization->name }}</div>
        @endif
        @if ($user->establishment)
          <div class="role">{{ $user->establishment->name }}</div>
        @endif
      </div>

      <nav class="side-section u-grow">
        <div class="side-label">Opérations</div>
        @foreach ($menus as $item)
          @php
            $itemUrl = $item['url'] ?? '#';
            $isActive = $isMenuItemActive($item);
          @endphp
          <a class="side-link {{ $isActive ? 'active' : '' }}" href="{{ $itemUrl }}"@if ($isActive) aria-current="page"@endif>
            <svg class="icon icon-20" aria-hidden="true">
              <use href="/icons.svg#{{ $iconAliases[$item['icon'] ?? ''] ?? 'circle' }}"></use>
            </svg>
            <span>{{ $item['label'] }}</span>
          </a>
        @endforeach
      </nav>

      <div class="sidebar-foot">
        <a class="side-link sidebar-public-link" href="{{ route('home') }}" target="_blank" rel="noopener">
          <svg class="icon icon-20" aria-hidden="true"><use href="/icons.svg#external-link"></use></svg>
          <span>Site public</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-ghost btn-block btn-start">
            <svg class="icon icon-20" aria-hidden="true"><use href="/icons.svg#log-out"></use></svg>
            Se déconnecter
          </button>
        </form>
      </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay" data-close="sidebar" aria-hidden="true"></div>

    <div class="main-panel">
      <header class="main-head">
        <div class="cluster u-gap-3">
          <button type="button" class="btn btn-secondary btn-icon sidebar-toggle" onclick="toggleSidebar()" aria-label="Ouvrir le menu de navigation" aria-controls="sidebar" aria-expanded="false">
            <svg class="icon" aria-hidden="true"><use href="/icons.svg#menu"></use></svg>
          </button>
          @if ($isHostMode)
            <a class="brand host-head-brand" href="{{ route('host.queue') }}" aria-label="AYWA Espace Hôte">
              <span class="brand-mark" aria-hidden="true">A</span>
              <span class="brand-name">AYW<span class="accent">A</span></span>
              <span class="brand-tag">{{ $user->role->label() }}</span>
            </a>
          @endif
          <h2>@yield('header_title', 'Espace '.$user->role->label())</h2>
        </div>

        @if ($isHostMode)
          <nav class="host-head-nav" aria-label="Actions terrain Hôte">
            @foreach ($menus as $item)
              @php
                $itemUrl = $item['url'] ?? '#';
                $isActive = $isMenuItemActive($item);
              @endphp
              <a class="host-head-link {{ $isActive ? 'active' : '' }}" href="{{ $itemUrl }}"@if ($isActive) aria-current="page"@endif>
                <svg class="icon icon-16" aria-hidden="true">
                  <use href="/icons.svg#{{ $iconAliases[$item['icon'] ?? ''] ?? 'circle' }}"></use>
                </svg>
                <span>{{ $item['label'] }}</span>
              </a>
            @endforeach
          </nav>
        @endif

        <div class="cluster u-gap-3">
          <a class="btn btn-ghost btn-sm hide-tablet" href="{{ route('home') }}" target="_blank" rel="noopener">
            <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#external-link"></use></svg>
            Voir le site public
          </a>

          @unless ($isHostMode)
          <button type="button" class="btn btn-secondary btn-icon sound-toggle" data-action="toggle-sound" aria-pressed="false" title="Activer ou couper les carillons d'appel">
            <span class="u-sr-only" data-sound-label>Notifications sonores actives</span>
            <svg class="icon" data-icon="on" aria-hidden="true"><use href="/icons.svg#volume-2"></use></svg>
            <svg class="icon" data-icon="off" aria-hidden="true"><use href="/icons.svg#volume-x"></use></svg>
          </button>
          @endunless

          @if ($isHostMode)
            <form method="POST" action="{{ route('logout') }}" class="host-head-logout">
              @csrf
              <button type="submit" class="btn btn-ghost btn-sm">
                <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#log-out"></use></svg>
                Déconnexion
              </button>
            </form>
          @endif
        </div>
      </header>

      <main class="main-body" id="contenu" data-view-enter>
        @yield('content')
      </main>
    </div>
  </div>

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

  @yield('scripts')
  @stack('scripts')
</body>
</html>
