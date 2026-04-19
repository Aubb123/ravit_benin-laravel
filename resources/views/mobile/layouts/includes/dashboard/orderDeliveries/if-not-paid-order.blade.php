<div class="#">
    <!-- Header de la livraison -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <h5 class="card-title text-danger">
                        <i class="fa fa-times-circle me-2"></i>
                        Annulation de la livraison
                    </h5>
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
                        @elseif($orderDeliverie->order_status === 'cancel')
                            <span class="badge bg-danger">
                                <i class="fa fa-times me-1"></i>
                                Livraison annulée
                            </span>
                        @endif 
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Information sur la commande à crédit -->
    <div class="card mb-3 border-info">
        <div class="card-header bg-info text-white">
            <h6 class="mb-0">
                <i class="fa fa-credit-card me-2"></i>
                Commande à crédit - Garantie par votre crédit actif
            </h6>
        </div>
        <div class="card-body">
            <div class="alert alert-info mb-0" role="alert">
                <i class="fa fa-info-circle me-2"></i>
                Cette commande n'a pas encore été payée intégralement et est garantie par votre crédit actif. 
            </div>
        </div>
    </div>

    @php
        // Calcul du coût des produits périssables
        $perishableCost = 0;
        $hasPerishableProducts = false;
        
        if($product_to_be_delivereds && count($product_to_be_delivereds) > 0) {
            foreach($product_to_be_delivereds as $item) {
                if(isset($item['productData']['is_perishable']) && $item['productData']['is_perishable'] == 1) {
                    $hasPerishableProducts = true;
                    $perishableCost += $item['subtotal'];
                }
            }
        }

        // Montants déjà payés par le client
        $amountAlreadyPaid = $orderDeliverie->order->amount_paid ?? 0;
        $deliveryAmountPaid = $orderDeliverie->delivery_amount ?? 0;
    @endphp

    @if($orderDeliverie->order_status === 'pending')
        {{-- SCÉNARIO 1 : Statut "pending" - Remboursement intégral --}}
        <div class="card mb-3 border-success">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">
                    <i class="fa fa-check-circle me-2"></i>
                    Annulation sans pénalité
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-success mb-3" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-smile me-2"></i>
                        Bonne nouvelle !
                    </h6>
                    <p class="mb-2">
                        Votre commande est encore <strong>en attente</strong>. Vous pouvez l'annuler <strong class="text-success">sans aucune pénalité</strong>.
                    </p>
                    <hr>
                    <p class="mb-0">
                        <i class="fa fa-money-bill-wave me-1"></i>
                        <strong>Tous les montants déjà payés vous seront intégralement remboursés sur votre crédit actif.</strong>
                    </p>
                </div>

                @php
                    $totalRefund = $amountAlreadyPaid + $deliveryAmountPaid;
                @endphp

                @if($totalRefund > 0)
                <div class="alert alert-info" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-calculator me-2"></i>
                        Détail du remboursement
                    </h6>
                    
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <tbody>
                                @if($amountAlreadyPaid > 0)
                                <tr>
                                    <td><i class="fa fa-check-circle text-success me-2"></i><strong>Montant déjà payé :</strong></td>
                                    <td class="text-end text-success fw-bold">+ {{ number_format($amountAlreadyPaid, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                @endif
                                @if($deliveryAmountPaid > 0)
                                <tr>
                                    <td><i class="fa fa-check-circle text-success me-2"></i><strong>Frais de livraison payés :</strong></td>
                                    <td class="text-end text-success fw-bold">+ {{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</td>
                                </tr>
                                @endif
                            </tbody>
                            <tfoot class="table-success">
                                <tr>
                                    <th><i class="fa fa-wallet me-2"></i>Total remboursé sur votre crédit actif :</th>
                                    <th class="text-end">+ {{ number_format($totalRefund, 0, ',', ' ') }} FCFA</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                @endif

                <!-- Impact sur votre crédit actif -->
                <div class="alert alert-light border" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-wallet me-2"></i>
                        Impact sur votre crédit actif
                    </h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Caution actuelle :</strong></p>
                            <span class="badge bg-primary fs-6">{{ number_format(getUserAuth()->caution_balance, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Après remboursement :</strong></p>
                            <span class="badge bg-success fs-6">{{ number_format(getUserAuth()->caution_balance + $totalRefund, 0, ',', ' ') }} FCFA</span>
                            @if($totalRefund > 0)
                                <small class="d-block text-success mt-1">
                                    <i class="fa fa-arrow-up me-1"></i>+{{ number_format($totalRefund, 0, ',', ' ') }} FCFA
                                </small>
                            @else
                                <small class="d-block text-muted mt-1">Aucun impact</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- SCÉNARIO 2 : Statut différent de "pending" - Pénalités appliquées --}}
        @php
            $penaltyAmount = $product_amount_total * 0.10; // Pénalité de 10%
            $totalCautionDeduction = $penaltyAmount + $perishableCost; // Total débité du crédit actif
            $netCautionImpact = $totalCautionDeduction - $amountAlreadyPaid; // Impact net (débit - remboursement)
        @endphp

        <div class="card mb-3 border-danger">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0">
                    <i class="fa fa-exclamation-triangle me-2"></i>
                    Attention - Frais d'annulation applicables
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-danger mb-3" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-times-circle me-2"></i>
                        Annulation avec pénalités financières
                    </h6>
                    <p class="mb-2">
                        Votre commande ayant déjà quitté le statut <strong>"En attente"</strong>, toute annulation entraîne des frais.
                    </p>
                    <hr>
                    <p class="mb-1"><strong>Conséquences de l'annulation :</strong></p>
                    <ul class="mb-0">
                        @if($deliveryAmountPaid > 0)
                        <li>❌ Perte des frais de livraison : <strong>{{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</strong></li>
                        @endif
                        @if($hasPerishableProducts)
                        <li>💳 Débit du coût des produits périssables : <strong>{{ number_format($perishableCost, 0, ',', ' ') }} FCFA</strong></li>
                        @endif
                        <li>💳 Pénalité de 10% du montant total : <strong>{{ number_format($penaltyAmount, 0, ',', ' ') }} FCFA</strong></li>
                        @if($amountAlreadyPaid > 0)
                        <li>✅ Remboursement du montant déjà payé : <strong class="text-success">{{ number_format($amountAlreadyPaid, 0, ',', ' ') }} FCFA</strong></li>
                        @endif
                    </ul>
                </div>

                <!-- Détails financiers -->
                <div class="alert alert-warning" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-calculator me-2"></i>
                        Détails financiers de l'annulation
                    </h6>
                    
                    <!-- Montants perdus (non remboursables) -->
                    @if($deliveryAmountPaid > 0)
                    <div class="mb-3">
                        <p class="mb-2"><strong><i class="fa fa-times-circle text-danger me-2"></i>Montants perdus (non remboursables) :</strong></p>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <tbody>
                                    <tr class="table-danger">
                                        <td>Frais de livraison déjà payés</td>
                                        <td class="text-end fw-bold">{{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-danger">
                                    <tr>
                                        <th>Total perdu</th>
                                        <th class="text-end">{{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Opérations sur la caution/crédit actif -->
                    <div>
                        <p class="mb-2"><strong><i class="fa fa-wallet text-primary me-2"></i>Opérations sur votre crédit actif :</strong></p>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <tbody>
                                    @if($hasPerishableProducts)
                                    <tr class="table-warning">
                                        <td><i class="fa fa-minus-circle text-warning me-2"></i>Coût des produits périssables</td>
                                        <td class="text-end fw-bold text-danger">- {{ number_format($perishableCost, 0, ',', ' ') }} FCFA</td>
                                    </tr>
                                    @endif
                                    <tr class="table-danger">
                                        <td><i class="fa fa-minus-circle text-danger me-2"></i>Pénalité d'annulation (10%)</td>
                                        <td class="text-end fw-bold text-danger">- {{ number_format($penaltyAmount, 0, ',', ' ') }} FCFA</td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td><strong>Sous-total débité</strong></td>
                                        <td class="text-end fw-bold text-danger">- {{ number_format($totalCautionDeduction, 0, ',', ' ') }} FCFA</td>
                                    </tr>
                                    @if($amountAlreadyPaid > 0)
                                    <tr class="table-success">
                                        <td><i class="fa fa-plus-circle text-success me-2"></i>Remboursement montant payé</td>
                                        <td class="text-end fw-bold text-success">+ {{ number_format($amountAlreadyPaid, 0, ',', ' ') }} FCFA</td>
                                    </tr>
                                    @endif
                                </tbody>
                                <tfoot class="table-primary">
                                    <tr>
                                        <th><i class="fa fa-calculator me-2"></i>Impact net sur le crédit actif</th>
                                        <th class="text-end {{ $netCautionImpact > 0 ? 'text-danger' : 'text-success' }}">
                                            {{ $netCautionImpact > 0 ? '-' : '+' }} {{ number_format(abs($netCautionImpact), 0, ',', ' ') }} FCFA
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Impact sur la caution/crédit actif -->
                <div class="alert alert-light border" role="alert">
                    <h6 class="alert-heading">
                        <i class="fa fa-wallet me-2"></i>
                        Impact sur votre crédit actif
                    </h6>
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Caution actuelle :</strong></p>
                            <span class="badge bg-primary fs-6">{{ number_format(getUserAuth()->caution_balance, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Impact net :</strong></p>
                            <span class="badge {{ $netCautionImpact > 0 ? 'bg-danger' : 'bg-success' }} fs-6">
                                {{ $netCautionImpact > 0 ? '-' : '+' }} {{ number_format(abs($netCautionImpact), 0, ',', ' ') }} FCFA
                            </span>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Nouvelle crédit actif :</strong></p>
                            <span class="badge bg-warning fs-6">{{ number_format(getUserAuth()->caution_balance - $netCautionImpact, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>

                <!-- Récapitulatif global -->
                <div class="alert alert-dark" role="alert">
                    <h6 class="alert-heading text-center">
                        <i class="fa fa-chart-line me-2"></i>
                        Récapitulatif global de l'annulation
                    </h6>
                    <hr>
                    <div class="row text-center">
                        @if($deliveryAmountPaid > 0)
                        <div class="col-md-4">
                            <p class="mb-1 small text-muted">Montants perdus</p>
                            <h5 class="text-danger mb-0">{{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</h5>
                        </div>
                        @endif
                        <div class="col-md-{{ $deliveryAmountPaid > 0 ? '4' : '6' }}">
                            <p class="mb-1 small text-muted">Débité de votre crédit actif</p>
                            <h5 class="text-danger mb-0">{{ number_format($totalCautionDeduction, 0, ',', ' ') }} FCFA</h5>
                        </div>
                        <div class="col-md-{{ $deliveryAmountPaid > 0 ? '4' : '6' }}">
                            <p class="mb-1 small text-muted">Remboursé sur votre crédit actif</p>
                            <h5 class="text-success mb-0">{{ number_format($amountAlreadyPaid, 0, ',', ' ') }} FCFA</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Résumé de la commande -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="fa fa-shopping-cart me-2"></i>
                Résumé de la livraison
            </h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Commande associée :</strong></p>
                    <a href="{{ route('mobile.dashboard.orders.show', $orderDeliverie->order->token) }}" class="text-decoration-none">
                        <span class="badge bg-primary">#{{ $orderDeliverie->order->token }}</span>
                    </a>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Type de livraison :</strong></p>
                    @if($orderDeliverie->delivery_type === 'home')
                        <span class="badge bg-info">
                            <i class="fa fa-home me-1"></i>
                            Livraison à domicile
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            <i class="fa fa-building me-1"></i>
                            Retrait en personne
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <p class="mb-1"><strong>Montant commande :</strong></p>
                    <span class="text-primary fw-bold">{{ number_format($product_amount_total, 0, ',', ' ') }} FCFA</span>
                </div>
                @if($amountAlreadyPaid > 0)
                <div class="col-md-4">
                    <p class="mb-1"><strong>Montant déjà payé :</strong></p>
                    <span class="text-success fw-bold">{{ number_format($amountAlreadyPaid, 0, ',', ' ') }} FCFA</span>
                </div>
                @endif
                @if($deliveryAmountPaid > 0)
                <div class="col-md-4">
                    <p class="mb-1"><strong>Frais de livraison :</strong></p>
                    <span class="text-info fw-bold">{{ number_format($deliveryAmountPaid, 0, ',', ' ') }} FCFA</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Liste des produits -->
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="fa fa-list me-2"></i>
                Produits de cette livraison
            </h6>
        </div>
        <div class="card-body">
            @if($product_to_be_delivereds && count($product_to_be_delivereds) > 0)
                @foreach($product_to_be_delivereds as $item)
                <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">
                            {{ $item['productData']['name'] }}
                            @if(isset($item['productData']['is_perishable']) && $item['productData']['is_perishable'] == 1)
                                <span class="badge bg-warning text-dark ms-1">
                                    <i class="fa fa-leaf me-1"></i>
                                    Périssable
                                </span>
                            @endif
                        </h6>
                        <div class="text-muted small">
                            <span><i class="fa fa-boxes me-1"></i>Quantité : {{ $item['quantity'] }}</span>
                            <span class="ms-3"><i class="fa fa-tag me-1"></i>{{ number_format($item['productData']['sale_price'], 0, ',', ' ') }} FCFA/unité</span>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="fw-bold text-primary fs-6">{{ number_format($item['subtotal'], 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
                @endforeach
                
                <!-- Total -->
                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Total de la livraison :</h6>
                        <h5 class="mb-0 text-primary">{{ number_format($product_amount_total, 0, ',', ' ') }} FCFA</h5>
                    </div>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fa fa-shopping-cart fa-2x text-muted mb-3"></i>
                    <p class="text-muted">Aucun produit trouvé dans cette livraison.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Actions -->
    <div class="card">
        <div class="card-body">
            <div class="d-grid gap-2">
                <form id="delete-form-{{$orderDeliverie->token}}" action="{{ route('mobile.dashboard.orderDeliveries.cancel.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="order_deliverie_token" value="{{ $orderDeliverie->token }}" required>
                    @error('order_deliverie_token') 
                        <div class="alert alert-danger small mb-3">{{ $message }}</div> 
                    @enderror
                    
                    @if($orderDeliverie->order_status === 'pending')
                        {{-- Bouton pour statut "pending" --}}
                        @php
                            $confirmMessage = "✅ ANNULATION SANS PÉNALITÉ\n\n";
                            $confirmMessage .= "Cette action va :\n";
                            $confirmMessage .= "✓ Annuler complètement votre commande\n";
                            if($totalRefund > 0) {
                                $confirmMessage .= "✓ Rembourser " . number_format($totalRefund, 0, ',', ' ') . " FCFA sur votre crédit actif\n";
                                if($amountAlreadyPaid > 0) {
                                    $confirmMessage .= "  • Montant déjà payé : " . number_format($amountAlreadyPaid, 0, ',', ' ') . " FCFA\n";
                                }
                                if($deliveryAmountPaid > 0) {
                                    $confirmMessage .= "  • Frais de livraison : " . number_format($deliveryAmountPaid, 0, ',', ' ') . " FCFA\n";
                                }
                            }
                            $confirmMessage .= "\nÊtes-vous sûr de vouloir continuer ?";
                        @endphp
                        
                        <button type="button" class="btn btn-warning btn-lg w-100 mb-2" 
                            onclick="confirmDelete('{{$orderDeliverie->token}}', `{{ $confirmMessage }}`)"
                            >
                            <i class="fa fa-times-circle me-2"></i>
                            Oui, annuler ma commande (sans pénalité)
                        </button>
                        
                        @if($totalRefund > 0)
                        <small class="d-block text-center text-success mb-3">
                            <i class="fa fa-check-circle me-1"></i>
                            Remboursement : +{{ number_format($totalRefund, 0, ',', ' ') }} FCFA sur votre crédit actif
                        </small>
                        @else
                        <small class="d-block text-center text-success mb-3">
                            <i class="fa fa-check-circle me-1"></i>
                            Aucune pénalité ne sera appliquée
                        </small>
                        @endif
                    @else
                        {{-- Bouton pour statut différent de "pending" --}}
                        @php
                            $confirmMessage = "⚠️ ATTENTION - ANNULATION AVEC PÉNALITÉS ⚠️\n\n";
                            $confirmMessage .= "Cette action va :\n\n";
                            
                            if($deliveryAmountPaid > 0) {
                                $confirmMessage .= "❌ Vous perdrez les frais de livraison : " . number_format($deliveryAmountPaid, 0, ',', ' ') . " FCFA\n\n";
                            }
                            
                            $confirmMessage .= "💳 DÉBITS DE VOTRE CRÉDIT ACTIF :\n";
                            if($hasPerishableProducts) {
                                $confirmMessage .= "  • Produits périssables : " . number_format($perishableCost, 0, ',', ' ') . " FCFA\n";
                            }
                            $confirmMessage .= "  • Pénalité de 10% : " . number_format($penaltyAmount, 0, ',', ' ') . " FCFA\n";
                            $confirmMessage .= "  Total débité : " . number_format($totalCautionDeduction, 0, ',', ' ') . " FCFA\n\n";
                            
                            if($amountAlreadyPaid > 0) {
                                $confirmMessage .= "✅ REMBOURSEMENT :\n";
                                $confirmMessage .= "  • Montant déjà payé : " . number_format($amountAlreadyPaid, 0, ',', ' ') . " FCFA\n\n";
                            }
                            
                            $confirmMessage .= "📊 IMPACT NET SUR VOTRE CRÉDIT ACTIF : ";
                            $confirmMessage .= ($netCautionImpact > 0 ? "-" : "+") . number_format(abs($netCautionImpact), 0, ',', ' ') . " FCFA\n\n";
                            
                            $confirmMessage .= "Êtes-vous vraiment sûr de vouloir continuer ?";
                        @endphp
                        
                        <button type="button" class="btn btn-danger btn-lg w-100 mb-2" 
                            onclick="confirmDelete('{{$orderDeliverie->token}}', `{{ $confirmMessage }}`)"
                            >
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            Oui, annuler définitivement (avec pénalités)
                        </button>
                        
                        <small class="d-block text-center text-danger mb-3">
                            <i class="fa fa-warning me-1"></i>
                            Impact net sur votre crédit actif : {{ $netCautionImpact > 0 ? '-' : '+' }}{{ number_format(abs($netCautionImpact), 0, ',', ' ') }} FCFA
                        </small>
                    @endif
                </form>
                
                <a href="{{ route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token) }}" class="btn btn-secondary btn-lg">
                    <i class="fa fa-arrow-left me-1"></i>
                    Retour aux détails de la livraison
                </a>
            </div>
        </div>
    </div>
</div>