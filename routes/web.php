<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'index'])->name('home');
Route::get('/toko/{store:slug}', [StorefrontController::class, 'store'])->name('store.show');
Route::get('/products/{product:slug}', [StorefrontController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{invoice:invoice_number}', [OrderController::class, 'show'])->name('orders.show');

Route::post('/payments/notification', [PaymentController::class, 'notification'])->name('payments.notification');
Route::get('/payments/finish', [PaymentController::class, 'finish'])->name('payments.finish');
Route::get('/payments/unfinish', [PaymentController::class, 'unfinish'])->name('payments.unfinish');
Route::get('/payments/error', [PaymentController::class, 'error'])->name('payments.error');

// Auth Routes
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Seller Authentication
Route::middleware('guest')->group(function () {
    Route::get('/seller/register', [\App\Http\Controllers\SellerAuthController::class, 'showRegister'])->name('seller.register');
    Route::post('/seller/register', [\App\Http\Controllers\SellerAuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/seller/verify', [\App\Http\Controllers\SellerAuthController::class, 'showVerify'])->name('seller.verify.show');
    Route::post('/seller/verify', [\App\Http\Controllers\SellerAuthController::class, 'verify'])->name('seller.verify');
    Route::post('/seller/resend-otp', [\App\Http\Controllers\SellerAuthController::class, 'resendOtp'])->name('seller.resend-otp');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Products
    Route::get('/products', [\App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [\App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [\App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
});
