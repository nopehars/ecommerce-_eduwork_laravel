<?php

namespace App\Http\Controllers;
use App\Models\ProductCategory;
use App\Models\Product;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index()
    {
    // return "home page dari controller";
    return view('home');
    }

    public function cart()
    {
        return view('cart');
    }

    public function checkout()
    {
        return view('checkout');
    }
}