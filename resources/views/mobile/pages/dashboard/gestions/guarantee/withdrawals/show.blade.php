@extends('mobile/layouts/app')

@section('title')
    Détails du retrait
@endsection

@section('content')

    <!-- Statut du retrait -->
    <div class="card mb-4">
        <div class="card-body text-center">
            <div class="mb-3">
                @if($withdrawal->status === 'processing_completed')
                    <i class="feather icon-check-circle text-success" style="font-size: 3rem;"></i>
                @elseif($withdrawal->status === 'accept')
                    <i class="feather icon-clock text-warning" style="font-size: 3rem;"></i>
                @elseif($withdrawal->status === 'rejected')
                    <i class="feather icon-x-circle text-danger" style="font-size: 3rem;"></i>
                @else
                    <i class="feather icon-send text-info" style="font-size: 3rem;"></i>
                @endif
            </div>
            <h5 class="card-title">
                @if($withdrawal->status === 'processing_completed')
                    Retrait terminé
                @elseif($withdrawal->status === 'accept')
                    Retrait accepté
                @elseif($withdrawal->status === 'rejected')
                    Retrait rejeté
                @else
                    Retrait envoyé
                @endif
            </h5>
            <p class="card-text text-muted">
                @if($withdrawal->status === 'processing_completed')
                    Votre retrait a été traité avec succès
                @elseif($withdrawal->status === 'accept')
                    Votre retrait a été accepté et est en cours de traitement
                @elseif($withdrawal->status === 'rejected')
                    Votre demande de retrait a été rejetée
                @else
                    Votre demande de retrait a été envoyée et est en attente de traitement
                @endif
            </p>
        </div>
    </div>

    <!-- Montant -->
    <div class="card mb-4">
        <div class="card-body text-center">
            <h2 class="display-4 text-primary mb-0">
                {{ $withdrawal->amount }} 
                <small class="text-muted">FCFA</small>
            </h2>
        </div>
    </div>

    <!-- Informations détaillées -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Informations de la demande</h5>
        </div>
        <div class="card-body">
            
            <div class="row mb-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-hash text-muted me-2"></i>
                        <small class="text-muted">Token</small>
                    </div>
                </div>
                <div class="col-6">
                    <span class="text-break fw-bold">{{ $withdrawal->token }}</span>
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
                    <span>{{ $withdrawal->number_phone ?: 'Non spécifié' }}</span>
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
                        {{ $withdrawal->payment_method->name }}
                    </span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-calendar text-muted me-2"></i>
                        <small class="text-muted">Demandé le</small>
                    </div>
                </div>
                <div class="col-6">
                    <span>{{ mb_convert_case(\Carbon\Carbon::parse($withdrawal->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}</span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-target text-muted me-2"></i>
                        <small class="text-muted">Source</small>
                    </div>
                </div>
                <div class="col-6">
                    @if($withdrawal->from == 'pay')
                        <span class="fw-bold">
                            Compte principal
                        </span>
                    @endif
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-info text-muted me-2"></i>
                        <small class="text-muted">Statut</small>
                    </div>
                </div>
                <div class="col-6">
                    <span class="badge bg-{{ $withdrawal->status === 'processing_completed' ? 'success' : ($withdrawal->status === 'accept' ? 'warning' : ($withdrawal->status === 'rejected' ? 'danger' : 'info')) }}">
                        @if($withdrawal->status === 'send')
                            Envoyé
                        @elseif($withdrawal->status === 'accept')
                            Accepté
                        @elseif($withdrawal->status === 'rejected')
                            Rejeté
                        @elseif($withdrawal->status === 'processing_completed')
                            Traitement terminé
                        @else
                            {{ ucfirst($withdrawal->status) }}
                        @endif
                    </span>
                </div>
            </div>

            @if($withdrawal->updated_at != $withdrawal->created_at)
            <div class="row mb-3">
                <div class="col-6">
                    <div class="d-flex align-items-center">
                        <i class="feather icon-clock text-muted me-2"></i>
                        <small class="text-muted">Mis à jour le</small>
                    </div>
                </div>
                <div class="col-6">
                    <span>{{ mb_convert_case(\Carbon\Carbon::parse($withdrawal->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}</span>
                </div>
            </div>
            @endif

            @if($withdrawal->answer_admins)
            <div class="row bg-success p-3">
                <div class="col-12">
                    <div class="d-flex align-items-start">
                        <i class="feather icon-message-circle text-muted me-2 mt-1"></i>
                        <div>
                            <small class="text-muted">Réponse de l'administration</small>
                            <div class="mt-1">
                                <span class="text-break">{!! $withdrawal->answer_admins !!}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
                
        </div>
    </div>

    <!-- Actions -->
    <div class="row g-3 mb-4">
        
        <div class="col-12">
            <a href="{{ route('mobile.withdrawals.guarantee.index') }}" class="btn btn-secondary w-100" style="text-transform: none;">
                Voir mes retraits
            </a>
        </div>
        
        @if($withdrawal->status === 'processing_completed')
        <div class="col-12">
            <a href="{{ route('mobile.packs.index') }}" class="btn btn-primary w-100" style="text-transform: none;">
                Passer des commandes
            </a>
        </div>
        @endif
        
    </div>

@endsection