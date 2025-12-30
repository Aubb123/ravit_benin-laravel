<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\BecomeFinancier;
use Illuminate\Http\RedirectResponse;

class BecomeFinancierController extends Controller
{

    public function mobile_become_financiers_index(): View
    {
        $becomeFinanciers = BecomeFinancier::where('user_id', getUserAuth()->id)->orderBy('created_at', 'desc')->paginate(10);
        return view('mobile/pages/become_financier/index', compact('becomeFinanciers'));
    }

    public function mobile_become_financiers_create(Request $request): View
    {
        return view('mobile/pages/become_financier/create');
    }
    public function mobile_become_financiers_store(Request $request): RedirectResponse
    {

        $validatedData =  $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'proposed_amount' => 'required|numeric|min:0',
            'request_reason' => 'required|string|max:1000',
            'terms' => 'required|in:on',
        ]);

        do { $token = Str::random(10);
        } while (BecomeFinancier::where('token', $token)->exists());

        $user = getUserAuth();

        $becomeFinancier = BecomeFinancier::create([
            'token' => $token,
            'user_id' => $user->id,
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'address' => $validatedData['address'],
            'proposed_amount' => $validatedData['proposed_amount'],
            'request_reason' => $validatedData['request_reason'],
            'status' => 'pending',
            'created_at' => getDateTime(),
            'updated_at' => getDateTime(),
        ]);

        return redirect()->route('mobile.become.financiers.show', ['token' => $token])->with('success', 'Votre demande de devenir financier a été soumise avec succès.');
        
    }

    public function mobile_become_financiers_show(string $token): View
    {
        $becomeFinancier = BecomeFinancier::where('token', $token)->firstOrFail();

        return view('mobile/pages/become_financier/show', compact('becomeFinancier'));
    }

    public function mobile_become_financiers_edit(string $token): View
    {
        $becomeFinancier = BecomeFinancier::where('token', $token)->firstOrFail();

        return view('mobile/pages/become_financier/edit', compact('becomeFinancier'));
    }

    public function mobile_become_financiers_update(Request $request, string $token): RedirectResponse
    {
        $becomeFinancier = BecomeFinancier::where('token', $token)->firstOrFail();

        $validatedData =  $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'proposed_amount' => 'required|numeric|min:0',
            'request_reason' => 'required|string|max:1000',
        ]);

        $becomeFinancier->update([
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'address' => $validatedData['address'],
            'proposed_amount' => $validatedData['proposed_amount'],
            'request_reason' => $validatedData['request_reason'],
            'updated_at' => getDateTime(),
        ]);

        return redirect()->route('mobile.become.financiers.show', ['token' => $token])->with('success', 'Votre demande de devenir financier a été mise à jour avec succès.');
    }

    public function mobile_become_financiers_destroy(string $token): RedirectResponse
    {
        $becomeFinancier = BecomeFinancier::where('token', $token)->firstOrFail();
        
        // Si l'état n'est pas "pending", empêcher la suppression
        if ($becomeFinancier->status !== 'pending') {
            return redirect()->route('mobile.become.financiers.index')->with('error', 'Seule les demandes en attente peuvent être supprimées.');
        }

        // Suppression et appel à la fonction générique de suppression
        destroy_function($becomeFinancier, 'become_financiers');

        return redirect()->route('mobile.become.financiers.index')->with('success', 'Votre demande de devenir financier a été supprimée avec succès.');
    }

}
