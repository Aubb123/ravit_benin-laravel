@extends('mobile/layouts/app')

@section('title')
    Détails de la demande
@endsection

@section('content')
    <div class="dz-flex-box">
        
        <!-- En-tête avec statut -->
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('mobile.become.financiers.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fi fi-rr-arrow-left me-1"></i> Retour
                </a>
                @if($becomeFinancier->status === 'pending')
                    <span class="badge bg-warning text-dark px-3 py-2">
                        <i class="fi fi-rr-clock me-1"></i>En attente
                    </span>
                @elseif($becomeFinancier->status === 'approved')
                    <span class="badge bg-success px-3 py-2">
                        <i class="fi fi-rr-check me-1"></i>Approuvée
                    </span>
                @elseif($becomeFinancier->status === 'rejected')
                    <span class="badge bg-danger px-3 py-2">
                        <i class="fi fi-rr-cross me-1"></i>Rejetée
                    </span>
                @endif
            </div>
        </div>

        <!-- Carte principale -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <!-- En-tête de la carte -->
                <div class="p-4 rounded-top">
                    <h5 class="mb-2">💼 Demande d'investissement</h5>
                    <p class="mb-0" style="font-size: 13px; opacity: 0.9;">
                        <i class="fi fi-rr-calendar me-2"></i>
                        Demande effectuée le {{ $becomeFinancier->created_at->format('d/m/Y à H:i') }}
                    </p>
                    <small style="opacity: 0.8;">Référence : #{{ $becomeFinancier->token }}</small>
                </div>

                <!-- Montant proposé (mise en avant) -->
                <div class="p-4 text-center border-bottom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <p class="mb-2 text-white" style="font-size: 14px; opacity: 0.9;">Montant de l'investissement</p>
                    <h2 class="mb-0 text-white font-w700">{{ number_format($becomeFinancier->proposed_amount, 0, ',', ' ') }} FCFA</h2>
                </div>

                <!-- Informations personnelles -->
                <div class="p-4 border-bottom">
                    <h6 class="mb-3 text-primary">
                        <i class="fi fi-rr-user me-2"></i>Informations personnelles
                    </h6>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <small class="text-muted d-block mb-1">Prénom</small>
                            <span class="font-w600">{{ $becomeFinancier->first_name }}</span>
                        </div>
                        <div class="col-6 mb-3">
                            <small class="text-muted d-block mb-1">Nom</small>
                            <span class="font-w600">{{ $becomeFinancier->last_name }}</span>
                        </div>
                    </div>
                </div>

                <!-- Coordonnées -->
                <div class="p-4 border-bottom">
                    <h6 class="mb-3 text-primary">
                        <i class="fi fi-rr-phone-call me-2"></i>Coordonnées
                    </h6>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Email</small>
                        <div class="d-flex align-items-center">
                            <i class="fi fi-rr-envelope me-2 text-primary"></i>
                            <span>{{ $becomeFinancier->email }}</span>
                            <a href="mailto:{{ $becomeFinancier->email }}" class="btn btn-sm btn-outline-primary ms-auto">
                                <i class="fi fi-rr-paper-plane"></i>
                            </a>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Téléphone</small>
                        <div class="d-flex align-items-center">
                            <i class="fi fi-rr-phone-call me-2 text-primary"></i>
                            <span>{{ $becomeFinancier->phone }}</span>
                            <a href="tel:{{ $becomeFinancier->phone }}" class="btn btn-sm btn-outline-primary ms-auto">
                                <i class="fi fi-rr-phone-call"></i>
                            </a>
                        </div>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">Adresse</small>
                        <div class="d-flex align-items-start">
                            <i class="fi fi-rr-marker me-2 text-primary mt-1"></i>
                            <span>{{ $becomeFinancier->address }}</span>
                        </div>
                    </div>
                </div>

                <!-- Raison de la demande -->
                @if($becomeFinancier->request_reason)
                <div class="p-4 border-bottom">
                    <h6 class="mb-3 text-primary">
                        <i class="fi fi-rr-document me-2"></i>Raison de la demande
                    </h6>
                    <div class="bg-light p-3 rounded">
                        <p class="mb-0" style="font-size: 14px; line-height: 1.6; color: #666;">
                            {{ $becomeFinancier->request_reason }}
                        </p>
                    </div>
                </div>
                @endif

                <!-- Timeline / Historique -->
                <div class="p-4">
                    <h6 class="mb-3 text-primary">
                        <i class="fi fi-rr-time-past me-2"></i>Historique
                    </h6>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <small class="text-muted">{{ $becomeFinancier->created_at->format('d/m/Y à H:i') }}</small>
                                <p class="mb-0" style="font-size: 14px;">Demande créée</p>
                            </div>
                        </div>
                        
                        @if($becomeFinancier->status === 'approved')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <small class="text-muted">{{ $becomeFinancier->updated_at->format('d/m/Y à H:i') }}</small>
                                <p class="mb-0 text-success" style="font-size: 14px;"><strong>Demande approuvée</strong></p>
                            </div>
                        </div>
                        @elseif($becomeFinancier->status === 'rejected')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-danger"></div>
                            <div class="timeline-content">
                                <small class="text-muted">{{ $becomeFinancier->updated_at->format('d/m/Y à H:i') }}</small>
                                <p class="mb-0 text-danger" style="font-size: 14px;"><strong>Demande rejetée</strong></p>
                            </div>
                        </div>
                        @else
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <small class="text-muted">En cours</small>
                                <p class="mb-0 text-warning" style="font-size: 14px;">En attente de validation</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations complémentaires selon le statut -->
        @if($becomeFinancier->status === 'pending')
        <div class="alert alert-warning mb-4">
            <div class="d-flex align-items-start">
                <i class="fi fi-rr-info me-3 mt-1"></i>
                <div>
                    <h6 class="alert-heading mb-2">⏳ Demande en cours d'examen</h6>
                    <p class="mb-0" style="font-size: 13px;">
                        Votre demande d'investissement est actuellement en cours d'examen par notre équipe. 
                        Vous recevrez une notification par email dès qu'une décision sera prise.
                    </p>
                </div>
            </div>
        </div>
        @elseif($becomeFinancier->status === 'approved')
        <div class="alert alert-success mb-4">
            <div class="d-flex align-items-start">
                <i class="fi fi-rr-check-circle me-3 mt-1"></i>
                <div>
                    <h6 class="alert-heading mb-2">✅ Demande approuvée</h6>
                    <p class="mb-0" style="font-size: 13px;">
                        Félicitations ! Votre demande d'investissement a été approuvée. 
                        Notre équipe vous contactera sous peu pour finaliser les détails.
                    </p>
                </div>
            </div>
        </div>
        @elseif($becomeFinancier->status === 'rejected')
        <div class="alert alert-danger mb-4">
            <div class="d-flex align-items-start">
                <i class="fi fi-rr-cross-circle me-3 mt-1"></i>
                <div>
                    <h6 class="alert-heading mb-2">❌ Demande rejetée</h6>
                    <p class="mb-0" style="font-size: 13px;">
                        Malheureusement, votre demande n'a pas pu être acceptée. 
                        N'hésitez pas à nous contacter pour plus d'informations.
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Actions -->
        <div class="row mb-4">
            <div class="col-6">
                <a href="{{ route('mobile.become.financiers.index') }}" class="btn btn-outline-secondary btn-block">
                    <i class="fi fi-rr-arrow-left me-2"></i>Retour
                </a>
            </div>
            @if($becomeFinancier->status === 'pending')
                <div class="col-6">
                    <form id="delete-form-{{$becomeFinancier->token}}" action="{{ route('mobile.become.financiers.destroy', $becomeFinancier->token) }}" method="POST" >
                        @csrf
                        @method('DELETE')

                        <button type="button" class="btn btn-danger btn-block" onclick="confirmDelete('{{$becomeFinancier->token}}', 'Êtes-vous sûr de vouloir supprimer cette demande ?')">
                            <i class="fi fi-rr-trash me-2"></i>Annuler
                        </button>
                    </form>
                </div>
            @endif
        </div>

    </div>

    <!-- Styles CSS pour la timeline -->
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e0e0e0;
        }
        .timeline-item {
            position: relative;
            padding-bottom: 20px;
        }
        .timeline-item:last-child {
            padding-bottom: 0;
        }
        .timeline-marker {
            position: absolute;
            left: -26px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 3px solid #fff;
            box-shadow: 0 0 0 2px #e0e0e0;
        }
        .timeline-content {
            padding-left: 10px;
        }
    </style>
@endsection