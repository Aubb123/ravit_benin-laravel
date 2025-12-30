@extends('mobile/layouts/app')

@section('title')
    Mes demandes d'investissement
@endsection

@section('content')
    <div class="dz-flex-box">
        
        <!-- En-tête -->
        <div class="mb-4">
            <h5 class="mb-2">💼 Mes demandes d'investissement</h5>
            <p class="text-muted" style="font-size: 14px;">Suivez l'état de vos demandes d'investissement</p>
        </div>

        @if($becomeFinanciers->isEmpty())
            <!-- Message si aucune demande -->
            <div class="text-center py-5">
                <i class="fi fi-rr-document text-muted" style="font-size: 64px; opacity: 0.3;"></i>
                <h6 class="mt-3 text-muted">Aucune demande d'investissement</h6>
                <p class="text-muted" style="font-size: 14px;">Vous n'avez pas encore effectué de demande</p>
                <a href="{{ route('mobile.become.financiers.create') }}" class="btn btn-primary btn-sm mt-3">
                    <i class="fi fi-rr-plus me-2"></i>Nouvelle demande
                </a>
            </div>
        @else
            <!-- Liste des demandes -->
            <div class="dz-list">
                @foreach($becomeFinanciers as $becomeFinancier)
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body p-3">
                            <!-- En-tête avec statut -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="mb-1">{{ $becomeFinancier->first_name }} {{ $becomeFinancier->last_name }}</h6>
                                    <small class="text-muted">
                                        <i class="fi fi-rr-calendar me-1"></i>
                                        {{ $becomeFinancier->created_at->format('d/m/Y') }}
                                    </small>
                                </div>
                                <div>
                                    @if($becomeFinancier->status === 'pending')
                                        <span class="badge bg-warning text-dark">
                                            <i class="fi fi-rr-clock me-1"></i>En attente
                                        </span>
                                    @elseif($becomeFinancier->status === 'approved')
                                        <span class="badge bg-success">
                                            <i class="fi fi-rr-check me-1"></i>Approuvée
                                        </span>
                                    @elseif($becomeFinancier->status === 'rejected')
                                        <span class="badge bg-danger">
                                            <i class="fi fi-rr-cross me-1"></i>Rejetée
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Montant proposé -->
                            <div class="bg-light p-2 rounded mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span style="font-size: 13px; color: #666;">Montant proposé</span>
                                    <h5 class="mb-0 text-primary">{{ number_format($becomeFinancier->proposed_amount, 0, ',', ' ') }} FCFA</h5>
                                </div>
                            </div>

                            <!-- Informations de contact -->
                            <div class="mb-2" style="font-size: 13px;">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fi fi-rr-envelope me-2 text-muted"></i>
                                    <span class="text-muted">{{ $becomeFinancier->email }}</span>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fi fi-rr-phone-call me-2 text-muted"></i>
                                    <span class="text-muted">{{ $becomeFinancier->phone }}</span>
                                </div>
                                <div class="d-flex align-items-start">
                                    <i class="fi fi-rr-marker me-2 text-muted mt-1"></i>
                                    <span class="text-muted">{{ $becomeFinancier->address }}</span>
                                </div>
                            </div>

                            <!-- Raison de la demande -->
                            @if($becomeFinancier->becomeFinancier_reason)
                                <div class="border-top pt-2 mt-2">
                                    <small class="text-muted d-block mb-1"><strong>Raison :</strong></small>
                                    <p class="mb-0" style="font-size: 13px; color: #666;">{{ Str::limit($becomeFinancier->becomeFinancier_reason, 100) }}</p>
                                </div>
                            @endif

                            <!-- Bouton détails -->
                            <div class="text-end mt-3">
                                <a href="{{ route('mobile.become.financiers.show', $becomeFinancier->token) }}" class="btn btn-sm btn-outline-primary">
                                    Voir détails <i class="fi fi-rr-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($becomeFinanciers->hasPages())
                <div class="mt-4">
                    {{ $becomeFinanciers->appends(request()->input())->links('vendor.pagination.bootstrap-4') }}
                </div>
            @endif

            <!-- Bouton nouvelle demande -->
            <div class="mt-4 mb-4">
                <a href="{{ route('mobile.become.financiers.create') }}" class="btn btn-primary btn-block">
                    <i class="fi fi-rr-plus me-2"></i>Nouvelle demande d'investissement
                </a>
            </div>
        @endif

        <!-- Statistiques (optionnel) -->
        <div class="row mt-4">
            <div class="col-4">
                <div class="text-center p-3 bg-warning bg-opacity-10 rounded">
                    <h6 class="mb-0 text-warning">{{ $becomeFinanciers->where('status', 'pending')->count() }}</h6>
                    <small class="text-muted">En attente</small>
                </div>
            </div>
            <div class="col-4">
                <div class="text-center p-3 bg-success bg-opacity-10 rounded">
                    <h6 class="mb-0 text-success">{{ $becomeFinanciers->where('status', 'approved')->count() }}</h6>
                    <small class="text-muted">Approuvées</small>
                </div>
            </div>
            <div class="col-4">
                <div class="text-center p-3 bg-danger bg-opacity-10 rounded">
                    <h6 class="mb-0 text-danger">{{ $becomeFinanciers->where('status', 'rejected')->count() }}</h6>
                    <small class="text-muted">Rejetées</small>
                </div>
            </div>
        </div>

    </div>
@endsection