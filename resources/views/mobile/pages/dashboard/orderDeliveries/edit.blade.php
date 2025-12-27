@extends('mobile/layouts/app')

@section('title')
    Modifier la date de livraison #{{ $orderDeliverie->token }}
@endsection

@section('content')
    <div class="account-section">
        <!-- En-tête -->
        <div class="card mb-3">
            <div class="card-body">
                <h4 class="card-title" style="text-transform: none;">Modifier la date de livraison</h4>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary">Livraison N°{{ $orderDeliverie->numero }}</span>
                    <small class="text-muted">Commande #{{ $orderDeliverie->order->token }}</small>
                </div>
            </div>
        </div>

        <!-- Informations importantes -->
        <div class="alert alert-info mb-4">
            <div class="d-flex">
                <i class="fa fa-info-circle me-2 mt-1"></i>
                <div>
                    <h6 class="alert-heading">Informations importantes</h6>
                    <p class="mb-2">
                        <strong>Livraisons gratuites :</strong> Nous effectuons des livraisons gratuites selon notre calendrier habituel.
                    </p>
                    <p class="mb-0">
                        <strong>Livraisons en dehors des dates habituelles :</strong> 
                        Si vous choisissez une date en dehors de notre calendrier habituel, la livraison sera à votre charge au coût de <span class="text-danger fw-bold" id="info-delivery-amount">{{ isset($other_info['delivery_amount']) ? $other_info['delivery_amount'] : 0}} FCFA</span>, 
                        la livraison sur: <span class="text-danger fw-bold" id="info-district-name">{{ isset($other_info['name']) ? $other_info['name'] : 'N/A'}}</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Date actuelle -->
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="card-title">Date de livraison actuelle</h6> 
                <div class="row">
                    <div class="col-12">
                        <span class="text-primary">
                            Le {{ \Carbon\Carbon::parse($orderDeliverie->first_delivery_date)->format('d/m/Y') }} <b class="text-dark">ou</b> le {{ \Carbon\Carbon::parse($orderDeliverie->second_delivery_date)->format('d/m/Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire de modification -->
        <form class="m-b20" method="POST" action="{{ route('mobile.dashboard.orderDeliveries.update', $orderDeliverie->token) }}" id="deliveryForm">
            @csrf
            @method('PUT')
            
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Nouvelle date de livraison</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="form-label" for="delivery_date">Choisir une nouvelle date</label>
                        <div class="#">
                            <input type="date" id="delivery_date" class="form-control" name="delivery_date" value="{{ old('delivery_date', '') }}" min="{{ date('Y-m-d') }}" required>
                        </div>
                        @error('delivery_date') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-2">
                        <label class="form-label" for="district_id">Arrondissement</label>
                        <select id="district_id" class="form-control" name="district_id" required>
                            <option value="">-- Choisir un arrondissement --</option>
                            @foreach($districts as $district)
                                <option value="{{$district->id}}" data-amount="{{$district->delivery_amount}}" data-name="{{$district->name}}"{{ old('district_id', isset($other_info['id']) ? $other_info['id'] : null) == $district->id ? 'selected' : '' }}>
                                    {{$district->name }} => {{ $district->delivery_amount }} FCFA
                                </option>
                            @endforeach
                        </select>
                        @error('district_id') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <!-- Adresse de livraison -->
                    <div class="#">
                        <label class="form-label" for="delivery_address">Adresse de livraison</label>
                        <div class="#">
                            <textarea id="delivery_address" class="form-control" name="delivery_address" rows="3" placeholder="Entrez l'adresse complète de livraison">{{ old('delivery_address', $orderDeliverie->delivery_address) }}</textarea>
                        </div>
                        @error('delivery_address') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                            
                    <div class="mb-4">
                        <label class="form-label" for="paymentMethodToken">Moyen de paiement</label>
                        <div class="#">
                            <select id="paymentMethodToken" class="form-control" name="paymentMethodToken" required>
                                <option value="">-- Choisir un moyen --</option>
                                @foreach($paymentMethods as $paymentMethod)
                                    <option value="{{$paymentMethod->token}}" {{ old('paymentMethodToken') == $paymentMethod->token ? 'selected' : '' }}>{{$paymentMethod->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('paymentMethodToken') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                </div>
            </div>

            <!-- Résumé des coûts -->
            <div class="card mb-4" id="costSummary" style="display: none;">
                <div class="card-header bg-warning">
                    <h6 class="mb-0 text-dark">
                        <i class="fa fa-exclamation-triangle me-1"></i>
                        Frais de livraison
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>Livraison personnalisée :</span>
                        <span class="fw-bold text-danger" id="delivery-cost">0 FCFA</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-2">
                        <span class="fw-bold">Total à payer :</span>
                        <span class="fw-bold text-danger fs-5" id="total-cost">0 FCFA</span>
                    </div>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="d-grid gap-2" id="submit-buttons" style="display: none;">        
                <!-- Bouton pour livraison payante -->
                <button type="submit" class="btn btn-primary btn-lg rounded-xl" id="pay-button">
                    <i class="fa fa-credit-card me-1"></i>
                    <span id="button-text">Payer (0 FCFA)</span>
                </button>
            </div>
        </form>

        <div class="text-center mt-4">
            <p class="form-text">
                <i class="fa fa-info-circle me-1"></i>
                La modification sera prise en compte après validation
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const districtSelect = document.getElementById('district_id');
            const costSummary = document.getElementById('costSummary');
            const submitButtons = document.getElementById('submit-buttons');
            const deliveryCost = document.getElementById('delivery-cost');
            const totalCost = document.getElementById('total-cost');
            const buttonText = document.getElementById('button-text');
            const infoDeliveryAmount = document.getElementById('info-delivery-amount');
            const infoDistrictName = document.getElementById('info-district-name');

            function updatePrices() {
                const selectedOption = districtSelect.options[districtSelect.selectedIndex];
                
                if (selectedOption.value === '') {
                    // Aucun district sélectionné
                    costSummary.style.display = 'none';
                    submitButtons.style.display = 'none';
                    return;
                }

                const amount = parseInt(selectedOption.getAttribute('data-amount')) || 0;
                const districtName = selectedOption.getAttribute('data-name') || '';
                
                // Formatage du prix
                const formattedAmount = new Intl.NumberFormat('fr-FR').format(amount);
                
                // Mise à jour des éléments
                deliveryCost.textContent = formattedAmount + ' FCFA';
                totalCost.textContent = formattedAmount + ' FCFA';
                buttonText.textContent = `Payer (${formattedAmount} FCFA)`;
                
                // Mise à jour des informations dans l'alerte
                infoDeliveryAmount.textContent = formattedAmount + ' FCFA';
                infoDistrictName.textContent = districtName;
                
                // Affichage des éléments
                costSummary.style.display = 'block';
                submitButtons.style.display = 'block';
            }

            // Écouteur d'événement pour le changement de district
            districtSelect.addEventListener('change', updatePrices);

            // Initialiser les prix au chargement si un district est déjà sélectionné
            if (districtSelect.value !== '') {
                updatePrices();
            }
        });
    </script>
@endsection