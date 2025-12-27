@extends('mobile/layouts/app')

@section('title')
    {{ $pack->name }} - Détails
@endsection

@section('content')
    <div class="#">
        {{-- Contenu du pack --}}
        <div class="pack-content">
            <h5 class="mb-3">Contenu du pack : [{{$pack->name}}] ({{ $pack->products->count() }} produits)</h5>
            <div class="products-list">
                @foreach($pack->products as $product)
                    <div class="product-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="product-image me-3">
                            <img src="{{ getImage(get_firstImg($product)) }}" class="rounded" width="60" height="60" alt="">
                        </div>
                        <div class="product-details flex-1">
                            <h6 class="mb-1"><a href="{{ route('mobile.products.show', $product->token) }}">{{ $product->name }}</a></h6>
                            <p class=" small mb-1">{!! Str::limit(strip_tags($product->description), 50) !!}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-primary fw-bold">{{ $product->sale_price }} FCFA</span>
                                <span class="badge bg-primary">Qté: {{ $product->pivot->qty }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Questions et boutons d'action --}}
        <div class="action-buttons mt-4">
            <div class="row g-3">

                {{-- Question 1 : Modifier le contenu --}}
                <div class="col-12 text-center">
                    <p class="mb-2">Souhaitez-vous modifier le contenu de votre pack ?</p>
                    <a href="{{ route('mobile.packs.edit', $pack->token) }}" class="btn btn-outline-warning w-100" style="text-transform: none;">
                        <i class="fas fa-edit me-2"></i>
                        Oui, modifier mon pack
                    </a>
                </div>

                {{-- Question 2 : Conserver tel quel --}}
                <div class="col-12 text-center">
                    <p class="mb-2">Souhaitez-vous conserver les produits de ce pack ?</p>
                    <a href="{{ route('mobile.packs.noEdit', $pack->token) }}" class="btn btn-primary w-100">
                        <i class="fas fa-check-circle me-2"></i>
                        Oui, conserver
                    </a>
                </div>

            </div>
        </div>



        {{-- Notes et avertissements --}}
        @if($pack->products()->where('is_perishable', true)->exists())
        <div class="notes mt-4 mb-4">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>À savoir :</strong> Ce pack contient des produits périssables. Veillez à les concerver ou consommer rapidement après livraison.
            </div>
        </div>
        @endif
    </div>
@endsection