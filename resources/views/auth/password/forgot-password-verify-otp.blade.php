@extends('mobile/layouts/app')

@section('title')
    Réinitialisation du mot de passe
@endsection

@section('content')
    <div class="dz-authentication-area">
        <!-- Header avec logo et bouton retour -->
        <div class="main-logo mb-4">
            <a href="{{ route('login') }}" class="back-btn">
                <i class="feather icon-arrow-left"></i>
            </a>
            @include('auth/includes/logo')
        </div>

        <!-- Container principal centré -->
        <div class="col-12 col-md-12 col-lg-12">
            
            <!-- En-tête avec icône -->
            <div class="text-center mb-4">
                <div class="mb-3">
                    <i class="feather icon-lock text-primary" style="font-size: 3rem;"></i>
                </div>
                <h2 class="fw-bold mb-2">Code de réinitialisation</h2>
                <p class="text-muted">
                    Nous avons envoyé un code de réinitialisation à<br>
                    <strong class="text-primary">{{ $user->email }}</strong>
                </p>
            </div>

            <!-- Formulaire de vérification du code -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <form action="{{ route('forgot.password.verify.otp.store', $user->token) }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $user->email }}">
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold mb-2" for="reset-code">
                                <i class="feather icon-key me-2"></i>Code de réinitialisation
                            </label>
                            <input type="text" id="reset-code" class="form-control form-control-lg text-center fw-bold border-2" name="otp_code" value="{{ old('otp_code', '') }}" 
                                placeholder="000000" maxlength="6" pattern="[0-9]{6}" required autocomplete="one-time-code" style="letter-spacing: 0.5rem; font-size: 1.25rem;"
                            >
                            @error('otp_code') <div class="text-danger">{{ $message }}</div> @enderror
        					@error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                            <i class="feather icon-check me-2"></i>Vérifier le code
                        </button>
                    </form>
                </div>
            </div>

            <!-- Informations sur l'expiration -->
            <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                <i class="feather icon-info me-2"></i>
                <div class="small">
                    <strong>Important :</strong> Ce code expire dans 10 minutes et ne peut être utilisé qu'une seule fois.
                </div>
            </div>

            <!-- Section de retour à la connexion -->
            <div class="text-center">
                <div class="border-top pt-3">
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-sm rounded-pill">
                        <i class="feather icon-arrow-left me-1"></i>Retour à la connexion
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection