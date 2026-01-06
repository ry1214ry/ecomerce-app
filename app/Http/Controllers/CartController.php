<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $productId = $request->id;
        $productName = $request->name;
        $productPrice = $request->price;
        $productImage = $request->image;
        $quantity = $request->qty;

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['qty'] += $quantity;
        } else {
            $cart[$productId] = [
                'id' => $productId,
                'name' => $productName,
                'price' => $productPrice,
                'qty' => $quantity,
                'image' => $productImage,
            ];
        }
        session(['cart' => $cart]);
        return response()->json(['status' => 'success', 'message' => 'Added to cart']);
    }
    public function getCart()
    {
        return response()->json(session('cart', []));
    }

    public function clear(Request $request)
    {
        session()->forget('cart');

        return response()->json([
            'status' => 'success',
            'message' => 'Cart has been cleared.'
        ]);
    }
    public function checkout()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['qty'] * $item['price'];
        }

        return view('website.checkout', compact('cart', 'total'));
    }
}
