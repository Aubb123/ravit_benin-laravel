<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function mobile_products_show($token): View
    {
        $product = Product::where('token', $token)->firstOrFail();
        return view('mobile/pages/products/show', compact('product'));
    }
}
