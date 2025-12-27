<?php

namespace App\Http\Controllers;

use App\Models\Pack;
use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PackController extends Controller
{
    // Function mobile ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function mobile ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////
    public function mobile_packs_index(): View
    {
        $packs = Pack::where('etat', true)->paginate(10);
        return view('mobile/pages/packs/index', compact('packs'));
    }

    public function mobile_packs_show($token): View
    {
        $pack = Pack::where('etat', true)->where('token', $token)->firstOrFail();
        return view('mobile/pages/packs/show', compact('pack'));
    }

    public function mobile_packs_choice($token): View
    {
        $pack = Pack::where('etat', true)->where('token', $token)->firstOrFail();
        return view('mobile/pages/packs/choice', compact('pack'));
    }

    public function mobile_packs_edit($token): View
    {
        $pack = Pack::where('etat', true)->where('token', $token)->firstOrFail();
        $products = Product::get();

        return view('mobile/pages/packs/edit', compact('pack', 'products'));
    }

    public function mobile_packs_custom(Request $request, $token): RedirectResponse
    {
        // Supprimer tout session(orders) qui aurait pu etre créer 
        session()->forget('orders');

        // Validation des données
        $validated = $request->validate([
            'product_token' => 'required|array|min:1',
            'product_token.*' => 'required|string|exists:products,token',
            'qty' => 'required|array|min:1',
            'qty.*' => 'required|integer|min:1',
        ]);

        // Récupérer le pack
        $pack = Pack::where('etat', true)->where('token', $token)->firstOrFail();

        // Récupérer les produits sélectionnés avec leurs tokens
        $productTokens = $validated['product_token'];
        $quantities = $validated['qty'];

        // Interroger la table Product pour récupérer les produits choisis
        $selectedProducts = Product::whereIn('token', $productTokens)->get();

        // Créer un tableau associatif pour faciliter l'accès aux produits par token
        $productsById = $selectedProducts->keyBy('token');

        // Préparer les données pour traitement
        $products = [];
        $totalPrice = 0;

        foreach ($productTokens as $index => $productToken) {
            if (isset($productsById[$productToken])) {
                $product = $productsById[$productToken];
                $quantity = $quantities[$index];
                
                // Calculer le prix pour ce produit
                $productPrice = $product->sale_price * $quantity;
                $totalPrice += $productPrice;

                // Stocker les données du produit personnalisé
                $products[] = [
                    'productData' => [
                        'id' => $product->id,
                        'token' => $product->token,
                        'name' => $product->name,
                        'sale_price' => $product->sale_price, // Prix de vente
                        'purchase_price' => $product->purchase_price, // Prix d'achat
                        'is_perishable' => $product->is_perishable,
                    ],
                    'quantity' => $quantity,
                    'subtotal' => $productPrice,
                ];
            }
        }

        // // Vérifier que le total ne dépasse pas le prix du pack original
        // $originalPackPrice = $pack->products->sum(function($product) {
        //     return getProductWeightedSalePriceInPack($product);
        // });

        // if ($totalPrice > $originalPackPrice) {
        //     return redirect()->back()->with('error', 'Le total ne peut pas dépasser le prix du pack original.');
        // }

        // Vérifier qu'au moins un produit est sélectionné
        if (empty($products)) {
            return redirect()->back()->withErrors(['error' => 'Veuillez sélectionner au moins un produit.'])->withInput();
        }

        session()->put('orders', [
            'products' => $products,
            'pack' => [
                'id' => $pack->id,
                'token' => $pack->token,
                'name' => $pack->name,
                'sale_price' => $pack->products->sum(fn($product) => getProductWeightedSalePriceInPack($product)),
                'purchase_price' => $pack->products->sum(fn($product) => getProductWeightedPurchasePriceInPack($product)),
            ],
            'totalPrice' => $totalPrice,
            'is_customized' => true,
        ]);

        // Redirection avec succès
        return redirect()->route('mobile.orders.index')->with('success', 'Pack personnalisé avec succès!');
    }

    public function mobile_packs_noEdit($token): RedirectResponse
    {
        // Supprimer tout session(orders) qui aurait pu etre créer 
        session()->forget('orders');

        $pack = Pack::where('etat', true)->where('token', $token)->firstOrFail();

        // Préparer les données pour traitement
        $products = [];
        $totalPrice = 0;

        foreach ($pack->products as $index => $product) {

            // Calculer le prix pour ce produit
            $productPrice = $product->sale_price * $product->pivot->qty;
            $totalPrice += $productPrice;

            // Stocker les données du produit personnalisé
            $products[] = [
                'productData' => [
                    'id' => $product->id,
                    'token' => $product->token,
                    'name' => $product->name,
                    'sale_price' => $product->sale_price, // Prix de vente
                    'purchase_price' => $product->purchase_price, // Prix d'achat
                    'is_perishable' => $product->is_perishable,
                ],
                'quantity' => $product->pivot->qty,
                'subtotal' => $productPrice,
            ];
        }

        // Vérifier que le total ne dépasse pas le prix du pack original
        $originalPackPrice = $pack->products->sum(function($product) {
            return getProductWeightedSalePriceInPack($product);
        });

        if ($totalPrice > $originalPackPrice) {
            return redirect()->back()->with('error', 'Le total ne peut pas dépasser le prix du pack original.');
        }

        // Vérifier qu'au moins un produit est sélectionné
        if (empty($products)) {
            return redirect()->back()->withErrors(['error' => 'Veuillez sélectionner au moins un produit.'])->withInput();
        }

        session()->put('orders', [
            'products' => $products,
            'pack' => [
                'id' => $pack->id,
                'token' => $pack->token,
                'name' => $pack->name,
                'sale_price' => $pack->products->sum(fn($product) => getProductWeightedSalePriceInPack($product)),
                'purchase_price' => $pack->products->sum(fn($product) => getProductWeightedPurchasePriceInPack($product)),
            ],
            'totalPrice' => $totalPrice,
            'is_customized' => false,
        ]);

        return redirect()->route('mobile.orders.index');
    }
}
