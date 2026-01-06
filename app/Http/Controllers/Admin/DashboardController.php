<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class DashboardController extends Controller
{
   public function index()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();


        return view('dashboard.home', compact('totalUsers', 'totalProducts', 'totalCategories','totalOrders'));
    }
  
   public function categories()
   {
      return view('dashboard.categories.index');
   }
   
}
