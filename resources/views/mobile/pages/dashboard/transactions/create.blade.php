@extends('mobile/layouts/app')

@section('title')
    dashboard/transactions/create
@endsection

@section('content')

    @if(session()->has('session_payment')) 

        @include('mobile/layouts/includes/payment-page')

    @else

        <div class="account-section">
            
            <!-- Informations sur la commande -->
            @include('mobile/layouts/includes/dashboard/transactions/order-summary')

            <!-- Description du paiement -->
            <div class="mb-4">
                <h4>Paiement de votre commande</h4>
                <div class="alert alert-info">
                    <i class="feather icon-info me-2"></i>
                    <strong>Paiement flexible :</strong> Vous pouvez payer votre commande progressivement selon vos moyens ou régler le montant total en une seule fois. Chaque paiement sera enregistré et le solde restant sera mis à jour automatiquement.
                </div>
            </div>

            <form class="m-b20" method="POST" action="{{ route('mobile.dashboard.transactions.store', $order->token) }}">
                @csrf
                
                <!-- Montant à payer -->
                <div class="mb-4">
                    <label class="fw-bold" for="amount">Montant à payer <span class="text-danger">*</span></label>
                    <div class="input-group">
                        @php
                            $remaining = $order->amount_total - $order->amount_paid;
                        @endphp
                        <input type="number" id="amount" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', '') }}" placeholder="1000, 500, 10000, {{ $remaining }}" max="{{ $remaining }}" required>
                        <span class="input-group-text">FCFA</span>
                    </div>
                    <small class="form-text text-muted">
                        Maximum : {{ $remaining, 0, ',', ' ' }} FCFA
                    </small>
                    @error('amount') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <!-- Moyen de paiement -->
                <div class="mb-4">
                    <label class="fw-bold" for="payment_method_id">Moyen de paiement <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <select id="payment_method_id" class="form-control @error('payment_method_id') is-invalid @enderror" name="payment_method_id" required>
                            <option value="">-- Choisir un moyen de paiement --</option>
                            @foreach($payment_methods as $paymentMethod)
                                <option value="{{ $paymentMethod->id }}" data-id="{{ $paymentMethod->id }}"{{ old('payment_method_id') == $paymentMethod->id ? 'selected' : '' }}>
                                    
                                    {{ $paymentMethod->name }}

                                    <!-- Montant disponible en crédit actif -->
                                    @if($paymentMethod->id == 1) ==> ({{ getUserAuth()->caution_balance . ' FCFA disponible' }}) @endif
                                    <!-- Montant disponible en solde -->
                                    @if($paymentMethod->id == 2) ==> ({{ getUserAuth()->balance . ' FCFA disponible' }}) @endif

                                </option>
                            @endforeach
                        </select>
                    </div>			
                    @error('payment_method_id') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <!-- Numéro de téléphone (affiché conditionnellement) -->
                <div class="mb-4" id="phone_section" style="display: none;">
                    <label class="fw-bold" for="number_phone">Numéro de téléphone <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="feather icon-phone"></i>
                        </span>
                        <input type="tel" id="number_phone" class="form-control @error('number_phone') is-invalid @enderror" name="number_phone" value="{{ old('number_phone', getUserAuth()->phone ?? '') }}" placeholder="{{ old('number_phone', getUserAuth()->phone ?? '') }}" pattern="^\+2290\d{9}$" title="Format: +22901XXXXXXXX">
                    </div>
                    <small class="form-text text-muted">
                        Entrez le numéro qui recevra la demande de paiement
                    </small>
                    @error('number_phone') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <!-- Récapitulatif -->
                <div class="card mb-4 bg-light">
                    <div class="card-body">
                        <h6 class="card-title">Récapitulatif du paiement</h6>
                        <div class="d-flex justify-content-between">
                            <span>Montant à payer :</span>
                            <span id="summary_amount" class="fw-bold">0 FCFA</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Après ce paiement, reste :</span>
                            <span id="summary_remaining" class="fw-bold text-muted">{{ $remaining }} FCFA</span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-thin btn-lg w-100 btn-primary rounded-xl">
                    <i class="feather icon-credit-card me-2"></i>
                    Procéder au paiement
                </button>

            </form>
            
            <div class="text-center mt-3">
                <p class="form-text text-muted">
                    <i class="feather icon-shield me-1"></i>
                    Paiement sécurisé - Votre transaction sera traitée instantanément
                </p>
            </div>

            <!-- Bouton retour -->
            <div class="mt-4">
                <a href="{{ route('mobile.dashboard.transactions.index', $order->token) }}" class="btn btn-secondary w-100">
                    <i class="feather icon-arrow-left me-2"></i>
                    Retour aux transactions
                </a>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const paymentMethodSelect = document.getElementById('payment_method_id');
                const phoneSection = document.getElementById('phone_section');
                const phoneInput = document.getElementById('number_phone');
                const amountInput = document.getElementById('amount');
                const summaryAmount = document.getElementById('summary_amount');
                const summaryRemaining = document.getElementById('summary_remaining');
                const quickAmountButtons = document.querySelectorAll('.quick-amount');
                const remainingAmount = {{ $remaining }};

                // Gestion de l'affichage du champ téléphone
                function togglePhoneSection() {
                    const selectedOption = paymentMethodSelect.options[paymentMethodSelect.selectedIndex];
                    const paymentMethodId = selectedOption ? selectedOption.getAttribute('data-id') : null;
                    
                    if (paymentMethodId === '3') {
                        phoneSection.style.display = 'block';
                        phoneInput.setAttribute('required', 'required');
                    } else {
                        phoneSection.style.display = 'none';
                        phoneInput.removeAttribute('required');
                    }
                }

                // Gestion des boutons de montant rapide
                quickAmountButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const amount = this.getAttribute('data-amount');
                        amountInput.value = amount;
                        updateSummary();
                    });
                });

                // Mise à jour du récapitulatif
                function updateSummary() {
                    const amount = parseFloat(amountInput.value) || 0;
                    const remaining = remainingAmount - amount;
                    
                    summaryAmount.textContent = amount.toLocaleString('fr-FR') + ' FCFA';
                    summaryRemaining.textContent = remaining.toLocaleString('fr-FR') + ' FCFA';
                }

                // Event listeners
                paymentMethodSelect.addEventListener('change', togglePhoneSection);
                amountInput.addEventListener('input', updateSummary);

                // Initialisation
                togglePhoneSection();
                updateSummary();
            });
        </script>

    @endif

@endsection