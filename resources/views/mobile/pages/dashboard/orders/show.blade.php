@extends('mobile/layouts/app')

@section('title')
    Détails de la commande #{{ $order->token }}
@endsection

@section('content')

<div class="container-fluid">
    <!-- Header de la commande -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <h5 class="card-title">Commande #{{ $order->token }}</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        
                        @if($order->payment_status == 'paid')
                            <span class="badge bg-success">
                                <i class="fa fa-check-circle me-1"></i>
                                Payée
                            </span>
                        @endif  

                        <small class="text-muted">{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</small>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- si commande est annulée -->
    <!-- Afficher les information stocker dans la table order_canceleds si $order->statut == failure -->
    @if($order->statut === 'failure')
        <div class="card mb-3" style="background-color: #f8d7da;">
            <div class="card-header">
                <h6 class="mb-0">Informations sur l'annulation</h6>
            </div>
            <div class="card-body">
                @if($order->orderCanceled->count() > 0)
                    @foreach($order->orderCanceled as $cancellation)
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
                                    {{ number_format($order->orderCanceled->sum('amount'), 0, ',', ' ') }} FCFA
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

    <!-- Informations client -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">Informations client</h6>
        </div>
        <div class="card-body">
            @php
                $otherInfo = json_decode($order->other_info, true);
            @endphp
            <div class="row">
                <div class="col-12">
                    <p class="mb-1"><strong>Nom :</strong> {{  $order->fullname ? $order->fullname : 'N/A' }}</p>
                    <p class="mb-1"><strong>Email :</strong> {{  $order->email ? $order->email : 'N/A' }}</p>
                    <p class="mb-1"><strong>Téléphone :</strong> {{ $order->phone }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Détails de la commande -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">Détails de la commande</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-6">
                    <p class="mb-1"><strong>Token :</strong></p>
                    <small class="text-muted">#{{ $order->token }}</small>
                </div>

                <div class="col-6">
                    <p class="mb-1"><strong>Statut de paiement :</strong></p>
                    
                    @if($order->payment_status == 'pending')
                        <span class="badge bg-warning">
                            <i class="fa fa-clock me-1"></i>
                            En attente
                        </span>
                    @endif

                    @if($order->payment_status == 'in_progress')
                        <span class="badge bg-info">
                            <i class="fa fa-spinner me-1"></i>
                            En cours
                        </span>
                    @endif

                    @if($order->payment_status == 'paid')
                        <span class="badge bg-success">
                            <i class="fa fa-check-circle me-1"></i>
                            Payée
                        </span>
                    @endif

                    @if($order->payment_status == 'cancelled')
                        <span class="badge bg-danger">
                            <i class="fa fa-exclamation-triangle me-1"></i>
                            Annulé
                        </span>
                    @endif

                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-6">
                    <p class="mb-1"><strong>Montant à payé :</strong></p>
                    <span class="text-info">{{ $order->amount_total }} FCFA</span>
                </div>
                <div class="col-6">
                    <p class="mb-1"><strong>Montant déjà payé</strong></p>
                    <span class="text-success">{{ $order->amount_paid }} FCFA</span>
                </div>
                <!-- Reste à payer -->
                <div class="col-6">
                    <p class="mb-1"><strong>Reste à payé :</strong></p>
                    <span class="text-warning">{{ $order->amount_total - $order->amount_paid }} FCFA</span>
                </div>

                @if($order->amount_refunded)
                <div class="col-6">
                    <p class="mb-1"><strong>Montant remboursé</strong></p>
                    <span class="text-danger">{{ $order->amount_refunded }} FCFA</span>
                </div>
                @endif

            </div>
            @if($order->due_date)
            <hr>
            <div class="row">
                <div class="col-6">
                    <p class="mb-1"><strong>Date d'échéance :</strong></p>
                    <small class="text-muted">{{ mb_convert_case(\Carbon\Carbon::parse($order->due_date)->locale(app()->getLocale())->isoFormat('D MMMM YYYY'), MB_CASE_TITLE, 'UTF-8') }}</small>
                </div>
                <div class="col-6">
                    <p class="mb-1"><strong>Statut :</strong></p>
                    <small class="text-muted">
                        @if($order->statut == 'success')
                            <span class="badge bg-success">
                                Succès
                            </span>
                        @endif

                        @if($order->statut == 'failure')
                            <span class="badge bg-danger">
                                Échec
                            </span>
                        @endif
                    </small>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Produits commandés -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">Produits commandés</h6>
        </div>
        <div class="card-body">
            @if(get_productByOrder($order) && count(get_productByOrder($order)) > 0)
                @foreach(get_productByOrder($order) as $item)
                <div class="d-flex justify-content-between align-items-center pb-3 border-bottom">
                    <div class="d-flex align-items-center">
                        <div>
                            <h6 class="#">{{ $item['productData']['name'] }}</h6>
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
                    <span class="fw-bold fs-5 text-primary">{{ $order->amount_total }} FCFA</span>
                </div>

                <!-- Notes liée à la commande -->
                @if($order->notes)
                    <div class="mt-3">
                        <h6 class="mb-2">Notes :</h6>
                        <p class="text-muted">{{ $order->notes }}</p>
                    </div>
                @endif

            @else
                <div class="text-center py-4">
                    <i class="fa fa-shopping-cart fa-2x text-muted mb-3"></i>
                    <p class="text-muted">Aucun produit trouvé pour cette commande.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Informations de livraison détaillées -->
    @if($order->orderDeliveries && $order->orderDeliveries->count() > 0)
    <div class="card mb-3">
        <div class="card-header" style="display: block !important;">
            <h6 class="mb-2">Suivi de livraison et retrait</h6> 
            <p class="mb-0 text-muted small">
                <b class="fs-6">Vous aurez votre commande à l'une de ces dates ci-dessous</b>

                <ul class="d-flex mb-0 mt-2">
                    @foreach($order->orderDeliveries()->where('numero', 1)->get() as $delivery)
                        @if($delivery->delivery_date)
                            <li>
                                {{ \Carbon\Carbon::parse($delivery->delivery_date)->format('d/m/Y') }}
                            </li>
                        @else
                            <li>
                                le {{ \Carbon\Carbon::parse($delivery->first_delivery_date)->format('d/m/Y') }}, &nbsp;
                            </li>
                            <li>
                                ou {{ \Carbon\Carbon::parse($delivery->second_delivery_date)->format('d/m/Y') }}, &nbsp;
                            </li>
                            <li>
                                ou {{ \Carbon\Carbon::parse($delivery->third_delivery_date)->format('d/m/Y') }}, &nbsp;
                            </li>
                            <li>
                                ou encore le {{ \Carbon\Carbon::parse($delivery->fourth_delivery_date)->format('d/m/Y') }}
                            </li>
                        @endif
                    @endforeach
                </ul>

            </p>
        </div>
        <div class="card-body">
            <!-- Récupérer le 1er OrderDeliverie --> 
            @foreach($order->orderDeliveries()->where('numero', 1)->get() as $orderDeliverie)
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">

                        @if($orderDeliverie->delivery_type === 'home')
                            <span class="fw-bold">Livraison {{-- N°{{ $orderDeliverie->numero }} --}}</span>
                        @endif
                        @if($orderDeliverie->delivery_type === 'pickup')
                            <span class="fw-bold">Retrait {{-- N°{{ $orderDeliverie->numero }} --}}</span> 
                        @endif
                            
                        @if($orderDeliverie->order_status === 'pending')
                            <span class="badge bg-warning">
                                En attente
                            </span>
                        @elseif($orderDeliverie->order_status === 'processing_in_progress')
                            <span class="badge bg-info">
                                Traitement en cours
                            </span>
                        @elseif($orderDeliverie->order_status === 'processing_completed')
                            <span class="badge bg-dark">
                                Traitement terminé
                            </span>
                        @elseif($orderDeliverie->order_status === 'delivery_in_progress')
                            <span class="badge bg-secondary">
                                Livraison en cours
                            </span>
                        @elseif($orderDeliverie->order_status === 'delivered')
                            <span class="badge bg-success">
                                Livré
                            </span>
                        @elseif($orderDeliverie->order_status === 'cancel')
                            <span class="badge bg-danger">
                                Annuler
                            </span>
                        @endif 
                        
                    </div>
                        <p class="mb-1"><strong>Nom du client :</strong> {{$orderDeliverie->order->fullname}}</p>
                        <p class="mb-1"><strong>Numéro du client :</strong> {{$orderDeliverie->order->phone}}</p>
                            {{--
                                <p class="mb-1">
                                    <strong> @if($orderDeliverie->numero == 1) Le @endif  @if($orderDeliverie->numero == 2) Ou @endif  :</strong> 
                                    @if($orderDeliverie->delivery_date)
                                        {{ \Carbon\Carbon::parse($orderDeliverie->delivery_date)->format('d/m/Y') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($orderDeliverie->first_delivery_date)->format('d/m/Y') }} 
                                        ,
                                        {{ \Carbon\Carbon::parse($orderDeliverie->second_delivery_date)->format('d/m/Y') }}
                                    @endif
                                </p>
                            --}}
                        <a href="{{ route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token) }}" class="badge bg-primary ">
                            Détails
                        </a>
                </div>
                @if(!$loop->last)
                    <!-- <hr> -->
                @endif
            @endforeach
        </div>
    </div>
    @endif

    <!-- Actions -->
    <div class="card">
        <div class="card-body">
            <div class="d-grid gap-2">
                <!-- Si la commande n'est pas annulée -->
                @if($order->payment_status !== 'cancelled' || $order->statut == 'success')
                    <a href="{{ route('mobile.dashboard.transactions.index', $order->token) }}" class="btn btn-primary" style="text-transform: none;">
                        @if($order->payment_status !== 'paid')
                            Payer maintenant
                        @else
                            Voir mes transactions
                        @endif
                    </a>
                @else
                    <button class="btn btn-danger" disabled>
                        Commande annulée
                    </button>
                @endif
                <a href="{{ route('mobile.dashboard.orders.index') }}" class="btn btn-secondary" style="text-transform: none;">Retour aux commandes</a>
            </div>
        </div>
    </div>
</div>

@endsection