 @extends('mobile/layouts/app')

@section('title')
    Confirmer le paiement
@endsection

@section('content')

    @if(session()->has('session_payment')) 

        @include('mobile/layouts/includes/payment-page')

    @else
        <div class="account-section">
            <h4> Payée votre commande avec MTN Mobile Money, sans souci !</h4>
            <form class="m-b20" method="POST" action="{{ route('mobile.payments.confirm.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label" for="amount">Montant à payer</label>
                    <div class="input-group input-mini input-lg">
                        <input type="number" id="amount" class="form-control" name="amount" value="{{ old('amount', $order->amount_total) }}" placeholder="1" min="1" disabled>
                    </div>
                    @error('amount') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4" id="phone_section">
                    <label class="form-label" for="number_phone">Numéro de téléphone</label>
                    <div class="input-group input-mini input-lg">
                        <input type="tel" id="number_phone" class="form-control" name="number_phone" value="{{ old('number_phone', $order->phone) }}" placeholder="+22901XXXXXXXX" pattern="^\+2290\d{9}$" title="Format: +22901XXXXXXXX" required>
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
                                <i class="fas fa-mobile-alt me-2"></i>Payer avec {{ $paymentMethod->name }}
                            </button>
                        @endif
                    @endforeach
                </div>

                <input type="hidden" name="order_token" value="{{ $order->token }}">
                <input type="hidden" name="amount" value="{{ $order->amount_total }}">

            </form>
            
            <!-- Message informatif (affiché seulement quand aucun moyen n'est sélectionné) -->
            <div class="text-center" id="info-message">
                <div class="alert alert-info">
                    <strong>Information :</strong> Veuillez vérifier que le numéro de téléphone saisi est correct et correspond à votre compte Mobile Money.<br>
                    Après avoir sélectionné votre moyen de paiement et validé la recharge, suivez les instructions qui s'afficheront pour confirmer la transaction sur votre téléphone.<br>
                    En cas de problème, contactez le support client <a href="mailto:support@ravit.bj">support@ravit.bj</a> .<br>
                </div>
            </div>
            <div class="text-center">
                <!-- <p class="text-muted">La recharge sera créditée instantanément sur votre compte une fois le paiement effectué avec succès.</p> -->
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