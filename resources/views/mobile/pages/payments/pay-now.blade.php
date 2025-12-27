@extends('mobile/layouts/app')

@section('title')
    Paiement Immédiat
@endsection

@section('content')

    @if(session()->has('session_payment')) 

        @include('mobile/layouts/includes/payment-page')

    @else

        <div class="account-section">
            <h4>Procédez au paiement de votre commande facilement</h4>
            
            <!-- Affichage des informations de commande -->
            <div class="order-summary mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Récapitulatif de la commande</h5>
                        @if(isset($orders) || isset($orderData))
                            <div class="row">
                                <div class="col-6"><strong>Montant total :</strong></div>
                                <div class="col-6 text-end">{{ calculateOrderTotalWithDelivery($orders)['currentOrderAmount']; }} FCFA</div>
                            </div>
                            @if(isset($orders['delivery_type']))
                                <div class="row">
                                    <div class="col-6"><strong>Type de livraison :</strong></div>
                                    @if($orders['delivery_type'] == 'home')
                                        <div class="col-6 text-end">À domicile</div>
                                    @endif
                                    @if($orders['delivery_type'] == 'pickup')
                                        <div class="col-6 text-end">Retrait en personne</div>
                                    @endif
                                </div>
                            @endif
                            @if(isset($orderData['fullname']))
                                <div class="row">
                                    <div class="col-6"><strong>Nom :</strong></div>
                                    <div class="col-6 text-end">{{ $orderData['fullname'] }}</div>
                                </div>
                            @endif
                            @if(isset($orderData['phone']))
                                <div class="row">
                                    <div class="col-6"><strong>Téléphone :</strong></div>
                                    <div class="col-6 text-end">{{ $orderData['phone'] }}</div>
                                </div>
                            @endif
                            @if(isset($orders['is_customized']) && $orders['is_customized'])
                                <div class="row">
                                    <div class="col-6"><strong>Commande :</strong></div>
                                    <div class="col-6 text-end"><span class="badge bg-info">Personnalisée</span></div>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            <form class="m-b20" method="post" action="{{ route('mobile.payments.process') }}">
                @csrf

                <!-- Sélection du moyen de paiement -->
                <div class="mb-4">
                    <label class="form-label">Choisissez votre moyen de paiement</label>
                    
                    <!-- Input caché pour stocker la valeur sélectionnée -->
                    <input type="hidden" id="paymentMethodToken" name="paymentMethodToken" value="{{ old('paymentMethodToken', '') }}">
                    
                    <!-- Options de paiement -->
                    <div class="row">
                        @foreach($paymentMethods as $paymentMethod)
                            <div class="col-12 mb-3">
                                <div class="card " style="cursor: pointer;">
                                    <div class="card-body">
                                        <div class="form-check">
                                            <input class="form-check-input payment-method-radio" type="radio" name="paymentMethodRadio" id="payment_{{ $paymentMethod->id }}" value="{{ $paymentMethod->token }}" data-payment-id="{{ $paymentMethod->id }}" data-payment-token="{{ $paymentMethod->token }}" data-payment-name="{{ $paymentMethod->name }}" {{ old('paymentMethodToken') == $paymentMethod->token ? 'checked' : '' }}>
                                            <label class="form-check-label d-flex align-items-center w-100" for="payment_{{ $paymentMethod->id }}">
                                                <span class="me-3">
                                                    @if($paymentMethod->id == 3)
                                                        <i class="fas fa-mobile-alt text-warning fa-2x"></i>
                                                    @elseif($paymentMethod->id == 4)
                                                        <i class="fas fa-wallet text-info fa-2x"></i>
                                                    @else
                                                        <i class="fas fa-user text-primary fa-2x"></i>
                                                    @endif
                                                </span>
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold">{{ $paymentMethod->name }}</div>
                                                    <small class="text-muted">
                                                        @if($paymentMethod->id == 3)
                                                            Paiement rapide et sécurisé avec MTN Mobile Money
                                                        @elseif($paymentMethod->id == 4)
                                                            Paiement instantané avec votre portefeuille électronique
                                                        @else
                                                            Paiement sécurisé en ligne
                                                        @endif
                                                    </small>
                                                </div>
                                                <span class="badge bg-success ms-2">
                                                    <i class="fas fa-check"></i>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @error('paymentMethodToken') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                
                <!-- Montant à payer (lecture seule) -->
                <div class="mb-4">
                    <label class="form-label" for="amount">Montant à payer</label>
                    <div class="input-group input-mini input-lg">
                        <input type="number" id="amount" class="form-control bg-light" value="{{ calculateOrderTotalWithDelivery($orders)['currentOrderAmount']; }}" readonly>
                        <span class="input-group-text">FCFA</span>
                    </div>
                </div>

                <!-- Numéro de téléphone pour le paiement -->
                <div class="mb-4 d-none" id="phone_section">
                    <label class="form-label" for="number_phone">Numéro de téléphone pour le paiement</label>
                    <div class="input-group input-mini input-lg">
                        <input type="tel" id="number_phone" class="form-control" name="number_phone" value="{{ old('number_phone', $orderData['phone'] ?? '') }}" placeholder="+22901XXXXXXXX" pattern="^\+2290\d{9}$" title="Format: +229 01XXXXXXXX">
                    </div>
                    @error('number_phone') <div class="text-danger">{{ $message }}</div> @enderror
                    <small class="form-text text-muted">Ce numéro sera utilisé pour effectuer le paiement mobile</small>
                </div>


                <!-- Boutons de paiement (cachés par défaut) -->
                <div id="submit-buttons-container">
                    @foreach($paymentMethods as $paymentMethod)
                        @if($paymentMethod->id == 3)
                            <button type="submit" id="payment-btn-{{ $paymentMethod->id }}" class="btn btn-lg w-100 btn-warning rounded-pill mb-3 d-none">
                                <i class="fas fa-mobile-alt me-2"></i>Payer {{ calculateOrderTotalWithDelivery($orders)['currentOrderAmount']; }} FCFA avec {{ $paymentMethod->name }}
                            </button>
                        @elseif($paymentMethod->id == 4)
                            <button type="submit" id="payment-btn-{{ $paymentMethod->id }}" class="btn btn-lg w-100 btn rounded-pill mb-3 d-none" style="background-color: #0676ffff; color: white;">
                                <i class="fas fa-wallet me-2"></i>Payer {{ calculateOrderTotalWithDelivery($orders)['currentOrderAmount']; }} FCFA avec {{ $paymentMethod->name }}
                            </button>
                        @else 
                            <button type="submit" id="payment-btn-{{ $paymentMethod->id }}" class="btn btn-lg w-100 btn-primary rounded-pill mb-3 d-none">
                                <i class="fas fa-credit-card me-2"></i>Payer {{ calculateOrderTotalWithDelivery($orders)['currentOrderAmount']; }} FCFA avec {{ $paymentMethod->name }}
                            </button>
                        @endif
                    @endforeach
                </div>

                <input type="hidden" name="amount" value="{{ calculateOrderTotalWithDelivery($orders)['currentOrderAmount']; }}">

            </form>
            
            <!-- Message informatif (affiché seulement quand aucun moyen n'est sélectionné) -->
            <div class="text-center" id="info-message">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Information :</strong> Sélectionnez votre méthode de paiement préférée ci-dessus.<br>
                    Vérifiez que le numéro de téléphone saisi est correct et correspond à votre compte Mobile Money.<br>
                    Après validation, suivez les instructions qui s'afficheront pour confirmer la transaction.<br>
                    <small class="d-block mt-2 text-muted">🔒 Paiement 100% sécurisé</small>
                </div>
            </div>
            
            <!-- Bouton retour -->
            <div class="text-center mt-4">
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
            </div>
        </div>
        
        <style>
            .payment-card {
                border: 2px solid #e9ecef;
                transition: all 0.3s ease;
            }
            
            .payment-card:hover {
                border-color: #007bff;
                box-shadow: 0 4px 8px rgba(0,123,255,0.1);
            }
            
            .payment-method-radio:checked + label .payment-card {
                border-color: #28a745;
                background-color: #f8fff9;
            }
            
            .order-summary .card {
                border-left: 4px solid #007bff;
            }
            
            .payment-card.selected {
                border-color: #28a745;
                background-color: #f8fff9;
            }
        </style>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const paymentRadios = document.querySelectorAll('.payment-method-radio');
                const hiddenInput = document.getElementById('paymentMethodToken');
                const allSubmitButtons = document.querySelectorAll('#submit-buttons-container button[type="submit"]');
                const infoMessage = document.getElementById('info-message');
                const phoneSection = document.getElementById('phone_section');
                const paymentCards = document.querySelectorAll('.payment-card');

                // Gérer le clic sur les cartes de paiement
                paymentCards.forEach(card => {
                    card.addEventListener('click', function() {
                        const radio = this.querySelector('.payment-method-radio');
                        if (radio) {
                            radio.checked = true;
                            radio.dispatchEvent(new Event('change'));
                        }
                    });
                });

                paymentRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        if (this.checked) {
                            // Récupérer les données du radio sélectionné
                            const paymentId = this.dataset.paymentId;
                            const paymentToken = this.dataset.paymentToken;
                            
                            // Mettre à jour l'input caché
                            hiddenInput.value = paymentToken;
                            
                            // Réinitialiser toutes les cartes
                            paymentCards.forEach(card => {
                                card.classList.remove('selected');
                            });
                            
                            // Mettre en évidence la carte sélectionnée
                            const selectedCard = this.closest('.payment-card');
                            if (selectedCard) {
                                selectedCard.classList.add('selected');
                            }
                            
                            // Masquer tous les boutons de soumission
                            allSubmitButtons.forEach(btn => {
                                btn.classList.add('d-none');
                                btn.classList.remove('d-block');
                            });
                            
                            // Masquer le message informatif
                            infoMessage.classList.add('d-none');

                            // Afficher ou cacher le champ téléphone selon la méthode choisie
                            if (parseInt(paymentId) === 3) {
                                // Si la méthode est MTN Mobile Money, on affiche le champ
                                phoneSection.classList.remove('d-none');
                            } else {
                                // Sinon, on le masque
                                phoneSection.classList.add('d-none');
                            }

                            
                            // Afficher le bouton correspondant à l'ID sélectionné
                            const targetButton = document.getElementById(`payment-btn-${paymentId}`);
                            if (targetButton) {
                                targetButton.classList.remove('d-none');
                                targetButton.classList.add('d-block');
                                
                                // Faire défiler vers le bouton
                                setTimeout(() => {
                                    targetButton.scrollIntoView({ 
                                        behavior: 'smooth', 
                                        block: 'center' 
                                    });
                                }, 200);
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