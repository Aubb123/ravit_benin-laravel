<?php

namespace App\Helpers\Mobile;

use Carbon\Carbon;
use App\Models\Order;
use Ramsey\Uuid\Uuid;
use App\Models\Income;
use GuzzleHttp\Client;
use App\Models\District;
use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Models\OrderCanceled;
use App\Models\OrderDeliverie;
use App\Models\FreeDeliveryDay;
use App\Services\LoggerService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MobileHelper
{
    public static function destroy_function($entity, string $type)
    {
        //Log de conservation des données supprimées
        $data = $entity->toArray();
        LoggerService::log($data, $type);

        // Pour les images
        if ($entity->path_img && !Str::contains($entity->path_img, 'default')) {
            Storage::disk('public')->delete($entity->path_img);
        }

        // Pour les vidéos
        if ($entity->pathVdo && !Str::contains($entity->pathVdo, 'default')) {
            Storage::disk('public')->delete($entity->pathVdo);
        }

        //Supprimer les données de la base de donnée
        $entity->delete();
    }

    public static function get_firstImg($entity)
    {
        $firstEntity = $entity->images()->first();
        $firstImg = $firstEntity ? $firstEntity->path_img : "others/all/products/images/default.jpg";
        return $firstImg;
    }

    // mobile-pages-packs-show.blade.php
    public static function getProductWeightedSalePriceInPack($product)
    {
        $qty = $product->pivot->qty ?? 1;
        $price = $product->sale_price ?? 0;
        return $qty * $price;
    }

    // mobile-pages-packs-show.blade.php
    public static function getProductWeightedPurchasePriceInPack($product)
    {
        $qty = $product->pivot->qty ?? 1;
        $price = $product->purchase_price ?? 0;
        return $qty * $price;
    }
    
    // Fonction qui permet de récupérer les différents jours de paiements (orders/index.blade.php et checkout/index.blade.php)
    public static function getNextFreeDeliveryDates($date) {
        
        $availableDates = [];

        // Récupérer toutes les configurations de livraison gratuite
        $freeDeliveryDays = FreeDeliveryDay::get();

        foreach ($freeDeliveryDays as $freeDeliveryDay) {
            $currentMonth = $date->copy(); 

            // Vérifier le mois courant et le mois suivant
            for ($i = 0; $i < 2; $i++) {

                $monthDays = $currentMonth->daysInMonth; // Récupérer le nombre de jours que compte le mois

                // Vérifier si cette configuration s'applique à ce type de mois
                if ($freeDeliveryDay->month == $monthDays) {
                    $configDates = [
                        $freeDeliveryDay->first_date,
                        $freeDeliveryDay->second_date,
                        $freeDeliveryDay->three_date,
                        $freeDeliveryDay->for_date
                    ];
                    foreach ($configDates as $day) {
                        if ($day && $day <= $monthDays) {
                            $deliveryDate = $currentMonth->copy()->day($day);
                            
                            // Ajouter seulement si la date est dans le futur
                            // if ($deliveryDate->gt($date)) {

                            // Ajouter seulement si la date est dans le futur + 1 jour pour préparation
                            if ($deliveryDate->gt($date->copy()->addDay())) {

                                $availableDates[] = [
                                    'date' => $deliveryDate->format('Y-m-d'),
                                    'formatted_date' => $deliveryDate->format('d/m/Y'),
                                    'formatted_date_fr' => $deliveryDate->translatedFormat('d F Y'), // Format français
                                    'label' => $freeDeliveryDay->label,
                                    'day' => $day,
                                    'month' => $currentMonth->format('m/Y')
                                ];

                            }
                        }
                    }
                }
                
                // Passer au mois suivant
                $currentMonth->addMonth();
            }
        }

        // Trier les dates et retourner uniquement les futures
        $availableDates = collect($availableDates)
            ->sortBy('date')
            ->values()
            ->toArray();

        return $availableDates;
    }

    // Fonction qui permet d'enrégistrer la 1er livraison d'un client PaymentController 
    public static function get_firstOrderDeliverie($order, $orders)
    {
        // Génération du token stylisé de la livraison DU COMMANDE au format XXX-MM-YYYY-xxxxxxx
        $token = generateToken("ORD-DEL");
        // Vérifier l'unicité du token
        while(OrderDeliverie::where('token', $token)->exists()) {
            $token = generateToken("ORD-DEL");
        }

        // Génération du code de confirmation de la livraison du commande
        $code = generateToken("COD");
        // Vérifier l'unicité du code
        while(OrderDeliverie::where('code', $code)->exists()) {
            $code = generateToken("COD");
        }

        // Traitement du prix de livraison
        if($orders['district_id']){
            $district = District::where('is_active', true)->where('id', $orders['district_id'])->firstOrFail();
            $delivery_amount = 0; // Elle demeure 0 FCFA car se sont nos jours de livraison par defaut qui sont sélection
            
            $other_info = serialize($district->toArray());

        }else{
            $delivery_amount = 0;
            $other_info = null;
        }

        $firstOrderDeliverie = OrderDeliverie::create([
            'numero' => 1, // 1 Pour première livraison
            'order_id' => $order->id,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,

            'first_delivery_date' => getNextFreeDeliveryDates(getDateTime())[0]['date'],
            'second_delivery_date' => getNextFreeDeliveryDates(getDateTime())[1]['date'],
            'third_delivery_date' => getNextFreeDeliveryDates(getDateTime())[2]['date'],
            'fourth_delivery_date' => getNextFreeDeliveryDates(getDateTime())[3]['date'],

            'delivery_date' => null,
            'delivery_type' => $orders['delivery_type'], // Home == Livraison à domicile && pickup == Retrait par le client dans les locaux
            'delivery_address' => $orders['delivery_address'] ? $orders['delivery_address'] : 'Retrait en personne',
            'delivery_amount' => $delivery_amount,

            'other_info' => $other_info,

            'code' => $code,
            'token' => $token,
            'created_at' => getDateTime(),
            'updated_at' => getDateTime(),
        ]);

        return $firstOrderDeliverie;
    }

    // Fonction qui permet d'enrégistrer la 2eme livraison d'un client PaymentController 
    public static function get_secondOrderDeliverie($order, $orders)
    {
        // Génération du token stylisé de la livraison DU COMMANDE au format XXX-MM-YYYY-xxxxxxx
        $token = generateToken("ORD-DEL");
        // Vérifier l'unicité du token
        while(OrderDeliverie::where('token', $token)->exists()) {
            $token = generateToken("ORD-DEL");
        }

        // Génération du code de confirmation de la livraison du commande
        $code = generateToken("COD");
        // Vérifier l'unicité du code
        while(OrderDeliverie::where('code', $code)->exists()) {
            $code = generateToken("COD");
        }

        // Traitement du prix de livraison
        if($orders['district_id']){
            $district = District::where('is_active', true)->where('id', $orders['district_id'])->firstOrFail();
            $delivery_amount = 0; // Elle demeure 0 FCFA car se sont nos jours de livraison par defaut qui sont sélection
            
            $other_info = serialize($district->toArray());

        }else{
            $delivery_amount = 0;
            $other_info = null;
        }

        $secondOrderDeliverie = OrderDeliverie::create([
            'numero' => 2, // 2 Pour deuxieme livraison
            'order_id' => $order->id,
            'order_status' => 'pending',

            'transaction_id' => null,
            'transaction_status' => null,

            'first_delivery_date' => getNextFreeDeliveryDates(getDateTime())[2]['date'],
            'second_delivery_date' => getNextFreeDeliveryDates(getDateTime())[3]['date'],
            'delivery_date' => null,
            'delivery_type' => $orders['delivery_type'], // Home == Livraison à domicile && pickup == Retrait par le client dans les locaux
            'delivery_address' => $orders['delivery_address'] ? $orders['delivery_address'] : 'Retrait en personne',
            'delivery_amount' => $delivery_amount,

            'other_info' => $other_info,

            'code' => $code,
            'token' => $token,
            'created_at' => getDateTime(),
            'updated_at' => getDateTime(),
        ]);

        return $secondOrderDeliverie;
    }

    // Fontion qui permet de récupérer les produits commandées par comandes (dashboard/orders/index.blade.php)
    public static function get_productByOrder($order)
    {
        $products = unserialize($order->order_contents);

        return $products;
    }

    // Fonction qui permet de faire la somme du montant du de l'utilisateur connecté
    public static function get_totalAmountDue()
    {
        $user = getUserAuth();

        if($user){

            // Récupérer les commandes impayées de l'utilisateur connecté et dont le statut de paiement est 'pending' ou 'in_progress' et dont 'statut' est 'success'
            $unpaidOrders = Order::where('user_id', $user->id)->whereIn('payment_status', ['pending', 'in_progress'])->where('statut', 'success')->sum('amount_total');

            // Récupérer les commandes partiellement payées de l'utilisateur connecté
            $partiallyPaidOrders = Order::where('user_id', $user->id)->where('payment_status', 'in_progress')->where('statut', 'success')->sum('amount_paid');

            $unpaidOrders = $unpaidOrders - $partiallyPaidOrders;

            // dd($unpaidOrders);

            return [
                'unpaidOrders' => (int) $unpaidOrders,
                'partiallyPaidOrders' => (int) $partiallyPaidOrders,
            ];

        }else{
            
            $unpaidOrders = 0;

            return [
                'unpaidOrders' => $unpaidOrders,
            ];
        }

    }

    // Fontion qui permet de récupérer les produits à livré par comandes (dashboard/orderDeliveries/show.blade.php)
    public static function get_productByOrderDeliverie($order)
    {
        $products = unserialize($order->order_contents);

        return $products;
    }

    // fonction qui permet de garder les traces des annulations de commandes
    public static function logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details)
    {
        // Logique pour garder une trace de l'annulation de la commande
        OrderCanceled::create([
            'user_id' => $user->id,
            'type' => $type,
            'amount' => $amount,
            'description' => $description,
            'order_deliverie_id' => $orderDeliverie ? $orderDeliverie->id : null,
            'order_id' => $order->id,
            'details' => json_encode($details),
            'created_at' => getDateTime(),
            'updated_at' => getDateTime(),
        ]);
    }

    // Fonction qui permet d'annuler une livraison non payée subventionnée par la caution
    public static function cancelOrderIfNotPaid($orderDeliverie)
    {
        // Récupérer l'utilisateur connecté  
        $user = getUserAuth();
        $order = $orderDeliverie->order; // Récupérer la commande associée à la livraison
        
        // Variables pour le message de retour
        $cautionAdded = 0;
        $perishableLoss = 0;
        $deliveryRefund = 0;
        
        // === OPTION 1: Livraison en attente (pending) - SANS PÉNALITÉ ===
        if ($orderDeliverie->order_status == 'pending') {
            
            // 1. Annuler la livraison
            $orderDeliverie->update([
                'order_status' => 'cancel',
                'updated_at' => getDateTime(),
            ]);
            
            // 2. Rembourser les frais de livraison sur la caution (si applicable)
            // CORRECTION: Remboursement peu importe le type de livraison
            if ($orderDeliverie->delivery_amount > 0) {
                $user->increment('caution_balance', $orderDeliverie->delivery_amount);
                $deliveryRefund = $orderDeliverie->delivery_amount;

                // Garder les traces de remboursement des frais de livraison
                $type = 'Remboursement des frais de livraison';
                $amount = +$orderDeliverie->delivery_amount;
                $description = "Remboursement frais de livraison - Annulation livraison {Token OrderDeliverie : $orderDeliverie->token}";
                $details = [
                    'perishable_cost' => null, // perishable_cost qui veut dire cout des produits périssables
                    'delivery_refund' => +$orderDeliverie->delivery_amount, // delivery_refund qui veut dire remboursement des frais de livraison
                    'refunded_amount' => null, // refunded_amount qui veut dire montant remboursé
                ];
                // Faire appel à la fonction qui permet de garder les traces des annulations de commandes
                logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);
            }

            // 3. CORRECTION: PAS DE PÉNALITÉ DE 10% pour le statut "pending"
            // Les lignes de pénalité ont été SUPPRIMÉES

            // 4. Si le client a déjà commencé à payer une partie de la commande, on rembourse le montant payé
            if ($order->amount_paid > 0 && $order->payment_status == 'in_progress') {
                $user->increment('caution_balance', $order->amount_paid);
                $cautionAdded = $order->amount_paid;
                
                // Réinitialiser le montant payé
                $order->update([
                    'amount_refunded' => $order->amount_paid,
                    'statut' => 'failure',
                    'payment_status' => 'cancelled',
                    'updated_at' => getDateTime(),
                ]);
                
                // Garder les traces de remboursement du montant déjà payé sur la caution
                $type = 'Remboursement du montant déjà payé sur votre crédit actif';
                $amount = +$order->amount_paid;
                $description = "Remboursement du montant déjà payé sur votre crédit actif - Annulation de la commande {Token Order : $order->token}";
                $details = [
                    'perishable_cost' => null,
                    'delivery_refund' => null,
                    'refunded_amount' => +$order->amount_paid,
                ];
                // Faire appel à la fonction qui permet de garder les traces des annulations de commandes
                logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);
            } 
            
            // Même si le client n'a pas déjà payé une partie de la commande, on annule la commande
            // 5. Annuler la commande
            $order->update([
                'statut' => 'failure',
                'payment_status' => 'cancelled',
                'updated_at' => getDateTime(),
            ]);
            
            // Message de confirmation - SANS mention de pénalité
            $message = "Livraison annulée avec succès sans aucune pénalité ! ";

            if ($cautionAdded > 0) {
                $message .= "{$cautionAdded} FCFA ont été remboursés sur votre crédit actif (montant déjà payé). ";
            }
            if ($deliveryRefund > 0) {
                $message .= "Les frais de livraison ({$deliveryRefund} FCFA) ont été remboursés sur votre crédit actif. ";
            }
            
            $message .= "Votre commande a été annulée dans son intégralité.";
            
        // === OPTION 2: Livraison en cours de traitement - AVEC PÉNALITÉS ===
        } else {

            // 1. Annuler la livraison
            $orderDeliverie->update([
                'order_status' => 'cancel',
                'updated_at' => getDateTime(),
            ]);

            // 2. Pas de remboursement des frais de livraison car la commande est en cours de traitement
            // Les frais de livraison sont PERDUS dans ce scénario

            // 3. Calculer et déduire les produits périssables
            $product_to_be_delivereds = unserialize($order->order_contents);
            $product_perishable = array_filter($product_to_be_delivereds, function($product) {
                return isset($product['productData']['is_perishable']) && $product['productData']['is_perishable'] == 1;
            });
            
            // Calculer la perte totale des produits périssables
            if (!empty($product_perishable)) {
                foreach($product_perishable as $item) {
                    $perishableLoss += $item['subtotal'];
                }
                
                // Déduire de la caution/crédit actif
                $user->decrement('caution_balance', $perishableLoss);
                
                // Garder les traces du montant déduit de la caution/crédit actif
                $type = 'Déduction du coût des produits périssables de votre crédit actif';
                $amount = -$perishableLoss;
                $description = "Déduction du coût des produits périssables de votre crédit actif - Annulation de la commande {Token Order : $order->token}";
                $details = [
                    'perishable_cost' => -$perishableLoss,
                    'delivery_refund' => null,
                    'refunded_amount' => null,
                ];
                // Faire appel à la fonction qui permet de garder les traces des annulations de commandes
                logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);
            }

            // 4. Perte financière de 10% sur le montant total de la commande
            // Calculer la pénalité de 10% du montant total de la commande
            $penaltyAmount = $order->amount_total * 0.10;
            
            // 5. Déduire la pénalité de la caution
            $user->decrement('caution_balance', $penaltyAmount);
            
            // 6. Logger la transaction de pénalité
            $type = 'Pénalité d\'annulation de livraison (10%)';
            $amount = -$penaltyAmount;
            $description = "Pénalité d'annulation (10%) - Livraison {Token OrderDeliverie : $orderDeliverie->token}";
            $details = [
                'penalty_10_percent' => -$penaltyAmount,
                'delivery_refund' => null,
                'refunded_amount' => null,
            ];
            logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);

            // 7. Si le client a déjà commencé à payer une partie de la commande, on rembourse le montant payé
            if ($order->amount_paid > 0 && $order->payment_status == 'in_progress') {
                $user->increment('caution_balance', $order->amount_paid);
                $cautionAdded = $order->amount_paid;
                
                // Réinitialiser le montant payé
                $order->update([
                    'amount_refunded' => $order->amount_paid,
                    'statut' => 'failure',
                    'payment_status' => 'cancelled',
                    'updated_at' => getDateTime(),
                ]);
                
                // Garder les traces du montant déjà payé et qui a été remboursé sur la caution/crédit actif
                $type = 'Remboursement du montant déjà payé sur votre crédit actif';
                $amount = +$order->amount_paid;
                $description = "Remboursement du montant déjà payé sur votre crédit actif - Annulation de la commande {Token Order : $order->token}";
                $details = [
                    'perishable_cost' => null,
                    'delivery_refund' => null,
                    'refunded_amount' => +$order->amount_paid,
                ];
                // Faire appel à la fonction qui permet de garder les traces des annulations de commandes
                logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);
            }
            
            // Même si le client n'a pas déjà payé une partie de la commande, on annule la commande
            // 8. Annuler la commande
            $order->update([
                'statut' => 'failure',
                'payment_status' => 'cancelled',
                'updated_at' => getDateTime(),
            ]);
            
            // Message de confirmation avec détails des pénalités
            $message = "Commande annulée avec application des pénalités. ";

            if ($perishableLoss > 0) {
                $message .= "{$perishableLoss} FCFA ont été déduits de votre crédit actif (produits périssables). ";
            }
            
            if ($penaltyAmount > 0) {
                $message .= "{$penaltyAmount} FCFA ont été déduits de votre crédit actif (pénalité d'annulation de 10%). ";
            }
            
            if ($cautionAdded > 0) {
                $message .= "{$cautionAdded} FCFA ont été remboursés sur votre crédit actif (montant déjà payé). ";
            }
            
            if ($orderDeliverie->delivery_amount > 0) {
                $message .= "Les frais de livraison ({$orderDeliverie->delivery_amount} FCFA) ne sont pas remboursables. ";
            }
            
            $message .= "Votre commande a été annulée dans son intégralité.";
        }

        // Si après traitement ci-dessus une commande se retrouve annulée, on doit également annuler les revenus générés
        if($order->statut == 'failure'){

            // Si l'acheteur a un parrain
            if($order->user->referrer){

                $income = Income::where('order_id', $order->id)->where('parrain_id', $order->user->referrer->id)->first();

                // Logique pour mettre à jour les commissions des parrains
                Income::where('parrain_id', $order->user->referrer->id)->where('order_id', $order->id)->where('user_id', $order->user->id)->update([
                    'statut' => false,
                    'updated_at' => getDateTime(),
                ]);
            }
        }
            
        return $message;
    }

    // Fonction qui permet d'annuler une livraison déjà payée avec remboursement sur la caution/crédit actif et application de pénalités
    public static function cancelOrderPaid($orderDeliverie)
    {
        // Récupérer l'utilisateur connecté  
        $user = getUserAuth();
        $order = $orderDeliverie->order; // Récupérer la commande associée à la livraison
        
        // Variables pour le message de retour
        $totalRefunded = 0;
        $perishableLoss = 0;
        $penaltyAmount = 0;
        $deliveryLost = 0;
        
        // Montants payés par le client
        $amountAlreadyPaid = $order->amount_paid ?? 0;
        $deliveryAmountPaid = $orderDeliverie->delivery_amount ?? 0;
        $totalPaid = $amountAlreadyPaid + $deliveryAmountPaid;
        
        // === OPTION 1: Livraison en attente (pending) - REMBOURSEMENT INTÉGRAL ===
        if ($orderDeliverie->order_status == 'pending') {
            
            // 1. Annuler la livraison
            $orderDeliverie->update([
                'order_status' => 'cancel',
                'updated_at' => getDateTime(),
            ]);
            
            // 2. Rembourser le montant de la commande sur la caution/crédit actif (si payé)
            if ($amountAlreadyPaid > 0) {
                $user->increment('caution_balance', $amountAlreadyPaid);
                $totalRefunded += $amountAlreadyPaid;
                
                // Logger le remboursement du montant de la commande
                $type = 'Remboursement du montant de la commande sur votre crédit actif';
                $amount = +$amountAlreadyPaid;
                $description = "Remboursement intégral du montant de la commande - Annulation livraison pending {Token OrderDeliverie : $orderDeliverie->token}";
                $details = [
                    'order_amount_refunded' => +$amountAlreadyPaid,
                    'delivery_refunded' => null,
                    'penalty_amount' => null,
                    'perishable_cost' => null,
                ];
                logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);
            }
            
            // 3. Rembourser les frais de livraison sur la caution/crédit actif (si payés)
            if ($deliveryAmountPaid > 0) {
                $user->increment('caution_balance', $deliveryAmountPaid);
                $totalRefunded += $deliveryAmountPaid;
                
                // Logger le remboursement des frais de livraison
                $type = 'Remboursement des frais de livraison sur votre crédit actif';
                $amount = +$deliveryAmountPaid;
                $description = "Remboursement intégral des frais de livraison - Annulation livraison pending {Token OrderDeliverie : $orderDeliverie->token}";
                $details = [
                    'order_amount_refunded' => null,
                    'delivery_refunded' => +$deliveryAmountPaid,
                    'penalty_amount' => null,
                    'perishable_cost' => null,
                ];
                logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);
            }
            
            // 4. PAS DE PÉNALITÉ pour le statut "pending"
            
            // 5. Annuler la commande
            $order->update([
                'amount_refunded' => $amountAlreadyPaid,
                'statut' => 'failure',
                'payment_status' => 'cancelled',
                'updated_at' => getDateTime(),
            ]);
            
            // Message de confirmation
            $message = "Livraison annulée avec succès sans aucune pénalité ! ";
            
            if ($totalRefunded > 0) {
                $message .= "Vous avez été remboursé de {$totalRefunded} FCFA sur votre crédit actif";
                
                $details = [];
                if ($amountAlreadyPaid > 0) {
                    $details[] = "montant commande : " . $amountAlreadyPaid . " FCFA";
                }
                if ($deliveryAmountPaid > 0) {
                    $details[] = "frais de livraison : " . $deliveryAmountPaid . " FCFA";
                }
                
                if (!empty($details)) {
                    $message .= " (" . implode(', ', $details) . ")";
                }
                $message .= ". ";
            }
            
            $message .= "Votre commande a été annulée dans son intégralité.";
            
        // === OPTION 2: Livraison en cours de traitement - AVEC PÉNALITÉS ===
        } else {

            // 1. Annuler la livraison
            $orderDeliverie->update([
                'order_status' => 'cancel',
                'updated_at' => getDateTime(),
            ]);

            // 2. Les frais de livraison sont PERDUS (non remboursés)
            $deliveryLost = $deliveryAmountPaid;
            
            if ($deliveryLost > 0) {
                // Logger la perte des frais de livraison
                $type = 'Perte des frais de livraison (non remboursables)';
                $amount = 0; // Pas de mouvement de caution/crédit actif, c'est juste une perte
                $description = "Frais de livraison non remboursables - Annulation après statut pending {Token OrderDeliverie : $orderDeliverie->token}";
                $details = [
                    'order_amount_refunded' => null,
                    'delivery_lost' => -$deliveryLost,
                    'penalty_amount' => null,
                    'perishable_cost' => null,
                ];
                logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);
            }

            // 3. Calculer et déduire le coût des produits périssables
            $product_to_be_delivereds = unserialize($order->order_contents);
            $product_perishable = array_filter($product_to_be_delivereds, function($product) {
                return isset($product['productData']['is_perishable']) && $product['productData']['is_perishable'] == 1;
            });
            
            // Calculer le coût total des produits périssables
            if (!empty($product_perishable)) {
                foreach($product_perishable as $item) {
                    $perishableLoss += $item['subtotal'];
                }
                
                // Logger le coût des produits périssables (sera déduit du remboursement)
                $type = 'Coût des produits périssables (retenue)';
                $amount = 0; // Pas de mouvement direct, c'est une retenue sur remboursement
                $description = "Coût des produits périssables retenu sur le remboursement - Annulation {Token Order : $order->token}";
                $details = [
                    'order_amount_refunded' => null,
                    'delivery_lost' => null,
                    'penalty_amount' => null,
                    'perishable_cost' => -$perishableLoss,
                ];
                logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);
            }

            // 4. Calculer la pénalité de 10% sur le montant total de la commande
            $penaltyAmount = $order->amount_total * 0.10;
            
            // Logger la pénalité
            $type = 'Pénalité d\'annulation (10%)';
            $amount = 0; // Pas de mouvement direct, c'est une retenue sur remboursement
            $description = "Pénalité d'annulation (10%) retenue sur le remboursement - Livraison {Token OrderDeliverie : $orderDeliverie->token}";
            $details = [
                'order_amount_refunded' => null,
                'delivery_lost' => null,
                'penalty_amount' => -$penaltyAmount,
                'perishable_cost' => null,
            ];
            logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);

            // 5. Calculer le montant NET à rembourser
            // Montant brut à rembourser = montant déjà payé de la commande
            $grossRefund = $amountAlreadyPaid; // $amountAlreadyPaid == montant déjà payé par le client pour la commande ($order->amount_paid)
            
            // Total des retenues = pénalité + produits périssables
            $totalDeductions = $penaltyAmount + $perishableLoss;
            
            // Remboursement net = max(0, montant brut - retenues)
            $netRefund = max(0, $grossRefund - $totalDeductions);
            
            // 6. Rembourser le montant NET sur la caution/crédit actif (si > 0)
            if ($netRefund > 0) {
                $user->increment('caution_balance', $netRefund);
                $totalRefunded = $netRefund;
                
                // Logger le remboursement net
                $type = 'Remboursement net sur votre crédit actif (après retenues)';
                $amount = +$netRefund;
                $description = "Remboursement net après application des pénalités - Annulation {Token Order : $order->token}";
                $details = [
                    'order_amount_refunded' => +$netRefund, // order_amount_refunded qui veut dire montant remboursé de la commande
                    'delivery_lost' => null, // delivery_lost qui veut dire frais de livraison perdus
                    'penalty_amount' => -$penaltyAmount, // penalty_amount qui veut dire montant de la pénalité
                    'perishable_cost' => -$perishableLoss, // perishable_cost qui veut dire coût des produits périssables
                    'gross_refund' => $grossRefund, // gross_refund qui veut dire montant brut à rembourser avant retenues
                    'total_deductions' => -$totalDeductions, // total_deductions qui veut dire total des retenues appliquées
                ];
                logOrderCancellation($user, $type, $amount, $description, $orderDeliverie, $order, $details);
            }
            
            // 7. Mettre à jour la commande
            $order->update([
                'amount_refunded' => $netRefund,
                'statut' => 'failure',
                'payment_status' => 'cancelled',
                'updated_at' => getDateTime(),
            ]);
            
            // 8. Calculer la perte totale du client
            $totalLoss = $deliveryLost + $totalDeductions;
            
            // Message de confirmation détaillé
            $message = "Commande annulée avec application des pénalités. ";
            
            // Détails des pertes
            $lossDetails = [];
            if ($deliveryLost > 0) {
                $lossDetails[] = "frais de livraison perdus : " . $deliveryLost . " FCFA";
            }
            if ($perishableLoss > 0) {
                $lossDetails[] = "produits périssables : " . $perishableLoss . " FCFA";
            }
            if ($penaltyAmount > 0) {
                $lossDetails[] = "pénalité 10% : " . $penaltyAmount . " FCFA";
            }
            
            if (!empty($lossDetails)) {
                $message .= "Retenues appliquées (" . implode(', ', $lossDetails) . "). ";
            }
            
            // Remboursement
            if ($netRefund > 0) {
                $message .= "Vous avez été remboursé de {$netRefund} FCFA sur votre crédit actif (montant net après retenues). ";
            } else {
                $message .= "Aucun remboursement n'a été effectué car les pénalités dépassent le montant payé. ";
            }
            
            // Bilan
            if ($totalPaid > 0) {
                $lossPercentage = round(($totalLoss / $totalPaid) * 100, 1);
                $message .= "Perte totale : " . $totalLoss . " FCFA sur " . $totalPaid . " FCFA payés ({$lossPercentage}%).";
            }
        }

        // Si après traitement ci-dessus une commande se retrouve annulée, on doit également annuler les revenus générés
        if ($order->statut == 'failure') {

            // Si l'acheteur a un parrain
            if($order->user->referrer){

                $income = Income::where('order_id', $order->id)->where('parrain_id', $order->user->referrer->id)->first();

                // Logique pour mettre à jour les commissions des parrains
                Income::where('parrain_id', $order->user->referrer->id)->where('order_id', $order->id)->where('user_id', $order->user->id)->update([
                    'statut' => false,
                    'updated_at' => getDateTime(),
                ]);
            }
        }
            
        return $message;
    }

    // Fonction qui permet de calculer le montant total de la commande avec les frais de livraison
    public static function calculateOrderTotalWithDelivery($orders)
    {
        $currentOrderAmount = $orders['totalPrice'];

        // Si un arrondisement a été sélectionné, ajouter son coût au montant total de la commande
        if (isset($orders['district_id'])) {
            $district = District::where('is_active', true)->find($orders['district_id']);
            if ($district) {
                $currentOrderAmount += $district->delivery_amount;
            }
        }

        return [
            'currentOrderAmount' => $currentOrderAmount
        ];

    }











































    // MTN API
    // MTN API
    // MTN API
    // MTN API
    public static function mtnApiTokenGenerate($uuid){
        //$http = Http::get();
        $http = new Client(['verify'=>false]);

        $apikey = '0d4747c604e4432386c6672d8d606519';
        $encode = base64_encode('4d2f4af4-1dae-45f3-980e-12861358e86f'.':'.$apikey);

        $headers = array(
            'Authorization' => 'Basic '.$encode,
            'Ocp-Apim-Subscription-Key' => 'da2610fc51a9480d992a105f190868d1',
        );
        try {
            $token = $http->post("https://proxy.momoapi.mtn.com/collection/token/",['headers'=>$headers]);
            //$token = ;
            return ['status'=>$token->getStatusCode(),'token'=>json_decode($token->getBody())];
        }
        catch (\Exception $exception){
            return ['status'=>$exception->getMessage()];
        }
    }

    public static function mtnBeninCharge($telephone,$montant,$description,$devise='XOF'){
        //$http = Http::get();
        $http = new Client(['verify'=>false]);
        //uuid
        $uuid = Uuid::uuid4();
        //Génération du token
        $token = self::mtnApiTokenGenerate($uuid);
        
        if($token['status'] == 200){
            //Peyement
            $purl = "https://proxy.momoapi.mtn.com/collection/v1_0/requesttopay";
            $externId = uniqid();
            $headers = [
                'X-Reference-Id' => $uuid->toString(),
                'Content-Type' => 'application/json',
                'X-Callback-Url' => 'https://mobile.ravit.bj/mobile/mtn/momo/payment/callback',
                'X-Target-Environment'=>'mtnbenin',
                'Ocp-Apim-Subscription-Key' => 'da2610fc51a9480d992a105f190868d1',
                'Authorization'=>'Bearer '.$token['token']->access_token,
            ];
            $body = [
                "amount"=> $montant,
                "currency"=> $devise,
                "externalId"=> $externId,
                "payer"=> [
                    "partyIdType"=> "MSISDN",
                    "partyId"=> $telephone
                ],
                "payerMessage"=> $description,
                "payeeNote"=> "RaviT PAIEMENT"
            ];

            try {

                $payer = $http->post($purl,[
                    'headers'=>$headers,
                    'body'=>json_encode($body)
                ]);

                return ['id'=>$externId,'status'=>$payer->getStatusCode(),'uuid'=>$uuid,'valider'=>true];
                
            }catch (\Exception $exception){
                return $exception->getMessage();
            }
        } else {
            // return ['id',null,'status'=>$token['status']];
            return ['id'=>null,'status'=>$token['status']];
        }
    }

    public static function mtnApiTokenDebus(){
        //$http = Http::get();
        $http = new Client(['verify'=>false]);
        $apikey = '9efa68d7ac744c999f646f48a6cb3fda';
        $encode = base64_encode('79204688-1bd9-4aea-85dc-cd22ad0064aa'.':'.$apikey);

        $headers = array(
            'Authorization' => 'Basic '.$encode,
            'Ocp-Apim-Subscription-Key' => 'b386156ec8bc44de86be29e241c5590a',
        );
        try {
            $token = $http->post("https://proxy.momoapi.mtn.com/disbursement/token/",['headers'=>$headers]);
            return ['status'=>$token->getStatusCode(),'token'=>json_decode($token->getBody())];
        }
        catch (\Exception $exception){
            return ['status'=>$exception->getCode()];
        }
    }

    public static function mtnBeninDebus($amount,$currency,$extId,$partyId,$description){
        //$http = Http::get();
        $http = new Client();
        //uuid
        $uuid = Uuid::uuid4();
        //Génération du token
        $token = self::mtnApiTokenDebus();
        if($token['status'] == 200){
            //Peyement
            $purl = "https://proxy.momoapi.mtn.com/disbursement/v1_0/transfer";
            $externId = uniqid();
            $headers = [
                'X-Reference-Id' => $uuid->toString(),
                'Content-Type' => 'application/json',
                'X-Callback-Url' => 'https://api.axe-exchange.com/api/callback',
                'X-Target-Environment'=>'mtnbenin',
                'Ocp-Apim-Subscription-Key' => 'b386156ec8bc44de86be29e241c5590a',
                'Authorization'=>'Bearer '.$token['token']->access_token,
            ];

            $body = [
                "amount"=> $amount,
                "currency"=> $currency,
                "externalId"=> $extId,
                "payee"=> [
                    "partyIdType"=> "MSISDN",
                    "partyId"=> $partyId
                ],
                "payerMessage"=> $description,
                "payeeNote"=> "RaviT PAIEMENT"
            ];
            
            try {
                $payer = $http->post($purl,[
                    'headers'=>$headers,
                    'body'=>json_encode($body)
                ]);
                return ['id'=>$externId,'status'=>$payer->getStatusCode(),'uuid'=>$uuid,'valider'=>true];

            }catch (\Exception $exception){
                return $exception->getCode();
            }
        } else {
            return ['id',null,'status'=>$token['status']];
        }
    }

    public static function checkMtnPaiement($uuid){
        
        $http = new Client(['verify'=>false]);
        $checkurl = 'https://proxy.momoapi.mtn.com/collection/v1_0/requesttopay/'.$uuid;
        
        //Génération du token
        $token = self::mtnApiTokenGenerate($uuid);
        
        $checkHeaders = [
            'X-Target-Environment'=>'mtnbenin',
            'Ocp-Apim-Subscription-Key' => 'da2610fc51a9480d992a105f190868d1',
            'Authorization'=>'Bearer '.$token['token']->access_token,
        ];
        $check = $http->get($checkurl,['headers'=>$checkHeaders]);
        $check = json_decode($check->getBody());
        
        return $check;
    }
    // MTN API
    // MTN API
    // MTN API
    // MTN API  

    
    //---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

    // Feda API
    // Feda API
    // Feda API

    // Fonction qui retourne les clé secret et le setEnvironment
    public static function fedaApiConfig()
    {
        $secretKey = "sk_sandbox_IeMaJSK5Px_sz0-R5s8FxIR_";
        $environment = 'sandbox';

        // $secretKey = "sk_live_OJCxN8ctNMFtdd2ofEw2nw4X"; // HERMAS BÉNIN CLÉ SECRET LIVE
        // $environment = 'live';

        // $publicKey = "pk_live_ugy61t3ZUVOqHkB-3o_PGlUK"; // RAVIT BÉNIN CLÉ PUBLIC LIVE
        // $secretKey = "sk_live_X0qxbVWomhPCRufksN4ah5NH"; // RAVIT BÉNIN CLÉ SECRET LIVE
        // $environment = 'live';

        return [
            'secretKey' => $secretKey,
            'environment' => $environment,
        ];
    }

    // Fonction de paiement
    public static function getPayment($validatedData, $description, $callbackUrl) 
    {
        // Configuration FedaPay
        \FedaPay\FedaPay::setApiKey(fedaApiConfig()['secretKey']);
        \FedaPay\FedaPay::setEnvironment(fedaApiConfig()['environment']);

        $user = getUserAuth();
        $fullname = trim($user->fullname ?? '');
        $nameParts = $fullname ? explode(' ', $fullname, 2) : ['', ''];

        try {

            // Vérifier si on a déjà l'ID du client
            if ($user->fedapay_customer_id) {
                $customerId = $user->fedapay_customer_id;
            } else {
                // Créer le client pour la première fois
                $customer = \FedaPay\Customer::create([
                    "firstname" => $nameParts[0] ?? 'Prénom',
                    "lastname" => $nameParts[1] ?? 'Nom',
                    "email" => $user->email,
                    "phone_number" => [
                        "number" => $validatedData['number_phone'],
                        "country" => 'bj'
                    ]
                ]);

                // Sauvegarder l'ID pour les prochaines fois
                $user->update(['fedapay_customer_id' => $customer->id]);
                $customerId = $customer->id;
            }

            // Créer la transaction avec le client (nouveau ou existant)
            $transaction = \FedaPay\Transaction::create([
                'description' => $description,
                'amount' => (int) $validatedData['amount'], 
                'currency' => ['iso' => 'XOF'],
                'callback_url' => $callbackUrl,
                'customer' => ['id' => $customerId]
            ]);

            // dd($customer, $customerId);

            $paymentToken = $transaction->generateToken();

            return [
                'paymentToken' => $paymentToken,
                'transaction_id' => $transaction->id
            ];

        } catch (\FedaPay\Error\InvalidRequestError $e) {
            throw new \Exception("Erreur de requête FedaPay : " . $e->getMessage());
        }
    }

    // Feda API
    // Feda API
    // Feda API

    //---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

    // Fonction qui permet de vérifier si les deux 'orderDeliveries' d'une commande sont à 'annuler' et que $order->status lui meme est à 'annuler'
    public static function canCancelOrder($order)
    {

        $firstOrderDeliverie = $order->orderDeliveries()->where('numero', 1)->first();
        // $secondOrderDeliverie = $order->orderDeliveries()->where('numero', 2)->first();
        
        if($firstOrderDeliverie){
            if($firstOrderDeliverie->order_status === 'cancel') {
                if($order->statut === 'success'){
                    return true;
                }else{
                    return false;
                }
            }
        }

        return false;
    }

    // Fonction qui permet de récupérer les informations des session cookies
    public static function getSessionInfo()
    {
        return [
            'orders' => session('orders'),
            'order_data' => session('order_data'),
        ];
    }

    // Fonction qui permet de créer une commande en session
    public static function createPendingOrder($request, $orders)
    {
        // Récupérer le nombre de jour que compte le mois
        $daysInMonth = (int) getDateTime()->daysInMonth;

        // Génération du token stylisé au format ORD-MM-YYYY-xxxxxxx
        $token = generateToken("ORD");
        // Vérifier l'unicité du token
        while(Order::where('token', $token)->exists()) {
            $token = generateToken("ORD");
        }

        // Pour certains enregistrements de commande en session, certains donnée de certains champs sont stockés dans $orderData
        $orderData = session('order_data');

        // Gérer les notes
        if($request->notes){
            $notes = $request->notes;
        }elseif(isset($orderData['notes'])){
            $notes = $orderData['notes'];
        }else{
            $notes = null;
        }

        $order = new Order([
            'pack_id' => $orders['pack']['id'],
            'user_id' => $request ? $request->user()->id : getUserAuth()->id,
            'fullname' => $request->fullname ? $request->fullname : $orderData['fullname'],
            'email' => $request->email ? $request->email : $orderData['email'],
            'notes' => $notes,

            'is_customized' => ($orders['is_customized'] ? $orders['is_customized'] : false),
            'order_contents' => serialize($orders['products']), // Stocker les infos des produits, état actuel des produits lors de l'achat
            'phone' => $request->phone ? $request->phone : $orderData['phone'],

            'amount_total' => $orders['totalPrice'], // Le cout total de la commande.
            'amount_paid' => 0, // Montant déjà payé
            
            'payment_status' => 'pending', // En attente, En cours, Payé, En retard, (Annulé, impossible d'annuler un paiement)
            'statut' => 'failure',
            
            'due_date' => getDateTime()->addDays($daysInMonth)->toDateString(), // Date limite de paiement

            'paid_at' => null, // Date de paiement complet (si applicable)
            'token' => $token,
            
            'other_info' => serialize($orders['pack']),  // Stocker les infos du pack, état actuel du pack lors de l'achat

            'created_at' => getDateTime(),
            'updated_at' => getDateTime(),
        ]);

        // Avant de créer la session de la commande, supprimer toute session existante de ''pending_order''
        session()->forget('pending_order');

        // Enregistrer la commande en attente dans la session
        session(['pending_order' => $order]); 

        return $order;
    }

    // Fonction qui permet de créer une session de paiement
    public static function createPaymentSession($request, $validatedData, $transid, $description)
    {
        // Convertir l'UUID en string
        $uuidString = $transid['uuid']->toString();

        // Créer la transaction
        do { $token = Str::random(10);
        } while (Transaction::where('token', $token)->exists());

        // Créer la transaction
        $transaction = new Transaction([
            'user_id' => $request->user()->id,
            'payment_method_id' => 3, // MTN Mobile Money
            // 'order_id' => $order->id,

            'transaction_id' => $uuidString,
            'transaction_status' => 'pending', // En attente

            'transaction_type' => 'manuel',

            'amount' => $validatedData['amount'],
            'transaction_number' => $validatedData['number_phone'],
            'etat' => false, // Par défaut false, à ajuster selon votre logique métier
            'token' => $token,
            'created_at' => getDateTime(), 
            'updated_at' => getDateTime(), 
        ]);

        // Avant de créer la session ''pending_transaction'', supprimer toute session existante de ''pending_transaction''
        session()->forget('pending_transaction');

        // Sauvegarder la transaction dans une session temporaire
        session(['pending_transaction' => $transaction]);

        // Avant de créer la session ''session_payment'', supprimer toute session existante de ''session_payment''
        session()->forget('session_payment');

        // Créer une session
        session()->put('session_payment', [
            'amount' => $validatedData['amount'],
            'phone' => $validatedData['number_phone'],
            'description' => $description,
            'uuidString' => $uuidString,
            'status' => true
        ]);

        // Récupérer les informations de paiement
        $session_payment = session()->get('session_payment');

        return $session_payment;
    }


}

