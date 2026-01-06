<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function showCheckoutPage(Request $request)
    {
        $cart = json_decode($request->input('cart_data'), true);
        return view('website.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        return redirect()->back()->with('success', 'Order placed successfully!');
    }

    public function payment(Request $request)
    {
        $total = $request->total;
        session(['checkout_total' => $total]);
        return view('website.checkout.payment', compact('total'));

    }
    public function process(Request $request)
{
    $user = Auth::user();
    $cart = session('cart', []);
    $total = $request->total;
    // Store order
    $order = Order::create([
        'user_id' => $user->id,
        'total' => $total,
        'status' => 'Pending',
        'invoice_file' => null, // optional if you want to generate it later
    ]);
    // Store order items
    foreach ($cart as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_name' => $item['name'],
            'quantity' => $item['qty'],
            'price' => $item['price'],
        ]);
    }

    // Clear cart from session
    session()->forget('cart');

    return redirect()->route('checkout.thankyou')->with('success', 'Order placed successfully!');
}
}
