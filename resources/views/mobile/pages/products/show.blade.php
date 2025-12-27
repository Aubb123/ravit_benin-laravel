@extends('mobile/layouts/app')

@section('title')
    {{ $product->name }} - Détails
@endsection

@section('content')
    <div class="dz-product-preview bg-primary">
        <div class="swiper product-detail-swiper">
            <div class="swiper-wrapper">
                @foreach($product->images as $image)
                    <div class="swiper-slide">
                        <div class="dz-media">
                            <img src="{{ getImage($image->path_img) }}" alt="">
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
    
    <div class="dz-product-detail">
        <div class="dz-handle"></div>
        <div class="detail-content">
            <h4 class="title">{{ $product->name }}</h4>
            <p class="description">{!! $product->description !!}</p>
        </div>
        
        {{-- Informations du vendeur --}}
        <div class="seller-info mb-3">
            <div class="d-flex align-items-center">
                <div class="seller-avatar me-2">
                    <img src="{{ getImage($product->user->path_img) }}" class="rounded-circle" width="40" height="40" alt="{{ $product->user->fullname }}">
                </div>
                <div class="seller-details">
                    <h6 class="mb-0">{{ $product->user->fullname }}</h6>
                    <small class="#">{{ $product->user->role->label }}</small>
                </div>
            </div>
        </div>

        {{-- Informations produit --}}
        <div class="product-info mt-4">
            <h5 class="mb-3">Informations produit</h5>
            <div class="info-grid">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="info-item text-center p-3 bg-light rounded">
                            <i class="fas fa-tags text-primary mb-2"></i>
                            <h6 class="mb-0">Catégorie</h6>
                            <small class="">{{ $product->categorie->name ?? 'Non définie' }}</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-item text-center p-3 bg-light rounded">
                            @if($product->is_perishable)
                                <i class="fas fa-clock text-warning mb-2"></i>
                                <h6 class="mb-0">Périssable</h6>
                                <small class="">À consommer rapidement</small>
                            @else
                                <i class="fas fa-shield-alt text-success mb-2"></i>
                                <h6 class="mb-0">Non périssable</h6>
                                <small class="">Longue conservation</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Prix --}}
        <div class="item-wrapper mt-3">
            <div class="dz-meta-items">
                <div class="dz-price flex-1">
                    <div class="price">
                        {{ $product->sale_price }} FCFA
                    </div>
                </div>
            </div>
        </div>

        {{-- Notes et avertissements --}}
        @if($product->is_perishable)
            <div class="notes mt-4 mb-4">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Attention :</strong> Ce produit est périssable. Veillez à le conserver ou le consommer rapidement après livraison.
                </div>
            </div>
        @endif
    </div>
@endsection