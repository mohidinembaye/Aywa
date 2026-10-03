@extends('layouts.app')

@section('title', 'AYWA — Catalogue des Établissements')

@section('content')
<section class="section" style="padding-top: 3rem; min-height: 80vh;">
    <div class="container">
        <!-- En-tête Catalogue -->
        <div class="catalog-header">
            <span class="eyebrow" style="color:var(--primary);">Catalogue Universel</span>
            <h1 class="display-lg">Où souhaitez-vous être servi ?</h1>
            <p class="lead">Recherchez votre établissement à Dakar et prenez votre place en un clic.</p>
            
            <!-- Barre de Recherche -->
            <form action="{{ url('/catalog') }}" method="GET" class="search-bar-container">
                <i class="ri-search-line search-icon" aria-hidden="true"></i>
                <input 
                    type="text" 
                    name="search" 
                    class="search-input" 
                    placeholder="Rechercher par nom, quartier ou service..." 
                    value="{{ request('search') }}"
                >
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
            </form>

            <!-- Filtres par catégorie -->
            <div class="category-chips">
                @foreach($categories as $cat)
                    <a href="{{ url('/catalog') }}?category={{ $cat['id'] }}{{ request('search') ? '&search=' . urlencode(request('search')) : '' }}" 
                       class="chip {{ (request('category', 'all') === $cat['id']) ? 'active' : '' }}">
                        {{ $cat['label'] }} ({{ $cat['count'] }})
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Grille des Organisations -->
        @if($organizations->isEmpty())
            <div class="text-center" style="padding: 4rem 1rem; background: var(--white); border-radius: var(--r-lg); border: 1px dashed var(--border-subtle); margin-top: 2rem;">
                <i class="ri-store-2-line" style="font-size: 3rem; color: var(--slate-400); margin-bottom: 1rem; display: block;"></i>
                <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Aucun établissement trouvé</h3>
                <p class="muted" style="max-width: 450px; margin: 0 auto 1.5rem;">
                    Aucun résultat ne correspond à vos critères de recherche. Essayez d'élargir vos filtres ou de réinitialiser la recherche.
                </p>
                <a href="{{ url('/catalog') }}" class="btn btn-outline btn-sm">
                    <i class="ri-refresh-line mr-1"></i> Réinitialiser les filtres
                </a>
            </div>
        @else
            <div class="catalog-grid">
                @foreach($organizations as $org)
                    <article class="catalog-card">
                        <div>
                            <div class="card-top">
                                <span class="card-category">{{ $org->category_label ?? ucfirst($org->category) }}</span>
                                <span class="status-badge">Ouvert</span>
                            </div>

                            <h3 class="card-title">{{ $org->name }}</h3>

                            <div class="card-meta">
                                <i class="ri-map-pin-2-line" style="color:var(--primary);"></i>
                                <span>{{ $org->address }}, {{ $org->city }}</span>
                            </div>

                            @if($org->phone)
                                <div class="card-meta" style="font-size: 0.8rem;">
                                    <i class="ri-phone-line" style="color:var(--slate-400);"></i>
                                    <span>{{ $org->phone }}</span>
                                </div>
                            @endif

                            <div class="card-stats">
                                <div class="stat-item">
                                    <div class="stat-value">~{{ $org->estimated_wait_time }} min</div>
                                    <div class="stat-label">Attente estimée</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value">{{ $org->active_tickets_count }}</div>
                                    <div class="stat-label">En attente</div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <button type="button" class="btn btn-primary" style="width: 100%; border-radius: var(--r-md);" onclick="alert('Prise de ticket pour {{ addslashes($org->name) }} activée dans l\'Incrément suivant.');">
                                <i class="ri-ticket-2-line"></i> Rejoindre la file
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
