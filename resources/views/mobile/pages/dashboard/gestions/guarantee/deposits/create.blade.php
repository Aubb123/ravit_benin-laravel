@extends('mobile/layouts/app')

@section('title')
    dashboard/gestions/deposits/guarantee/create
@endsection

@section('content')

    @if(session()->has('session_payment')) 
        @php
            $session_payment = session('session_payment');
        @endphp

        <!-- Header -->
        <div class="card-header # d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-semibold">Autoriser le paiement</h5>
            <button type="button" class="btn-close btn-close-white" aria-label="Close"></button>
        </div>
        
        <!-- Body -->
        <div class="card-body p-4 text-center #">
            <!-- Icon -->
            <div class="mb-4">
                <div class="bg-secondary rounded-3 d-inline-flex align-items-center justify-content-center position-relative" style="width: 80px; height: 80px;">
                    <div class="bg-warning text-dark rounded-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-comment-dots fs-5"></i>
                    </div>
                </div>
                <!-- Triangle pointer -->
                <div class="d-flex justify-content-center mt-2">
                    <div class="bg-secondary" style="width: 0; height: 0; border-left: 8px solid transparent; border-right: 8px solid transparent; border-top: 8px solid #6c757d;"></div>
                </div>
            </div>
            
            <!-- Step 1 -->
            <div class="d-flex align-items-center mb-3 text-start">
                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 24px; height: 24px; min-width: 24px;">
                    <small class="fw-bold">1</small>
                </div>
                <div>
                    <p class="mb-1 #-50">Recevez une invite sur votre numéro de mobile</p>
                    <div class="d-flex align-items-center">
                        <span class="bg-warning text-dark px-2 py-1 rounded-2 me-2 small fw-semibold">MTN</span>
                        <span class="#">: {{ $session_payment['phone'] }} </span>
                    </div>
                </div>
            </div>
            
            <!-- Step 2 -->
            <div class="d-flex align-items-center mb-4 text-start">
                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 24px; height: 24px; min-width: 24px;">
                    <small class="fw-bold">2</small>
                </div>
                <div>
                    <p class="mb-1 #-50">Autoriser le paiement</p>
                    <h4 class="mb-0 # fw-bold"> {{ $session_payment['amount'] }} XOF</h4>
                </div>
            </div>
            
            <!-- Timer -->
            {{--<div class="d-flex align-items-center justify-content-center mb-4 #-50">
                <i class="fas fa-clock me-2"></i>
                <small>Veuillez terminer le paiement dans les</small>
                <span class="# fw-bold ms-2">07 : 42</span>
            </div>--}}
            
            <div class="row">
                <div class="col-12 d-flex justify-content-center mb-3">
                    <div class="col-12 me-2">
                        <a href="{{ route('mobile.deposits.guarantee.checkMtn', $session_payment['deposit_token']) }}" class="btn btn-info w-100 py-2 fw-semibold">
                            J'ai autorisé le paiement
                        </a>
                    </div>
                </div>
            </div>

        </div>
    @else
        <div class="account-section">
            <h4>Faites des dépôts sur votre crédit actif facilement avec MTN Mobile Money</h4>
            <form class="m-b20" method="POST" action="{{ route('mobile.deposits.guarantee.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label" for="amount">Montant à recharger</label>
                    <div class="input-group input-mini input-lg">
                        <input type="number" id="amount" class="form-control" name="amount" value="{{ old('amount', '') }}" placeholder="1" min="1" required>
                    </div>
                    @error('amount') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4" id="phone_section">
                    <label class="form-label" for="number_phone">Numéro de téléphone</label>
                    <div class="input-group input-mini input-lg">
                        <input type="tel" id="number_phone" class="form-control" name="number_phone" value="{{ old('number_phone', '') }}" placeholder="+22901XXXXXXXX" pattern="^\+2290\d{9}$" title="Format: +22901XXXXXXXX" required>
                    </div>
                    @error('number_phone') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Moyen de paiement</label>
                    
                    <!-- Input caché pour stocker la valeur sélectionnée -->
                    <input type="hidden" id="paymentMethodToken" name="paymentMethodToken" value="{{ old('paymentMethodToken', '') }}">
                    
                    <!-- Cases à cocher avec Bootstrap -->
                    <div class="row">
                        @foreach($paymentMethods as $paymentMethod)
                            <div class="col-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input payment-method-radio" type="radio" name="paymentMethodRadio" id="payment_{{ $paymentMethod->id }}" value="{{ $paymentMethod->token }}" data-payment-id="{{ $paymentMethod->id }}" data-payment-token="{{ $paymentMethod->token }}" data-payment-name="{{ $paymentMethod->name }}" {{ old('paymentMethodToken') == $paymentMethod->token ? 'checked' : '' }}>
                                    <label class="form-check-label d-flex align-items-center" for="payment_{{ $paymentMethod->id }}">
                                        <span class="me-2">
                                            @if($paymentMethod->id == 3)
                                                <i class="fas fa-mobile-alt text-warning"></i>
                                            @endif
                                            @if($paymentMethod->id == 4)
                                                <i class="fas fa-wallet text-info"></i>
                                            @endif
                                        </span>
                                        <span class="fw-medium">{{ $paymentMethod->name }}</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @error('paymentMethodToken') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <!-- Boutons de soumission (cachés par défaut) -->
                <div id="submit-buttons-container">
                    @foreach($paymentMethods as $paymentMethod)
                        @if($paymentMethod->id == 3)
                            <button type="submit" id="payment-btn-{{ $paymentMethod->id }}" class="btn btn-lg w-100 btn-primary rounded-pill mb-3 d-none">
                                <i class="fas fa-credit-card me-2"></i>Payer avec {{ $paymentMethod->name }}
                            </button>
                        @elseif($paymentMethod->id == 4)
                            <button type="submit" id="payment-btn-{{ $paymentMethod->id }}" class="btn btn-lg w-100 btn rounded-pill mb-3 d-none" style="background-color: #0676ffff;">
                                <i class="fas fa-wallet me-2"></i>Payer avec {{ $paymentMethod->name }}
                            </button>
                        @else
                            <button type="submit" id="payment-btn-{{ $paymentMethod->id }}" class="btn btn-lg w-100 btn-primary rounded-pill mb-3 d-none">
                                <i class="fas fa-mobile-alt me-2"></i>Recharger avec {{ $paymentMethod->name }}
                            </button>
                        @endif
                    @endforeach
                </div>

            </form>
            
            <!-- Message informatif (affiché seulement quand aucun moyen n'est sélectionné) -->
            <div class="text-center" id="info-message">
                <div class="alert alert-info">
                    <strong>Information :</strong> Veuillez vérifier que le numéro de téléphone saisi est correct et correspond à votre compte Mobile Money.<br>
                    Après avoir sélectionné votre moyen de paiement et validé la recharge, suivez les instructions qui s'afficheront pour confirmer la transaction sur votre téléphone.<br>
                    En cas de problème ou de retard de crédit, contactez le support client avec le reçu de paiement.<br>
                </div>
            </div>
            <div class="text-center">
                <p class="text-muted">La recharge sera créditée instantanément sur votre compte une fois le paiement effectué avec succès.</p>
            </div>
        </div>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const paymentRadios = document.querySelectorAll('.payment-method-radio');
                const hiddenInput = document.getElementById('paymentMethodToken');
                const allSubmitButtons = document.querySelectorAll('#submit-buttons-container button[type="submit"]');
                const infoMessage = document.getElementById('info-message');

                paymentRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        if (this.checked) {
                            // Récupérer les données du radio sélectionné
                            const paymentId = this.dataset.paymentId;
                            const paymentToken = this.dataset.paymentToken;
                            
                            // Mettre à jour l'input caché
                            hiddenInput.value = paymentToken;
                            
                            // Masquer tous les boutons de soumission
                            allSubmitButtons.forEach(btn => {
                                btn.classList.add('d-none');
                                btn.classList.remove('d-block');
                            });
                            
                            // Masquer le message informatif
                            infoMessage.classList.add('d-none');
                            
                            // Afficher le bouton correspondant à l'ID sélectionné
                            const targetButton = document.getElementById(`payment-btn-${paymentId}`);
                            if (targetButton) {
                                targetButton.classList.remove('d-none');
                                targetButton.classList.add('d-block');
                            }
                            
                            // Afficher automatiquement les boutons pour les IDs 3 et 4
                            if (paymentId == 3 || paymentId == 4) {
                                const specificButton = document.getElementById(`payment-btn-${paymentId}`);
                                if (specificButton) {
                                    specificButton.classList.remove('d-none');
                                    specificButton.classList.add('d-block');
                                }
                            }
                        }
                    });
                });

                // Restaurer l'état si une valeur était déjà sélectionnée (old input)
                const oldValue = hiddenInput.value;
                if (oldValue) {
                    const selectedRadio = document.querySelector(`input[data-payment-token="${oldValue}"]`);
                    if (selectedRadio) {
                        selectedRadio.checked = true;
                        selectedRadio.dispatchEvent(new Event('change'));
                    }
                }
                
                // Afficher le message informatif si aucun moyen n'est sélectionné
                const checkedRadio = document.querySelector('.payment-method-radio:checked');
                if (!checkedRadio) {
                    infoMessage.classList.remove('d-none');
                }
            });
        </script>
    @endif

@endsection