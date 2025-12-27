<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PayController extends Controller
{
    public function mobile_pay_navigation_bar(): View
    {  
        return view('mobile/pages/dashboard/gestions/pay/pay-navigation-bar');
    }
}
