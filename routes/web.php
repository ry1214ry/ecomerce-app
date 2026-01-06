<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FrontProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Website\WebsiteAuthController;
use Illuminate\Support\Facades\Route;

//============================== For user public ===========================//

Route::get('/web/login', [WebsiteAuthController::class, 'showLoginForm'])->name('web.login.form');
Route::post('/web/login', [WebsiteAuthController::class, 'login'])->name('web.login');
Route::get('/web/register', [WebsiteAuthController::class, 'showRegisterForm'])->name('web.register.form');
Route::post('/web/register', [WebsiteAuthController::class, 'register'])->name('web.register');

//============================ for admin ==================================//

Route::get('/admin/register', [AuthController::class, 'showRegisterForm'])->name('admin.register.form');
Route::post('/admin/register', [AuthController::class, 'register'])->name('admin.register');
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout')->middleware('auth');

//=========================== route in dashboard need tokey =================//

Route::middleware('auth')->group(function () {
    Route::prefix('dashboard')->group(function () {
        Route::get('/categories', [CategoryController::class, 'index'])->name('dashboard.categories');
        Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::post('/categories/update/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/delete/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

    Route::prefix('dashboard')->group(function () {
        Route::get('/product', [ProductController::class, 'index'])->name('dashboard.product');
        Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
        Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
        Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
        Route::delete('/product/delete/{id}', [ProductController::class, 'destroy'])->name('product.delete');
    });

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/users', [UserController::class, 'users'])->name('users');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    Route::get('/dashboard/home', [DashboardController::class, 'index'])->name('dashboard.home');

    Route::get('/dashboard/order', [OrderController::class, 'order'])->name('dashboard.order');
    Route::get('/dashboard/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::delete('/dashboard/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');

});

//============== riderect to form login admin ============================//

Route::get('/', function () {
    return redirect()->route('admin.login');
});

//============================ For  Products ========================//
Route::get('/', [FrontProductController::class, 'pro'])->name('website.home');
Route::get('/products', [FrontProductController::class, 'pro'])->name('website.products');
// Route::get('/products', [FrontProductController::class, 'pro']);
Route::get('products/search', [FrontProductController::class, 'search'])->name('product.search');
Route::get('products/checkout', [FrontProductController::class, 'checkout'])->name('product.checkout');
Route::post('/checkout', [CheckoutController::class, 'showCheckoutPage'])->name('checkout.page');
Route::post('/place-order', [CheckoutController::class, 'placeOrder'])->name('product.checkout');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/get', [CartController::class, 'getCart'])->name('cart.get');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::get('/products/category/{categoryName}', [ProductController::class, 'showByCategory'])->name('products.category');

Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::post('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::get('/checkout/thankyou', function () {
    return view('website.checkout.thankyou');
})->name('checkout.thankyou');
