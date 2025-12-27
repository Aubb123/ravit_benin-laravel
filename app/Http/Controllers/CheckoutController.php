<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\FreeDeliveryDay;

class CheckoutController extends Controller
{
    public function mobile_checkout_index(): View
    {  
        $orders = session('orders', []);
        $order_data = session('order_data', []);

        // Vérifier si les données essentielles existent
        if (empty($orders) && empty($order_data)) {
            return abort(404);
        }

        // Fusionner seulement si order_data existe
        if (!empty($order_data)) {
            $orders = array_merge($orders, $order_data);
            
            // Sauvegarder et nettoyer order_data pour éviter les doublons
            session(['orders' => $orders]);
            session()->forget('order_data');
        }

        // Fonction qui récupérer les différents jours de livraison gratuit
        $free_delivery_day = getNextFreeDeliveryDates(getDateTime());

        // Vérifié si c'est la première commande de l'utilisateur
        $user = auth()->user();
        if($user){
            $first_order = $user->orders()->count() === 0;

            if($first_order){
                // Rrdiriger vers une page spéciale pour la première commande
                return view('mobile/pages/checkout/first_order', compact('orders', 'free_delivery_day'));
            }else{
                return view('mobile/pages/checkout/index', compact('orders', 'free_delivery_day'));
            }
        }

    }
}
