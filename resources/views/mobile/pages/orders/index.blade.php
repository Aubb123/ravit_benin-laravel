@extends('mobile/layouts/app')

@section('title')
    Récapitulatif de commande - {{ $orders['pack']['name'] }}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-check-circle me-2"></i>
                    Récapitulatif de votre commande
                </h5>
            </div>
            
            <div class="card-body">
                <!-- Informations du pack -->
                <div class="mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-box text-primary me-2"></i>
                        <h6 class="mb-0 text-primary">{{ $orders['pack']['name'] }}</h6>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <small class="text-muted">Prix pack original</small>
                                    <div class="h5 text-dark mb-0">{{ $orders['pack']['sale_price'] }} FCFA</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <small class="text-muted">Prix de votre commande</small>
                                    <div class="h5 text-primary mb-0">{{ $orders['totalPrice'] }} FCFA</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($orders['pack']['sale_price'] > $orders['totalPrice'])
                        <div class="alert alert-success mt-3">
                            <i class="fas fa-piggy-bank me-2"></i>
                            <strong>Économie réalisée :</strong> 
                            {{ $orders['pack']['sale_price'] - $orders['totalPrice'] }} FCFA
                        </div>
                    @endif
                </div>

                <!-- Liste des produits commandés -->
                <div class="mb-4">
                    <h6 class="text-primary mb-3">
                        <i class="fas fa-shopping-bag me-2"></i>
                        Produits commandés ({{ count($orders['products']) }})
                    </h6>
                    
                    <div id="products-wrapper">
                        @foreach($orders['products'] as $index => $product)
                            <div class="product-group mb-3 p-3 border rounded">
                                <div class="row">
                                    <div class="col-12">
                                        <h6 class="mb-1 text-dark">{{ $product['productData']['name'] }}</h6>
                                        <small class="text-muted">
                                            Prix unitaire: {{ $product['productData']['sale_price'] }} FCFA
                                        </small>
                                    </div>
                                </div>
                                
                                <div class="row mt-2 align-items-center">
                                    <div class="col-6 text-end">
                                        <div class="d-flex flex-column">
                                            <span class="badge bg-primary mb-1">
                                                Qté: {{ $product['quantity'] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Affichage du sous-total -->
                                <div class="col-12 mt-2">
                                    <small class="text-muted">
                                        Sous-total : <span class="subtotal text-primary">{{ $product['subtotal'] }}</span> FCFA
                                    </small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Résumé financier -->
                <div class="mb-4">
                    <div class="card bg-light">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-calculator me-2"></i>
                                Résumé financier
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="d-flex justify-content-between py-2 border-bottom">
                                        <span>Sous-total produits:</span>
                                        <span>{{ $orders['totalPrice'] }} FCFA</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-2 border-bottom">
                                        <span>Frais de livraison:</span>
                                        <span class="text-success" id="delivery-fee-display">Gratuit</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-2 mt-2">
                                        <strong>Total à payer:</strong>
                                        <strong class="text-primary h5 total-price" id="total-price-display">{{ $orders['totalPrice'] }} FCFA</strong>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    @if($orders['pack']['sale_price'] > $orders['totalPrice'])
                                        <div class="text-center">
                                            <div class="card bg-success text-white">
                                                <div class="card-body">
                                                    <i class="fas fa-trophy fa-2x"></i>
                                                    <div class="mt-2">
                                                        <small>Vous économisez</small>
                                                        <div class="h6">{{ $orders['pack']['sale_price'] - $orders['totalPrice'] }} FCFA</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <form action="{{ route('mobile.orders.store') }}" method="POST" id="confirmOrderForm">
                    @csrf
                    <!-- Section choix de livraison -->
                    <div class="mb-4">
                        <div class="card bg-light">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-truck me-2"></i>
                                    Mode de livraison
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="delivery_type" class="form-label">Choisissez votre mode de livraison</label>
                                    <select class="form-select" id="delivery_type" name="delivery_type" required>
                                        <option value="">Mode de livraison</option>
                                        <option value="pickup">Retrait en personne</option>
                                        <option value="home">Livraison à domicile</option>
                                    </select>
                                </div>
                                
                                <!-- Champ d'adresse qui apparait quand "home" est sélectionné -->
                                <div id="delivery_address_section" class="mb-3" style="display: none;">

                                    <div class="mb-2">
                                        <label class="form-label" for="district_id">Arrondissement</label>
                                            <select id="district_id" class="form-control" name="district_id">
                                                <option value="">-- Choisir un arrondissement --</option>
                                                @foreach($districts as $district)
                                                    <option value="{{$district->id}}" 
                                                            data-delivery-amount="{{$district->delivery_amount}}"
                                                            {{ old('district_id') == $district->id ? 'selected' : '' }}>
                                                        {{$district->name}} 
                                                    </option>
                                                @endforeach
                                            </select>
                                        @error('district_id') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                    
                                    <div class="mb-2">
                                        <label for="delivery_address" class="form-label">
                                            <i class="fas fa-map-marker-alt me-2"></i>
                                            Adresse de livraison
                                        </label>
                                        <textarea class="form-control" id="delivery_address" name="delivery_address" rows="3" placeholder="Veuillez saisir votre adresse complète de livraison..."></textarea>
                                    </div>

                                    <!-- NOUVELLE SECTION : Choix de date de livraison -->
                                    <div class="mb-3">
                                        <h6 class="text-primary">
                                            <i class="fas fa-calendar me-2"></i>
                                            Options de date de livraison
                                        </h6>
                                        
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="delivery_date_option" id="regular_dates" value="regular" checked>
                                            <label class="form-check-label" for="regular_dates">
                                                <strong>Dates habituelles (Livraison gratuite)</strong>
                                            </label>
                                        </div>
                                        
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="radio" name="delivery_date_option" id="custom_date" value="custom">
                                            <label class="form-check-label" for="custom_date">
                                                <strong>Choisir une date personnalisée</strong>
                                                <small class="text-muted d-block">Des frais de livraison s'appliqueront selon votre localité</small>
                                            </label>
                                        </div>

                                        @error('delivery_date_option') <div class="text-danger">{{ $message }}</div> @enderror

                                        <!-- Section date personnalisée -->
                                        <div id="custom_date_section" class="mb-3" style="display: none;">
                                            <label for="custom_delivery_date" class="form-label">
                                                <i class="fas fa-calendar-day me-2"></i>
                                                Date de livraison souhaitée
                                            </label>
                                            <input type="date" class="form-control" id="custom_delivery_date" name="custom_delivery_date" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                            @error('custom_delivery_date') <div class="text-danger">{{ $message }}</div> @enderror
                                            
                                            <!-- Affichage du coût de livraison pour date personnalisée -->
                                            <div id="custom_delivery_cost" class="alert alert-warning mt-2" style="display: none;">
                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                <strong>Coût de livraison personnalisée :</strong>
                                                <span id="selected_district_cost">0</span> FCFA
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Informations selon le mode choisi -->
                                <div id="pickup_info" class="alert alert-info" style="display: none;">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Retrait en personne :</strong>
                                        Vous pouvez passer récupérer vos produits dans nos locaux entre le {{ $free_delivery_day[0]['formatted_date_fr'] }}, le {{ $free_delivery_day[1]['formatted_date_fr'] }}, le {{ $free_delivery_day[2]['formatted_date_fr'] }}
                                        ou le {{ $free_delivery_day[3]['formatted_date_fr'] }}, une fois que le statut de votre commande sera passé à "<b><strong class="text-primary" >Traitement terminé</strong></b>"

                                        <!-- Vous pourrez venir récupérer vos produits dans nos locaux les jours de livraison prévus dans notre calendrier habituel. Une fois que le statut de votre commande sera passé à "<b>Traitement terminé</b>".
                                        Pour cette commande, vous pourrez venir récupérer vos produits à deux reprises : une première fois (le {{ $free_delivery_day[0]['formatted_date_fr'] }} ou le {{ $free_delivery_day[1]['formatted_date_fr'] }}), 
                                        et une dernière fois (le {{ $free_delivery_day[2]['formatted_date_fr'] }} ou le {{ $free_delivery_day[3]['formatted_date_fr'] }}).  -->
                                </div>
                                
                                <div id="home_info" class="alert alert-info" style="display: none;">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong> Livraison à domicile :</strong> 
                                        Vous serez livré ce mois-ci entre le {{$free_delivery_day[0]['formatted_date_fr']}}, {{$free_delivery_day[1]['formatted_date_fr']}}, {{$free_delivery_day[2]['formatted_date_fr']}} ou {{$free_delivery_day[3]['formatted_date_fr']}}.
                                        Si vous souhaitez être livré en dehors de ces dates, la livraison sera à votre charge. 
                                </div>
                            </div>
                        </div>
                    </div>
                
                    <!-- Boutons d'action -->
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <a href="{{ route('mobile.packs.edit', $orders['pack']['token']) }}" class="btn btn-secondary w-100" style="text-transform: none;">
                                    <i class="fas fa-edit me-2"></i>
                                    Modifier ma commande
                                </a>
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-success w-100" id="confirmOrderBtn" style="text-transform: none;">
                                    <i class="fas fa-check me-2"></i>
                                    Confirmer la commande
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Informations supplémentaires -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="text-primary">
                                    <i class="fas fa-truck me-2"></i>
                                    Livraison
                                </h6>
                                <p class="mb-0 small text-muted">
                                    Livraison gratuite les jours prévus dans notre calendrier habituel.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="text-primary">
                                    <i class="fas fa-shield-alt me-2"></i>
                                    Garantie
                                </h6>
                                <p class="mb-0 small text-muted">
                                    Produits garantis selon les conditions du fabricant.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deliveryTypeSelect = document.getElementById('delivery_type');
            const deliveryAddressSection = document.getElementById('delivery_address_section');
            const deliveryAddressInput = document.getElementById('delivery_address');
            const pickupInfo = document.getElementById('pickup_info');
            const homeInfo = document.getElementById('home_info');
            const districtSelect = document.getElementById('district_id');
            
            // Nouveaux éléments pour la gestion des dates personnalisées
            const regularDatesRadio = document.getElementById('regular_dates');
            const customDateRadio = document.getElementById('custom_date');
            const customDateSection = document.getElementById('custom_date_section');
            const customDeliveryDateInput = document.getElementById('custom_delivery_date');
            const customDeliveryCost = document.getElementById('custom_delivery_cost');
            const selectedDistrictCost = document.getElementById('selected_district_cost');
            
            // Éléments pour l'affichage des totaux
            const deliveryFeeDisplay = document.getElementById('delivery-fee-display');
            const totalPriceDisplay = document.getElementById('total-price-display');
            
            // Variables pour le calcul du total
            let originalTotal = {{ $orders['totalPrice'] }};
            let currentDeliveryFee = 0;
            
            // Gestionnaire d'événement pour le changement de mode de livraison
            deliveryTypeSelect.addEventListener('change', function() {
                const selectedValue = this.value;
                
                // Masquer toutes les sections d'info
                deliveryAddressSection.style.display = 'none';
                pickupInfo.style.display = 'none';
                homeInfo.style.display = 'none';
                
                // Réinitialiser la validation du champ adresse
                deliveryAddressInput.required = false;
                deliveryAddressInput.value = '';
                
                // Réinitialiser les frais de livraison
                currentDeliveryFee = 0;
                updateTotal();
                
                if (selectedValue === 'home') {
                    // Afficher le champ d'adresse et l'info pour livraison à domicile
                    deliveryAddressSection.style.display = 'block';
                    homeInfo.style.display = 'block';
                    deliveryAddressInput.required = true;
                } else if (selectedValue === 'pickup') {
                    // Afficher l'info pour Retrait en personne
                    pickupInfo.style.display = 'block';
                }
            });
            
            // Gestionnaire pour les options de date de livraison
            function handleDeliveryDateOption() {
                if (customDateRadio.checked) {
                    customDateSection.style.display = 'block';
                    customDeliveryDateInput.required = true;
                    
                    // Calculer les frais si un arrondissement est sélectionné
                    updateDeliveryFee();
                } else {
                    customDateSection.style.display = 'none';
                    customDeliveryCost.style.display = 'none';
                    customDeliveryDateInput.required = false;
                    customDeliveryDateInput.value = '';
                    
                    // Réinitialiser les frais de livraison
                    currentDeliveryFee = 0;
                    updateTotal();
                }
            }
            
            regularDatesRadio.addEventListener('change', handleDeliveryDateOption);
            customDateRadio.addEventListener('change', handleDeliveryDateOption);
            
            // Gestionnaire pour le changement d'arrondissement
            districtSelect.addEventListener('change', function() {
                updateDeliveryFee();
            });
            
            // Fonction pour mettre à jour les frais de livraison
            function updateDeliveryFee() {
                if (customDateRadio.checked && districtSelect.value) {
                    const selectedOption = districtSelect.options[districtSelect.selectedIndex];
                    const deliveryAmount = parseInt(selectedOption.getAttribute('data-delivery-amount')) || 0;
                    
                    selectedDistrictCost.textContent = deliveryAmount;
                    customDeliveryCost.style.display = 'block';
                    
                    currentDeliveryFee = deliveryAmount;
                } else {
                    customDeliveryCost.style.display = 'none';
                    currentDeliveryFee = 0;
                }
                
                updateTotal();
            }
            
            // Fonction pour mettre à jour le total
            function updateTotal() {
                const newTotal = originalTotal + currentDeliveryFee;
                
                if (currentDeliveryFee > 0) {
                    deliveryFeeDisplay.textContent = currentDeliveryFee + ' FCFA';
                    deliveryFeeDisplay.className = 'text-warning';
                } else {
                    deliveryFeeDisplay.textContent = 'Gratuit';
                    deliveryFeeDisplay.className = 'text-success';
                }
                
                totalPriceDisplay.textContent = newTotal + ' FCFA';
            }
        });
    </script>
@endsection