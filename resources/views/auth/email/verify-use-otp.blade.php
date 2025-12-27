@extends('mobile/layouts/app')

@section('title')
    Vérification
@endsection

@section('content')
    <div class="dz-authentication-area">
        <!-- Header avec logo et bouton retour -->
        <div class="main-logo mb-4">
            <a href="javascript:void(0);" class="back-btn">
                <i class="feather icon-arrow-left"></i>
            </a>
            @include('auth/includes/logo')
        </div>

        <!-- Container principal centré -->
                <div class="col-12 col-md-12 col-lg-12">
                    
                    <!-- En-tête avec icône -->
                    <div class="text-center mb-4">
                        <h2 class="fw-bold mb-2">Vérifiez votre email</h2>
                        <p class="text-muted">
                            Nous avons envoyé un code de vérification à<br>
                            <strong class="text-primary">{{ $user->email }}</strong>
                        </p>
                    </div>

                    <!-- Formulaire de vérification OTP -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <form action="{{ route('email.confirm') }}" method="POST">
                                @csrf
                                
                                <div class="mb-4">
                                    <label class="form-label fw-semibold mb-2" for="otp-code">
                                        <i class="feather icon-lock me-2"></i>Code de vérification
                                    </label>
                                    <input 
                                        type="text" 
                                        id="otp-code" 
                                        class="form-control form-control-lg text-center fw-bold border-2" 
                                        name="otp-code" 
                                        value="{{ old('otp-code', '') }}" 
                                        placeholder="000000"
                                        maxlength="6"
                                        pattern="[0-9]{6}"
                                        required
                                        autocomplete="one-time-code"
                                        style="letter-spacing: 0.5rem; font-size: 1.25rem;"
                                    >
                                    @error('otp-code') 
                                        <div class="text-danger small mt-2">
                                            <i class="feather icon-alert-circle me-1"></i>{{ $message }}
                                        </div> 
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                                    <i class="feather icon-check me-2"></i>Vérifier le code
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Section de renvoi de code -->
                    <div class="text-center mb-4">
                        <div class="border-top pt-3">
                            <p class="text-muted small mb-2">Vous n'avez pas reçu le code ?</p>
                            <form method="POST" action="{{ route('email.resend') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill">
                                    <i class="feather icon-refresh-cw me-1"></i>Renvoyer le code
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Section de changement d'email -->
                    <div class="card border-0 bg-light mb-4">
                        <div class="card-header bg-transparent border-0 pb-2">
                            <button class="btn btn-link text-decoration-none p-0 w-100 text-start fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#changeEmailSection">
                                <i class="feather icon-edit-2 me-2"></i>Changer l'adresse email
                                <i class="feather icon-chevron-down float-end mt-1"></i>
                            </button>
                        </div>
                        <div class="collapse" id="changeEmailSection">
                            <div class="card-body pt-0">
                                <form method="POST" action="{{ route('email.change') }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label class="form-label small fw-medium" for="email">Nouvelle adresse email</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather icon-mail text-muted"></i>
                                            </span>
                                            <input 
                                                type="email" 
                                                id="email" 
                                                class="form-control border-start-0" 
                                                name="email" 
                                                value="{{ old('email', $user->email) }}" 
                                                placeholder="nouvelle@email.com" 
                                                required
                                            >
                                        </div>
                                        @error('email') 
                                            <div class="text-danger small mt-1">
                                                <i class="feather icon-alert-circle me-1"></i>{{ $message }}
                                            </div> 
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-success btn-sm rounded-pill">
                                        <i class="feather icon-save me-1"></i>Sauvegarder
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Section de déconnexion -->
                    <div class="text-center">
                        <div class="border-top pt-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">
                                    <i class="feather icon-log-out me-1"></i>Se déconnecter
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const otpInput = document.getElementById('otp-code');
            
            // Auto-focus sur le champ OTP
            otpInput.focus();
            
            // Formatage automatique du code OTP (seulement les chiffres)
            otpInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                e.target.value = value;
            });
            
            // Animation du bouton collapse
            const collapseButton = document.querySelector('[data-bs-target="#changeEmailSection"]');
            const collapseIcon = collapseButton.querySelector('.feather.icon-chevron-down');
            
            document.getElementById('changeEmailSection').addEventListener('show.bs.collapse', function() {
                collapseIcon.style.transform = 'rotate(180deg)';
            });
            
            document.getElementById('changeEmailSection').addEventListener('hide.bs.collapse', function() {
                collapseIcon.style.transform = 'rotate(0deg)';
            });
        });
    </script>
@endsection