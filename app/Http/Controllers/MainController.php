<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Pack;
use App\Models\Order;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\RedirectResponse;

class MainController extends Controller
{
    public function onboarding(): View|RedirectResponse
    {  
        // Si l'utilisateur arrive sur cette page pour la première fois de la journée
        $cacheOnboarding = 'onboarding_' . getDateTime()->format('Y-m-d');

        if (!Cache::has($cacheOnboarding)) {
            
            // On crée une entrée dans le cache qui expire dans 24 heures
            Cache::put($cacheOnboarding, true, now()->addDay());

            return view('mobile/pages/onboarding');

        }
        
        return redirect()->route('mobile.index');
    }

    public function mobile_mains_index(): View
    {  
        $blogs = Blog::where('etat', true)->take(10)->get();
        $categories = Category::take(3)->get();
        $packs = Pack::where('etat', true)->get();

        return view('mobile/pages/index', compact('blogs', 'packs', 'categories'));
    }

    public function mobile_categories_show(string $token): View
    {
        $category = Category::where('token', $token)->firstOrFail();
        $blogs = $category->blogs()->orderBy('created_at', 'desc')->where('etat', true)->get();

        return view('mobile/pages/categories/others/blogs', compact('category', 'blogs'));
    }

    public function mobile_orders_notpaid (): View|RedirectResponse
    {
        $user = getUserAuth();

        if (!$user) {
            return redirect()->route('login');
        }

        $orders = Order::orderBy('id', 'DESC')->where('payment_status', 'pending')->orWhere('payment_status', 'in_progress')->where('user_id', $user->id)->paginate(10);

        if ($orders->isEmpty()) {
            return redirect()->route('mobile.index')->with('info', 'Aucune commande en attente de paiement.');
        }

        return view('mobile/pages/orders-notpaid', compact('orders'));
    }

    public function mobile_become_merchant(): View
    {
        return view('mobile/pages/become-merchant');
    }

    public function mobile_terms_and_conditions(): View
    {
        return view('mobile/pages/terms-and-conditions');
    }

    public function mobile_privacy_policy(): View
    {
        return view('mobile/pages/privacy-policy');
    }

}
