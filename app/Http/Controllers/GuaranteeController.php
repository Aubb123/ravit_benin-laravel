<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;

class GuaranteeController extends Controller
{
    public function mobile_guarantee_navigation_bar(): View
    {  
        return view('mobile/pages/dashboard/gestions/guarantee/guarantee-navigation-bar');
    }
}
