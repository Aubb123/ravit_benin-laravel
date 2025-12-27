@extends('mobile/layouts/app')

@section('title')
    Compte bloqué
@endsection

@section('content')
    <div class="dz-authentication-area">
        <div class="main-logo">
            <a href="{{ route('mobile.dashboard.index') }}" class="back-btn">
                <i class="feather icon-arrow-left"></i>
            </a>
            
            @include('auth/includes/logo')
        </div>

        <div class="section-head text-center">
            <!-- Icône d'alerte -->
            <div class="alert-icon mb-4">
                <i class="feather icon-alert-circle text-danger" style="font-size: 4rem;"></i>
            </div>
            
            <h3 class="title text-danger mb-3">Votre compte a été bloqué</h3>
            <p class="text-muted mb-4">
                Pour des raisons de sécurité, l'accès à votre compte a été temporairement suspendu.
            </p>
        </div>

        <div class="container">
            <!-- Raisons communes de blocage -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="feather icon-help-circle mr-2"></i> Raisons possibles
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="feather icon-check-circle text-muted mr-2"></i>
                            Activité suspecte détectée
                        </li>
                        <li class="mb-2">
                            <i class="feather icon-check-circle text-muted mr-2"></i>
                            Violation des conditions d'utilisation
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Actions disponibles -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="mb-3">
                        <i class="feather icon-phone mr-2"></i> Que faire maintenant ?
                    </h5>
                </div>
                
                <!-- Contacter le support -->
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-primary">
                        <div class="card-body text-center">
                            <i class="feather icon-headphones text-primary mb-3" style="font-size: 2rem;"></i>
                            <h6 class="card-title">Contacter le support</h6>
                            <p class="card-text text-muted small">
                                Notre équipe est là pour vous aider
                            </p>
                            <a href="tel:+22966123456" class="btn btn-primary btn-sm">
                                <i class="feather icon-phone mr-1"></i> &nbsp; &nbsp; Appeler
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Envoyer un email -->
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-info">
                        <div class="card-body text-center">
                            <i class="feather icon-mail text-info mb-3" style="font-size: 2rem;"></i>
                            <h6 class="card-title">Envoyer un email</h6>
                            <p class="card-text text-muted small">
                                Expliquez votre situation par email
                            </p>
                            <a href="mailto:support@votresite.com?subject=Déblocage de compte" class="btn btn-info btn-sm">
                                <i class="feather icon-mail mr-1"></i>  &nbsp; &nbsp; Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div class="alert alert-info mt-4">
                <h6 class="alert-heading">
                    <i class="feather icon-clock mr-2"></i> Temps de traitement
                </h6>
                <p class="mb-0">
                    Les demandes de déblocage sont généralement traitées sous 24-48 heures ouvrables. 
                    Vous recevrez une notification par email dès que votre demande sera examinée.
                </p>
            </div>

        </div>
    </div>

    <!-- Style personnalisé -->
    <style>
        .alert-icon {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .card {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .card:hover {
            transform: translateY(-2px);
        }
    </style>
@endsection