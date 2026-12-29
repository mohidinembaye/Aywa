@extends('layouts.app')

@section('title', 'Catalogue des organisations — AYWA')
@section('description', 'Trouvez une organisation, un établissement et un service ouvert, puis prenez votre ticket sans compte.')

@section('content')
@php
  $catalogPhotos = [
      'finance' => [
          'url' => 'https://images.pexels.com/photos/19893582/pexels-photo-19893582.jpeg?auto=compress&cs=tinysrgb&w=800&h=1000&fit=crop',
          'alt' => 'Comptoir d’accueil moderne',
      ],
      'sante' => [
          'url' => 'https://images.pexels.com/photos/10829709/pexels-photo-10829709.jpeg?auto=compress&cs=tinysrgb&w=800&h=1000&fit=crop',
          'alt' => 'Salle d’attente lumineuse de clinique',
      ],
      'education' => [
          'url' => 'https://images.unsplash.com/photo-1576495199011-eb94736d05d6?crop=entropy&cs=srgb&fm=jpg&ixlib=rb-4.1.0&q=85&w=800&h=1000&fit=crop',
          'alt' => 'Hall universitaire',
      ],
      'public' => [
          'url' => 'https://images.pexels.com/photos/8465066/pexels-photo-8465066.jpeg?auto=compress&cs=tinysrgb&w=800&h=1000&fit=crop',
          'alt' => 'Agent accueillant un usager',
      ],
  ];
  $today = now('UTC')->toDateString();

  $catalogPhotoFor = function (?string $sector) use ($catalogPhotos): array {
      $sectorName = mb_strtolower((string) $sector);

      return match (true) {
          (bool) preg_match('/banqu|financ|assur|micro|caisse/', $sectorName) => $catalogPhotos['finance'],
          (bool) preg_match('/sant|clin|h[ôo]pit|pharma|m[ée]dic/', $sectorName) => $catalogPhotos['sante'],
          (bool) preg_match('/[ée]duc|univ|[ée]col|formation|campus/', $sectorName) => $catalogPhotos['education'],
          default => $catalogPhotos['public'],
      };
  };
@endphp

<section class="section catalog-page">
  <div class="container">
    <header class="section-head">
      <span class="eyebrow">Partout avec vous</span>
      <h1 class="display-lg">Là où il y a une file, il y a AYWA.</h1>
      <p class="muted">Banque, santé, éducation, service public : le même contrat, une file unique et traçable.</p>
    </header>

    <form method="GET" action="{{ route('catalog.index') }}" class="catalog-search-form u-mb-8">
      <div class="cluster catalog-search-row">
        <label class="u-sr-only" for="catalog-search">Rechercher un établissement ou un service</label>
        <input class="input" id="catalog-search" type="search" name="search" value="{{ $search }}" placeholder="Rechercher un établissement ou un service">
        @if ($currentCategory !== 'all')
          <input type="hidden" name="category" value="{{ $currentCategory }}">
        @endif
        <button type="submit" class="btn btn-primary">
          <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#search"></use></svg>
          Rechercher
        </button>
      </div>
    </form>

    <nav class="cluster u-mb-8" aria-label="Filtrer par secteur">
      @foreach ($categories as $category)
        <a class="btn btn-sm {{ $currentCategory === $category['id'] ? 'btn-primary' : 'btn-secondary' }}"
           href="{{ route('catalog.index', array_filter(['category' => $category['id'], 'search' => $search])) }}">
          {{ $category['label'] }} <span class="mono tiny">{{ $category['count'] }}</span>
        </a>
      @endforeach
    </nav>

    @if ($organizations->isEmpty())
      <div class="empty surface">
        <span class="empty-icon"><svg class="icon icon-32" aria-hidden="true"><use href="/icons.svg#building-2"></use></svg></span>
        <h2>Aucune organisation disponible</h2>
        <p>Les organisations apparaîtront ici dès leur activation.</p>
      </div>
    @else
      <div class="orgs-grid catalog-orgs-grid" data-reveal-group aria-label="Organisations partenaires">
        @foreach ($organizations as $org)
          @php
            $sectorName = $org->category_label ?: ucfirst($org->category);
            $photo = $catalogPhotoFor($sectorName);
            $services = $org->establishments->flatMap->services;
            $hasOpenService = $services->contains(fn ($service) => $service->is_active && $service->queues->contains(fn ($queue) => $queue->date?->toDateString() === $today && $queue->isOpen()));
          @endphp
          <a class="org-card catalog-org-card" href="#catalog-services-{{ $org->uid }}" data-reveal>
            <img src="{{ $photo['url'] }}" width="800" height="1000" loading="lazy" decoding="async" alt="{{ $photo['alt'] }} — {{ $org->name }}">
            <span class="org-card-content">
              <span class="org-card-top">
                <span class="org-card-cat">{{ $sectorName ?: 'Organisation' }}</span>
                <span class="org-card-status {{ $hasOpenService ? '' : 'closed' }}">
                  <span class="dot" aria-hidden="true"></span>{{ $hasOpenService ? 'Ouvert' : 'Fermé' }}
                </span>
              </span>
              <span class="org-card-bottom">
                <span class="catalog-org-name">{{ $org->name }}</span>
                <span class="org-card-loc">
                  <svg class="icon icon-14" aria-hidden="true"><use href="/icons.svg#building"></use></svg>
                  {{ $org->establishments->count() }} établissement{{ $org->establishments->count() > 1 ? 's' : '' }} · {{ $services->count() }} service{{ $services->count() > 1 ? 's' : '' }}
                </span>
                <span class="org-card-stats">
                  <span><strong>{{ $org->establishments->count() }}</strong><span>Sites</span></span>
                  <span><strong>{{ $services->count() }}</strong><span>Services</span></span>
                </span>
                <span class="catalog-org-link">Voir les services <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#arrow-right"></use></svg></span>
              </span>
            </span>
          </a>
        @endforeach
      </div>

      <div class="catalog-service-directory">
        @foreach ($organizations as $org)
          @php $sectorName = $org->category_label ?: ucfirst($org->category); @endphp
          <section class="catalog-directory-organization" id="catalog-services-{{ $org->uid }}">
            <header class="catalog-directory-head">
              <div>
                <span class="eyebrow">{{ $sectorName ?: 'Organisation partenaire' }}</span>
                <h2>{{ $org->name }}</h2>
              </div>
              <a href="#contenu" class="btn btn-ghost btn-sm">Retour aux organisations</a>
            </header>

            @forelse ($org->establishments as $establishment)
              <section class="catalog-directory-establishment">
                <header class="catalog-directory-establishment-head">
                  <div>
                    <h3><svg class="icon icon-20" aria-hidden="true"><use href="/icons.svg#map-pin"></use></svg>{{ $establishment->name }}</h3>
                    <p class="muted small">{{ $establishment->city }}</p>
                  </div>
                </header>
                <div class="catalog-services">
                  @forelse ($establishment->services as $service)
                    @php $isServiceOpen = $service->is_active && $service->queues->contains(fn ($queue) => $queue->date?->toDateString() === $today && $queue->isOpen()); @endphp
                    <article class="catalog-service card card-tight">
                      <div class="catalog-service-status-row">
                        <span class="mono tiny muted">Service · {{ $service->prefix }}</span>
                        <span class="badge {{ $isServiceOpen ? 'badge-success' : 'badge-neutral' }}"><span class="dot" aria-hidden="true"></span>{{ $isServiceOpen ? 'Ouvert' : 'Fermé' }}</span>
                      </div>
                      <div>
                        <h4>{{ $service->name }}</h4>
                        <p class="muted small">{{ $service->description ?: 'Service AYWA' }}</p>
                      </div>
                      @if ($isServiceOpen)
                        <a href="{{ route('tickets.create', ['service_id' => $service->id]) }}" class="btn btn-primary btn-sm">
                          <svg class="icon icon-16" aria-hidden="true"><use href="/icons.svg#ticket-plus"></use></svg>
                          Prendre un ticket
                        </a>
                      @else
                        <span class="catalog-service-unavailable">La prise de ticket reprendra à l’ouverture.</span>
                      @endif
                    </article>
                  @empty
                    <p class="muted small">Aucun service disponible pour cet établissement.</p>
                  @endforelse
                </div>
              </section>
            @empty
              <div class="empty"><p>Aucun établissement disponible pour cette organisation.</p></div>
            @endforelse
          </section>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection
