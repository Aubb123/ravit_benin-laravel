<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\MerchantProduct;
use App\Models\MerchantApplication;
use Illuminate\Support\Facades\Storage;

class MerchantApplicationController extends Controller
{
    public function mobile_become_merchant_index()
    {
        $user = getUserAuth();
        $merchantApplications = MerchantApplication::where('user_id', $user->id)->orderBy('id', 'DESC')->paginate(15);

        return view('mobile/pages/merchantApplication/index', compact('merchantApplications'));
    }

    // mobile_become_merchant_create
    public function mobile_become_merchant_create()
    {
        return view('mobile/pages/merchantApplication/create');
    }

    public function mobile_become_merchant_store(Request $request)
    {
        // Validation des données
        $request->validate([
            // Informations personnelles
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|regex:/^\+2290\d{9}$/|max:20', 
            'address' => 'required|string|max:500',
            
            // Informations sur l'entreprise
            'business_name' => 'required|string|max:255',
            'business_description' => 'required|string|max:1000',
            'business_address' => 'required|string|max:500',
            'years_experience' => 'required|string|in:0-1,1-3,3-5,5-10,10+',
            
            // Produits
            'products' => 'required|array|min:1|max:5',
            'products.*.name' => 'required|string|max:255',
            // 'products.*.price' => 'required|numeric|min:0|max:999999999',
            'products.*.description' => 'required|string|max:500',
            // 'products.*.image' => 'required',
            // 'products.*.image.*' => 'image|mimes:png,jpg|max:2048',
            
            // Conditions
            'terms' => 'required|accepted',
        ], [
            'first_name.required' => 'Le prénom est obligatoire.',
            'last_name.required' => 'Le nom est obligatoire.',
            
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'email.max' => 'L\'email ne doit pas dépasser 255 caractères.',
            
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.regex' => 'Le numéro de téléphone doit être au format +22901XXXXXXXX (exemple: +2290100000000)',
            'phone.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères.',
            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',

            'business_name.required' => 'Le nom du commerce est obligatoire.',
            'business_name.string' => 'Le nom du commerce doit être une chaîne de caractères.',
            'business_name.max' => 'Le nom du commerce ne doit pas dépasser 255 caractères.',

            'business_description.required' => 'La description du commerce est obligatoire.',
            'business_description.string' => 'La description du commerce doit être une chaîne de caractères.',
            'business_description.max' => 'La description du commerce ne doit pas dépasser 1000 caractères.',

            'products.required' => 'Au moins un produit est obligatoire.',
            'products.*.name.required' => 'Le nom du produit est obligatoire.',
            // 'products.*.price.required' => 'Le prix du produit est obligatoire.',
            // 'products.*.price.numeric' => 'Le prix doit être un nombre.',
            'products.*.image.*.image' => 'Le fichier doit être une image.',
            'products.*.image.*.max' => 'L\'image ne doit pas dépasser 2MB.',

            'terms.required' => 'Vous devez accepter les conditions.'
        ]);

        do { $token = Str::random(10);
        } while (MerchantApplication::where('token', $token)->exists());

        $merchantApplication = MerchantApplication::create([
            'token' => $token,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'business_name' => $request->business_name,
            'business_description' => $request->business_description,
            'business_address' => $request->business_address,
            'years_experience' => $request->years_experience,
            'user_id' => $request->user()->id,
            'terms_accepted' => $request->terms,
            'created_at' => getDateTime(),
            'updated_at' => getDateTime(),
        ]);
        
        // 2. Traiter les produits
        foreach ($request->products as $productData) {
            // if (isset($productData['image']) && $productData['image']) {
                
            //     $path_img = Str::random(50);
            //     $fileName = "image_du_" . getDateTime()->format('d_M_Y-H_i_s') . "_" . $path_img . "." . $productData['image']->getClientOriginalExtension();
                
            //     $filepath_img = Storage::disk('public')->putFileAs('others/all/merchantApplications/images', $productData['image'], $fileName);

            // } else {
            //     // Si vous voulez rendre l'image obligatoire
            //     return redirect()->back()->with('error', "Image du produit requise");
                
            //     // Ou si l'image est optionnelle, continuez sans image
            //     // $filepath_img = null;
            // }
            
            // Ici vous sauvegardez votre produit avec $filepath_img
            // Insérer le produit dans la table
            MerchantProduct::create([
                'merchant_application_id' => $merchantApplication->id,
                'name' => $productData['name'],
                'description' => $productData['description'] ?? null,
                'price' => 0,
                'path_img' => 'others/all/merchantApplications/images/default.jpg',
                'created_at' => getDateTime(),
                'updated_at' => getDateTime(),
            ]);
        }

        return redirect()->route('mobile.become.merchant.show', $merchantApplication->token)->with('success', 'Vos informations ont été soumises avec succès ! Vous recevrez un retour dans 2-3 jours ouvrables.');
    }
    
    public function mobile_become_merchant_show($token)
    {
        $user = getUserAuth();
        $merchantApplication = MerchantApplication::where('token', $token)->where('user_id', $user->id)->firstOrFail();

        return view('mobile/pages/merchantApplication/show', compact('merchantApplication'));
    }

    public function mobile_become_merchant_destroy($token)
    {
        $user = getUserAuth();
        $merchantApplication = MerchantApplication::where('token', $token)->where('user_id', $user->id)->firstOrFail();

        if($merchantApplication->products()->count() > 0) {
            foreach($merchantApplication->products as $product) {
                destroy_function($product, 'Produits marchands');
            }
        }

        // Suppression du marchand
        destroy_function($merchantApplication, 'Demande');

        return redirect()->route('mobile.become.merchant.index')->with('success', 'Votre demande a été supprimée avec succès.');
    }

}
