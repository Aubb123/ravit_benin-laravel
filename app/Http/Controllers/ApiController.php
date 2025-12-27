<?php

namespace App\Http\Controllers;

use App\Models\CallBack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApiController extends Controller
{
  
    public function payement(Request $request){
        
        $data = $request->all();
        try {
            //$transid = FunctionTools::mtnBeninDebus("10",'XOF',uniqid(),'22966522645','AXE CHANGE PAIEMENT');
            $transid = mtnBeninCharge("2290157300300",'1','Paiement','XOF');

            return response($transid,200);

        }catch (\Exception $exception){
            //TODO Envoyer un mail et enregistrer l'exception
            return $exception;
        }
    }

    public function callback(Request $request){
        
        $datas = $request->all();

        try {

            $callBack = CallBack::create([
                'financialTransactionId' => $request->financialTransactionId,
                'externalId' => $request->externalId,
                'amount' => $request->amount,
                'currency' => $request->currency,
                'payer' => json_encode($request->payer),
                'payeeNote' => $request->payeeNote,
                'status' => $request->status,
            ]);

            // Storage::put('example.txt', json_encode($datas));
            
        } catch (\Exception $exception){
            //Todo envoyer un mail et enregistrer l'évenement dans la base de donnée
            Storage::put('example.txt', $exception);
        }
    }

    public function checkMtn(Request $request, $uuid)
    {
        try {

            $check = checkMtnPaiement($uuid);

            dd($check, $check->financialTransactionId, $check->status, $check->amount, $check->currency, $check->payer);

            // Si check->result est true, le paiement a réussi
            if ($check->status == true) {
                // Actions à effectuer en cas de succès
            }

            // Variable pour le statut
            $status_after_payment = false;
            
            if($check->result == false){
                $status_after_payment = false; // Correction: point-virgule au lieu de virgule
            }
            
            if($check->result == true){
                $status_after_payment = true; // Correction: point-virgule au lieu de virgule
                
                // Ici tu peux ajouter des actions supplémentaires en cas de succès
                // Par exemple : mettre à jour la base de données, envoyer un email, etc.
            }

            // Retourner une réponse JSON structurée
            return response()->json([
                'success' => true,
                'result' => $check->result,
                'status_after_payment' => $status_after_payment,
                'data' => $check,
                'message' => $status_after_payment ? 'Paiement confirmé' : 'Paiement en cours'
            ], 200);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'result' => false,
                'message' => 'Données de requête invalides',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $exception) {
            // Log l'erreur
            Storage::put('mtn_check_errors.txt', date('Y-m-d H:i:s') . ' - ' . $exception->getMessage() . "\n", FILE_APPEND);
            
            // Tu peux aussi envoyer un mail ici
            // Mail::to('admin@example.com')->send(new ErrorNotification($exception));
            
            return response()->json([
                'success' => false,
                'result' => false,
                'message' => 'Erreur lors de la vérification du paiement',
                'error' => config('app.debug') ? $exception->getMessage() : 'Une erreur est survenue'
            ], 500);
        }
    }

    public function mobile_cancel_deposit(){
    
        // Avant de créer la session ''session_payment'', supprimer toute session existante de ''session_payment''
        session()->forget('session_payment');

        // Récupérer les informations de paiement
        $session_payment = session()->get('session_payment');

        return redirect()->back()->with('error', 'Paiement annulé');

    }

}