@extends('mobile/layouts/app')

@section('title')
    Checkout
@endsection

@section('content')
    <div class="dz-flex-box #">	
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
                                        <br><small class="text-muted">'localité sélectionnée'</small>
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
                                     {{ $free_delivery_day[0]['formatted_date_fr'] }} - {{ $free_delivery_day[1]['formatted_date_fr'] }} - <br>
                                     {{ $free_delivery_day[2]['formatted_date_fr'] }} - {{ $free_delivery_day[3]['formatted_date_fr'] }}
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
                
                <hr>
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
                
                <li class="dz-total">
                    <span class="name font-18 font-w600">Ma commande</span>
                    <h5 class="price">
                        {{ $finalTotal }} FCFA
                        @if($deliveryFee > 0)
                            <br><small class="text-muted font-14">({{ $orders['totalPrice'] }} + {{ $deliveryFee }} livraison)</small>
                        @endif
                    </h5>
                </li>
            </ul>
        </div>
        
        <form action="{{ route('mobile.payments.store') }}" method="POST">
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
            @if($isCustomDelivery && $deliveryFee > 0)
                <div class="mb-3">
                    <div class="alert alert-warning">
                        <i class="fi fi-rr-info me-2"></i>
                        <strong>Livraison personnalisée :</strong><br>
                        Date choisie : {{ \Carbon\Carbon::parse($orders['custom_delivery_date'])->format('d/m/Y') }}<br>
                        Frais de livraison : {{ $deliveryFee }} FCFA<br>
                        <small class="text-muted">Ces frais s'ajoutent au prix de votre commande</small>
                    </div>
                </div>
            @endif

            <!-- Choix du mode de paiement -->
            <div class="mb-3">
                <label class="form-label">Mode de paiement</label>
                <div class="d-flex flex-column gap-3">
                    <div class="form-check p-3 border rounded bg-light">
                        <input class="form-check-input" type="radio" id="pay_later" name="payment_mode" value="later" checked style="transform: scale(1.5);" />
                        <label class="form-check-label ms-2 font-16 font-w600" for="pay_later">
                            Payé à crédit
                        </label>
                        <div class="mt-2 text-muted" style="font-size: 14px;">
                            <strong>Payé à crédit :</strong> Cela vous permettra de régler votre commande plus tard, et petit à petit. Elle peut être annulée à tout moment et est subventionnée par votre crédit actif.
                        </div>
                    </div>
                    <div class="form-check p-3 border rounded bg-light">
                        <input class="form-check-input" type="radio" id="pay_now" name="payment_mode" value="now" style="transform: scale(1.5);" />
                        <label class="form-check-label ms-2 font-16 font-w600" for="pay_now">
                            Payé directement
                        </label>
                        <div class="mt-2 text-muted" style="font-size: 14px;">
                            <strong>Payé directement :</strong> Cela vous permettra de régler votre commande immédiatement. Vous pouvez payer par Mobile Money, Carte bancaire, ou d'autres moyens de paiement en ligne.
                            @if($deliveryFee > 0)
                                <br><span class="text-warning"><strong>Montant à payer : {{ $finalTotal }} FCFA</strong> (incluant {{ $deliveryFee }} FCFA de frais de livraison)</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bouton payé directement -->
            <div class="mt-3 mb-3" id="payNowBtn">
                <button type="submit" class="btn btn-success btn-block" style="text-transform: none;">
                    Payer directement - {{ $finalTotal }} FCFA
                </button>
            </div>

            <!-- Bouton confirmer la commande (payé à crédit) -->
            <div class="mt-3 mb-3" id="confirmOrderBtn" style="display: none;">
                <button type="submit" class="btn btn-primary btn-block" style="text-transform: none;">
                    Payé à crédit - {{ $finalTotal }} FCFA
                </button>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const payNowRadio = document.getElementById('pay_now');
            const payLaterRadio = document.getElementById('pay_later');
            const payNowBtn = document.getElementById('payNowBtn');
            const confirmOrderBtn = document.getElementById('confirmOrderBtn');

            function toggleButtons() {
                if (payNowRadio.checked) {
                    payNowBtn.style.display = '';
                    confirmOrderBtn.style.display = 'none';
                } else {
                    payNowBtn.style.display = 'none';
                    confirmOrderBtn.style.display = '';
                }
            }

            payNowRadio.addEventListener('change', toggleButtons);
            payLaterRadio.addEventListener('change', toggleButtons);

            toggleButtons();
        });
    </script>
@endsection