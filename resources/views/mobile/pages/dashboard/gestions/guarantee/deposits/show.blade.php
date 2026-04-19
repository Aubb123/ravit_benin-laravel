@extends('mobile/layouts/app')

@section('title')
    Détails du dépôt
@endsection

@section('content')

    <!-- Statut du dépôt -->
    <div class="card mb-4">
        <div class="card-body text-center">
            <div class="mb-3">
                @if($deposit->transaction_status === 'approved' || $deposit->transaction_status === 'SUCCESSFUL')
                    <i class="feather icon-check-circle text-success" style="font-size: 3rem;"></i>
                @elseif($deposit->transaction_status === 'pending' || $deposit->transaction_status === 'PENDING')
                    <i class="feather icon-clock text-warning" style="font-size: 3rem;"></i>
                @else
                    <i class="feather icon-x-circle text-danger" style="font-size: 3rem;"></i>
                @endif
            </div>
            <h5 class="card-title">
                @if($deposit->transaction_status === 'approved' || $deposit->transaction_status === 'SUCCESSFUL')
                    Dépôt réussi
                @elseif($deposit->transaction_status === 'pending' || $deposit->transaction_status === 'PENDING')
                    Dépôt en attente
                @else
                    Dépôt échoué
                @endif
            </h5>
            <p class="card-text text-muted">
                @if($deposit->transaction_status === 'approved' || $deposit->transaction_status === 'SUCCESSFUL')
                    Votre dépôt a été traité avec succès
                @elseif($deposit->transaction_status === 'pending' || $deposit->transaction_status === 'PENDING')
                    Votre dépôt est en attente de traitement
                @else
                    Une erreur est survenue lors du traitement
                @endif
            </p>
        </div>
    </div>

    <!-- Montant -->
    <div class="card mb-4">
        <div class="card-body text-center">
            <h2 class="display-4 text-primary mb-0">
                {{ $deposit->amount }} 
                <small class="text-muted">FCFA</small>
            </h2>
        </div>
    </div>

    <!-- Informations détaillées -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Informations de la transaction</h5>
        </div>
        <div class="card-body">
            
            <div class="row mb-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-hash text-muted me-2"></i>
                        <small class="text-muted">ID Transaction</small>
                    </div>
                </div>
                <div class="col-6">
                    <span class="text-break">{{ $deposit->transaction_id }}</span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-phone text-muted me-2"></i>
                        <small class="text-muted">Téléphone</small>
                    </div>
                </div>
                <div class="col-6">
                    <span>{{ $deposit->number_phone }}</span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-credit-card text-muted me-2"></i>
                        <small class="text-muted">Méthode</small>
                    </div>
                </div>
                <div class="col-6">
                    <span class="text-break">
                        {{ $deposit->payment_method->name }}
                    </span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-calendar text-muted me-2"></i>
                        <small class="text-muted">Fait le</small>
                    </div>
                </div>
                <div class="col-6">
                    <span>{{ mb_convert_case(\Carbon\Carbon::parse($deposit->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}</span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-target text-muted me-2"></i>
                        <small class="text-muted">Destination</small>
                    </div>
                </div>
                <div class="col-6">
                    <span class="fw-bold">
                        Dépôt sur le crédit actif
                    </span>
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-info text-muted me-2"></i>
                        <small class="text-muted">Statut</small>
                    </div>
                </div>
                <div class="col-6">
                    <span class="badge bg-info">
                        {{ ucfirst($deposit->transaction_status) }}
                    </span>
                </div>
            </div>
                
        </div>
    </div>

    <!-- Actions -->
    <div class="row g-3 mb-3">
        @if($deposit->transaction_status === 'pending' || $deposit->transaction_status === 'PENDING')
            <div class="col-12">
                @if($deposit->payment_method_id === 3) {{-- MTN MOBILE MONEY --}}
                    <a href="{{ route('mobile.deposits.guarantee.checkMtn', $deposit->token) }}" class="btn btn-secondary w-100" style="text-transform: none;">
                        Vérifier la transaction
                    </a>
                @endif
                
                @if($deposit->payment_method_id === 4) {{-- Feda pay --}}
                    <a href="{{ route('mobile.deposits.guarantee.callback', $deposit->token) }}" class="btn btn-secondary w-100" style="text-transform: none;">
                        Vérifier la transaction
                    </a>
                @endif
            </div>
        @endif
        <div class="col-12">
            <a href="{{ route('mobile.packs.index') }}" class="btn btn-primary w-100" style="text-transform: none;">
                Passer des commandes
            </a>
        </div>
        
        <div class="col-12">

        </div>
    </div>

@endsection