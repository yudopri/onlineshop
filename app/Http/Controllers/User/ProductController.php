<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('primaryImage')->latest()->paginate(12);
        return view('pages.user.products', compact('products'));
    }

    public function show($slug)
    {
        $product = Product::with(['images','detail','suppliers'])
                    ->where('slug',$slug)
                    ->firstOrFail();

        $relatedProducts = Product::where('type',$product->type)
                            ->where('id','!=',$product->id)
                            ->take(4)->get();

        return view('pages.user.product-detail', compact('product','relatedProducts'));
    }
}
