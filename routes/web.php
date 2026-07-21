<?php

use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeWebhookController;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

// HOME - Pass dynamic menu data
Route::get('/', function () {
    $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
    $menuItems  = MenuItem::with('category')->where('is_available', true)->orderBy('sort_order')->get();
    return view('home', compact('categories', 'menuItems'));
})->name('home');

// MENU ITEM DETAIL PAGE
Route::get('/menu-items/{menuItem}', [MenuItemController::class, 'show'])->name('menu-items.show');

// SHOPPING CART
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{itemId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [CartController::class, 'getCount'])->name('cart.count');

// CHECKOUT + PAYMENT (Stripe)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::get('/checkout/takeaway', [CheckoutController::class, 'takeawayForm'])->name('checkout.takeaway');
Route::get('/checkout/delivery', [CheckoutController::class, 'deliveryForm'])->name('checkout.delivery');
Route::post('/checkout/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');

// ORDER HISTORY
Route::middleware('auth')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// ADMIN ORDER MANAGEMENT
Route::middleware(['auth', 'verified', 'can:manage-menu-items'])->group(function () {
    Route::put('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
});

// DASHBOARD - Pass inventory data for admin
Route::get('/dashboard', function () {
    $isAdmin = Auth::check() && Gate::allows('manage-menu-items');
    $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
    $menuItems  = MenuItem::with('category')->orderBy('sort_order')->get();
    $orders = $isAdmin
        ? \App\Models\Order::with('items')->orderByDesc('created_at')->limit(50)->get()
        : collect();
    return view('dashboard', compact('isAdmin', 'categories', 'menuItems', 'orders'));
})->middleware(['auth', 'verified'])->name('dashboard');

// PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ADMIN INVENTORY (admin only)
Route::middleware(['auth', 'verified', 'can:manage-menu-items'])->group(function () {
    Route::post('/admin/menu-items', [MenuItemController::class, 'store'])->name('menu-items.store');
    Route::put('/admin/menu-items/{menuItem}', [MenuItemController::class, 'update'])->name('menu-items.update');
    Route::delete('/admin/menu-items/{menuItem}', [MenuItemController::class, 'destroy'])->name('menu-items.destroy');
});

require __DIR__.'/auth.php';