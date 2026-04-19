<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Order;
use App\Models\Income;
use App\Models\Setting;
use App\Models\CallBack;
use App\Models\District;
use Illuminate\View\View;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\HistoriePoint;
use App\Models\PaymentMethod;
use App\Models\OrderDeliverie;
use App\Models\FreeDeliveryDay;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function mobile_dashboard_index(): View
    {
        $user = getUserAuth();
        
        // Lien de parrainage
        $referral_link = route('register', ['ref' => $user->referral_code]);

        return view('mobile/pages/dashboard/index', compact('user', 'referral_link'));
    }

    // Orders
    public function mobile_dashboard_orders_index(): View
    {
        $user = getUserAuth();
        $orders = Order::orderBy('id', 'DESC')->where('user_id', $user->id)->paginate(10);

        return view('mobile/pages/dashboard/orders/index', compact('orders'));
    }

    public function mobile_dashboard_orders_show($token): View|RedirectResponse
    {
        $user = getUserAuth();
        $order = Order::where('user_id', $user->id)->where('token', $token)->firstOrFail();

        $result = canCancelOrder($order);
        if($result == true) {
            return redirect()->route('mobile.dashboard.orders.index')->with('error', 'Une erreur est survenu lors de l\'affichage des détails liées à votre commande. Veuillez contacter le support client');
        }

        return view('mobile/pages/dashboard/orders/show', compact('order'));
    }

    // OrderDeliverie
    public function mobile_dashboard_orderDeliveries_show($token): View|RedirectResponse
    {
        $user = getUserAuth();
        $orderDeliverie = OrderDeliverie::where('token', $token)->firstOrFail();
        
        // Récupérer la commande (order)
        $order = $orderDeliverie->order;

        $result = canCancelOrder($order);
        if($result == true) {
            return redirect()->route('mobile.dashboard.orders.index')->with('error', 'Une erreur est survenu lors de l\'affichage des détails liées à votre commande. Veuillez contacter le support client');
        }
        
        if ($order && $order->user_id == $user->id) {

            $product_to_be_delivereds = unserialize($orderDeliverie->order->order_contents);

            if($product_to_be_delivereds){
               $total_amount = 0;
                foreach ($product_to_be_delivereds as $item) {
                    $total_amount += $item['subtotal'];
                }
            }else{
                $total_amount = 0;
            }
            
            return view('mobile/pages/dashboard/orderDeliveries/show', compact('orderDeliverie', 'total_amount'));
        }else{
            return abort('404');
        }
    }

    public function mobile_dashboard_orderDeliveries_edit($token): View|RedirectResponse
    {
        $user = getUserAuth();

        $orderDeliverie = OrderDeliverie::where('token', $token)->firstOrFail();

        if (!$orderDeliverie) {
            return redirect()->back()->with('error', 'Livraison introuvable');
        }
        
        $order = $orderDeliverie->order;
        
        if (!$order) {
            return redirect()->back()->with('error', "Commande non trouvée");
        }
        
        if ($order->user_id != $user->id) {
            return redirect()->back()->with('error', "Vous n'êtes pas l'auteur de cette commande");
        }

        $result = canCancelOrder($order);
        if($result == true) {
            return redirect()->route('mobile.dashboard.orders.index')->with('error', 'Une erreur est survenu lors de l\'affichage des détails liées à votre commande. Veuillez contacter le support client');
        }
        
        // Vérifier si la livraison est déjà livrée ou déjà annulée
        if ($orderDeliverie->order_status == 'delivered') {
            return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('warning', "Cette livraison est déjà effectuée et ne peut être modifier");
        }
        
        if ($orderDeliverie->order_status == 'cancel') {
            return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('warning', "Cette livraison est déjà annulée");
        }
        
        // Vérifier si une date à été déjà choisit
        if($orderDeliverie->delivery_date){
            return redirect()->back()->with('warning', "Vous ne pouvez plus choisir une autre date");
        }

        // En attente, Traitement en cours, Traitement terminé, Livraison en cours, Livré
        if($orderDeliverie->order_status == 'pending'){
            
            if ($order && $order->user_id == $user->id) {
    
                $other_info = unserialize($orderDeliverie->other_info);
                $districts = District::where('is_active', true)->get();

                // Récupérer les deux première méthode de paiement
                $paymentMethods = PaymentMethod::where('is_active', true)->orderBy('id', 'ASC')->get()->take(2); // Prendre les deux premiers résultats

                return view('mobile/pages/dashboard/orderDeliveries/edit', compact('orderDeliverie', 'other_info', 'districts', 'paymentMethods'));

            }else{
                return redirect()->back()->with('error', "Vous n'êtes pas l'auteur de cette commande");
            }

        }else{
            return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('warning', "Votre commande est déjà prise en compte et est en cours de traitement");
        }

    }

    public function mobile_dashboard_orderDeliveries_update(Request $request, $token): RedirectResponse
    {
        $user = getUserAuth();

        // Récupération de la livraison
        $orderDeliverie = OrderDeliverie::where('token', $token)->firstOrFail();

        if (!$orderDeliverie) {
            return redirect()->back()->with('error', 'Livraison introuvable');
        }
        
        $order = $orderDeliverie->order;
        
        if (!$order) {
            return redirect()->back()->with('error', "Commande non trouvée");
        }
        
        if ($order->user_id != $user->id) {
            return redirect()->back()->with('error', "Vous n'êtes pas l'auteur de cette commande");
        }

        $result = canCancelOrder($order);
        if($result == true) {
            return redirect()->route('mobile.dashboard.orders.index')->with('error', 'Une erreur est survenu lors de l\'affichage des détails liées à votre commande. Veuillez contacter le support client');
        }
        
        // Vérifier si la livraison est déjà livrée ou déjà annulée
        if ($orderDeliverie->order_status == 'delivered') {
            return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('warning', "Cette livraison est déjà effectuée et ne peut être modifier");
        }
        
        if ($orderDeliverie->order_status == 'cancel') {
            return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('warning', "Cette livraison est déjà annulée");
        }

        // Vérifier si une date à été déjà choisit
        if($orderDeliverie->delivery_date){
            return redirect()->back()->with('warning', "Vous ne pouvez plus choisir une autre date");
        }
        
        // En attente, Traitement en cours, Traitement terminé, Livraison en cours, Livré
        if($orderDeliverie->order_status == 'pending'){
         
                // Validation des données
                $request->validate([
                    'delivery_date' => ['required', 'date', 'after:' . getDateTime()->addDay()->format('Y-m-d')],
                    'district_id' => ['required', 'exists:districts,id'],
                    'delivery_address' => ['required', 'string', 'max:500'],
                    'paymentMethodToken' => ['required', 'string', 'max:10', 'exists:payment_methods,token'],
                ], [
                    'delivery_date.required' => 'La date de livraison est obligatoire.',
                    'delivery_date.date' => 'La date de livraison doit être une date valide.',
                    'delivery_date.after' => 'La date de livraison doit être au minimum après-demain pour permettre la préparation de vos produits',

                    'district_id.required' => 'L\'arrondissement est obligatoire.',
                    'district_id.exists' => 'L\'arrondissement sélectionné n\'existe pas.',
                    
                    'delivery_address.required' => 'L\'adresse de livraison est obligatoire.',
                    'delivery_address.max' => 'L\'adresse de livraison ne doit pas dépasser 500 caractères.'
                ]);

                //Formaté la date sélectionner
                $selectedDate = Carbon::parse($request->delivery_date);
                $dueDate = Carbon::parse($orderDeliverie->order->due_date);

                // Vérification que la date choisie ne dépasse pas la date limite de paiement
                if ($selectedDate->greaterThan($dueDate)) {
                    return redirect()->back()->with('error', "La date sélectionnée ne doit pas dépasser la date limite de paiement de votre commande. $dueDate");
                }

                // Vérification que la date de livraison respecte le délai minimum (au moins après-demain)
                $minimumDate = getDateTime()->addDays(2)->startOfDay();
                if ($selectedDate->lessThan($minimumDate)) {
                    return redirect()->back()->with('error', "La date de livraison doit être au minimum après-demain pour permettre la préparation de votre commande.");
                }
        
                // Vérification si la date sélectionnée correspond aux jours de livraison gratuite
                $freeDeliveryDates = getNextFreeDeliveryDates(getDateTime());

                // Formatter la date sélectionnée au format Y-m-d pour comparaison
                $selectedDateFormatted = $selectedDate->format('Y-m-d');
                
                // Vérifier si la date sélectionnée figure parmi les dates de livraison gratuite
                $freeDeliveryExists = collect($freeDeliveryDates)->contains('date', $selectedDateFormatted);

                // Si c'est un jour de livraison gratuite, informer l'utilisateur
                if ($freeDeliveryExists) {
                    return redirect()->back()->with('info', "La date sélectionnée (" . $selectedDate->format('d/m/Y') . ") figure parmi nos jours de livraison gratuite. Veuillez choisir une autre date ou utiliser la livraison gratuite.");
                }

                // Récupération du district pour le coût
                $district = District::where('is_active', true)->findOrFail($request->district_id);
                
                // Mise à jour de la livraison
                $orderDeliverie->update([
                    'delivery_date' => $request->delivery_date,
                    'delivery_type' => 'home',
                    'delivery_address' => $request->delivery_address,
                    'delivery_amount' => $district->delivery_amount,
                    'other_info' => serialize($district->toArray()),
                    'updated_at' => getDateTime()
                ]);

                return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('success', 'Les informations de livraison ont été mises à jour avec succès.');

        }else{
            return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('warning', "Votre commande est déjà prise en compte et est en cours de traitement");
        }  
    }

    public function mobile_dashboard_orderDeliveries_cancel($token): View|RedirectResponse
    {
        $user = getUserAuth();

        $orderDeliverie = OrderDeliverie::where('token', $token)->firstOrFail();

        // Vérifier si la commande est annulée
        if ($orderDeliverie->order->payment_status == 'cancelled') {
            return redirect()->back()->with('info', 'Cette commande est déjà annulée. Aucun traitement supplémentaire n\'est possible.');
        }

        // // Si le numero de livraison est égale à 1 et que livraison 2 est en attente
        // if($orderDeliverie->numero == 1 && !$orderDeliverie->order->orderDeliveries()->where('numero', 2)->where('order_status','pending')->exists()) {
        //     return redirect()->back()->with('info', "Vous ne pouvez pas annuler cette livraison car il n'y a pas de deuxième livraison en attente. Veuillez contacter le support si vous avez des questions.");
        // }

        // // Si le numero de livraison est égale à 2 et que livraison 1 n'est pas annulée
        // if($orderDeliverie->numero == 2 && $orderDeliverie->order->orderDeliveries()->where('numero', 1)->where('order_status', '!=', 'cancel')->exists()) {
        //     return redirect()->back()->with('info', "Vous ne pouvez pas annuler cette livraison car la première livraison n'a pas été annulée. Veuillez contacter le support si vous avez des questions.");
        // }

        if($orderDeliverie){
            
            $order = $orderDeliverie->order;

            if(!$order){
                return redirect()->back()->with('info', "Commande non trouvé");
            }

            if($order->user_id == $user->id){

                $result = canCancelOrder($order);

                if($result == true) {
                    return redirect()->route('mobile.dashboard.orders.index')->with('error', 'Une erreur est survenu lors de l\'affichage des détails liées à votre commande. Veuillez contacter le support client');
                }

                if($orderDeliverie->order_status == 'delivered'){
                    return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('warning', "Cette livraison est déjà éffectué");
                }

                if($orderDeliverie->order_status == 'cancel'){
                    return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('warning', "Cette livraison est déjà annuler");
                }

                $product_to_be_delivereds = unserialize($orderDeliverie->order->order_contents);

                    // Récupération des produits périssables - Méthode 1 (recommandée)
                    $product_perishable = array_filter($product_to_be_delivereds, function($product) {
                        return isset($product['productData']['is_perishable']) && $product['productData']['is_perishable'] == 1;
                    });
                    
                    // Calcul du coût des produits périssables à débiter de la caution/crédit actif
                    $perishableCostToDebit = 0;

                    // Vérification de la présence des produits périssables
                    $hasPerishableProducts = isset($product_perishable) && count($product_perishable) > 0;
                    if($hasPerishableProducts){
    
                        if($hasPerishableProducts) {
                            foreach($product_perishable as $item) {
                                $perishableCostToDebit += $item['subtotal'];
                            }
                        }

                    }

                    // Totale de cette livraison 
                    $product_amount_total = 0;
                    foreach($product_to_be_delivereds as $product_to_be_delivered) {
                        $product_amount_total += $product_to_be_delivered['subtotal'];
                    }

                return view('mobile/pages/dashboard/orderDeliveries/cancel', compact('orderDeliverie', 'product_to_be_delivereds', 'product_perishable', 'perishableCostToDebit', 'product_amount_total', 'hasPerishableProducts'));

            }else{
                return redirect()->back()->with('info', "Vous n'etes pas l'auteur de cette commande");
            }

        }else{
            return redirect()->back()->with('info', 'Livraison non trouvée');
        }
    }

    public function mobile_dashboard_orderDeliveries_cancel_store(Request $request): RedirectResponse
    {

        $user = getUserAuth();
        
        // Validation des données
        $request->validate([
            'order_deliverie_token' => ['required', 'exists:order_deliveries,token'],
        ], [
            'order_deliverie_token.required' => 'La livraison est obligatoire.',
            'order_deliverie_token.exists' => 'La livraison sélectionnée n\'existe pas.',
        ]);

        $orderDeliverie = OrderDeliverie::where('token', $request->order_deliverie_token)->firstOrFail();
        
        if (!$orderDeliverie) {
            return redirect()->back()->with('error', 'Livraison introuvable');
        }
        
        $order = $orderDeliverie->order;
        
        if (!$order) {
            return redirect()->back()->with('error', "Commande non trouvée");
        }
        
        if ($order->user_id != $user->id) {
            return redirect()->back()->with('error', "Vous n'êtes pas l'auteur de cette commande");
        }

        $result = canCancelOrder($order);
        if($result == true) {
            return redirect()->route('mobile.dashboard.orders.index')->with('error', 'Une erreur est survenu lors de l\'affichage des détails liées à votre commande. Veuillez contacter le support client');
        }

        // Vérifier si la livraison est déjà livrée ou déjà annulée
        if ($orderDeliverie->order_status == 'delivered') {
            return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('warning', "Cette livraison est déjà effectuée et ne peut être annulée");
        }
        
        if ($orderDeliverie->order_status == 'cancel') {
            return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('warning', "Cette livraison est déjà annulée");
        }
        
        // Vérifier si la commande est annulée
        if ($order->payment_status == 'cancelled') {
            return redirect()->back()->with('info', 'Cette commande est déjà annulée. Aucun traitement supplémentaire n\'est possible.');
        }

        if($order->statut == 'failure'){
            return redirect()->back()->with('info', 'Cette commande a échoué. Aucun traitement supplémentaire n\'est possible.');
        }

        // Vérifier si la commande est déjà payée - si oui
        if ($order->payment_status == 'paid') {

            // Traitement si la commande a été payé
            $message = cancelOrderPaid($orderDeliverie);
        }

        // Vérifier si la commande n'a pas encore été payée ou est en cours de paiement
        if ($order->payment_status == 'pending' || $order->payment_status == 'in_progress') {
            // Traitement si la commande n'a pas été payé
            $message = cancelOrderIfNotPaid($orderDeliverie);
        }
            
        return redirect()->route('mobile.dashboard.orderDeliveries.show', $orderDeliverie->token)->with('success', $message);

            
    }





































































































    //Transaction 
    public function mobile_dashboard_transactions_index($token): View|RedirectResponse
    {
        $user = getUserAuth();
        $order = Order::where('user_id', $user->id)->where('token', $token)->firstOrFail();
        $transactions = $order->transactions;

        // Vérifier si la commande est annulée
        if ($order->payment_status == 'cancelled') {
            return redirect()->back()->with('info', 'Cette commande est déjà annulée. Aucune transaction supplémentaire n\'est nécessaire.');
        }

        if ($order && $order->user_id == $user->id) {
            
            return view('mobile/pages/dashboard/transactions/index', compact('order', 'transactions'));

        }else{
            return abort('404');
        }
    }

    public function mobile_dashboard_transactions_create($token): View|RedirectResponse
    {
        $user = getUserAuth();
        $order = Order::where('user_id', $user->id)->where('token', $token)->firstOrFail();

        if($order->statut == 'failure'){
            return redirect()->back()->with('error', 'Cette commande a échoué.');
        }

        // Vérifier si la commande est payée ou annulée
        if ($order->payment_status == 'cancelled') {
            return redirect()->back()->with('info', 'Cette commande est déjà annulée. Aucune transaction supplémentaire n\'est nécessaire.');
        }
        
        if ($order && $order->user_id == $user->id) {

            // Récupérer les méthodes de paiement actives sauf Fedapay
            $payment_methods = PaymentMethod::where('is_active', true)->where('id', '!=', 4)->orderBy('id', 'ASC')->get();
            
            return view('mobile/pages/dashboard/transactions/create', compact('order', 'payment_methods'));
        }else{
            return abort('404');
        }
    }

    public function mobile_dashboard_transactions_store(Request $request, $token): View|RedirectResponse
    {
        $user = getUserAuth();

        // Récupérer la commande via le token
        $order = Order::where('token', $token)->where('user_id', $user->id)->firstOrFail();

        // Vérifier si la commande est payée ou annulée
        if ($order->payment_status == 'paid') {
            return redirect()->back()->with('info', 'Cette commande est déjà payée. Aucune transaction supplémentaire n\'est nécessaire.');
        }
        if ($order->payment_status == 'cancelled') {
            return redirect()->back()->with('info', 'Cette commande est déjà annulée. Aucune transaction supplémentaire n\'est nécessaire.');
        }

        // Calculer le montant restant à payer
        $remaining = $order->amount_total - $order->amount_paid;
        
        // Validation des données
        $validatedData = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:' . $remaining], // Le montant ne doit pas dépasser le montant restant à payer et ne doit pas être négatif
            'payment_method_id' => ['required', 'in:1,2,3', 'exists:payment_methods,id'],
            'number_phone' => ['required','required_if:payment_method_id,[3,4]', 'string', 'regex:/^\+2290\d{9}$/', 'max:20'],
        ], [
            'amount.required' => 'Le montant est obligatoire.',
            'amount.numeric' => 'Le montant doit être un nombre.',
            'amount.min' => 'Le montant minimum est de 1 FCFA.',
            'amount.max' => 'Le montant ne peut pas dépasser le montant restant à payer (' . $remaining . ' FCFA).',
            
            'payment_method_id.required' => 'Le moyen de paiement est obligatoire.',
            'payment_method_id.exists' => 'Le moyen de paiement sélectionné n\'existe pas.',
            
            'number_phone.required_if' => 'Le numéro de téléphone est obligatoire pour ce moyen de paiement.',
            'number_phone.max' => 'Le numéro de téléphone ne peut pas dépasser 19 caractères.',
            'number_phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
        ]);
        
        // Vérification supplémentaire du montant (sécurité côté serveur)
        $requestedAmount = (int) $request->amount;
        $currentPaidAmount = $order->amount_paid;
        $totalAmount = $order->amount_total;
        $paymentMethodId = (int) $request->payment_method_id;
        
        // Vérifier que le montant demandé + montant déjà payé ne dépasse pas le total
        if (($currentPaidAmount + $requestedAmount) > $totalAmount) {
            return redirect()->back()->with('error', 'Le montant saisi ajouté au montant déjà payé (' . $currentPaidAmount . ' FCFA) dépasse le montant total de la commande (' . $totalAmount . ' FCFA).');
        }
        
        // Vérifier que la commande n'est pas déjà entièrement payée
        if ($currentPaidAmount >= $totalAmount) {
            return redirect()->back()->with('error', 'Cette commande est déjà entièrement payée.');
        }

        // Paiement via caution/crédit actif
        // Paiement via caution/crédit actif
        // Paiement via caution/crédit actif
        // Paiement via caution/crédit actif
        // Paiement via caution/crédit actif
        // Paiement via caution/crédit actif
        // Paiement via caution/crédit actif
        // Paiement via caution/crédit actif
        if($paymentMethodId === 1){

            // Vérifier le solde selon le moyen de paiement
            if ($requestedAmount > $user->caution_balance) { // Cette condition ne doit jamais être vraie, aucune commande ne peut etre passer sans la caution suffisante / crédit actif suffisant
                return redirect()->back()->with('error', 'Crédit actif insuffisante. Votre crédit actif actuelle est de ' . $user->caution_balance . ' FCFA.');
            }
            
            // Mettre à jour le solde de l'utilisateur
            $user = getUserAuth();
            $user->caution_balance = $user->caution_balance - $requestedAmount;
            $user->updated_at = getDateTime();
            $user->save();

            // Générer un token unique pour la transaction
            do { $token = Str::random(10);
            } while (Transaction::where('token', $token)->exists());

            // Créer la transaction
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'payment_method_id' => $paymentMethodId,
                'order_id' => $order->id,

                'transaction_id' => null,
                'transaction_status' => null,

                'transaction_type' => 'manuel',
                
                'amount' => $requestedAmount,
                'transaction_number' => null,
                'etat' => true, // Par défaut success, à ajuster selon votre logique métier
                'token' => $token,
                'created_at' => getDateTime(),
                'updated_at' => getDateTime(),
            ]);

            // Mettre à jour le montant payé de la commande
            $order->amount_paid = $order->amount_paid + $requestedAmount;
            $order->payment_status = 'in_progress'; // En cours de paiement
            $order->updated_at = getDateTime();
            $order->save();

            // Récupérer la commande à jour
            $order = Order::find($order->id);
            
            // Si le paiement de la commande est complet
            if ($order->amount_paid >= $order->amount_total) {

                // Marquer la commande comme payée
                $order->payment_status = 'paid';
                $order->statut = 'success';
                $order->paid_at = getDateTime();
                $order->save();

                // Si l'acheteur a un parrain
                if ($order->user->referrer) {

                    // // Ajouter le montant à la commission du parrain
                    // $order->user->referrer->increment('balance', $order->amount_total * 0.005); // 0,5% de commission

                    // Logique pour gérer les commissions des parrains
                    Income::create([
                        'parrain_id' => $order->user->referrer->id,
                        'order_id' => $order->id,
                        'user_id' => $order->user->id,
                        'earnings' => $order->amount_total * 0.005, // Exemple :  0,5% de commission
                        'statut' => true,
                        'created_at' => getDateTime(),
                        'updated_at' => getDateTime(),
                    ]);
                }
            }
            
            // Redirection avec message de succès
            return redirect()->route('mobile.dashboard.transactions.index', $order->token)->with('success', 'Paiement de ' . $requestedAmount . ' FCFA effectué avec succès.');
        }

        // Paiement via solde du compte
        // Paiement via solde du compte
        // Paiement via solde du compte
        // Paiement via solde du compte
        // Paiement via solde du compte
        // Paiement via solde du compte
        // Paiement via solde du compte
        if($paymentMethodId === 2){
            
            // Vérifier le solde selon le moyen de paiement
            if ($requestedAmount > $user->balance) {
                return redirect()->back()->with('error', 'Solde insuffisant. Votre solde actuel est de ' . $user->balance . ' FCFA.');
            }
            
            // Mettre à jour le solde de l'utilisateur
            $user = getUserAuth();
            $user->balance = $user->balance - $requestedAmount;
            $user->updated_at = getDateTime();
            $user->save();

            // Générer un token unique pour la transaction
            do { $token = Str::random(10);
            } while (Transaction::where('token', $token)->exists());

            // Créer la transaction
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'payment_method_id' => $paymentMethodId,
                'order_id' => $order->id,

                'transaction_id' => null,
                'transaction_status' => null,

                'transaction_type' => 'manuel',
                
                'amount' => $requestedAmount,
                'transaction_number' => null,
                'etat' => true, // Par défaut success, à ajuster selon votre logique métier
                'token' => $token,
                'created_at' => getDateTime(),
                'updated_at' => getDateTime(),
            ]);

            // Mettre à jour le montant payé de la commande
            $order->amount_paid = $order->amount_paid + $requestedAmount;
            $order->payment_status = 'in_progress'; // En cours de paiement
            $order->updated_at = getDateTime();
            $order->save();

            // Récupérer la commande à jour
            $order = Order::find($order->id);

            // Si le paiement de la commande est complet
            if ($order->amount_paid >= $order->amount_total) {

                // Marquer la commande comme payée
                $order->payment_status = 'paid';
                $order->statut = 'success';
                $order->paid_at = getDateTime();
                $order->save();

                // Si l'acheteur a un parrain
                if ($order->user->referrer) {

                    // Ajouter le montant à la commission du parrain
                    // $order->user->referrer->increment('balance', $order->amount_total * 0.005); // 0,5% de commission

                    // Logique pour gérer les commissions des parrains
                    Income::create([
                        'parrain_id' => $order->user->referrer->id,
                        'order_id' => $order->id,
                        'user_id' => $order->user->id,
                        'earnings' => $order->amount_total * 0.005, // Exemple :  0,5% de commission
                        'statut' => true,
                        'created_at' => getDateTime(),
                        'updated_at' => getDateTime(),
                    ]);
                }
            }
            
            // Redirection avec message de succès
            return redirect()->route('mobile.dashboard.transactions.index', $order->token)->with('success', 'Paiement de ' . $requestedAmount . ' FCFA effectué avec succès.');

        }

        // Paiement via mobile money
        // Paiement via mobile money
        // Paiement via mobile money
        // Paiement via mobile money
        // Paiement via mobile money
        // Paiement via mobile money
        // Paiement via mobile money
        // Paiement via mobile money
        if($paymentMethodId === 3){

            // Vérifiée si un numero à été fournie
            if($request->number_phone) {

                $token = $order->token;

                // Enlever + devant le numéro de téléphone // Exemple: +2290100000000 => 2290100000000
                $cleanPhone = ltrim($validatedData['number_phone'], '+');
                // $description = 'Dépôt de crédit actif par ' . getUserAuth()->fullname . ' - Deposit_Token: ' . $token;
                $description = 'Paiement de commande: ' . $token; 

                $transid = mtnBeninCharge($cleanPhone, $validatedData['amount'], $description, 'XOF');
                // $transid = mtnBeninCharge($cleanPhone, 1, $description, 'XOF');

                // Vérifier le statut de la transaction
                if($transid['status'] == 202 && $transid['valider'] == true) {

                    // Fonction qui permet de créer la session de paiement
                    $session_payment = createPaymentSession($request, $validatedData, $transid, $description);

                    // Récupérer la session 'pending_transaction'
                    $pendingTransaction = session()->get('pending_transaction');

                    // Ajouter la commande à la session 'pending_transaction'
                    $pendingTransaction['order_id'] = $order->id;

                    return redirect()->back()->with('info', 'Paiement initié : ' . $session_payment['description'] . ' Veuillez confirmer sur votre téléphone le paiement de ' . $session_payment['amount'] . ' FCFA.');

                } else {
                    return redirect()->back()->with('error', 'Erreur lors de l\'initiation du paiement MTN. Veuillez réessayer.');
                }

            }else{
                return redirect()->back()->with('error', 'Veuillez fournir un numéro de téléphone valide pour le paiement mobile money.');
            }

        }
                
    }

    public function mobile_dashboard_transactions_checkMtn($token): View|RedirectResponse
    {
        // Récupérer la session 'pending_transaction'
        $pendingTransaction = session()->get('pending_transaction');

        // Vérifier si la transaction est en attente
        if (!$pendingTransaction) {
            return redirect()->back()->with('error', 'Aucune transaction en attente trouvée.');
        }

        $user = getUserAuth();
        
        // Récupérer la commande via le token
        $order = Order::where('id', $pendingTransaction['order_id'])->where('user_id', $user->id)->firstOrFail();

        if (!$order) {
            return redirect()->back()->with('error', 'Commande introuvable');
        }

        // Vérifier si la commande est payée ou annulée
        if ($order->payment_status == 'paid') {
            return redirect()->back()->with('info', 'Cette commande est déjà payée. Aucune transaction supplémentaire n\'est nécessaire.');
        }
        if ($order->payment_status == 'cancelled') {
            return redirect()->back()->with('info', 'Cette commande est déjà annulée. Aucune transaction supplémentaire n\'est nécessaire.');
        }

        // Logique pour vérifier le statut du paiement MTN ici
        $check = checkMtnPaiement($token);

        // PAIEMENT RÉUSSI
        if ($check->status == 'SUCCESSFUL') {

            // Sauvegarder la transaction et mettre à jour la commande
            $pendingTransaction->amount = $check->amount;
            $pendingTransaction->transaction_status = 'SUCCESSFUL';
            $pendingTransaction->etat = true; // Paiement réussi
            $pendingTransaction->created_at = getDateTime();
            $pendingTransaction->updated_at = getDateTime();
            $pendingTransaction->save();

            // Enregistrer les détails du callback dans la base de données
            $callBack = CallBack::create([
                'financialTransactionId' => $check->financialTransactionId ?? null,
                'externalId' => $check->externalId,
                'amount' => $check->amount,
                'currency' => $check->currency,
                'payer' => json_encode($check->payer),
                'payerMessage' => $check->payerMessage,
                'payeeNote' => $check->payeeNote,   
                'status' => $check->status,
                'type' => 'orders',
                'reason' => $check->reason ?? null,
                'user_id' => getUserAuth()->id,
                'created_at' => getDateTime(),
                'updated_at' => getDateTime(),
            ]);

            // Mettre à jour le montant payé de la commande
            $order->amount_paid = $order->amount_paid + $check->amount;
            $order->payment_status = 'in_progress'; // En cours de paiement
            $order->updated_at = getDateTime();
            $order->save();

            // Récupérer la commande à jour
            $order = Order::find($order->id);

            // Si le paiement de la commande est complet
            if ($order->amount_paid >= $order->amount_total) {

                // Marquer la commande comme payée
                $order->payment_status = 'paid';
                $order->statut = 'success';
                $order->paid_at = getDateTime();
                $order->save();

                // Si l'acheteur a un parrain
                if ($order->user->referrer) {

                    // // Ajouter le montant à la commission du parrain
                    // $order->user->referrer->increment('balance', $order->amount_total * 0.005); // 0,5% de commission

                    // Logique pour gérer les commissions des parrains
                    Income::create([
                        'parrain_id' => $order->user->referrer->id,
                        'order_id' => $order->id,
                        'user_id' => $order->user->id,
                        'earnings' => $order->amount_total * 0.005, // Exemple :  0,5% de commission
                        'statut' => true,
                        'created_at' => getDateTime(),
                        'updated_at' => getDateTime(),
                    ]);
                }
            }
            
            // Supprimer la session de paiement
            session()->forget('session_payment');

            // Supprimer session(pending_transaction)
            session()->forget('pending_transaction');

            // Redirection avec message de succès
            return redirect()->route('mobile.dashboard.transactions.index', $order->token)->with('success', 'Paiement de ' . $check->amount . ' FCFA effectué avec succès.');

        } else if($check->status == 'PENDING') { // PAIEMENT EN ATTENTE 

            return redirect()->back()->with('info', 'Le paiement est toujours en cours de traitement. Veuillez patienter et vérifier à nouveau dans quelques instants.');

        } else if($check->status == 'FAILED') { // PAIEMENT ÉCHOUÉ

            // Supprimer la session de paiement
            session()->forget('session_payment');

            // Supprimer session(pending_transaction)
            session()->forget('pending_transaction');

            // Analyser la raison de l'échec pour fournir un message plus précis
            $message = '';

            if(isset($check->reason) && $check->reason === 'LOW_BALANCE_OR_PAYEE_LIMIT_REACHED_OR_NOT_ALLOWED') {
                $message = ' Raison: Fonds insuffisants';
            } 
            if(isset($check->reason) && $check->reason === 'COULD_NOT_PERFORM_TRANSACTION') {
                $message = ' Raison: la transaction a été rejetée par le payeur.';
            }
            if(isset($check->reason) && $check->reason === 'PAYER_NOT_FOUND') {
                $message = ' Raison: le payeur est introuvable.';
            }
            // Pour d'autres raisons ou si la raison n'est pas définie
            if(!isset($check->reason)) {
                $message = ' Raison: inconnue.';
            }

            return redirect()->route('mobile.dashboard.transactions.index', $order->token)->with('error', 'Le paiement a échoué ou a été annulé. Veuillez réessayer.' . $message);
            
        }

        return redirect()->route('mobile.dashboard.transactions.index', $order->token)->with('info', 'Vérification du statut du paiement MTN effectuée.');
    }

    // Affiliates 
    public function mobile_dashboard_affiliates(): View
    {
        $user = getUserAuth();

        if($user && $user->referral_code){

            // Récupérer les affiliés du user
            $affiliates = User::where('user_id', $user->id)->get();

            // Récupérer tous les IDs des affiliés
            $affiliateIds = $affiliates->pluck('id');

            // Somme des montants payés sur les commandes des affiliés
            $total_revenue = Order::whereIn('user_id', $affiliateIds)->where('payment_status', 'paid')->sum('amount_paid');

            // Lien de parrainage
            $referral_link = route('register', ['ref' => $user->referral_code]);

            $referral_code = $user->referral_code;

            return view('mobile/pages/dashboard/affiliates/partners', compact('user', 'total_revenue', 'referral_link', 'referral_code'));
        }else{
            return view('mobile/pages/dashboard/affiliates/affiliate', compact('user'));
        }
    }

    public function mobile_dashboard_affiliates_become(): View|RedirectResponse
    {
        $user = getUserAuth();

        if($user && $user->referral_code){
            return redirect()->back()->with('info', 'Vous etes déjà partenaire de la plateforme');
        }else{

            do {
                $referral_code = Str::random(10);
            } while (User::where('referral_code', $referral_code)->exists());

            $user->update([
                'referral_code' => $referral_code,
                'updated_at' => getDateTime(), 
            ]);

            return redirect()->back()->with('success', 'Vous etes désormais l\'un de nos partenaire.');

        }
    
    }

    public function mobile_dashboard_affiliates_index(): View|RedirectResponse
    {
        $user = getUserAuth();

        // Récupérer les affiliés du user
        $affiliates = User::where('user_id', $user->id)->get();

        // Récupérer tous les IDs des affiliés
        $affiliateIds = $affiliates->pluck('id');

        // Somme des montants payés sur les commandes des affiliés
        $total_revenue = Order::whereIn('user_id', $affiliateIds)->where('payment_status', 'paid')->sum('amount_paid');

        return view('mobile/pages/dashboard/affiliates/index', compact('affiliates', 'total_revenue'));
    }

    public function mobile_dashboard_affiliates_show($affiliate_token): View|RedirectResponse
    {
        $user = getUserAuth();
        $affiliate = User::where('token', $affiliate_token)->where('user_id', $user->id)->get();

        return view('mobile/pages/dashboard/affiliates/show', compact('affiliate'));
    }

    public function mobile_dashboard_affiliates_benefits(): View|RedirectResponse
    {
        $user = getUserAuth();

        // Récupérer les revenus d'affiliation du user
        $incomes = Income::where('parrain_id', $user->id)->get();

        // Calculer le total des bénéfices
        $total_benefits = $incomes->sum('earnings');

        return view('mobile/pages/dashboard/affiliates/benefits', compact('incomes', 'total_benefits'));
    }

    public function mobile_dashboard_affiliates_use_income($incomeid): View|RedirectResponse
    {
        // Récupérer l'utilisateur authentifié
        $user = getUserAuth();

        // Récupérer le revenu d'affiliation
        $income = Income::where('id', $incomeid)->where('parrain_id', $user->id)->firstOrFail();

        // Si le revenu a déjà été utilisé
        if($income->is_used){
            return redirect()->back()->with('info', 'Ce revenu a déjà été utilisé pour alimenter votre solde.');
        }

        // Vérifier si le revenu est validé
        if($income->statut == false){
            return redirect()->back()->with('info', 'Ce revenu n\'est plus valide. Vous ne pouvez pas l\'utiliser car la commande liée à cette récompense a été annulée ou remboursée.');
        }

        // Récupérer la commande liée au revenu
        $order = $income->order;

        // Si la commande n'existe pas
        if(!$order){
            return redirect()->back()->with('error', 'La commande liée à ce revenu est introuvable.');
        }

        // Vérifier si la commande est annulée
        if($order->statut == 'failure'){
            return redirect()->back()->with('info', 'La commande liée à ce revenu a été annulée. Vous ne pouvez pas utiliser ce revenu.');
        }

        if($order->payment_status == 'cancelled'){
            return redirect()->back()->with('info', 'Le paiement de la commande liée à ce revenu a été annulé. Vous ne pouvez pas utiliser ce revenu.');
        }

        // Récupérer la 1ère livraison de la commande
        $firstDelivery = $order->orderDeliveries()->first();

        // Si $firstDelivery->order_status est 'delivered', ajouter $income->earnings au solde de l'utilisateur
        if($firstDelivery && $firstDelivery->order_status == 'delivered'){

            // Mettre à jour le solde de l'utilisateur
            $user->balance = $user->balance + $income->earnings;
            $user->updated_at = getDateTime();
            $user->save();

            // Marquer le revenu comme utilisé
            $income->is_used = true; // Revenu utilisé
            $income->updated_at = getDateTime();
            $income->save();

            return redirect()->back()->with('success', 'Le montant de ' . $income->earnings . ' FCFA a été ajouté à votre solde avec succès.');
        }

        if($firstDelivery && $firstDelivery->order_status == 'cancel'){
            return redirect()->back()->with('info', 'Vous ne pouvez pas utiliser ce revenu car la livraison de la commande a été annulée.');
        }

        return redirect()->back()->with('info', 'Vous ne pouvez pas utiliser ce revenu tant que la livraison de la commande n\'a pas été effectuée. Maximum 30j pour la livraison.');

    }
    









































































    // Rewards Point
    public function mobile_dashboard_rewards_point(): View
    {
        $user = getUserAuth();
        
        $historie_points = HistoriePoint::where('user_id', $user->id)->orderBy('created_at', 'DESC')->take(10)->get();

        // Valeur d'un point en FCFA
        $setting = Setting::where('key', 'point_value_fcfa')->first();

        if($setting) {
            $point_value_fcfa = (int) $setting->value;
        } else {
            return redirect()->route('frontend.index')->with('error', 'La configuration de la valeur des points en FCFA est manquante. Veuillez contacter le support.');
        }

        return view('mobile/pages/dashboard/gestions/points/index', compact('user', 'historie_points', 'point_value_fcfa'));
    }

    // Redeem Rewards Point
    public function mobile_dashboard_rewards_point_redeem(Request $request): RedirectResponse
    {
        $user = getUserAuth();

        // Validation des données
        $request->validate([
            'points_to_redeem' => ['required', 'integer', 'min:1', 'max:' . $user->reward_points],
        ], [
            'points_to_redeem.required' => 'Le nombre de points à échanger est obligatoire.',
            'points_to_redeem.integer' => 'Le nombre de points doit être un nombre entier.',
            'points_to_redeem.min' => 'Le nombre minimum de points à échanger est de 100.',
            'points_to_redeem.max' => 'Vous ne pouvez pas échanger plus de points que vous n\'en avez (' . $user->reward_points . ').',
        ]);
        
        // Taux de conversion (exemple: 1 point = ??? FCFA)
        $pointsToRedeem = (int) $request->points_to_redeem;

        // Éviter l'échange de plus de points que l'utilisateur ne possède
        if ($pointsToRedeem > $user->reward_points) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas échanger plus de points que vous n\'en avez (' . $user->reward_points . ').');
        }

        // Évité des échanges de points non valides
        if ($pointsToRedeem <= 0) {
            return redirect()->back()->with('error', 'Le nombre de points à échanger doit être supérieur à zéro.');
        }

        // Éviter les échanges de points en virgule
        if (!is_int($pointsToRedeem)) {
            return redirect()->back()->with('error', 'Le nombre de points à échanger doit être un nombre entier.');
        }

        // Valeur d'un point en FCFA
        $setting = Setting::where('key', 'point_value_fcfa')->first();
        if($setting) {
            $point_value_fcfa = (int) $setting->value;
        } else {
            return redirect()->route('frontend.index')->with('error', 'La configuration de la valeur des points en FCFA est manquante. Veuillez contacter le support.');
        }

        // Calculer le montant en FCFA selon le taux de conversion
        $amountFcfa = $pointsToRedeem * $point_value_fcfa;

        // Mettre à jour les points de récompense de l'utilisateur
        $user->reward_points = $user->reward_points - $pointsToRedeem;
        $user->balance = $user->balance + $amountFcfa;
        $user->updated_at = getDateTime();
        $user->save();

        // Enregistrer l'historique des points
        HistoriePoint::create([
            'token' => Str::random(10),
            'user_id' => $user->id,
            'points' => $pointsToRedeem,
            'amount_fcfa' => $amountFcfa,
            'conversion_rate' => $point_value_fcfa,
            'type' => 'conversion',
            'created_at' => getDateTime(),
            'updated_at' => getDateTime(),
        ]);

        return redirect()->back()->with('success', 'Vous avez échangé ' . $pointsToRedeem . ' points contre ' . $amountFcfa . ' FCFA avec succès.');
    }


}