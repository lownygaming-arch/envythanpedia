<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminGameController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminPaymentMethodController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\CustomerAuthController;

// =====================================
// HALAMAN UTAMA
// =====================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// =====================================
// HALAMAN DETAIL GAME
// =====================================

Route::get('/game/{slug}', [GameController::class, 'show'])
    ->name('game.show');

// =====================================
// CHECKOUT
// =====================================

Route::post('/checkout/preview', [GameController::class, 'checkoutPreview'])
    ->name('checkout.preview');

Route::get('/checkout/payment', [GameController::class, 'payment'])
    ->name('checkout.payment');

Route::post('/checkout/payment/process', [GameController::class, 'processPayment'])
    ->name('checkout.process');

Route::get('/checkout/status', [GameController::class, 'orderStatus'])
    ->name('checkout.status');

// =====================================
// PENGATURAN NEGARA
// =====================================

Route::post('/country', [CountryController::class, 'update'])
    ->name('country.update');

// =====================================
// ARTIKEL UNTUK PENGUNJUNG
// =====================================

Route::get('/artikel', [ArticleController::class, 'index'])
    ->name('articles.index');

Route::get('/artikel/{slug}', [ArticleController::class, 'show'])
    ->name('articles.show');

// =====================================
// LOGIN ADMIN
// =====================================

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.process');

// =====================================
// AREA ADMIN
// =====================================

// CUSTOMER AUTHENTICATION
Route::get('/daftar', [CustomerAuthController::class, 'showRegister'])
    ->name('customer.register');

Route::post('/daftar', [CustomerAuthController::class, 'register'])
    ->name('customer.register.process');

Route::get('/masuk', [CustomerAuthController::class, 'showLogin'])
    ->name('customer.login');

Route::post('/masuk', [CustomerAuthController::class, 'login'])
    ->name('customer.login.process');

Route::post('/customer/logout', [CustomerAuthController::class, 'logout'])
    ->name('customer.logout');

Route::middleware('admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // =====================================
        // KELOLA ARTIKEL
        // =====================================

        Route::resource('articles', AdminArticleController::class)
            ->except(['show']);

        // =====================================
        // KELOLA METODE PEMBAYARAN
        // =====================================

        Route::resource('payment-methods', AdminPaymentMethodController::class)
            ->except(['show']);

        Route::patch(
            '/payment-methods/{paymentMethod}/toggle-status',
            [AdminPaymentMethodController::class, 'toggleStatus']
        )->name('payment-methods.toggle-status');

        // =====================================
        // LOGOUT
        // =====================================

        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');

        // =====================================
        // DASHBOARD
        // =====================================

        Route::get('/dashboard', function () {

            $totalOrders = \App\Models\Order::count();

            $waitingVerification = \App\Models\Order::whereNotNull(
                'customer_confirmed_at'
            )->where('payment_status', 'pending')->count();

            $verifiedPayments = \App\Models\Order::where(
                'payment_status',
                'paid'
            )->count();

            $completedOrders = \App\Models\Order::where(
                'payment_status',
                'paid'
            )->where('fulfillment_status', 'success')->count();

            $totalRevenue = \App\Models\Order::where(
                'payment_status',
                'paid'
            )->sum('total_amount');

            $latestOrders = \App\Models\Order::latest()
                ->take(5)
                ->get();

            return view('admin.dashboard', compact(
                'totalOrders',
                'waitingVerification',
                'verifiedPayments',
                'completedOrders',
                'totalRevenue',
                'latestOrders'
            ));

        })->name('dashboard');

        // =====================================
        // KELOLA PESANAN
        // =====================================

        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{id}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        // =====================================
        // KELOLA GAME
        // =====================================

        Route::resource('games', AdminGameController::class)
            ->except(['show']);

        // UBAH STATUS GAME

        Route::patch(
            '/games/{game}/toggle-status',
            [AdminGameController::class, 'toggleStatus']
        )->name('games.toggle-status');

        // =====================================
        // KELOLA PRODUK TOP-UP
        // =====================================

        Route::resource('products', AdminProductController::class)
            ->except(['show']);

        // UBAH STATUS PRODUK

        Route::patch(
            '/products/{product}/toggle-status',
            [AdminProductController::class, 'toggleStatus']
        )->name('products.toggle-status');

    });
