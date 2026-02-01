<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    // HomeController
public function index()
{
    $products = \App\Models\Product::with('primaryImage')->latest()->take(8)->get();
    return view('pages.user.home', compact('products'));
}

}
