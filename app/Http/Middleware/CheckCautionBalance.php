<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCautionBalance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        // Middleware qui permet de vérifier si le crédit actif d'un utilisateur est inférieur au montant due

        // Récupérer l'utilisateur authentifié
        $user = getUserAuth();

        // Récupérer le montant du crédit actif
        $caution_balance = $user->caution_balance;

        // Récupérer le montant TOTAL à payer
        $amountDue = get_totalAmountDue()['unpaidOrders'];

            if ($caution_balance < $amountDue) {
                // Bloquer momentanément le compte de l'utilisateur
                $user->update([
                    'etat' => false,
                    'updated_at' => getDateTime(),
                ]);

                // Logique pour gérer les comptes bloqués
                // BlockedUser::create([
                //     'user_id' => $order->user->id,
                //     'reason' => 'Solde du crédit actif insuffisant',
                //     'created_at' => getDateTime(),
                //     'updated_at' => getDateTime(),
                // ]);

                return redirect()->route('account.blocked')->with('warning', "Votre compte a été momentanément bloqué en raison d'une activité suspecte détectée sur votre compte.");
            }else {
                return $next($request);
            }

    }
}
