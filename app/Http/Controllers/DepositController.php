<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Deposit;
use App\Models\CallBack;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;

class DepositController extends Controller
{
    // Fonction de gestion de solde ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Fonction de gestion de solde ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Fonction de gestion de solde ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Fonction de gestion de solde ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Fonction de gestion de solde ///////////////////////////////
   
    public function mobile_deposits_pay_index(): View
    {
        $deposits = Deposit::orderBy('id', 'DESC')->where('destination', 'pay')->get();
        return view('mobile/pages/dashboard/gestions/pay/deposits/index', compact('deposits'));
    }

    public function mobile_deposits_pay_show($token): View
    {
        $deposit = Deposit::where('token', $token)->firstOrFail();
        
        return view('mobile/pages/dashboard/gestions/pay/deposits/show', compact('deposit'));
    }

    // Fonction de gestion de caution/crédit actif ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Fonction de gestion de caution/crédit actif ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Fonction de gestion de caution/crédit actif ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Fonction de gestion de caution/crédit actif ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Fonction de gestion de caution/crédit actif ///////////////////////////////
   
    public function mobile_deposits_guarantee_index(): View
    {
        $deposits = Deposit::orderBy('id', 'DESC')->where('destination', 'caution')->get();
        return view('mobile/pages/dashboard/gestions/guarantee/deposits/index', compact('deposits'));
    }

    public function mobile_deposits_guarantee_create(): View
    {
        // Ignore les deux premiers résultats
        $paymentMethods = PaymentMethod::where('is_active', true)->orderBy('id', 'ASC')->get()->skip(2); // Ignore les deux premiers résultats

        return view('mobile/pages/dashboard/gestions/guarantee/deposits/create', compact('paymentMethods'));
    }

    public function mobile_deposits_guarantee_store(Request $request): RedirectResponse
    {

        $validatedData = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'number_phone' => ['required', 'string', 'regex:/^\+2290\d{9}$/', 'max:20'],
            'paymentMethodToken' => ['required', 'string', 'max:10', 'exists:payment_methods,token'],
        ], [
            'number_phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
        ]);

        //Récupérer la méthode de paiement grace a son token
        $paymentMethod = PaymentMethod::orderBy('id', 'ASC')->where('is_active', true)->where('token', $validatedData['paymentMethodToken'])->firstOrFail();

        // Génération d'un token unique pour cette transaction
        $token = Str::random(10);
        while(Deposit::where('token', $token)->exists()) {
            $token = Str::random(10);
        }

        // Fédapay
        if($paymentMethod->id == 4){
            try {

                // Fonction de paiement
                $description = 'Dépôt de crédit actif par ' . getUserAuth()->fullname . ' - Deposit_Token: ' . $token;
                $callbackUrl = route('mobile.deposits.guarantee.callback', ['token' => $token]);
                $data = getPayment($validatedData, $description, $callbackUrl);

                // Créer un dépôt en attente en base de données
                Deposit::create([
                    'transaction_id' => $data['transaction_id'], // ID de la transaction FedaPay
                    'transaction_status' => 'pending', // Status en attente
                    'amount' => $validatedData['amount'],
                    'destination' => 'caution/crédit actif',
                    'number_phone' => $validatedData['number_phone'],
                    'user_id' => $request->user()->id,
                    'payment_method_id' => $paymentMethod->id,
                    'token' => $token,
                    'created_at' => getDateTime(),
                    'updated_at' => getDateTime(),
                ]);

                return redirect($data['paymentToken']->url);

            } catch (\FedaPay\Error\ApiConnectionError $e) {
                return redirect()->back()->with('error', 'Erreur de connexion à l\'API : ' . $e->getMessage());

            } catch (\FedaPay\Error\InvalidRequestError $e) {
                return redirect()->back()->with('error', 'Erreur de requête invalide : ' . $e->getMessage());

            } catch (\FedaPay\Error\ApiError $e) {
                return redirect()->back()->with('error', 'Erreur API : ' . $e->getMessage());

            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Erreur inconnue : ' . $e->getMessage());
            } 

        }else{

            // MTN Mobile Money
            if($paymentMethod->id == 3){

                // Enlever + devant le numéro de téléphone // Exemple: +2290100000000 => 2290100000000
                $cleanPhone = ltrim($validatedData['number_phone'], '+');
                // $description = 'Dépôt de crédit actif par ' . getUserAuth()->fullname . ' - Deposit_Token: ' . $token;
                $description = 'Dépôt Deposit_Token: ' . $token; 

                $transid = mtnBeninCharge($cleanPhone, $validatedData['amount'], $description, 'XOF');

                // Vérifier le statut de la transaction
                if($transid['status'] == 202 && $transid['valider'] == true) {

                    // Convertir l'UUID en string
                    $uuidString = $transid['uuid']->toString();

                    // Créer un dépôt en attente en base de données
                    $deposit = Deposit::create([
                        'transaction_id' => $uuidString, // ID de la transaction MTN
                        'transaction_status' => 'pending', // Status en attente
                        'amount' => $validatedData['amount'],
                        'destination' => 'caution',
                        'number_phone' => $validatedData['number_phone'],
                        'user_id' => $request->user()->id,
                        'payment_method_id' => $paymentMethod->id,
                        'token' => $token,
                        'created_at' => getDateTime(),
                        'updated_at' => getDateTime(),
                    ]);

                    // Avant de créer la session ''session_payment'', supprimer toute session existante de ''session_payment''
                    session()->forget('session_payment');

                    // Créer une session
                    session()->put('session_payment', [
                        'amount' => $validatedData['amount'],
                        'phone' => $validatedData['number_phone'],
                        'description' => $description,
                        'uuidString' => $uuidString,
                        'deposit_token' => $deposit->token,
                        'status' => true
                    ]);

                    // Récupérer les informations de paiement
                    $session_payment = session()->get('session_payment');

                    return redirect()->back()->with('info', 'Paiement initié : ' . $session_payment['description'] . ' Veuillez confirmer sur votre téléphone le paiement de ' . $session_payment['amount'] . ' FCFA.');

                } else {
                    return redirect()->back()->with('error', 'Erreur lors de l\'initiation du paiement MTN. Veuillez réessayer.');
                }
            }

        }

        return redirect()->back();
    }

    public function mobile_deposits_guarantee_callback(Request $request, $token)
    {
        try {
            
            // Configuration FedaPay
            \FedaPay\FedaPay::setApiKey(fedaApiConfig()['secretKey']);
            \FedaPay\FedaPay::setEnvironment(fedaApiConfig()['environment']);

            // Récupérer le dépôt en attente
            $deposit = Deposit::where('token', $token)->where('transaction_status', 'pending')->firstOrFail();

            // Récupérer la transaction depuis FedaPay
            $transaction = \FedaPay\Transaction::retrieve($deposit->transaction_id);

            // Mettre à jour le statut selon la réponse FedaPay
            if ($transaction->status === 'approved') {

                // Paiement réussi
                $deposit->update([
                    'transaction_status' => 'approved',
                    'updated_at' => getDateTime(),
                ]);

                // Mettre à jour le solde de l'utilisateur
                $user = User::findOrFail($deposit->user_id);
                $user->update([
                    'caution_balance' => $user->caution_balance + $deposit->amount,
                    'updated_at' => getDateTime(),
                ]);

                return redirect()->route('mobile.deposits.guarantee.show', $deposit->token)->with('success', 'Paiement effectué avec succès ! Votre crédit actif a été créditée.');

            } else {
                // Paiement échoué ou annulé
                $deposit->update([
                    'transaction_status' => $transaction->status,
                    'updated_at' => getDateTime(),
                ]);

                return redirect()->route('mobile.deposits.guarantee.create')->with('error', 'Le paiement a échoué ou a été annulé. Veuillez réessayer.');
            }

        } catch (Exception $e) {
            // Gérer les erreurs
            // Log::error('Erreur callback FedaPay: ' . $e->getMessage());
            
            return redirect()->route('mobile.deposits.guarantee.create')->with('error', 'Une erreur est survenue lors du traitement de votre paiement.');
        }
    }

    public function mobile_deposits_checkMtn(Request $request, $token)
    {
        // Utilisateur authentifié
        $user = getUserAuth();

        // Récupérer le dépôt en attente
        $deposit = Deposit::where('token', $token)->where('transaction_status', 'pending')->where('user_id', $user->id)->firstOrFail();

        $check = checkMtnPaiement($deposit->transaction_id);

        // dd($check);

        // PAIEMENT RÉUSSI
        if ($check->status == 'SUCCESSFUL') {
            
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

            // Paiement réussi
            $deposit->update([
                'transaction_status' => $check->status,
                'updated_at' => getDateTime(),
            ]);

            // Mettre à jour le solde de l'utilisateur
            $user = User::findOrFail($deposit->user_id);
            $user->update([
                'caution_balance' => $user->caution_balance + $deposit->amount,
                'updated_at' => getDateTime(),
            ]);

            // Supprimer toute session existante de ''session_payment''
            session()->forget('session_payment');

            return redirect()->route('mobile.deposits.guarantee.show', $deposit->token)->with('success', 'Paiement confirmé avec succès ! Votre crédit actif a été créditée.');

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

            // Paiement échoué ou annulé
            $deposit->update([
                'transaction_status' => $check->status,
                'updated_at' => getDateTime(),
            ]);

            // Supprimer toute session existante de ''session_payment''
            session()->forget('session_payment');

            if(isset($check->reason) && $check->reason === 'LOW_BALANCE_OR_PAYEE_LIMIT_REACHED_OR_NOT_ALLOWED') {
                $message = ' Raison: fonds insuffisants ou limite du bénéficiaire atteinte ou non autorisé.';
            } 
            if(isset($check->reason) && $check->reason === 'COULD_NOT_PERFORM_TRANSACTION') {
                $message = ' Raison: la transaction a été rejetée par le payeur.';
            }
            if(!isset($check->reason)) {
                $message = '';
            }

            return redirect()->route('mobile.deposits.guarantee.show', $deposit->token)->with('error', 'Le paiement a échoué ou a été annulé. Veuillez réessayer.' . $message);
            
        }
    }

    public function mobile_cancel_deposit_mtn(){
    
        // Avant de créer la session ''session_payment'', supprimer toute session existante de ''session_payment''
        session()->forget('session_payment');

        // Récupérer les informations de paiement
        $session_payment = session()->get('session_payment');

        return redirect()->back()->with('error', 'Paiement annulé');

    }

    public function mobile_deposits_guarantee_show($token): View
    {
        $deposit = Deposit::where('token', $token)->firstOrFail();
        
        return view('mobile/pages/dashboard/gestions/guarantee/deposits/show', compact('deposit'));
    }
}
