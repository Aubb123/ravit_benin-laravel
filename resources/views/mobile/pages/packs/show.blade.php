@extends('mobile/layouts/app')

@section('title')
    {{ $pack->name }} - Détails
@endsection

@section('content')
    <div class="dz-product-preview bg-primary">
        <div class="swiper product-detail-swiper">
            <div class="swiper-wrapper">
                @foreach($pack->images as $image)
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
            <h4 class="title">{{ $pack->name }}</h4>
            <p class="description">{!! $pack->description !!}</p>
        </div>
        
        {{-- Informations du vendeur --}}
        <div class="seller-info mb-3">
            <div class="d-flex align-items-center">
                <div class="seller-avatar me-2">
                    <img src="{{ getImage($pack->user->path_img) }}" class="rounded-circle" width="40" height="40" alt="">
                </div>
                <div class="seller-details">
                    <h6 class="mb-0">{{ $pack->user->fullname }}</h6>
                    <small class="#">{{$pack->user->role->label}}</small>
                </div> 
            </div>
        </div>

        {{-- Contenu du pack --}}
        <div class="pack-content mt-4">
            <h5 class="mb-3">Contenu du pack ({{ $pack->products->count() }} produits)</h5>
            <div class="products-list">
                @foreach($pack->products as $product)
                    <div class="product-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="product-image me-3">
                            <img src="{{ getImage(get_firstImg($product)) }}" class="rounded" width="60" height="60" alt="">
                        </div>
                        <div class="product-details flex-1">
                            <h6 class="mb-1"><a href="{{ route('mobile.products.show', $product->token) }}">{{ $product->name }}</a></h6>
                            <p class=" small mb-1">{{ strip_tags(Str::limit($product->description, 110)) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-primary fw-bold">{{ $product->sale_price }} FCFA</span>
                                <span class="badge bg-primary">Qté: {{ $product->pivot->qty }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Informations supplémentaires --}}
        <div class="additional-info mb-3">
            <div class="row">
                <div class="col-12">
                    <div class="info-item text-center p-3 bg-light rounded">
                        <i class="fas fa-leaf text-success mb-2"></i>
                        <h6 class="mb-0">Produits frais</h6>
                        <small class="">
                            {{ $pack->products->where('is_perishable', 1)->count() }} produit(s)
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex">
            {{-- Prix --}}
            <div class="item-wrapper m-2">
                <div class="dz-meta-items">
                    <div class="dz-price flex-1">
                        <div class="price">
                            {{ $pack->products->sum(fn($product) => getProductWeightedSalePriceInPack($product)) }} FCFA
                        </div>
                    </div>
                </div>
            </div>

            {{-- Boutons d'action --}}
            <div class="action-buttons m-1">
                <div class="row g-3">
                    <div class="col-12">
                        <a href="{{ route('mobile.packs.choice', $pack->token) }}" class="btn btn-primary w-100">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Commander
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Notes et avertissements --}}
        @if($pack->products()->where('is_perishable', true)->exists())
        <div class="notes mb-4">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>À savoir :</strong> Ce pack contient des produits périssables. Veillez à les concerver ou consommer rapidement après livraison.
            </div>
        </div>
        @endif
    </div>
@endsection