@extends('mobile/layouts/app')

@section('title')
    Devenir Investisseur
@endsection

@section('content')
    <div class="dz-flex-box">
        
        <!-- En-tête informatif -->
        <div class="mb-4">
            <div class="alert alert-warning border-warning" style="border-left: 5px solid #ffc107; background-color: #fff9e6;">
                <div class="d-flex align-items-start">
                    <i class="fi fi-rr-chart-line-up font-20 text-warning me-3 mt-1"></i>
                    <div>
                        <h6 class="alert-heading text-warning mb-2"><strong>💎 Devenir Investisseur</strong></h6>
                        <p class="mb-2" style="font-size: 14px; line-height: 1.5;">
                            Participez au développement de notre entreprise en investissant dans notre structure. Bénéficiez d'un retour sur capital attractif et contribuez à notre croissance.
                        </p>
                        <div class="mt-2 p-2 bg-light rounded" style="font-size: 13px; color: black; font-weight: 600;">
                            <strong>📋 Processus :</strong> Remplissez ce formulaire avec vos informations et le montant que vous souhaitez investir. Notre équipe étudiera votre demande sous 48h.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire de demande -->
        <form action="{{ route('mobile.become.financiers.store') }}" method="POST">
            @csrf

            <!-- Informations personnelles -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="mb-3 text-primary">
                        <i class="fi fi-rr-user me-2"></i>Informations personnelles
                    </h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="first_name">Prénom <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fi fi-rr-user"></i></span>
                                <input type="text" id="first_name" class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name', '') }}" placeholder="Jean" required>
                            </div>
                            @error('first_name') 
                                <div class="text-danger mt-1" style="font-size: 13px;">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="last_name">Nom <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fi fi-rr-user"></i></span>
                                <input type="text" id="last_name" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name', '') }}" placeholder="Dupont" required>
                            </div>
                            @error('last_name') 
                                <div class="text-danger mt-1" style="font-size: 13px;">{{ $message }}</div> 
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fi fi-rr-envelope"></i></span>
                            <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', getUserAuth()->email ?? '') }}" placeholder="jean.dupont@exemple.com" required>
                        </div>
                        @error('email') 
                            <div class="text-danger mt-1" style="font-size: 13px;">{{ $message }}</div> 
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="phone">Téléphone <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fi fi-rr-phone-call"></i></span>
                            <input type="tel" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', getUserAuth()->phone ?? '') }}" placeholder="+229 XX XX XX XX" required>
                        </div>
                        @error('phone') 
                            <div class="text-danger mt-1" style="font-size: 13px;">{{ $message }}</div> 
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="address">Adresse complète <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fi fi-rr-marker"></i></span>
                            <textarea class="form-control dz-textarea @error('address') is-invalid @enderror" name="address" id="address" rows="3" placeholder="Entrez votre adresse complète (rue, quartier, ville)" required>{{ old('address', getUserAuth()->address ?? '') }}</textarea>
                            {{ old('address', getUserAuth()->address ?? '') }}</textarea>
                        </div>
                        @error('address') 
                            <div class="text-danger mt-1" style="font-size: 13px;">{{ $message }}</div> 
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Détails de l'investissement -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="mb-3 text-warning">
                        <i class="fi fi-rr-money-bill-wave me-2"></i>Détails de l'investissement
                    </h6>

                    <div class="mb-3">
                        <label class="form-label" for="proposed_amount">Montant proposé (FCFA) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fi fi-rr-coins"></i></span>
                            <input type="number" id="proposed_amount" class="form-control @error('proposed_amount') is-invalid @enderror" name="proposed_amount" value="{{ old('proposed_amount') }}" placeholder="Exemple : 500000" min="0"step="1000"required>
                            <span class="input-group-text">FCFA</span>
                        </div>
                        <small class="text-muted">Montant minimum recommandé : 100 000 FCFA</small>
                        @error('proposed_amount') 
                            <div class="text-danger mt-1" style="font-size: 13px;">{{ $message }}</div> 
                        @enderror
                    </div>

                    <!-- Suggestions de montants (optionnel) -->
                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">Suggestions de montants :</small>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-sm btn-outline-warning amount-suggestion" data-amount="100000">100 000 FCFA</button>
                            <button type="button" class="btn btn-sm btn-outline-warning amount-suggestion" data-amount="250000">250 000 FCFA</button>
                            <button type="button" class="btn btn-sm btn-outline-warning amount-suggestion" data-amount="500000">500 000 FCFA</button>
                            <button type="button" class="btn btn-sm btn-outline-warning amount-suggestion" data-amount="1000000">1 000 000 FCFA</button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="request_reason">Pourquoi souhaitez-vous investir ? <span class="text-danger">*</span></label>
                        <textarea  class="form-control dz-textarea @error('request_reason') is-invalid @enderror"  name="request_reason"  id="request_reason"  rows="5"  placeholder="Parlez-nous de vos motivations, vos objectifs d'investissement, votre expérience dans le domaine..."  maxlength="1000" required
                        >{{ old('request_reason') }}</textarea>
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Maximum 1000 caractères</small>
                            <small class="text-muted">
                                <span id="char-count">0</span> / 1000
                            </small>
                        </div>
                        @error('request_reason') 
                            <div class="text-danger mt-1" style="font-size: 13px;">{{ $message }}</div> 
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Informations importantes -->
            <div class="alert alert-info mb-4" style="font-size: 13px;">
                <h6 class="alert-heading"><i class="fi fi-rr-info me-2"></i>À savoir</h6>
                <ul class="mb-0" style="padding-left: 20px; line-height: 1.8;">
                    <li>Votre demande sera étudiée sous 48 heures ouvrables</li>
                    <!-- <li>Vous recevrez une notification par email une fois que votre demande sera traitée</li> -->
                    <li>Un contrat d'investissement vous sera proposé si votre demande est acceptée</li>
                    <li>Toutes les informations fournies sont confidentielles</li>
                </ul>
            </div>

            <!-- Conditions d'utilisation -->
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                    <label class="form-check-label" for="terms" style="font-size: 13px;">
                        J'accepte les <a href="#" class="text-primary">conditions générales</a> et je certifie l'exactitude des informations fournies <span class="text-danger">*</span>
                    </label>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="row mb-4">
                <div class="col-12">
                    <button type="submit" class="btn btn-warning btn-block text-white">
                        <i class="fi fi-rr-paper-plane me-2"></i>Soumettre ma demande
                    </button>
                </div>
                <div class="col-12 mt-3">
                    <a href="{{ route('mobile.become.financiers.index') }}" class="btn btn-outline-secondary btn-block">
                        <i class="fi fi-rr-arrow-left me-2"></i>Retour
                    </a>
                </div>
            </div>

        </form>

        <!-- Section aide -->
        <div class="card border-0 bg-light mb-4">
            <div class="card-body p-3 text-center">
                <p class="mb-2" style="font-size: 14px;">
                    <strong>Besoin d'aide ?</strong>
                </p>
                <p class="mb-0" style="font-size: 13px; color: #666;">
                    Contactez notre équipe support au <a href="tel:+229XXXXXXXX" class="text-primary">+229 XX XX XX XX</a>
                </p>
            </div>
        </div>

    </div>

    <!-- JavaScript pour les interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Compteur de caractères pour la raison
            const reasonTextarea = document.getElementById('request_reason');
            const charCount = document.getElementById('char-count');
            
            if (reasonTextarea && charCount) {
                reasonTextarea.addEventListener('input', function() {
                    charCount.textContent = this.value.length;
                });
                // Initialiser le compteur
                charCount.textContent = reasonTextarea.value.length;
            }

            // Suggestions de montants
            const amountInput = document.getElementById('proposed_amount');
            const suggestions = document.querySelectorAll('.amount-suggestion');
            
            suggestions.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const amount = this.getAttribute('data-amount');
                    amountInput.value = amount;
                    
                    // Effet visuel
                    suggestions.forEach(s => s.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // Formatage du montant (optionnel)
            if (amountInput) {
                amountInput.addEventListener('blur', function() {
                    if (this.value) {
                        // Format avec des espaces
                        const formatted = parseInt(this.value).toLocaleString('fr-FR');
                        console.log('Montant formaté:', formatted);
                    }
                });
            }
        });
    </script>

    <!-- Styles additionnels -->
    <style>
        .amount-suggestion.active {
            background-color: #ffc107;
            color: white;
            border-color: #ffc107;
        }
        .input-group-text {
            background-color: #f8f9fa;
        }
        .gap-2 {
            gap: 0.5rem;
        }
    </style>
@endsection