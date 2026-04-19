<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\Income;
use Illuminate\Support\Str;

class CheckExpiredOrders
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        // Si l'utilisateur connecté est un administrateur
        if ($user && $user->role_id == 1) {
            $currentDate = getDateTime();
            $orders = Order::whereIn('payment_status', ['pending', 'in_progress'])->where('due_date', '<=', $currentDate)->get();
    
            if($orders->count() > 0){
    
                foreach ($orders as $order) {
                    if ($order->payment_status == 'paid' || $order->payment_status == 'cancelled') {
                        continue;
                    }
    
                     // Calculer le reste à payer
                    $remainingAmount = $order->payment_status == 'in_progress' ? $order->amount_total - $order->amount_paid : $order->amount_total;

                    // Vérifié si le crédit actif du client est suffisante
                    // Calcule du reste du crédit actif
                    $remainingCaution = $order->user->caution_balance - $remainingAmount;
                    if ($remainingCaution < 0) {
                        // Si le crédit actif est insuffisant, on peut choisir de ne pas procéder
                        // Logique pour gérer les comptes bloqués

                        // Si le compte est actif
                        if ($order->user->etat == true) {
                            // Bloquer temporairement le compte de l'utilisateur
                            $order->user->etat = false;
                            $order->user->updated_at = getDateTime();
                            $order->user->save();
    
                            // Logique pour gérer les comptes bloqués
                            // BlockedUser::create([
                            //     'user_id' => $order->user->id,
                            //     'reason' => 'Solde du crédit actif insuffisant',
                            //     'created_at' => getDateTime(),
                            //     'updated_at' => getDateTime(),
                            // ]);

                            continue;
                        }


                    }

                    do { $token = Str::random(10);
                    } while (Transaction::where('token', $token)->exists());
    
                    Transaction::create([
                        'user_id' => $order->user->id,
                        'payment_method_id' => 1, // crédit actif
                        'order_id' => $order->id,
                        'transaction_id' => null,
                        'transaction_status' => null,
                        'transaction_type' => 'automatique',
                        'amount' => $remainingAmount,
                        'transaction_number' => null,
                        'etat' => true,
                        'token' => $token,
                        'created_at' => getDateTime(),
                        'updated_at' => getDateTime(),
                    ]);
    
                    // Mettre à jour le montant payé de la commande
                    $newPaidAmount = $remainingAmount + $order->amount_paid;
                    $order->update([
                        'amount_paid' => $newPaidAmount,
                        'payment_status' => $newPaidAmount >= $order->amount_total ? 'paid' : 'in_progress',
                        'paid_at' => $newPaidAmount >= $order->amount_total ? getDateTime() : null,
                        'updated_at' => getDateTime(),
                    ]);
    
                    // si le paiement de la commande est complet et si l'acheteur a un parrain
                    if ($newPaidAmount >= $order->amount_total && $order->user->referrer) {
                        // Ajouter le montant à la commission du parrain
                        $order->user->referrer->increment('balance', $order->amount_total * 0.005); // 0,5% de commission
                        // Logique pour gérer les commissions des parrains
                        Income::create([
                            'parrain_id' => $order->user->referrer->id, // Id du parrain
                            'order_id' => $order->id,
                            'user_id' => $order->user->id, // Client qui a été parainé
                            'earnings' => $order->amount_total * 0.005, // Exemple :  0,5% de commission
                            'statut' => true,
                            'created_at' => getDateTime(),
                            'updated_at' => getDateTime(),
                        ]);
                    }
    
                    // Défalquer le montant de la commande de la crédit actif de l'utilisateur
                    $orderUser = $order->user;
                    if ($orderUser) {
                        // Défalquer le montant de la commande de la crédit actif de l'utilisateur
                        $orderUser->caution_balance -= $remainingAmount;
                        $orderUser->updated_at = getDateTime();
                        $orderUser->save();
    
                        // Vérifier si le montant restant est positif
                        if ($orderUser->caution_balance < 0) {            
                            // Logique pour gérer les comptes bloqués
                            // Bloquer temporairement le compte de l'utilisateur
                            $orderUser->etat = false;
                            $orderUser->updated_at = getDateTime();
                            $orderUser->save();
    
                            // Logique pour gérer les comptes bloqués
                            // BlockedUser::create([
                            //     'user_id' => $orderUser->id,
                            //     'reason' => 'Solde du crédit actif insuffisant',
                            //     'created_at' => getDateTime(),
                            //     'updated_at' => getDateTime(),
                            // ]);
                        }
                    }
                }
    
            }
        }

        return $next($request);
    }
}
