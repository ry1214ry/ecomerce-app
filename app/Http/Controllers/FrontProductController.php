<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;;

class FrontProductController extends Controller
{
    public function pro()
    {
        $products = Product::all();
        return view('website.products', compact('products'));
    }
    public function search(Request $request)
    {
        $query = $request->input('query');
        $products = Product::where('name', 'like', '%' . $query . '%')
            ->orWhere('description', 'like', '%' . $query . '%')
            ->get();
        $menus = Category::all();

        return view('website.search-results', compact('products', 'query', 'menus'));
    }
    public function checkout()
    {
        $cart = session('cart', []);
        return view('website.checkout', compact('cart'));
    }
}
