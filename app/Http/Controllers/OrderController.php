<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Income;
use App\Models\District;
use Illuminate\View\View;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function mobile_orders_index(): View|RedirectResponse
    {
        $orders = session('orders');

        if($orders){

            // Fonction qui récupérer les différents jours de livraison gratuit
            $free_delivery_day = getNextFreeDeliveryDates(getDateTime());

            if($free_delivery_day){

                $districts = District::where('is_active', true)->get();
                return view('mobile/pages/orders/index', compact('orders', 'free_delivery_day', 'districts'));

            }else{
                return redirect()->back()->with('error', 'Une erreur s\'est produite');
            }
        }else{
                return redirect()->route('mobile.packs.index')->with('error', 'Une erreur s\'est produite...');
        }

    }

    public function mobile_orders_store(Request $request): RedirectResponse
    {

        // Supprimer tout session(order_data) qui aurait pu etre créer 
        session()->forget('order_data');

        // Validation des données
        $validatedData = $request->validate([
            'delivery_type' => ['required', 'string', 'in:pickup,home'],
            'district_id' => ['nullable', 'string', 'max:255', 'exists:districts,id'],
            'delivery_address' => ['nullable', 'string', 'max:5000'],
            'delivery_date_option' => ['nullable', 'string', 'in:regular,custom'],
            'custom_delivery_date' => ['nullable', 'date', 'after:' . getDateTime()->addDay()->format('Y-m-d')],  // Si l'utilisateur choisit une date personnalisée, elle doit etre minimum après demain
        ], [
            'custom_delivery_date.nullable' => 'La date de livraison est facultative.',
            'custom_delivery_date.date' => 'La date de livraison doit être une date valide.',
            'custom_delivery_date.after' => 'La date de livraison doit être au minimum après-demain pour permettre la préparation de vos produits',
        ]);
        
        // Récupérer le nombre de jour que compte le mois
        $daysInMonth = (int) getDateTime()->daysInMonth;

        // Si le type de livraison est à domicile, le district et l'adresse de livraison sont obligatoires
        if($validatedData['delivery_type'] === 'home'){
            if(empty($validatedData['district_id']) || empty($validatedData['delivery_address'])){
                return redirect()->back()->withInput()->withErrors(['district_id' => 'Le district et l\'adresse de livraison sont obligatoires pour la livraison à domicile.']);
            }
        }   
        
        if($validatedData['delivery_date_option'] === 'custom') {
            
            //Formaté la date sélectionner
            $selectedDate = Carbon::parse($request->custom_delivery_date);
            // Si la date sélectionne
            $dueDate = getDateTime()->addDays($daysInMonth)->toDateString();

            if(empty($validatedData['custom_delivery_date'])){
                return redirect()->back()->withInput()->withErrors(['custom_delivery_date' => 'La date de livraison personnalisée est obligatoire si vous choisissez cette option.']);
            }

            // Vérification que la date choisie ne soit pas déjà passée
            $currentDate = getDateTime()->startOfDay();
            if ($selectedDate->lessThan($currentDate)) {
                return redirect()->back()->withInput()->withErrors(['custom_delivery_date' => 'La date de livraison personnalisée ne peut pas être dans le passé.']);
            }

            if($selectedDate->isAfter($dueDate)){
                return redirect()->back()->withInput()->withErrors(['custom_delivery_date' => 'La date de livraison personnalisée ne peut pas dépasser ' . $daysInMonth . ' jours à partir d\'aujourd\'hui.']);
            }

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

        }

        // Stocker en session
        $request->session()->put('order_data', $validatedData);

        return redirect()->route('mobile.checkout.index');

    }

    public function mobile_orders_callback(Request $request, $token)
    {
        // Récupérer la commande en attente
        $order = Order::where('token', $token)->where('payment_status', 'pending')->firstOrFail();
        $transactionOrder = Transaction::where('order_id', $order->id)->where('etat', false)->firstOrFail();

        try {
            
            // Configuration FedaPay
            \FedaPay\FedaPay::setApiKey(fedaApiConfig()['secretKey']);
            \FedaPay\FedaPay::setEnvironment(fedaApiConfig()['environment']);
        
            // Récupérer la transaction depuis FedaPay
            $transaction = \FedaPay\Transaction::retrieve($transactionOrder->transaction_id);

            // Mettre à jour le statut selon la réponse FedaPay
            if ($transaction->status === 'approved') {
                // Paiement réussi
                $transactionOrder->update([
                    'transaction_status' => 'approved',
                    'transaction_type' => 'manuel',
                    'etat' => true,
                    'updated_at' => getDateTime(),
                ]);

                $order->update([
                    'payment_status' => 'paid',
                    'statut' => 'success',
                    'paid_at' => getDateTime(), // Date de paiement complet (si applicable)
                    'updated_at' => getDateTime(),
                ]);

                // Session 'orders' qui garde le pack commander, les produits commandés, totalPrice, is_customized, delivery_type, district_id et delivery_address
                $orders = session('orders');

                // Créer les deux livraisons de la commande
                // Fonction qui permet d'enrégistrer la 1er livraison d'un client PaymentController 
                $firstOrderDeliverie = get_firstOrderDeliverie($order, $orders);

                // Fonction qui permet d'enrégistrer la 2eme livraison d'un client PaymentController
                $secondOrderDeliverie = get_secondOrderDeliverie($order, $orders);

                // si le paiement de la commande est complet
                if ($order->payment_status === 'paid' && $order->statut === 'success' && $order->amount_paid >= $order->amount_total) {

                    // si l'acheteur a un parrain
                    if ($order->user->referrer) {

                        // Ajouter le montant à la commission du parrain
                        $order->user->referrer->increment('balance', $order->amount_total * 0.005); // 0,5% de commission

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

                // Supprimer les sessions
                // Supprimer tout session(orders) qui aurait pu etre créer et Supprimer session(order_data) 
                session()->forget('orders');
                session()->forget('order_data');

                return redirect()->route('mobile.dashboard.orders.show', $order->token)->with('success', 'Paiement effectué avec succès ! Votre commande a été enregistrée avec succès.');

            } else {
                // Paiement échoué ou annulé
                $transactionOrder->update([
                    'transaction_status' => 'failure',
                    'transaction_type' => 'manuel',
                    'etat' => false,
                    'updated_at' => getDateTime(),
                ]);

                $order->update([
                    'payment_status' => 'cancelled',
                    'statut' => 'failure',
                    'paid_at' => null, // Date de paiement complet (si applicable)
                    'updated_at' => getDateTime(),
                ]);

                // Supprimer tout ce qui est associé à la commande
                $order->transactions()->delete();
                $order->orderDeliveries()->delete();
                $order->incomes()->delete();
                $order->orderCanceled()->delete();
                $order->delete();

                // Supprimer les sessions
                // Supprimer tout session(orders) qui aurait pu etre créer et Supprimer session(order_data) 
                session()->forget('orders');
                session()->forget('order_data');

                return redirect()->route('mobile.dashboard.orders.index')->with('error', 'Le paiement a échoué ou a été annulé. Veuillez réessayer.');
            }

        } catch (Exception $e) {
            // Gérer les erreurs
            Log::error('Erreur callback FedaPay: ' . $e->getMessage());
            
            return redirect()->route('mobile.dashboard.orders.index')->with('error', 'Une erreur est survenue lors du traitement de votre paiement.');
        }

    }
}
