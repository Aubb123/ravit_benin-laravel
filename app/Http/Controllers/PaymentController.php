<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Income;
use App\Models\Deposit;
use App\Models\CallBack;
use App\Models\District;
use Illuminate\View\View;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\OrderDeliverie;
use App\Models\FreeDeliveryDay;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    public function mobile_payments_store(Request $request): View|RedirectResponse
    {
        // Supprimer toute session existante de ''session_payment''
        session()->forget('session_payment');

        $orders = session('orders');

        // Si la session 'orders' n'existe pas, rediriger vers la page de choix des packs
        if (!$orders) {
            return redirect()->route('mobile.packs.index')->with('error', 'Aucune commande en cours. Veuillez choisir un pack.');
        }

        // Validation des données
        $request->validate([
            'fullname' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'phone' => ['required', 'string', 'regex:/^\+2290\d{9}$/', 'max:20'],
        ], [
            'phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
        ]);

        if ($request->payment_mode === 'now') {
            // Stocker les informations du $request dans la session 'order_data'
            session(['order_data' => $request->all()]);
            $orders = session('orders');
            $order_data = session('order_data');

            // Logique pour le paiement immédiat
            return redirect()->route('mobile.payments.pay_now'); 
        }

        // === VÉRIFICATIONS DE CAUTION/CRÉDIT ACTIF ===
        $user = $request->user();
        $currentOrderAmount = calculateOrderTotalWithDelivery($orders)['currentOrderAmount'];
        
        // 1ère vérification : L'utilisateur a-t-il une caution/crédit actif suffisante ?
        if ($user->caution_balance < $currentOrderAmount) {

            return redirect()->back()->with('info', "Votre crédit actif actuelle ({$user->caution_balance} FCFA) est insuffisante pour cette commande ({$currentOrderAmount} FCFA). Veuillez recharger votre crédit actif avant de commander.");

        }
        
        // 2ème vérification : Vérifier les commandes en cours non payées // Toutes les commandes non payées (pending, en cours)
        $unpaidOrdersSum = get_totalAmountDue()['unpaidOrders'];

        // Vérifier si la somme des commandes impayées + la nouvelle commande dépasse la caution
        $totalAfterNewOrder = $unpaidOrdersSum + $currentOrderAmount;
        
        if ($totalAfterNewOrder > $user->caution_balance) {
            $remainingCapacity = $user->caution_balance - $unpaidOrdersSum;

            return redirect()->back()->with('warning', "Vous avez {$unpaidOrdersSum} FCFA en commandes non payées. Votre capacité restante est de {$remainingCapacity} FCFA, mais cette commande coûte {$currentOrderAmount} FCFA. Veuillez compléter votre crédit actif ou payer vos commandes en cours.");
        }

        // === FIN DES VÉRIFICATIONS ===

        // Récupérer le nombre de jour que compte le mois
        $daysInMonth = (int) getDateTime()->daysInMonth;

        // Génération du token stylisé au format ORD-MM-YYYY-xxxxxxx
        $token = generateToken("ORD");
        // Vérifier l'unicité du token
        while(Order::where('token', $token)->exists()) {
            $token = generateToken("ORD");
        }

        $order = Order::create([
            'pack_id' => $orders['pack']['id'],
            'user_id' => $request->user()->id,
            'fullname' => $request->fullname,
            'email' => $request->email,
            'notes' => $request->notes,

            'is_customized' => ($orders['is_customized'] ? $orders['is_customized'] : false),
            'order_contents' => serialize($orders['products']), // Stocker les infos des produits, état actuel des produits lors de l'achat
            'phone' => $request->phone,

            'amount_total' => $orders['totalPrice'], // Le cout total de la commande.
            'amount_paid' => 0, // Montant déjà payé
            
            'payment_status' => 'pending', // En attente, En cours, Payé, En retard, (Annulé, impossible d'annuler un paiement)
            
            'due_date' => getDateTime()->addDays($daysInMonth)->toDateString(), // Date limite de paiement

            'paid_at' => null, // Date de paiement complet (si applicable)
            'token' => $token,
            
            'other_info' => serialize($orders['pack']),  // Stocker les infos du pack, état actuel du pack lors de l'achat

            'created_at' => getDateTime(),
            'updated_at' => getDateTime(),
        ]);

        // Fonction qui permet d'enrégistrer la 1er livraison d'un client PaymentController 
        $firstOrderDeliverie = get_firstOrderDeliverie($order, $orders);

        // Fonction qui permet d'enrégistrer la 2eme livraison d'un client PaymentController
        // $secondOrderDeliverie = get_secondOrderDeliverie($order, $orders);

        // Après tout traitement vérifié maintenant si une date de livraison est définie par le client, si oui, ont modifie le $firstOrderDeliverie 
        if($orders['delivery_date_option'] === 'custom' && !empty($orders['custom_delivery_date'])){

            // Récupération du district pour le coût
            $district = District::where('is_active', true)->findOrFail($orders['district_id']);

            // Récupérer le 1er OrderDeliverie lié à cette commande
            $orderDeliverie = $firstOrderDeliverie;
            
            // Mise à jour de la livraison
            $orderDeliverie->update([
                'delivery_date' => $orders['custom_delivery_date'],
                'delivery_type' => 'home',
                'delivery_address' => $orders['delivery_address'],
                'delivery_amount' => $district->delivery_amount,
                'other_info' => serialize($district->toArray()),
                'updated_at' => getDateTime()
            ]);
            
        }

        // Supprimer tout session(orders) qui aurait pu etre créer 
        session()->forget('orders');

        // Supprimer session(order_data) 
        session()->forget('order_data');

        return redirect()->route('mobile.dashboard.orders.index')->with('success', "Commande éffectué avec succès");

    }

    public function mobile_payments_pay_now(Request $request)
    {
        // Récupérer les méthodes de paiement actives dont id == 1 (Caution/crédit actif) ou id == 3 (MTN Mobile Money)
        $paymentMethods = PaymentMethod::where('is_active', true)->whereIn('id', [1, 3])->orderBy('id', 'desc')->get();
        $orderData = session('order_data');
        $orders = session('orders');
        
        // Si la session 'orders' n'existe pas, rediriger vers la page de choix des packs
        if (!$orders || !$orderData) {
            return redirect()->route('mobile.packs.index')->with('error', 'Aucune commande en cours. Veuillez choisir un pack.');
        }

        return view('mobile/pages/payments/pay-now', compact('paymentMethods', 'orderData', 'orders'));
    }

    public function mobile_payments_process(Request $request): RedirectResponse
    {
        $orderData = session('order_data');
        $orders = session('orders');

        if($orderData === null || $orders === null){
            return redirect()->route('mobile.packs.index')->with('error', 'Aucune commande en cours. Veuillez choisir un pack.');
        }

        // First vérification, vérifier si parmis les produits sélectionné il y a un produit ''emballage''
            $hasPackagingProduct = false;

            foreach ($orders['products'] as $product) {

                if (isset($product['productData']) && $product['productData']['id'] === 1) { // l'ID du produit d'emballage est  1
                    $hasPackagingProduct = true;
                    break;
                }
            }
        
            if (!$hasPackagingProduct) {

                // supprimer les sessions
                session()->forget('pending_order');
                session()->forget('orders');
                session()->forget('order_data');

                return redirect()->route('mobile.packs.index')->with('error', 'Une erreur s\'est  produite lors du processus de paiement. Produit d\'emballage manquant.');
            }
        // Fin de la 1er vérification    
        
        $validatedData = $request->validate([
            'amount' => ['required', 'numeric'],
            'number_phone' => ['nullable', 'string', 'regex:/^\+2290\d{9}$/', 'max:20'],
            'paymentMethodToken' => ['required', 'string', 'max:10', 'exists:payment_methods,token'],
        ], [
            'number_phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
        ]);

        if((int)$validatedData['amount'] !== (int) calculateOrderTotalWithDelivery($orders)['currentOrderAmount']){
            // supprimer les sessions
            session()->forget('orders');
            session()->forget('order_data');

            return redirect()->route('mobile.packs.index')->with('error', 'Le montant à payer est incorrect.');
        }

        //Récupérer la méthode de paiement grace a son token
        $paymentMethod = PaymentMethod::orderBy('id', 'ASC')->where('is_active', true)->where('token', $validatedData['paymentMethodToken'])->firstOrFail();

        // Paiement via FedaPay
        // if($paymentMethod->id == 4){

        //     try {

        //         // Génération du token stylisé au format ORD-MM-YYYY-xxxxxxx
        //         $token = generateToken("ORD");
        //         // Vérifier l'unicité du token
        //         while(Order::where('token', $token)->exists()) {
        //             $token = generateToken("ORD");
        //         }

        //         // Fonction de paiement
        //         $description = 'Paiement de ma commande par ' . getUserAuth()->fullname . ' - Order_Token: ' . $token;
        //         $callbackUrl = route('mobile.orders.callback', ['token' => $token]);
        //         $data = getPayment($validatedData, $description, $callbackUrl);
            
        //         // Récupérer le nombre de jour que compte le mois
        //         $daysInMonth = (int) getDateTime()->daysInMonth;

        //         $order = Order::create([
        //             'pack_id' => $orders['pack']['id'],
        //             'user_id' => $request->user()->id,
        //             'fullname' => $orderData['fullname'],
        //             'email' => $orderData['email'],
        //             'notes' => $orderData['notes'],

        //             'is_customized' => ($orders['is_customized'] ? $orders['is_customized'] : false),
        //             'order_contents' => serialize($orders['products']), // Stocker les infos des produits, état actuel des produits lors de l'achat
        //             'phone' => $orderData['phone'],c

        //             'amount_total' => $orders['totalPrice'], // Le cout total de la commande.
        //             'amount_paid' => $orders['totalPrice'], // Montant déjà payé
                    
        //             'payment_status' => 'pending', // En attente, En cours, Payé, En retard, (Annulé, impossible d'annuler un paiement)
        //             'statut' => 'failure',
                    
        //             'due_date' => getDateTime()->addDays($daysInMonth)->toDateString(), // Date limite de paiement

        //             'paid_at' => null, // Date de paiement complet (si applicable)
        //             'token' => $token,
                    
        //             'other_info' => serialize($orders['pack']),  // Stocker les infos du pack, état actuel du pack lors de l'achat

        //             'created_at' => getDateTime(),
        //             'updated_at' => getDateTime(),
        //         ]);

        //         // Enregistrer la transaction de paiement via caution
        //         do { $token = Str::random(10);
        //         } while (Transaction::where('token', $token)->exists());

        //         // Créer la transaction
        //         $transaction = Transaction::create([
        //             'user_id' => $order->user_id,
        //             'payment_method_id' => $paymentMethod->id,
        //             'order_id' => $order->id,

        //             'transaction_id' => $data['transaction_id'],
        //             'transaction_status' => 'failure',

        //             'transaction_type' => 'manuel',

        //             'amount' => $order->amount_total,
        //             'transaction_number' => $validatedData['number_phone'],
        //             'etat' => false, // Par défaut success, à ajuster selon votre logique métier
        //             'token' => $token,
        //             'created_at' => getDateTime(), 
        //             'updated_at' => getDateTime(), 
        //         ]);

        //         return redirect($data['paymentToken']->url);

        //     } catch (\FedaPay\Error\ApiConnectionError $e) {
        //         return redirect()->back()->with('error', 'Erreur de connexion à l\'API : ' . $e->getMessage());

        //     } catch (\FedaPay\Error\InvalidRequestError $e) {
        //         return redirect()->back()->with('error', 'Erreur de requête invalide : ' . $e->getMessage());

        //     } catch (\FedaPay\Error\ApiError $e) {
        //         return redirect()->back()->with('error', 'Erreur API : ' . $e->getMessage());

        //     } catch (Exception $e) {
        //         return redirect()->back()->with('error', 'Erreur inconnue : ' . $e->getMessage());
        //     } 

        //     return redirect()->route('mobile.dashboard.orders.index')->with('error', 'Le paiement a échoué ou a été annulé. Veuillez réessayer.');

        // }

        // Paiement via MTN Mobile Money
        if($paymentMethod->id == 3){

            // Vérification du numéro de téléphone
            if (empty($validatedData['number_phone'])) {
                return redirect()->back()->with('error', 'Le numéro de téléphone est requis pour le paiement via MTN Mobile Money.');
            }
            
            // Fonction qui permet d'enrégistrer la commande en session
            $order = createPendingOrder($request, $orders);

            // Logique de paiement via MTN Mobile Money
            $token = $order->token;

            // Enlever + devant le numéro de téléphone // Exemple: +2290100000000 => 2290100000000
            $cleanPhone = ltrim($validatedData['number_phone'], '+');
            // $description = 'Dépôt de caution/crédit actif par ' . getUserAuth()->fullname . ' - Deposit_Token: ' . $token;
            $description = 'Paiement de commande: ' . $token; 

            $transid = mtnBeninCharge($cleanPhone, $validatedData['amount'], $description, 'XOF');
            // $transid = mtnBeninCharge($cleanPhone, 1, $description, 'XOF');

            // Vérifier le statut de la transaction
            if($transid['status'] == 202 && $transid['valider'] == true) {

                // Fonction qui permet d'enrégistrer la session de paiement
                $session_payment = createPaymentSession($request, $validatedData, $transid, $description);

                return redirect()->back()->with('info', 'Paiement initié : ' . $session_payment['description'] . ' Veuillez confirmer sur votre téléphone le paiement de ' . $session_payment['amount'] . ' FCFA.');

            } else {
                return redirect()->back()->with('error', 'Erreur lors de l\'initiation du paiement MTN. Veuillez réessayer.');
            }

        }

        // Paiement via Caution/crédit actif
        if($paymentMethod->id == 1){
            
            // === VÉRIFICATIONS DE CAUTION/crédit actif ===

                $user = $request->user();
                $currentOrderAmount = calculateOrderTotalWithDelivery($orders)['currentOrderAmount'];

                // 1ère vérification : L'utilisateur a-t-il une caution/crédit actif suffisante ?
                if ($user->caution_balance < $currentOrderAmount) {
                    return redirect()->back()->with('error', 'Crédit actif insuffisant. Veuillez recharger votre crédit actif, si votre première commande veillez payer avec la méthode MTN Mobile Money afin d\'activer votre crédit actif.');
                }

                // 2ème vérification : Vérifier les commandes en cours non payées // Toutes les commandes non payées (pending, en cours)
                $unpaidOrdersSum = (int) get_totalAmountDue()['unpaidOrders'];

                // Retirer le montant due de la caution/crédit actif actuelle
                $reste = $user->caution_balance - $unpaidOrdersSum;
            
            // === FIN DES VÉRIFICATIONS ===
            
            // Si le reste suffit pour la nouvelle commande
            if ($reste >= $currentOrderAmount) {

                // Récupérer le nombre de jour que compte le mois
                $daysInMonth = (int) getDateTime()->daysInMonth;

                // Génération du token stylisé au format ORD-MM-YYYY-xxxxxxx
                $token = generateToken("ORD");
                // Vérifier l'unicité du token
                while(Order::where('token', $token)->exists()) {
                    $token = generateToken("ORD");
                }

                $order = Order::create([
                    'pack_id' => $orders['pack']['id'],
                    'user_id' => $request->user()->id,
                    'fullname' => $orderData['fullname'],
                    'email' => $orderData['email'],
                    'notes' => $orderData['notes'],


                    'is_customized' => ($orders['is_customized'] ? $orders['is_customized'] : false),
                    'order_contents' => serialize($orders['products']), // Stocker les infos des produits, état actuel des produits lors de l'achat
                    'phone' => $orderData['phone'],

                    'amount_total' => $orders['totalPrice'], // Le cout total de la commande.
                    'amount_paid' => $orders['totalPrice'], // Montant déjà payé
                    
                    'payment_status' => 'paid', // En attente, En cours, Payé, En retard, (Annulé, impossible d'annuler un paiement)
                    'statut' => 'success',
                    
                    'due_date' => getDateTime()->addDays($daysInMonth)->toDateString(), // Date limite de paiement

                    'paid_at' => getDateTime(), // Date de paiement complet (si applicable)
                    'token' => $token,
                    
                    'other_info' => serialize($orders['pack']),  // Stocker les infos du pack, état actuel du pack lors de l'achat

                    'created_at' => getDateTime(),
                    'updated_at' => getDateTime(),
                ]);

                // Fonction qui permet d'enrégistrer la 1er livraison d'un client PaymentController 
                $firstOrderDeliverie = get_firstOrderDeliverie($order, $orders);

                // Après tout traitement vérifié maintenant si une date de livraison est définie par le client, si oui, ont modifie le $firstOrderDeliverie 
                if($orders['delivery_date_option'] === 'custom' && !empty($orders['custom_delivery_date'])){

                    // Récupération du district pour le coût
                    $district = District::where('is_active', true)->findOrFail($orders['district_id']);

                    // Récupérer le 1er OrderDeliverie lié à cette commande
                    $orderDeliverie = $firstOrderDeliverie;
                    
                    // Mise à jour de la livraison
                    $orderDeliverie->update([
                        'delivery_date' => $orders['custom_delivery_date'],
                        'delivery_type' => 'home',
                        'delivery_address' => $orders['delivery_address'],
                        'delivery_amount' => $district->delivery_amount,
                        'other_info' => serialize($district->toArray()),
                        'updated_at' => getDateTime()
                    ]);
                    
                }

                // Enregistrer la transaction de paiement via crédit actif
                do { $token = Str::random(10);
                } while (Transaction::where('token', $token)->exists());

                Transaction::create([
                    'user_id' => $order->user->id,
                    'payment_method_id' => $paymentMethod->id, // crédit actif
                    'order_id' => $order->id,
                    'transaction_id' => null,
                    'transaction_status' => 'success',
                    'transaction_type' => 'manuel',
                    'amount' => $order->amount_total,
                    'transaction_number' => null,
                    'etat' => true,
                    'token' => $token,
                    'created_at' => getDateTime(),
                    'updated_at' => getDateTime(),
                ]);

                // Défalquer le montant de la commande de la crédit actif de l'utilisateur
                $user->decrement('caution_balance', calculateOrderTotalWithDelivery($orders)['currentOrderAmount']);
                $user->updated_at = getDateTime();
                $user->save();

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

                // Supprimer tout session(orders) qui aurait pu etre créer 
                session()->forget('orders');

                // Supprimer session(order_data) 
                session()->forget('order_data');

                return redirect()->route('mobile.dashboard.orders.show', $order->token)->with('success', "Commande éffectué avec succès");
                
            }else{
                $remainingCapacity = $user->caution_balance - $unpaidOrdersSum;
                return redirect()->back()->with('warning', "Vous avez {$unpaidOrdersSum} FCFA en commandes non payées. Votre capacité restante est de {$remainingCapacity} FCFA, mais cette commande coûte {$currentOrderAmount} FCFA. Veuillez compléter votre crédit actif ou payer vos commandes en cours.");
            }


        }

        return redirect()->back()->with('error', 'Méthode de paiement non prise en charge.');

    }

    public function mobile_orders_checkMtn_second($token)
    {
        // Utilisateur authentifié
        $user = getUserAuth();

        // Récupérer la commande depuis la session
        $order = session('pending_order');

        if(!$order){
            return redirect()->route('mobile.packs.index')->with('error', 'Aucune commande en cours. Veuillez choisir un pack.');
        }

        // Si la commande a déjà été payée
        if ($order->payment_status === 'paid') {
            return redirect()->route('mobile.dashboard.orders.index')->with('info', 'Cette commande a déjà été payée.');
        }

        // Si la commande n'est pas en attente, rediriger vers la page de choix des packs
        // Si la commande n'est pas pour l'utilisateur connecté, rediriger vers la page de choix des packs
        if ($order->payment_status !== 'pending' || $order->user_id !== getUserAuth()->id) {

            // supprimer les sessions   
            session()->forget('pending_order');
            session()->forget('pending_transaction');
            session()->forget('session_payment');
            session()->forget('orders');
            session()->forget('order_data');

            return redirect()->route('mobile.packs.index')->with('error', 'Cette commande n\'est pas en attente ou ne vous appartient pas.');
        }  

        // Vérifier si la commande à été généréer il y a moins d'une heure
        $createdAt = Carbon::parse($order->created_at);
        $now = getDateTime();
        $diffInMinutes = $now->diffInMinutes($createdAt);

        // Vérifier si le created_at de la commande est inférieur à 1 heure
        if ($diffInMinutes < 60) {

            // La commande a été créée il y a moins d'une heure

            // Récupérer la transaction qui est dans la session
            $transaction = session('pending_transaction');

            if (!$transaction) {

                // supprimer les sessions   
                session()->forget('pending_order');
                session()->forget('pending_transaction');
                session()->forget('session_payment');
                session()->forget('orders');
                session()->forget('order_data');

                return redirect()->route('mobile.packs.index')->with('error', 'Aucune transaction trouvée pour cette commande. Veuillez réessayer le paiement.');
            }

            if($transaction->transaction_status === 'SUCCESSFUL'){

                // supprimer les sessions   
                session()->forget('pending_order');
                session()->forget('pending_transaction');
                session()->forget('session_payment');
                session()->forget('orders');
                session()->forget('order_data');

                return redirect()->route('mobile.dashboard.orders.index')->with('info', 'Le paiement de cette commande a déjà été confirmé.');
            }

            // Si la transaction n'est pas en attente, rediriger vers la page de choix des packs
            if ($transaction->transaction_status !== 'pending') {

                // supprimer les sessions   
                session()->forget('pending_order');
                session()->forget('pending_transaction');
                session()->forget('session_payment');
                session()->forget('orders');
                session()->forget('order_data');

                return redirect()->route('mobile.packs.index')->with('error', 'Le statut de la transaction n\'est pas en attente.');
            }

            $check = checkMtnPaiement($token);

            // // PAIEMENT RÉUSSI
            if ($check->status == 'SUCCESSFUL') {

                // Enregistrer officiellement la commande et la transaction
                $order->save();

                // Paiement réussi
                // Mettre à jour le montant payé de la commande
                $newPaidAmount = (int) $check->amount;
                $totalAmount = (int) $order->amount_total;

                // si le paiement de la commande est complet

                    // Mettre à jour la commande
                    $order->update([
                        'amount_paid' => $newPaidAmount,
                        'payment_status' => 'paid',
                        'statut' => 'success',
                        'paid_at' => getDateTime(),
                        'updated_at' => getDateTime(), 
                    ]);

                    // si l'acheteur a un parrain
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


                // Enregistrer la transaction
                // Enregistrer la transaction dans la base de données car ce paiement est considérer comme un paiement officiel
                // Du coup un depot de crédit actif sera enregistré
                $pendingTransaction = session('pending_transaction');
                if ($pendingTransaction) {
                    $pendingTransaction->amount = $newPaidAmount;
                    $pendingTransaction->order_id = $order->id;
                    $pendingTransaction->transaction_status = 'SUCCESSFUL';
                    $pendingTransaction->etat = true; // Paiement réussi
                    $pendingTransaction->save();
                }
                                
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
                    'type' => 'caution',
                    'reason' => $check->reason ?? null,
                    'user_id' => getUserAuth()->id,
                    'created_at' => getDateTime(),
                    'updated_at' => getDateTime(),
                ]);

                // Générer les commandes de livraisons si ce n'est pas déjà fait
                $orders = session('orders');

                // Fonction qui permet d'enrégistrer la 1er livraison d'un client PaymentController 
                $firstOrderDeliverie = get_firstOrderDeliverie($order, $orders);

                // Fonction qui permet d'enrégistrer la 2eme livraison d'un client PaymentController
                // $secondOrderDeliverie = get_secondOrderDeliverie($order, $orders);

                // Après tout traitement vérifié maintenant si une date de livraison est définie par le client, si oui, ont modifie le $firstOrderDeliverie 
                if($orders['delivery_date_option'] === 'custom' && !empty($orders['custom_delivery_date'])){

                    // Récupération du district pour le coût
                    $district = District::where('is_active', true)->findOrFail($orders['district_id']);

                    // Récupérer le 1er OrderDeliverie lié à cette commande
                    $orderDeliverie = $firstOrderDeliverie;
                    
                    // Mise à jour de la livraison
                    $orderDeliverie->update([
                        'delivery_date' => $orders['custom_delivery_date'],
                        'delivery_type' => 'home',
                        'delivery_address' => $orders['delivery_address'],
                        'delivery_amount' => $district->delivery_amount,
                        'other_info' => serialize($district->toArray()),
                        'updated_at' => getDateTime()
                    ]);
                    
                }

                // Supprimer toute session existante de ''session_payment''
                session()->forget('session_payment');

                // Supprimer tout session(orders) qui aurait pu etre créer 
                session()->forget('orders');

                // Supprimer session(order_data) 
                session()->forget('order_data');

                // Supprimer session(pending_order)
                session()->forget('pending_order');

                // Supprimer session(pending_transaction)
                session()->forget('pending_transaction');

                // Rediriger l'utilisateur avec un message de succès
                return redirect()->route('mobile.dashboard.orders.show', $order->token)->with('success', 'Paiement confirmé avec succès ! Merci pour votre commande.');

            } else if($check->status == 'PENDING') { // PAIEMENT EN ATTENTE 

                return redirect()->back()->with('info', 'Le paiement est toujours en cours de traitement. Veuillez patienter et vérifier à nouveau dans quelques instants.');

            } else if($check->status == 'FAILED') { // PAIEMENT ÉCHOUÉ

                // Supprimer la session de paiement
                session()->forget('session_payment');

                // Supprimer tout session(orders) qui aurait pu etre créer 
                session()->forget('orders');

                // Supprimer session(order_data) 
                session()->forget('order_data');

                // Supprimer session(pending_order)
                session()->forget('pending_order');

                // Supprimer session(pending_transaction)
                session()->forget('pending_transaction');

                // Analyser la raison de l'échec pour fournir un message plus précis
                $message = '';

                if(isset($check->reason) && $check->reason === 'LOW_BALANCE_OR_PAYEE_LIMIT_REACHED_OR_NOT_ALLOWED') {
                    $message = ' Raison: fonds insuffisants ou limite du bénéficiaire atteinte ou non autorisé.';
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

                return redirect()->route('mobile.packs.index')->with('error', 'Le paiement a échoué ou a été annulé. Veuillez réessayer.' . $message);
                
            }
            
        } else {

            // supprimer les sessions   
            session()->forget('pending_order');
            session()->forget('pending_transaction');
            session()->forget('session_payment');
            session()->forget('orders');
            session()->forget('order_data');

            // La commande a été créée il y a plus d'une heure
            return redirect()->route('mobile.packs.index')->with('error', 'Le délai pour effectuer le paiement de cette commande est expiré. Veuillez passer une nouvelle commande.');

        }
    }

    // Premier commande du client, paiement directe via MTN Mobile Money
    // Premier commande du client, paiement directe via MTN Mobile Money
    // Premier commande du client, paiement directe via MTN Mobile Money
    // Premier commande du client, paiement directe via MTN Mobile Money
    // Premier commande du client, paiement directe via MTN Mobile Money
    public function mobile_payments_first_store(Request $request): View|RedirectResponse
    {
        // Supprimer toute session existante de ''session_payment''
        session()->forget('session_payment');

        $orders = session('orders');

        // Si la session 'orders' n'existe pas, rediriger vers la page de choix des packs
        if (!$orders) {
            return redirect()->route('mobile.packs.index')->with('error', 'Aucune commande en cours. Veuillez choisir un pack.');
        }

        // Validation des données
        $request->validate([
            'fullname' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'phone' => ['required', 'string', 'regex:/^\+2290\d{9}$/', 'max:20'],
        ], [
            'phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
        ]);

        // Fonction qui permet d'enrégistrer la commande en session
        $order = createPendingOrder($request, $orders);

        // Ajouter les informations client à la session 'order_data'
        $orderData = [
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email'),
            'notes' => $request->input('notes'),
            'phone' => $request->input('phone'),
        ];
        session(['order_data' => $orderData]);

        // Rediriger vers la page de paiement immédiat via MTN Mobile Money
        // return view('mobile/pages/payments/confirm/index', compact('order'));
        return redirect()->route('mobile.payments.confirm.index');
    }

    public function mobile_payments_confirm_index(): View|RedirectResponse
    {

        // First vérification, vérifier si parmis les produits sélectionné il y a un produit de type ''emballage''
        $orders = session('orders');
        if(!$orders){

            // supprimer les sessions
            session()->forget('pending_order');
            session()->forget('orders');
            session()->forget('order_data');

            return redirect()->route('mobile.packs.index')->with('error', 'Aucune commande en cours. Veuillez choisir un pack.');
        }

        // First vérification, vérifier si parmis les produits sélectionné il y a un produit ''emballage''
            $hasPackagingProduct = false;

            foreach ($orders['products'] as $product) {

                if (isset($product['productData']) && $product['productData']['id'] === 1) { // l'ID du produit d'emballage est  1
                    $hasPackagingProduct = true;
                    break;
                }
            }
            
            if (!$hasPackagingProduct) {

                // supprimer les sessions
                session()->forget('pending_order');
                session()->forget('orders');
                session()->forget('order_data');

                return redirect()->route('mobile.packs.index')->with('error', 'Une erreur s\'est  produite lors du processus de paiement. Produit d\'emballage manquant.');
            }
        // Fin de la 1er vérification

        // Récupérer la commande en attente depuis la session
        $order = session('pending_order');

        // Si la commande a déjà été payée
        if ($order->payment_status === 'paid') {
            return redirect()->route('mobile.dashboard.orders.index')->with('info', 'Cette commande a déjà été payée.');
        }

        // Si la commande n'est pas en attente, rediriger vers la page de choix des packs
        if ($order->payment_status !== 'pending') {

            // supprimer les sessions
            session()->forget('pending_order');
            session()->forget('orders');
            session()->forget('order_data');

            return redirect()->route('mobile.packs.index')->with('error', 'Cette commande n\'est pas en attente.');
        }   

        // Si la commande n'appartient pas à l'utilisateur connecté, rediriger vers la page de choix des packs
        if ($order->user_id !== getUserAuth()->id) {

            // supprimer les sessions
            session()->forget('pending_order');
            session()->forget('orders');
            session()->forget('order_data');

            return redirect()->route('mobile.packs.index')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette commande.');
        }

        // Vérifier si la commande à été généréer il y a moins d'une heure
        $createdAt = Carbon::parse($order->created_at);
        $now = getDateTime();
        $diffInMinutes = $now->diffInMinutes($createdAt);

        // Vérifier si le created_at de la commande est inférieur à 1 heure
        if ($diffInMinutes < 60) {
            // La commande a été créée il y a moins d'une heure
            // Autoriser l'accès à la page de confirmation de paiement

            // Where id == 3 car MTN Mobile Money a l'id 3 dans la table payment_methods
            $paymentMethods = PaymentMethod::whereIn('id', [1,3])->where('is_active', true)->orderBy('id', 'desc')->get();

            return view('mobile/pages/payments/confirm/index', compact('order', 'paymentMethods'));
        } else {
            // // Supprimer tout session(orders) qui aurait pu etre créer 
            session()->forget('orders');

            // // Supprimer session(order_data) 
            session()->forget('order_data');

            // Supprimer session(pending_order)
            session()->forget('pending_order');

            // La commande a été créée il y a plus d'une heure
            return redirect()->route('mobile.packs.index')->with('error', 'Le délai pour effectuer le paiement de cette commande est expiré. Veuillez passer une nouvelle commande.');
        }

    }

    public function mobile_payments_confirm_store(Request $request): View|RedirectResponse
    {
        session()->forget('session_payment');

        $validatedData = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'number_phone' => ['required', 'string', 'regex:/^\+2290\d{9}$/', 'max:20'],
            'paymentMethodToken' => ['required', 'string', 'max:10', 'exists:payment_methods,token'],
            // 'order_token' => ['required', 'string', 'exists:orders,token'],
        ], [
            'number_phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
        ]);

        //Récupérer la méthode de paiement grace a son token
        $paymentMethod = PaymentMethod::orderBy('id', 'ASC')->where('is_active', true)->where('token', $validatedData['paymentMethodToken'])->firstOrFail();

        // Récupérer la commande en attente depuis la session
        $order = session('pending_order');

        // Vérifier si la commande a déjà été payée
        if ($order->payment_status === 'paid') {
            return redirect()->route('mobile.dashboard.orders.index')->with('info', 'Cette commande a déjà été payée.');
        }

        // Vérifier si le montant est correct
        if ((int)$validatedData['amount'] !== (int)$order->amount_total) {
            return redirect()->back()->with('error', 'Le montant à payer est incorrect.');  
        }

        // Vérifier si la commande appartient à l'utilisateur connecté
        if ($order->user_id !== getUserAuth()->id) {
            return redirect()->route('mobile.packs.index')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette commande.');
        }

        // Vérifier si la commande est en attente
        if ($order->payment_status !== 'pending') {

            // supprimer les sessions
            session()->forget('pending_order');
            session()->forget('orders');
            session()->forget('order_data');

            return redirect()->route('mobile.packs.index')->with('error', 'Cette commande n\'est pas en attente.');
        }

        // Vérifier si la commande à été généréer il y a moins d'une heure
        $createdAt = Carbon::parse($order->created_at);
        $now = getDateTime();
        $diffInMinutes = $now->diffInMinutes($createdAt);
        if ($diffInMinutes >= 60) {

            session()->forget('orders');
            session()->forget('order_data');
            session()->forget('pending_order');

            // La commande a été créée il y a plus d'une heure
            return redirect()->route('mobile.packs.index')->with('error', 'Le délai pour effectuer le paiement de cette commande est expiré. Veuillez passer une nouvelle commande.');
        }

        // Logique de paiement via MTN Mobile Money
        
            // MTN Mobile Money
            if($paymentMethod->id == 3){

                $token = $order->token;

                // Enlever + devant le numéro de téléphone // Exemple: +2290100000000 => 2290100000000
                $cleanPhone = ltrim($validatedData['number_phone'], '+');
                // $description = 'Dépôt de crédit actif par ' . getUserAuth()->fullname . ' - Deposit_Token: ' . $token;
                $description = 'Paiement de commande: ' . $token; 

                $transid = mtnBeninCharge($cleanPhone, $validatedData['amount'], $description, 'XOF');
                // $transid = mtnBeninCharge($cleanPhone, 1, $description, 'XOF');

                // Vérifier le statut de la transaction
                if($transid['status'] == 202 && $transid['valider'] == true) {

                    // Fonction qui permet d'enrégistrer la session de paiement
                    $session_payment = createPaymentSession($request, $validatedData, $transid, $description);

                    return redirect()->back()->with('info', 'Paiement initié : ' . $session_payment['description'] . ' Veuillez confirmer sur votre téléphone le paiement de ' . $session_payment['amount'] . ' FCFA.');

                } else {
                    return redirect()->back()->with('error', 'Erreur lors de l\'initiation du paiement MTN. Veuillez réessayer.');
                }

            }elseif($paymentMethod->id == 1){ // crédit actif
                
                $orders = session('orders');
                $orderData = session('order_data');
                
                // === VÉRIFICATIONS DE CRÉDIT ACTIF ===

                    $user = $request->user();
                    $currentOrderAmount = $orders['totalPrice'];

                    // 1ère vérification : L'utilisateur a-t-il une crédit actif suffisante ?
                    if ($user->caution_balance < $currentOrderAmount) {
                        return redirect()->back()->with('error', 'Crédit actif insuffisant. Veuillez recharger votre crédit actif, si votre première commande veillez payer avec la méthode MTN Mobile Money afin d\'activer votre crédit actif.');
                    }

                    // 2ème vérification : Vérifier les commandes en cours non payées // Toutes les commandes non payées (pending, en cours)
                    $unpaidOrdersSum = (int) get_totalAmountDue()['unpaidOrders'];

                    // Retirer le montant due au crédit actif actuelle
                    $reste = $user->caution_balance - $unpaidOrdersSum;
                
                // === FIN DES VÉRIFICATIONS ===
                
                // Si le reste suffit pour la nouvelle commande
                if ($reste >= $currentOrderAmount) {

                    // Récupérer le nombre de jour que compte le mois
                    $daysInMonth = (int) getDateTime()->daysInMonth;

                    // Génération du token stylisé au format ORD-MM-YYYY-xxxxxxx
                    $token = generateToken("ORD");
                    // Vérifier l'unicité du token
                    while(Order::where('token', $token)->exists()) {
                        $token = generateToken("ORD");
                    }

                    $order = Order::create([
                        'pack_id' => $orders['pack']['id'],
                        'user_id' => $request->user()->id,
                        'fullname' => $orderData['fullname'],
                        'email' => $orderData['email'],
                        'notes' => $orderData['notes'],


                        'is_customized' => ($orders['is_customized'] ? $orders['is_customized'] : false),
                        'order_contents' => serialize($orders['products']), // Stocker les infos des produits, état actuel des produits lors de l'achat
                        'phone' => $orderData['phone'],

                        'amount_total' => $orders['totalPrice'], // Le cout total de la commande.
                        'amount_paid' => $orders['totalPrice'], // Montant déjà payé
                        
                        'payment_status' => 'paid', // En attente, En cours, Payé, En retard, (Annulé, impossible d'annuler un paiement)
                        'statut' => 'success',
                        
                        'due_date' => getDateTime()->addDays($daysInMonth)->toDateString(), // Date limite de paiement

                        'paid_at' => getDateTime(), // Date de paiement complet (si applicable)
                        'token' => $token,
                        
                        'other_info' => serialize($orders['pack']),  // Stocker les infos du pack, état actuel du pack lors de l'achat

                        'created_at' => getDateTime(),
                        'updated_at' => getDateTime(),
                    ]);

                    // Fonction qui permet d'enrégistrer la 1er livraison d'un client PaymentController 
                    $firstOrderDeliverie = get_firstOrderDeliverie($order, $orders);

                    // Après tout traitement vérifié maintenant si une date de livraison est définie par le client, si oui, ont modifie le $firstOrderDeliverie 
                    if($orders['delivery_date_option'] === 'custom' && !empty($orders['custom_delivery_date'])){

                        // Récupération du district pour le coût
                        $district = District::where('is_active', true)->findOrFail($orders['district_id']);

                        // Récupérer le 1er OrderDeliverie lié à cette commande
                        $orderDeliverie = $firstOrderDeliverie;
                        
                        // Mise à jour de la livraison
                        $orderDeliverie->update([
                            'delivery_date' => $orders['custom_delivery_date'],
                            'delivery_type' => 'home',
                            'delivery_address' => $orders['delivery_address'],
                            'delivery_amount' => $district->delivery_amount,
                            'other_info' => serialize($district->toArray()),
                            'updated_at' => getDateTime()
                        ]);
                        
                    }

                    // Enregistrer la transaction de paiement via caution/crédit actif
                    do { $token = Str::random(10);
                    } while (Transaction::where('token', $token)->exists());

                    Transaction::create([
                        'user_id' => $order->user->id,
                        'payment_method_id' => $paymentMethod->id, // Caution / crédit actif
                        'order_id' => $order->id,
                        'transaction_id' => null,
                        'transaction_status' => 'success',
                        'transaction_type' => 'manuel',
                        'amount' => $order->amount_total,
                        'transaction_number' => null,
                        'etat' => true,
                        'token' => $token,
                        'created_at' => getDateTime(),
                        'updated_at' => getDateTime(),
                    ]);

                    // Défalquer le montant de la commande du crédit actif de l'utilisateur
                    $user->decrement('caution_balance', $orders['totalPrice']);
                    $user->updated_at = getDateTime();
                    $user->save();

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

                    // Supprimer tout session(orders) qui aurait pu etre créer 
                    session()->forget('orders');

                    // Supprimer session(order_data) 
                    session()->forget('order_data');

                    return redirect()->route('mobile.dashboard.orders.show', $order->token)->with('success', "Commande éffectué avec succès");
                    
                }else{
                    $remainingCapacity = $user->caution_balance - $unpaidOrdersSum;
                    return redirect()->back()->with('warning', "Vous avez {$unpaidOrdersSum} FCFA en commandes non payées. Votre capacité restante est de {$remainingCapacity} FCFA, mais cette commande coûte {$currentOrderAmount} FCFA. Veuillez compléter votre crédit actif ou payer vos commandes en cours.");
                }

















            }else{
                return redirect()->back()->with('error', 'Méthode de paiement non prise en charge pour ce type de paiement.');
            }

        return redirect()->back()->with('success', 'Le paiement a été initié avec succès. Suivez les instructions sur votre téléphone pour compléter le paiement.');

    }

    public function mobile_orders_checkMtn($token)
    {
        // Utilisateur authentifié
        $user = getUserAuth();

        // Récupérer la commande depuis la session
        $order = session('pending_order');

        if(!$order){
            return redirect()->route('mobile.packs.index')->with('error', 'Aucune commande en cours. Veuillez choisir un pack.');
        }

        // Si la commande a déjà été payée
        if ($order->payment_status === 'paid') {
            return redirect()->route('mobile.dashboard.orders.index')->with('info', 'Cette commande a déjà été payée.');
        }

        // Si la commande n'est pas en attente, rediriger vers la page de choix des packs
        // Si la commande n'est pas pour l'utilisateur connecté, rediriger vers la page de choix des packs
        if ($order->payment_status !== 'pending' || $order->user_id !== getUserAuth()->id) {

            // supprimer les sessions   
            session()->forget('pending_order');
            session()->forget('pending_transaction');
            session()->forget('session_payment');
            session()->forget('orders');
            session()->forget('order_data');

            return redirect()->route('mobile.packs.index')->with('error', 'Cette commande n\'est pas en attente ou ne vous appartient pas.');
        }  

        // Vérifier si la commande à été généréer il y a moins d'une heure
        $createdAt = Carbon::parse($order->created_at);
        $now = getDateTime();
        $diffInMinutes = $now->diffInMinutes($createdAt);

        // Vérifier si le created_at de la commande est inférieur à 1 heure
        if ($diffInMinutes < 60) {

            // La commande a été créée il y a moins d'une heure

            // Récupérer la transaction qui est dans la session
            $transaction = session('pending_transaction');

            if (!$transaction) {

                // supprimer les sessions   
                session()->forget('pending_order');
                session()->forget('pending_transaction');
                session()->forget('session_payment');
                session()->forget('orders');
                session()->forget('order_data');

                return redirect()->route('mobile.packs.index')->with('error', 'Aucune transaction trouvée pour cette commande. Veuillez réessayer le paiement.');
            }

            if($transaction->transaction_status === 'SUCCESSFUL'){

                // supprimer les sessions   
                session()->forget('pending_order');
                session()->forget('pending_transaction');
                session()->forget('session_payment');
                session()->forget('orders');
                session()->forget('order_data');

                return redirect()->route('mobile.dashboard.orders.index')->with('info', 'Le paiement de cette commande a déjà été confirmé.');
            }

            // Si la transaction n'est pas en attente, rediriger vers la page de choix des packs
            if ($transaction->transaction_status !== 'pending') {

                // supprimer les sessions   
                session()->forget('pending_order');
                session()->forget('pending_transaction');
                session()->forget('session_payment');
                session()->forget('orders');
                session()->forget('order_data');

                return redirect()->route('mobile.packs.index')->with('error', 'Le statut de la transaction n\'est pas en attente.');
            }

            $check = checkMtnPaiement($token);
            
            // // PAIEMENT RÉUSSI
            if ($check->status == 'SUCCESSFUL') {

                // Enregistrer officiellement la commande et la transaction
                $order->save();

                // Paiement réussi
                // Mettre à jour le montant payé de la commande
                $newPaidAmount = (int) $check->amount;
                $totalAmount = (int) $order->amount_total;

                // si le paiement de la commande est complet

                    $order->update([
                        'payment_status' => 'pending',
                        'statut' => 'success',
                        'updated_at' => getDateTime(), 
                    ]);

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
                    'type' => 'caution',
                    'reason' => $check->reason ?? null,
                    'user_id' => getUserAuth()->id,
                    'created_at' => getDateTime(),
                    'updated_at' => getDateTime(),
                ]);

                // Créer un dépôt en attente en base de données
                $uuidString = $token; // Utiliser l'UUID de la transaction MTN
                // Il est important de récupérer le token de la transaction MTN avant de la créer car une fois créer de nouveau le token sera perdu

                // Génération d'un token unique pour cette transaction
                $token = Str::random(10);
                while(Deposit::where('token', $token)->exists()) {
                    $token = Str::random(10);
                }

                $deposit = Deposit::create([
                    'transaction_id' => $uuidString, // ID de la transaction MTN
                    'transaction_status' => $check->status, // Status en attente
                    'amount' => $check->amount,
                    'destination' => 'caution',
                    'number_phone' => $check->payer->partyId, // Numéro de téléphone du payeur
                    'user_id' => $user->id,
                    'payment_method_id' => 3, // MTN Mobile Money
                    'token' => $token,
                    'created_at' => getDateTime(),
                    'updated_at' => getDateTime(),
                ]);

                // Ajouter le montant payé au crédit actif du client
                $user = $order->user;
                $user->increment('caution_balance', $newPaidAmount);
                $user->updated_at = getDateTime();
                $user->save();

                // Générer les commandes de livraisons si ce n'est pas déjà fait
                $orders = session('orders');

                // Fonction qui permet d'enrégistrer la 1er livraison d'un client PaymentController 
                $firstOrderDeliverie = get_firstOrderDeliverie($order, $orders);

                // Fonction qui permet d'enrégistrer la 2eme livraison d'un client PaymentController
                // $secondOrderDeliverie = get_secondOrderDeliverie($order, $orders);

                // Après tout traitement vérifié maintenant si une date de livraison est définie par le client, si oui, ont modifie le $firstOrderDeliverie 
                if($orders['delivery_date_option'] === 'custom' && !empty($orders['custom_delivery_date'])){

                    // Récupération du district pour le coût
                    $district = District::where('is_active', true)->findOrFail($orders['district_id']);

                    // Récupérer le 1er OrderDeliverie lié à cette commande
                    $orderDeliverie = $firstOrderDeliverie;
                    
                    // Mise à jour de la livraison
                    $orderDeliverie->update([
                        'delivery_date' => $orders['custom_delivery_date'],
                        'delivery_type' => 'home',
                        'delivery_address' => $orders['delivery_address'],
                        'delivery_amount' => $district->delivery_amount,
                        'other_info' => serialize($district->toArray()),
                        'updated_at' => getDateTime()
                    ]);
                    
                }

                // Supprimer toute session existante de ''session_payment''
                session()->forget('session_payment');

                // Supprimer tout session(orders) qui aurait pu etre créer 
                session()->forget('orders');

                // Supprimer session(order_data) 
                session()->forget('order_data');

                // Supprimer session(pending_order)
                session()->forget('pending_order');

                // Supprimer session(pending_transaction)
                session()->forget('pending_transaction');

                // Rediriger l'utilisateur avec un message de succès
                return redirect()->route('mobile.dashboard.orders.show', $order->token)->with('success', 'Paiement confirmé avec succès ! Merci pour votre commande.');

            } else if($check->status == 'PENDING') { // PAIEMENT EN ATTENTE 

                return redirect()->back()->with('info', 'Le paiement est toujours en cours de traitement. Veuillez patienter et vérifier à nouveau dans quelques instants.');

            } else if($check->status == 'FAILED') { // PAIEMENT ÉCHOUÉ

                // Enregistrer les détails du callback dans la base de données
                $callBack = CallBack::create([
                    'financialTransactionId' => $check->financialTransactionId ?? null,
                    'externalId' => $check->externalId ?? null,
                    'amount' => $check->amount ?? 0,
                    'currency' => $check->currency ?? 'XOF',
                    'payer' => json_encode($check->payer ?? []),
                    'payerMessage' => $check->payerMessage ?? '',
                    'payeeNote' => $check->payeeNote ?? '',   
                    'status' => $check->status,
                    'reason' => $check->reason ?? 'UNKNOWN',
                    'type' => 'caution',
                    'user_id' => getUserAuth()->id,
                    'created_at' => getDateTime(),
                    'updated_at' => getDateTime(),
                ]);

                // Supprimer la commande car le paiement a échoué
                $order->delete();

                // Supprimer la session de paiement
                session()->forget('session_payment');

                // Supprimer tout session(orders) qui aurait pu etre créer 
                session()->forget('orders');

                // Supprimer session(order_data) 
                session()->forget('order_data');

                if(isset($check->reason) && $check->reason === 'LOW_BALANCE_OR_PAYEE_LIMIT_REACHED_OR_NOT_ALLOWED') {
                    $message = ' Raison: fonds insuffisants ou limite du bénéficiaire atteinte ou non autorisé.';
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

                return redirect()->route('mobile.packs.index')->with('error', 'Le paiement a échoué ou a été annulé. Veuillez réessayer.' . $message);
                
            }
            
        } else {

            // supprimer les sessions   
            session()->forget('pending_order');
            session()->forget('pending_transaction');
            session()->forget('session_payment');
            session()->forget('orders');
            session()->forget('order_data');

            // La commande a été créée il y a plus d'une heure
            return redirect()->route('mobile.packs.index')->with('error', 'Le délai pour effectuer le paiement de cette commande est expiré. Veuillez passer une nouvelle commande.');

        }
    }

}


