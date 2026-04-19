@extends('mobile/layouts/app')

@section('title')
    First Checkout
@endsection

@section('content')
    <div class="dz-flex-box #">
        
        <!-- Note importante pour première commande -->
        <div class="mb-4">
            <div class="alert alert-info border-primary" style="border-left: 5px solid #007bff; background-color: #e7f3ff;">
                <div class="d-flex align-items-start">
                    <i class="fi fi-rr-info-circle font-20 text-primary me-3 mt-1"></i>
                    <div>
                        <h6 class="alert-heading text-primary mb-2"><strong>📋 Information importante - Première commande</strong></h6>
                        <p class="mb-2" style="font-size: 14px; line-height: 1.5;">
                            <strong>Comment fonctionne votre première commande :</strong>
                        </p>
                        <ul class="mb-2" style="font-size: 14px; line-height: 1.5; padding-left: 15px;">
                            
                            {{--<li>
                                Le coût de votre première commande 
                                <strong>({{ $orders['totalPrice'] }} FCFA)</strong> 
                                sert directement de crédit actif et est versé sur votre compte. Vous disposez de l'échéance convenue pour payé votre rythme
                            </li>--}}

                            <li>
                                Le paiement de votre première commande <strong>({{ $orders['totalPrice'] }} FCFA)</strong> active votre compte crédit et vous permet d'avoir accès au paiement flexible. 
                                Vous pouvez régler votre commande progressivement, dans un délai d'un mois. 
                                <strong>Le montant de votre première commande <strong>({{ $orders['totalPrice'] }} FCFA)</strong> est automatiquement versé sur votre crédit actif.</strong>
                                Si le paiement n'est pas complété dans ce délai, c'est en ce moment qu'on prélève automatiquement le montant restant sur votre crédit actif.
                            </li>

                            <!-- <li>Vous disposez d <strong>30 jours</strong> pour effectuer le paiement</li> -->
                            <!-- <li>Si vous payez le crédit avant l'échéance convenue, le crédit actif reste intact et vous disposez</li> -->
                        </ul>
                        {{--<p class="alert alert-success"><b class="fs-6 text-dark"> </b></p>--}}
                        
                        <div class="mt-2 p-2 bg-light rounded" style="font-size: 13px; color: black; font-weight: 600;">
                            <strong>En claire :</strong>  Vous serez livré à la date convenue. Votre paiement sert juste de garantie, donc votre commande est à crédit.
                        </div>
                        
                        {{--
                        <div class="mt-2 p-2 bg-light rounded" style="font-size: 13px;">
                            <strong>À noter :</strong> Les frais de livraison 
                            @php
                                $deliveryFee = 0;
                                $isCustomDelivery = isset($orders['delivery_date_option']) && $orders['delivery_date_option'] == 'custom';
                                
                                if ($isCustomDelivery && isset($orders['district_id'])) {
                                    $district = \App\Models\District::where('is_active', true)->find($orders['district_id']);
                                    if ($district) {
                                        $deliveryFee = $district->delivery_amount;
                                    }
                                }
                            @endphp
                            @if($deliveryFee > 0)
                                ({{ $deliveryFee }} FCFA)
                            @endif
                            sont à régler séparément et ne sont pas couverts par le crédit actif.
                        </div>
                        --}}
                    </div>
                </div>
            </div>
        </div>
	
        <div class="dz-list m-b20">
            <ul class="dz-list-group">
                <li class="list-group-items">
                    <a href="#" class="item-link">
                        <div class="dz-icon style-2 icon-fill"><i class="fi fi-rr-marker font-20"></i></div>
                        <div class="list-content">
                            <h6 class="title">Adresse de livraison</h6>
                            @if($orders['delivery_type'] == 'home')
                                <p class="active-status">
                                    {{ $orders['delivery_address'] }}
                                    @if(isset($orders['district_id']))
                                        <br><small class="text-muted">Arrondissement sélectionné</small>
                                    @endif
                                </p>
                            @endif

                            @if($orders['delivery_type'] == 'pickup')
                                <p class="active-status">
                                    Retrait en personne
                                </p>
                            @endif
                        </div>
                    </a>
                </li>
                <li class="list-group-items">
                    <a href="#" class="item-link">
                        <div class="dz-icon dz-icon style-2 icon-fill"><i class="fi fi-rr-credit-card font-20"></i></div>
                        <div class="list-content">

                            @if($orders['delivery_type'] == 'home')
                                <h6 class="title">Date de livraison</h6>
                            @endif
                            @if($orders['delivery_type'] == 'pickup')
                                <h6 class="title">Date de retrait prévus</h6>
                            @endif
                            
                            @if(isset($orders['delivery_date_option']) && $orders['delivery_date_option'] == 'custom' && isset($orders['custom_delivery_date']))
                                <p class="active-status">
                                    <span class="badge bg-warning text-dark">Date personnalisée</span>
                                    {{ \Carbon\Carbon::parse($orders['custom_delivery_date'])->format('d/m/Y') }}
                                    ({{ \Carbon\Carbon::parse($orders['custom_delivery_date'])->locale('fr')->translatedFormat('l j F Y') }})
                                </p>
                            @else
                                <p class="active-status">
                                    <span class="badge bg-success">Dates habituelles</span>
                                     {{ $free_delivery_day[0]['formatted_date_fr'] }} / {{ $free_delivery_day[1]['formatted_date_fr'] }} <br>
                                     {{ $free_delivery_day[2]['formatted_date_fr'] }} / {{ $free_delivery_day[3]['formatted_date_fr'] }}
                                </p>
                            @endif

                        </div>
                    </a>
                </li>
            </ul>
        </div>

        <div class="view-cart mt-auto">
            <ul>
                @if(isset($orders['products']) && count($orders['products']) > 0)
                    @foreach($orders['products'] as $product)
                        <li>
                            <span class="name">{{ $product['productData']['name'] }} </span>
                            <span class="about">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ $product['quantity'] }} x {{$product['productData']['sale_price'] }} FCFA</span>
                        </li>
                    @endforeach
                @else
                    <li>
                        <span class="name">Aucun produit dans le panier</span>
                        <span class="about">0 x 0 FCFA</span>
                    </li>
                @endif
                
                @if(isset($orders['totalPrice']) && $orders['totalPrice'] > 0)
                    <li>
                        <span class="name">Sous-total produits</span>
                        <span class="about">{{ $orders['totalPrice'] }} FCFA</span>
                    </li>
                @endif
                
                @php
                    $deliveryFee = 0;
                    $isCustomDelivery = isset($orders['delivery_date_option']) && $orders['delivery_date_option'] == 'custom';
                    
                    if ($isCustomDelivery && isset($orders['district_id'])) {
                        // Récupérer le coût de livraison pour cet arrondissement
                        $district = \App\Models\District::where('is_active', true)->find($orders['district_id']);
                        if ($district) {
                            $deliveryFee = $district->delivery_amount;
                        }
                    }
                    
                    $finalTotal = $orders['totalPrice'] + $deliveryFee;
                @endphp
                
                <li>
                    <span class="name">Livraison</span>
                    <span class="status font-w500">
                        @if($deliveryFee > 0)
                            <span class="text-warning">{{ $deliveryFee }} FCFA</span>
                            <br><small class="text-muted">(Date personnalisée)</small>
                        @else
                            <span class="text-success">Gratuite</span>
                        @endif
                    </span>
                </li>
                
                @if($deliveryFee > 0)
                    <li class="border-top pt-2">
                        <span class="name text-muted">Détail frais de livraison :</span>
                        <span class="about text-muted">
                            @if(isset($orders['district_id']))
                                @php
                                    $district = \App\Models\District::where('is_active', true)->find($orders['district_id']);
                                @endphp
                                @if($district)
                                    {{ $district->name }} : {{ $deliveryFee }} FCFA
                                @endif
                            @endif
                        </span>
                    </li>
                @endif
                
                <!-- Nouvelle section récapitulatif caution/crédit actif -->
                <li class="border-top pt-2 bg-light p-2 rounded">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <span class="name font-16 font-w600 text-primary">💰 Récapitulatif crédit actif</span>
                        </div>
                        <div class="col-12">
                            <div style="font-size: 14px;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Montant versé sur le crédit actif :</span>
                                    <span class="font-w600">{{ $orders['totalPrice'] }} FCFA</span>
                                </div>
                                @if($deliveryFee > 0)
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Frais de livraison à payer :</span>
                                    <span class="text-warning font-w600">{{ $deliveryFee }} FCFA</span>
                                </div>
                                @endif
                                <div class="d-flex justify-content-between border-top pt-1">
                                    <span class="text-muted">Délai restant :</span>
                                    <span class="text-success font-w600">30 jours</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                
                <li class="dz-total">
                    <span class="name font-18 font-w600">Total de la commande</span>
                    <h5 class="price">
                        {{ $finalTotal }} FCFA
                        @if($deliveryFee > 0)
                            <br><small class="text-muted font-14">({{ $orders['totalPrice'] }} + {{ $deliveryFee }} livraison)</small>
                        @endif
                    </h5>
                </li>
            </ul>
        </div>
        
        <form action="{{ route('mobile.payments.first.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="fullname">Nom complet</label>
                <div class="input-group">
                    <input type="text" id="fullname" class="form-control" name="fullname" value="{{ old('fullname', getUserAuth()->fullname) }}" placeholder="John Doe" required>
                </div>
                @error('fullname') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <div class="input-group">
                    <input type="email" id="email" class="form-control" name="email" value="{{ old('email', getUserAuth()->email) }}" placeholder="johndoe@gmail.com" required>
                </div>
                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <div class="form-group">
                    <label class="form-label" for="phone">Entrer ici votre numéro</label>
                    <input type="tel" id="phone" class="form-control" name="phone" value="{{ old('phone', getUserAuth()->phone) }}"  placeholder="{{ old('phone', getUserAuth()->phone) }}" required>
                </div>
                @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="notes">Notes supplémentaires : (facultatif)</label>
                <textarea class="form-control dz-textarea" name="notes" id="notes" rows="4" placeholder="Écrivez ici toute autre information supplémentaire, par exemple un second numéro, ou tout ce qui pourrait nous aider à vous contacter en cas de besoin.">{{ old('notes') }}</textarea>
                @error('notes') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <!-- Affichage récapitulatif pour date personnalisée -->
            @if(isset($orders['delivery_date_option']) && $orders['delivery_date_option'] == 'custom' && isset($orders['district_id']))
                @php
                    $district = \App\Models\District::where('is_active', true)->find($orders['district_id']);
                    $customDeliveryFee = $district ? $district->delivery_amount : 0;
                @endphp
                @if($customDeliveryFee > 0)
                    <div class="mb-3">
                        <div class="alert alert-warning">
                            <i class="fi fi-rr-info me-2"></i>
                            <strong>Livraison personnalisée :</strong><br>
                            Date choisie : {{ \Carbon\Carbon::parse($orders['custom_delivery_date'])->format('d/m/Y') }}<br>
                            Frais de livraison : {{ $customDeliveryFee }} FCFA<br>
                            <small class="text-muted">Ces frais s'ajoutent au prix de votre commande et doivent être réglés séparément</small>
                        </div>
                    </div>
                @endif
            @endif

            <!-- Bouton unique de confirmation -->
            <div class="mt-3 mb-3">
                <button type="submit" class="btn btn-primary btn-block btn-lg" style="text-transform: none;">
                    <i class="fi fi-rr-check me-2"></i>
                    Confirmer ma première commande
                    <br>                    
                    <small style="font-size: 12px; opacity: 0.8;">
                        @php
                            $buttonDeliveryFee = 0;
                            if (isset($orders['delivery_date_option']) && $orders['delivery_date_option'] == 'custom' && isset($orders['district_id'])) {
                                $district = \App\Models\District::where('is_active', true)->find($orders['district_id']);
                                if ($district) {
                                    $buttonDeliveryFee = $district->delivery_amount;
                                }
                            }
                        @endphp
                        @if($buttonDeliveryFee > 0)
                            Crédit actif: {{ $orders['totalPrice'] }} FCFA | Livraison: {{ $buttonDeliveryFee }} FCFA
                        @else
                            Montant en crédit actif: {{ $orders['totalPrice'] }} FCFA
                        @endif
                    </small>
                </button>
            </div>

        </form>
    </div>
@endsection