<?php

namespace App\Http\Controllers;

use App\Models\AccountDeletionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountDeletionRequestController extends Controller
{
    // Function mobile ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function mobile ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////

    public function mobile_account_deletion_request_index(): View
    {
        return view('mobile/pages/account_deletion_request/index');
    }

    public function mobile_account_deletion_request_store(Request $request): RedirectResponse
    {
        try {

            $user = $request->user();

            // Vérifier si l'utilisateur a déjà une demande en cours
            $existingRequest = AccountDeletionRequest::where('user_id', $user->id)->whereIn('status', ['pending', 'approved'])->first();

            if ($existingRequest) {
                return redirect()->back()->with('error', 'Vous avez déjà une demande de suppression de compte en cours. Veuillez attendre que votre demande actuelle soit traitée avant d’en soumettre une nouvelle.');
            }

            // Créer une nouvelle demande de suppression de compte
            $deletionRequest = AccountDeletionRequest::create([
                'user_id' => $user->id,
                'fullname' => $user->fullname,
                'email' => $user->email,
                'phone' => $user->phone ?? null,
                'status' => 'pending',
                'reason' => $request->input('reason', null),
                'created_at' => getDateTime(),  
                'updated_at' => getDateTime(),  
            ]);

            // Envoyer une notification aux admin

            return redirect()->back()->with('success', 'Votre demande de suppression de compte a été soumise avec succès. Nous traiterons votre demande dans les plus brefs délais.');

        } catch (\Exception $e) {

            \Log::error('Une erreur est survenue lors de la soumission de votre demande: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la soumission de votre demande.');
        }
    }

    public function mobile_account_deletion_request_cancel(Request $request): RedirectResponse
    {
        try {
            $user = $request->user();

            // Trouver la demande de suppression de compte en cours
            $deletionRequest = AccountDeletionRequest::where('user_id', $user->id)->whereIn('status', ['pending', 'approved'])->first();

            if (!$deletionRequest) {
                return redirect()->back()->with('error', 'Aucune demande de suppression de compte en cours trouvée à annuler.');
            }

            // Mettre à jour le statut de la demande pour l’annuler
            $deletionRequest->update([
                'status' => 'cancelled',
                'updated_at' => getDateTime(),
            ]);

            return redirect()->back()->with('success', 'Votre demande de suppression de compte a été annulée avec succès.');

        } catch (\Exception $e) {

            \Log::error('Une erreur est survenue lors de l’annulation de votre demande: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l’annulation de votre demande.');
        }
    }
}
