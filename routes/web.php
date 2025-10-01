<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController; 
use App\Http\Controllers\CheckoutController;  
use App\Http\Controllers\OrderTrackingController;

Route::get('/', [UserController::class, 'home'])->name('home');

// Authentication Routes
Route::get('/register', [UserController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [UserController::class, 'register'])->name('register.submit');

Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.submit');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// Cart Routes (only for logged-in users)
Route::middleware(['auth'])->group(function () {
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart/data', [CartController::class, 'get'])->name('cart.get'); // renamed to avoid conflict
    Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
});


// Wishlist Routes (only for logged-in users)
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
});
// Remove wishlist item
Route::post('/wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');
// Move item from wishlist to cart
Route::post('/wishlist/move-to-cart', [WishlistController::class, 'moveToCart'])->name('wishlist.moveToCart');

// Order Routes (only for logged-in users)


Route::middleware(['auth'])->group(function () {
    Route::get('/checkout/shipping', [CheckoutController::class, 'showShippingForm'])->name('checkout.shipping');
    Route::post('/checkout/shipping', [CheckoutController::class, 'storeShippingDetails'])->name('checkout.shipping.store');
    Route::get('/checkout/billing', [CheckoutController::class, 'showBillingForm'])->name('checkout.billing');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/billing-details', [CheckoutController::class, 'showBillingForm'])->name('billing.form');
    Route::post('/billing-details', [CheckoutController::class, 'storeBillingDetails'])->name('billing.submit');
});

Route::get('/order-confirmation/{id}', [CheckoutController::class, 'showOrderConfirmation'])->name('order.confirmation');
Route::get('/shop', [UserController::class, 'home'])->name('shop.page');

Route::get('/track-order', [OrderTrackingController::class, 'index'])->name('track.order');
Route::post('/track-order/search', [OrderTrackingController::class, 'search'])->name('track.order.search');
