@extends('mobile/layouts/app')

@section('title')
    Mes commandes
@endsection

@section('content')
<div class="container-fluid px-3">
    <!-- Header avec titre et statistiques -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0 fw-bold text-dark">Mes commandes non payées</h4>
                @if($orders && $orders->count() > 0)
                    <span class="badge bg-primary rounded-pill px-3 py-2">
                        {{ $orders->count() }} commande(s)
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Gestion des montants à payer --}}
    @include('mobile/layouts/includes/dashboard/gestions/du/box-du')

    <!-- Onglets modernes -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 px-0 pb-0">
            <ul class="nav nav-pills nav-fill bg-light rounded-3 p-1 mb-0" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active rounded-3 fw-semibold text-dark" 
                       data-bs-toggle="tab" href="#current-orders" aria-selected="true" role="tab">
                        <i class="fa fa-clock me-2"></i>Tout mes commandes
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link rounded-3 fw-semibold text-muted" 
                       data-bs-toggle="tab" href="#new-order" aria-selected="false" role="tab">
                        <i class="fa fa-plus me-2"></i>Nouvelle commande
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body px-0">
            <div class="tab-content">
                <!-- Onglet commandes en cours -->
                 
                <!-- A inclure -->
                @include('mobile/layouts/includes/dashboard/orders/order-liste')

                <!-- Onglet nouvelle commande -->
                <div class="tab-pane fade" id="new-order" role="tabpanel">
                    <div class="text-center py-5">
                        <h5 class="text-dark mb-2">Nouvelle commande</h5>
                        <p class="text-muted mb-4">Explorez nos produits et passez une nouvelle commande.</p>
                        <a href="{{ route('mobile.packs.index') }}" 
                           class="btn btn-primary btn-lg rounded-3 px-4">
                            <i class="fa fa-shopping-bag me-2"></i>
                            Parcourir nos packs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection