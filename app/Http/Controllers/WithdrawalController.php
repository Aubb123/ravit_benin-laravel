<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Withdrawal;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;

class WithdrawalController extends Controller
{
    // Fonction de gestion de solde ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Fonction de gestion de solde ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Fonction de gestion de solde ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Fonction de gestion de solde ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Fonction de gestion de solde ///////////////////////////////
   
    public function mobile_withdrawals_pay_index(): View
    {
        $withdrawals = Withdrawal::orderBy('id', 'DESC')->where('from', 'pay')->get();
        return view('mobile/pages/dashboard/gestions/pay/withdrawals/index', compact('withdrawals'));
    }

    public function mobile_withdrawals_pay_create(): View
    {
        // Récupérer la méthode de paiement active (MTN Mobile Money) uniquement
        $paymentMethods = PaymentMethod::where('is_active', true)->where('id', 3)->get(); // Ignore les deux premiers résultats

        return view('mobile/pages/dashboard/gestions/pay/withdrawals/create', compact('paymentMethods'));
    }

    public function mobile_withdrawals_pay_store(Request $request): RedirectResponse
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:1000'],
            'paymentMethodToken' => ['required', 'exists:payment_methods,token'],
            'number_phone' => ['required', 'string', 'regex:/^\+2290\d{9}$/', 'max:20'],
        ], [
            'number_phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
        ]);

        //Récupérer la méthode de paiement grace a son token
        $paymentMethod = PaymentMethod::orderBy('id', 'ASC')->where('is_active', true)->where('token', $request->paymentMethodToken)->firstOrFail();

        $user = getUserAuth();

        if($user->balance >= $request->amount){

        // Vérifier si l'utilisateur a déjà des retraits en attente ou en cours de traitement
        $verification = Withdrawal::where('user_id', $user->id)->whereIn('status', ['send', 'accept'])->exists();
        if($verification){
            return redirect()->back()->with('info', 'Vous avez déjà une demande de retrait en cours de traitement. Veuillez attendre qu\'elle soit traitée avant d\'en faire une nouvelle.');
        }

            // Générer un token unique
            do {
                $token = Str::random(10);
            } while (Withdrawal::where('token', $token)->exists());

            // Créer la demande de retrait
            $withdrawal = Withdrawal::create([
                'amount' => $request->amount,
                'from' => 'pay',
                'payment_method_id' => $paymentMethod->id,
                'number_phone' => $request->number_phone,
                'user_id' => $request->user()->id,
                'status' => 'send',
                'token' => $token,
            ]);

            return redirect()->route('mobile.withdrawals.pay.index')->with('success', 'Votre demande de retrait a été envoyée avec succès.');
        
        }else{
            return redirect()->back()->with('error', "Solde insuffisant sur votre compte principal : $user->balance FCFA disponible");
        }
    }

    public function mobile_withdrawals_pay_show($token): View
    {
        $withdrawal = Withdrawal::where('token', $token)->firstOrFail();
        
        return view('mobile/pages/dashboard/gestions/pay/withdrawals/show', compact('withdrawal'));
    }

    // Fonction de gestion de caution/crédit actif ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Fonction de gestion de caution/crédit actif ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Fonction de gestion de caution/crédit actif ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Fonction de gestion de caution/crédit actif ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Fonction de gestion de caution/crédit actif ///////////////////////////////
    
    public function mobile_withdrawals_guarantee_index(): View
    {
        $withdrawals = Withdrawal::orderBy('id', 'DESC')->where('from', 'caution')->get();
        return view('mobile/pages/dashboard/gestions/guarantee/withdrawals/index', compact('withdrawals'));
    }

    public function mobile_withdrawals_guarantee_create(): View
    {
        // Ignore les deux premiers résultats
        $paymentMethods = PaymentMethod::where('id', 3)->where('is_active', true)->orderBy('id', 'ASC')->get(); // Ignore les deux premiers résultats

        return view('mobile/pages/dashboard/gestions/guarantee/withdrawals/create', compact('paymentMethods'));
    }

    public function mobile_withdrawals_guarantee_store(Request $request): RedirectResponse
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:1000'],
            'paymentMethodToken' => ['required', 'string', 'max:10', 'exists:payment_methods,token'],
            'number_phone' => ['required', 'string', 'regex:/^\+2290\d{9}$/', 'max:20'],
        ], [
            'number_phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
        ]);

        //Récupérer la méthode de paiement grace a son token
        $paymentMethod = PaymentMethod::orderBy('id', 'ASC')->where('is_active', true)->where('token', $request->paymentMethodToken)->firstOrFail();

        if($paymentMethod->id !== 3){
            return redirect()->back()->with('error', 'Méthode de paiement non autorisée.');
        }

        // Récupérer l'utilisateur connecté
        $user = getUserAuth();

        $amountToWithdraw = $request->amount; // Montant que l'utilisateur veut retirer
        $totalDue = get_totalAmountDue()['unpaidOrders']; // Montant qu'il doit
        $caution = $user->caution_balance; // Solde du crédit actif actuel

        $remainingCaution = $caution - $amountToWithdraw;

        if($caution >= $amountToWithdraw){

            if ($remainingCaution >= $totalDue) {

                // Vérifier si l'utilisateur a déjà des retraits en attente ou en cours de traitement
                $verification = Withdrawal::where('user_id', $user->id)->whereIn('status', ['send', 'accept'])->exists();
                if($verification){
                    return redirect()->back()->with('info', 'Vous avez déjà une demande de retrait en cours de traitement. Veuillez attendre qu\'elle soit traitée avant d\'en faire une nouvelle.');
                }

                // Générer un token unique
                do {
                    $token = Str::random(10);
                } while (Withdrawal::where('token', $token)->exists());

                // Créer la demande de retrait
                $withdrawal = Withdrawal::create([
                    'amount' => $amountToWithdraw,
                    'from' => 'caution',
                    'payment_method_id' => $paymentMethod->id,
                    'number_phone' => $request->number_phone,
                    'user_id' => $request->user()->id,
                    'status' => 'send',
                    'token' => $token,
                ]);

                return redirect()->route('mobile.withdrawals.guarantee.index')->with('success', 'Votre demande de retrait a été envoyée avec succès.');
            
            } else {
                return redirect()->back()->with('error', 'Retrait refusé : le crédit actif restante ne couvre plus le montant à payer.');
            }
        
        }else{
            return redirect()->back()->with('error', "Solde insuffisant sur votre crédit actif : $caution FCFA inférieur à $amountToWithdraw FCFA");
        }
    }

    public function mobile_withdrawals_guarantee_show($token): View
    {
        $withdrawal = Withdrawal::where('token', $token)->firstOrFail();
        
        return view('mobile/pages/dashboard/gestions/guarantee/withdrawals/show', compact('withdrawal'));
    }
}
