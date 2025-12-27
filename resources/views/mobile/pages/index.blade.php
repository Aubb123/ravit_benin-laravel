@extends('mobile/layouts/app')

@section('title')
    Accueil
@endsection

@section('content')
        
        <!-- Overlay Card -->
        <div class="swiper overlay-swiper1">
            <div class="#">
                <h5 class="#">Nos packs</h5>
            </div>
            <div class="swiper-wrapper">
                @forelse($packs as $pack)
                <div class="swiper-slide">
                    <div class="dz-card-overlay style-1">
                        <div class="dz-media"> {{-- dd(get_firstImg($pack), getImage(get_firstImg($pack))); --}}
                            <a href="{{ route('mobile.packs.show', $pack->token) }}">
                                <img src="{{ getImage(get_firstImg($pack)) }}" alt="{{ $pack->name }}">
                            </a>
                        </div>
                        <div class="dz-info">
                            <h6 class="title">
                                <a href="{{ route('mobile.packs.show', $pack->token) }}">{{ $pack->name }}</a>
                            </h6>
                            <ul class="dz-meta">
                                <li class="dz-price">{{ $pack->products->sum(fn($product) => getProductWeightedSalePriceInPack($product)) }} <b class="fs-6"> FCFA</b></li>
                            </ul>
                        </div>
                    </div>
                </div>
                @empty
                <div class="swiper-slide">
                    <div class="dz-card-overlay style-1">
                        <div class="dz-info text-center">
                            <h6 class="title">Aucun pack disponible</h6>
                            <p class="description">Nos packs seront bientôt disponibles.</p>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
            <!-- Pagination/Navigation si nécessaire -->
            <div class="swiper-pagination"></div>
        </div>
        <!-- Overlay Card -->

        <!-- Section Catégories -->
        <div class="container-fluid mt-4">
            <div class="row">
                <div class="col-12">
                    <h5 class="mb-3">Bon à savoir</h5>
                </div>
            </div>
            
            @forelse($categories as $category)
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-start">
                                <div class="me-3 flex-shrink-0">
                                    <img src="{{ getImage($category->path_img) }}" class="rounded" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="card-title mb-2">{{ $category->name }}</h6>
                                    <p class="card-text text-muted small">
                                        {{ Str::limit(strip_tags($category->description), 50) }}
                                    </p>
                                    <a href="{{ route('mobile.categories.show', $category->token) }}" style="text-transform: none;" class="btn btn-sm btn-primary" >
                                        Voir nos blogs
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6 class="title">Aucune catégorie disponible</h6>
                            <p class="text-muted">Les catégories seront bientôt disponibles.</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
        <!-- Section Catégories -->

@endsection