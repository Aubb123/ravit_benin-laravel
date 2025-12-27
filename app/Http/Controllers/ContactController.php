<?php

namespace App\Http\Controllers;

use App\Models\Objet;
use App\Models\Contact;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    // Function mobile ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function mobile ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////
    public function mobile_contacts_index(): View
    {
        $objets = Objet::all();
        return view('mobile/pages/contacts/index', compact('objets'));
    }

    public function mobile_contacts_store(Request $request): RedirectResponse 
    {  
        $validatedData = $request->validate([ 
            'fullname' => ['required', 'string', 'max:100'], 
            'email' => ['required', 'email', 'string', 'max:255'], 
            'message' => ['required', 'max:1000'], 
            'objectsToken' => ['required', 'exists:objets,token'], 
            'phone' => ['required', 'string', 'regex:/^\+2290\d{9}$/', 'max:20'],
        ], [
            'phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
        ]);
        
        $objet = Objet::where('token', $validatedData['objectsToken'])->firstOrFail(); 

            $token = Str::random(10);
            while(Contact::where('token', $token)->exists()) {
                $token = Str::random(10);
            }

            if($objet){ 
                $contact = Contact::create([ 
                    'fullname' => $validatedData['fullname'], 
                    'email' => $validatedData['email'], 
                    'phone' => $validatedData['phone'], 
                    'message' => $validatedData['message'], 
                    'objet_id' => $objet->id, 
                    'user_id' => $request->user() ? $request->user()->id : null, 
                    'token' => $token, 
                    'created_at' => getDateTime(), 
                    'updated_at' => getDateTime(), 
                ]);

                return redirect()->back()->with('success', 'Merci de nous avoir contactés ! Nous avons bien reçu votre message, un retour vous sera fait par message.'); 

            } else {
                return redirect()->back()->with('warning', "Objet de la demande non trouvé ! "); 
            }
    }
}
