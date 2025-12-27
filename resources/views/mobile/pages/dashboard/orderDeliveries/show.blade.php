@extends('mobile/layouts/app')

@section('title')
    Détails de la livraison #{{ $orderDeliverie->token }}
@endsection

@section('content')

<div class="#">
    <!-- Header de la livraison -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    
                @if($orderDeliverie->delivery_type == 'home')
                    <h5 class="card-title">Livraison</h5>
                @elseif($orderDeliverie->delivery_type == 'pickup')
                    <h5 class="card-title">Retrait</h5> 
                @endif

                    <div class="d-flex justify-content-between align-items-center">
                        
                        @if($orderDeliverie->order_status === 'pending')
                            <span class="badge bg-warning">
                                <i class="fa fa-clock me-1"></i>
                                En attente
                            </span>
                        @elseif($orderDeliverie->order_status === 'processing_in_progress')
                            <span class="badge bg-info">
                                <i class="fa fa-spinner me-1"></i>
                                Traitement en cours
                            </span>
                        @elseif($orderDeliverie->order_status === 'processing_completed')
                            <span class="badge bg-dark">
                                <i class="fa fa-check me-1"></i>
                                Traitement terminé
                            </span>
                        @elseif($orderDeliverie->order_status === 'delivery_in_progress')
                            <span class="badge bg-secondary">
                                <i class="fa fa-truck me-1"></i>
                                Livraison en cours
                            </span>
                        @elseif($orderDeliverie->order_status === 'delivered')
                            <span class="badge bg-success">
                                <i class="fa fa-check-circle me-1"></i>
                                Livré
                            </span>
                        @elseif($orderDeliverie->order_status === 'cancel')

                            @if($orderDeliverie->delivery_type == 'home')
                                <span class="badge bg-danger">
                                    <i class="fa fa-truck me-1"></i>
                                    Livraison annulée
                                </span>
                            @elseif($orderDeliverie->delivery_type == 'pickup')
                                <span class="badge bg-danger">
                                    <!-- <i class="fa fa-truck me-1"></i> -->
                                    Retrait annulé
                                </span>
                            @endif

                        @endif 
                        
                        @if($orderDeliverie->order_status === 'processing_completed' && $orderDeliverie->delivery_type == 'pickup')
                            <small class="m-2 text-success">Le traitement de votre commande est achevé. Vous êtes invité à la retirer dans nos locaux.</small>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- si livraison est annulée -->
    <!-- Afficher les information stocker dans la table order_canceleds -->
    @if($orderDeliverie->orderCanceled->count() > 0)
        <div class="card mb-3" style="background-color: #f8d7da;">
            <div class="card-header">
                <h6 class="mb-0">Informations sur l'annulation</h6>
            </div>
            <div class="card-body">
                @if($orderDeliverie->orderCanceled->count() > 0)
                    @foreach($orderDeliverie->orderCanceled as $cancellation)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary">{{ $cancellation->type }}</h6>
                                    <p class="text-muted mb-2">{{ $cancellation->description }}</p>
                                    <small class="text-info">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ $cancellation->created_at->format('d/m/Y à H:i') }}
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-end">
                                        <span class="badge bg-danger fs-6">
                                            {{ number_format($cancellation->amount, 0, ',', ' ') }} FCFA
                                        </span>
                                    </div>
                                    @if($cancellation->user)
                                        <small class="text-muted d-block text-end">
                                            Par: {{ $cancellation->user->fullname ?? 'N/A' }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            
                            @if($cancellation->details)
                                @php
                                    $details = json_decode($cancellation->details, true);
                                @endphp
                                @if($details && is_array($details))
                                    <div class="mt-3">
                                        <h6 class="text-info">Détails :</h6>
                                        <div class="row">
                                            @if(isset($details['perishable_cost']) && $details['perishable_cost'])
                                                <div class="col-md-4">
                                                    <small class="text-muted">Coût des produits périssables</small>
                                                    <div class="fw-bold">{{ number_format($details['perishable_cost'], 0, ',', ' ') }} FCFA</div>
                                                </div>
                                            @endif
                                            @if(isset($details['delivery_loss']) && $details['delivery_loss'])
                                                <div class="col-md-4">
                                                    <small class="text-muted">Coût de la livraison</small>
                                                    <div class="fw-bold">{{ number_format($details['delivery_loss'], 0, ',', ' ') }} FCFA</div>
                                                </div>
                                            @endif
                                            @if(isset($details['refunded_amount']) && $details['refunded_amount'])
                                                <div class="col-md-4">
                                                    <small class="text-muted">Montant remboursé</small>
                                                    <div class="fw-bold text-success">{{ number_format($details['refunded_amount'], 0, ',', ' ') }} FCFA</div>
                                                </div>
                                            @endif
                                            <!-- 10% de frais de pénalité -->
                                            @if(isset($details['penalty_10_percent']) && $details['penalty_10_percent'])
                                                <div class="col-md-4">
                                                    <small class="text-muted">Frais de pénalité (10%)</small>
                                                    <div class="fw-bold text-danger">{{ number_format($details['penalty_10_percent'], 0, ',', ' ') }} FCFA</div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                    
                    <!-- Résumé total des annulations -->
                    <div class="mt-3 pt-3 border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-dark">Total des annulations :</h6>
                            </div>
                            <div class="col-md-6 text-end">
                                <h6 class="text-danger">
                                    {{ number_format($orderDeliverie->orderCanceled->sum('amount'), 0, ',', ' ') }} FCFA
                                </h6>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-info-circle text-muted fa-2x mb-2"></i>
                        <p class="text-muted">Aucune information d'annulation disponible.</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- si la commande n'est pas encore livrée ou annulée afficher le code de livraison -->
    @if($orderDeliverie->order_status !== 'delivered' && $orderDeliverie->order_status !== 'cancel')
    <div class="card mb-3" style="background-color: #ffc783ff;">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <h5 class="card-title">Code de livraison</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        
                        <!-- Veuillez fournir ce code au livreur lors de la livraison. -->
                         <div class="mb-2">
                            <p>
                                Merci de communiquer ce code uniquement au livreur lors de la livraison ou à un membre de notre équipe lors du retrait de votre commande dans l’une de nos agences. Ne le partagez avec personne d’autre afin d’éviter tout risque de perte ou d’annulation de votre commande.
                                <small class="text-muted">Code de livraison : <strong class="text-primary fs-6">{{ $orderDeliverie->code }}</strong></small>
                            </p>
                         </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Informations de la commande associée -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">Commande associée</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <p class="mb-1"><strong>Commande :</strong></p>
                    <a href="{{ route('mobile.dashboard.orders.show', $orderDeliverie->order->token) }}" class="text-decoration-none">
                        <span class="badge bg-primary">#{{ $orderDeliverie->order->token }}</span>
                    </a>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-6">
                    <p class="mb-1"><strong>Statut de paiement :</strong></p>
                    @if($orderDeliverie->order->payment_status == 'pending')
                        <span class="badge bg-warning">
                            <i class="fa fa-clock me-1"></i>
                            En attente
                        </span>
                    @elseif($orderDeliverie->order->payment_status == 'in_progress')
                        <span class="badge bg-info">
                            <i class="fa fa-spinner me-1"></i>
                            En cours
                        </span>
                    @elseif($orderDeliverie->order->payment_status == 'paid')
                        <span class="badge bg-success">
                            <i class="fa fa-check-circle me-1"></i>
                            Payée
                        </span>
                    @elseif($orderDeliverie->order->payment_status == 'cancelled')
                        <span class="badge bg-danger">
                            <i class="fa fa-exclamation-triangle me-1"></i>
                            Annulé
                        </span>
                    @endif
                </div>
                <div class="col-6">
                    <p class="mb-1"><strong>Montant total :</strong></p>
                    <span class="text-success fw-bold">{{ $orderDeliverie->order->amount_total }} FCFA</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Produits à livrer -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">Produits à livrer</h6>
        </div>
        <div class="card-body">
            @foreach(get_productByOrderDeliverie($orderDeliverie->order) as $item)
            <div class="d-flex justify-content-between align-items-center pb-3 border-bottom">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-1">{{ $item['productData']['name'] }}</h6>
                        <small class="text-muted">Quantité: {{ $item['quantity'] }}</small>
                        <small class="text-success">Prix unitaire: {{ $item['productData']['sale_price'] }} FCFA</small>
                    </div>
                </div>
                <div class="text-end">
                    <span class="fw-bold text-primary">{{ $item['subtotal'] }} FCFA</span>
                </div>
            </div>
            @endforeach
            
            <!-- Total -->
            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                <span class="fw-bold fs-5">Total:</span>
                <span class="fw-bold fs-5 text-primary">{{ $total_amount }} FCFA</span>
            </div>
        </div>
    </div>

    <!-- Informations de la livraison -->
    <div class="card mb-3">
        <div class="card-header">
            
            @if($orderDeliverie->delivery_type == 'home')
                <h6 class="mb-0">Informations de livraison</h6>
            @endif
            @if($orderDeliverie->delivery_type == 'pickup')
                <h6 class="mb-0">Informations de retrait</h6>
            @endif

        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">

                    @if($orderDeliverie->delivery_type == 'home')
                        <p class="mb-1"><strong>Code à fournir au livreur :</strong></p>
                    @endif
                    @if($orderDeliverie->delivery_type == 'pickup')
                        <p class="mb-1"><strong>Code à fournir au retrait :</strong></p>
                    @endif

                    <span class="text-info">#{{ $orderDeliverie->code }}</span>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-6">
                    <p class="mb-1"><strong>Type de livraison :</strong></p>
                    @if($orderDeliverie->delivery_type === 'home')
                        <span class="badge bg-info">
                            <i class="fa fa-home me-1"></i>
                            Livraison à domicile
                        </span>
                    @endif

                    @if($orderDeliverie->delivery_type === 'pickup')
                        <span class="badge bg-secondary">
                            <i class="fa fa-building me-1"></i>
                            Retrait en personne
                        </span>
                    @endif
                </div>
                <div class="col-6">
                    @if($orderDeliverie->delivery_type === 'home')
                        <p class="mb-1"><strong>Frais de livraison :</strong></p>
                        @if($orderDeliverie->delivery_amount > 0)
                            <span class="text-warning">{{ $orderDeliverie->delivery_amount }} FCFA</span>
                        @else
                            <span class="text-success">Gratuit</span>
                        @endif
                    @endif

                    @if($orderDeliverie->delivery_type === 'pickup')
                        <p class="mb-1"><strong>Frais de retrait :</strong></p>
                        <span class="text-success">Gratuit</span>
                    @endif

                </div>
            </div>
            
            @if($orderDeliverie->delivery_address)
            <hr>
            <div class="row">
                <div class="col-12">
                    <p class="mb-1"><strong>Adresse de livraison :</strong></p>
                    <p class="text-muted">{{ $orderDeliverie->delivery_address }}</p>
                </div>
                @if($orderDeliverie->delivery_date)
                    <div class="col-12">
                        <p class="mb-1"><strong>Date choisie :</strong></p>
                        <p class="text-warning">{{ \Carbon\Carbon::parse($orderDeliverie->delivery_date)->format('d/m/Y') }}</p>
                        <small class="text-muted">La date de livraison a été modifiée</small>
                    </div>
                @else
                    <div class="col-12">
                        @if($orderDeliverie->delivery_type === 'home')
                            <p class="mb-1"><strong>Date possible de livraison :</strong></p>
                        @endif
                        
                        @if($orderDeliverie->delivery_type === 'pickup')
                            <p class="mb-1"><strong>Date possible de retrait :</strong></p>
                        @endif
                        <p class="text-info">
                            {{ \Carbon\Carbon::parse($orderDeliverie->first_delivery_date)->format('d/m/Y') }}, 
                            {{ \Carbon\Carbon::parse($orderDeliverie->second_delivery_date)->format('d/m/Y') }},
                            {{ \Carbon\Carbon::parse($orderDeliverie->third_delivery_date)->format('d/m/Y') }},
                            {{ \Carbon\Carbon::parse($orderDeliverie->fourth_delivery_date)->format('d/m/Y') }}
                        </p>
                    </div>

                    {{--
                        <div class="col-12">
                            @if($orderDeliverie->delivery_type === 'home')
                                <p class="mb-1"><strong>Deuxième date possible de livraison :</strong></p>
                            @endif
                            
                            @if($orderDeliverie->delivery_type === 'pickup')
                                <p class="mb-1"><strong>Deuxième date possible de retrait :</strong></p>
                            @endif
                            <p class="text-info">{{ \Carbon\Carbon::parse($orderDeliverie->second_delivery_date)->format('d/m/Y') }}</p>
                        </div>
                    --}}
                    
                    {{--
                        @if($orderDeliverie->order_status == 'pending')

                            @if($orderDeliverie->numero == 1)
                                <div class="col-12">
                                    <a href="{{ route('mobile.dashboard.orderDeliveries.edit', $orderDeliverie->token) }}" class="btn btn-info">
                                        Modifier la livraison
                                    </a>
                                </div>
                            @endif
                            
                            @if($orderDeliverie->numero == 2)
                                @if($orderDeliverie->order->orderDeliveries()->where('numero', 1)->where('order_status', 'cancel')->exists())
                                    <div class="col-12">
                                        <a href="{{ route('mobile.dashboard.orderDeliveries.edit', $orderDeliverie->token) }}" class="btn btn-info">
                                            Modifier la livraison
                                        </a>
                                    </div>
                                @endif
                            @endif

                        @endif
                    --}}
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Informations client -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">Informations du client</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <p class="mb-1"><strong>Nom :</strong> {{ $orderDeliverie->order->fullname ? $orderDeliverie->order->fullname : 'N/A' }}</p>
                    <p class="mb-1"><strong>Email :</strong> {{ $orderDeliverie->order->email ? $orderDeliverie->order->email : 'N/A' }}</p>
                    <p class="mb-1"><strong>Téléphone :</strong> {{ $orderDeliverie->order->phone }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Numéro de contact -->
    <div class="card mb-3">
        <div class="card-header">

            @if($orderDeliverie->delivery_type == 'home')
                <h6 class="mb-0">Section livraison</h6>
            @endif
            @if($orderDeliverie->delivery_type == 'pickup')
                <h6 class="mb-0">Section retrait</h6>
            @endif

        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    ...
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="card">
        <div class="card-body">
            <div class="d-grid gap-2">
                @if($orderDeliverie->order_status == 'pending' || $orderDeliverie->order_status == 'processing_in_progress' || $orderDeliverie->order_status == 'processing_completed' || $orderDeliverie->order_status == 'delivery_in_progress')
                    <!-- Si première livraison afficher -->
                    @if($orderDeliverie->numero == 1)
                        <a href="{{ route('mobile.dashboard.orderDeliveries.cancel', $orderDeliverie->token) }}" class="btn btn-danger">
                            Annuler ma livraison
                        </a>
                    @endif

                    {{--
                        <!-- Si deuxième livraison afficher le bouton -->
                        @if($orderDeliverie->numero == 2)
                            <!-- Si livraison numéro 1 est annulée -->
                            @if($orderDeliverie->order->orderDeliveries()->where('numero', 1)->where('order_status', 'cancel')->exists())
                                <a href="{{ route('mobile.dashboard.orderDeliveries.cancel', $orderDeliverie->token) }}" class="btn btn-danger">
                                    Annuler ma 2ème livraison
                                </a>
                            @endif
                        @endif
                    --}}

                @endif
                <a href="{{ route('mobile.dashboard.orders.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left me-1"></i>
                    Retour aux commandes
                </a>
            </div>
        </div>
    </div>
</div>

@endsection