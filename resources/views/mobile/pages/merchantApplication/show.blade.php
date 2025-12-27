@extends('mobile/layouts/app')

@section('title')
    Demande de Marchand - {{ $merchantApplication->business_name }}
@endsection

@section('content')
    <div class="account-section">
        <!-- En-tête avec statut -->
        <div class="text-center mb-4">
            <div class="mb-3">
                <i class="fas fa-store fa-3x text-primary"></i>
            </div>
            <h3 class="fw-bold">{{ $merchantApplication->business_name }}</h3>
            <p class="text-muted">Demande créée le {{ \Carbon\Carbon::parse($merchantApplication->created_at)->format('d/m/Y à H:i') }}</p>
        </div>

        <!-- Informations personnelles -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-user me-2"></i>Informations personnelles</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Prénom</label>
                        <p class="fw-bold">{{ $merchantApplication->first_name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Nom</label>
                        <p class="fw-bold">{{ $merchantApplication->last_name }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Email</label>
                        <p class="fw-bold">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <a href="mailto:{{ $merchantApplication->email }}" class="text-decoration-none">
                                {{ $merchantApplication->email }}
                            </a>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Téléphone</label>
                        <p class="fw-bold">
                            <i class="fas fa-phone text-success me-2"></i>
                            <a href="tel:{{ $merchantApplication->phone }}" class="text-decoration-none">
                                {{ $merchantApplication->phone }}
                            </a>
                        </p>
                    </div>
                </div>
                
                <div class="mb-0">
                    <label class="text-muted small">Adresse</label>
                    <p class="fw-bold">
                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                        {{ $merchantApplication->address }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Informations sur l'entreprise -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="fas fa-building me-2"></i>Informations sur le commerce</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Nom du commerce</label>
                    <h5 class="text-success">{{ $merchantApplication->business_name }}</h5>
                </div>
                
                <div class="mb-3">
                    <label class="text-muted small">Description de l'activité</label>
                    <p>{{ $merchantApplication->business_description }}</p>
                </div>
                
                @if($merchantApplication->business_address)
                <div class="mb-3">
                    <label class="text-muted small">Adresse du commerce</label>
                    <p class="fw-bold">
                        <i class="fas fa-store text-info me-2"></i>
                        {{ $merchantApplication->business_address }}
                    </p>
                </div>
                @endif
                
                @if($merchantApplication->years_experience)
                <div class="mb-0">
                    <label class="text-muted small">Années d'expérience</label>
                    <p class="fw-bold">
                        <i class="fas fa-calendar-alt text-warning me-2"></i>
                        @switch($merchantApplication->years_experience)
                            @case('0-1')
                                Moins d'1 an
                                @break
                            @case('1-3')
                                1 à 3 ans
                                @break
                            @case('3-5')
                                3 à 5 ans
                                @break
                            @case('5-10')
                                5 à 10 ans
                                @break
                            @case('10+')
                                Plus de 10 ans
                                @break
                            @default
                                {{ $merchantApplication->years_experience }}
                        @endswitch
                    </p>
                </div>
                @endif
            </div>
        </div>

        <!-- Produits -->
        @if($merchantApplication->products && count($merchantApplication->products) > 0)
        <div class="card mb-4">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-box me-2"></i>Produits proposés</h6>
                <span class="badge bg-light text-dark">{{ count($merchantApplication->products) }} produit(s)</span>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($merchantApplication->products as $index => $product)
                    <div class="col-md-6 mb-4">
                        <div class="card border">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Produit {{ $index + 1 }}</span>
                            </div>
                            
                            <div class="card-body">
                                <!-- Image du produit --> 
                                {{--@if(isset($product['path_img']) && $product['path_img'])
                                    <div class="text-center mb-3">
                                        <img src="{{ getImage($product['path_img']) }}" alt="{{ $product['name'] ?? 'Produit' }}" class="img-fluid rounded border" style="max-height: 200px; width: 100%; object-fit: cover;">
                                    </div>
                                @else
                                    <div class="text-center mb-3 bg-light rounded p-5">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">Aucune image</p>
                                    </div>
                                @endif--}}
                                
                                <!-- Nom du produit -->
                                <h6 class="text-primary mb-2">
                                    {{ $product['name'] ?? 'Nom non défini' }}
                                </h6>
                                
                                <!-- Description -->
                                @if(isset($product['description']) && $product['description'])
                                <p class="text-muted small mb-0">{{ $product['description'] }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Notes administratives -->
        @if($merchantApplication->admin_notes)
        <div class="alert alert-warning">
            <h6><i class="fas fa-sticky-note me-2"></i>Notes administratives</h6>
            <p class="mb-0">{{ $merchantApplication->admin_notes }}</p>
        </div>
        @endif

        <!-- Raison de rejet -->
        @if($merchantApplication->rejection_reason)
        <div class="alert alert-danger">
            <h6><i class="fas fa-times-circle me-2"></i>Raison du rejet</h6>
            <p class="mb-0">{{ $merchantApplication->rejection_reason }}</p>
        </div>
        @endif

        <!-- Actions -->
        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
            <a href="{{ route('mobile.become.merchant.index') }}" class="btn btn-primary">
                <i class="fas fa-list me-2"></i>Toutes mes demandes
            </a>
            <a href="{{ route('mobile.contacts.index') }}" class="btn btn-secondary">
                <i class="fas fa-question-circle me-2"></i>Support
            </a>
        </div>
    </div>
@endsection