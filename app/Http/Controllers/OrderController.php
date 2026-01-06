<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function order()
    {
        $orders = Order::with('user')->latest()->get();
        return view('dashboard.order.index', compact('orders'));
    }
    public function show($id)
    {
        $order = Order::with('user', 'items')->findOrFail($id);
        return view('dashboard.orders.show', compact('order'));
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('dashboard.order')->with('success', 'Order deleted successfully!');
    }
}
