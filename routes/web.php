<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TransactionController;
use App\Mail\VerificationEmail;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Default Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Test Email Route (Hanya untuk debugging)
|--------------------------------------------------------------------------
*/

Route::get('/test-email', function () {
    $user = User::first();
    if ($user) {
        try {
            Mail::to($user->email)->send(new VerificationEmail($user));
            return "Email test berhasil dikirim ke: " . $user->email . "<br>Cek Mailtrap inbox kamu!";
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
    return "Tidak ada user. Silakan register dulu!";
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::controller(AuthController::class)->group(function () {

    // Login
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'create')->name('login.submit');

    // Register
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'storeRegister')->name('register.store');

    // Logout
    Route::post('/logout', 'logout')->name('logout');
    
    // Verify Email
    Route::get('/verify-email/{token}', 'verifyEmail')->name('verify.email');

});

/*
|--------------------------------------------------------------------------
| Protected Routes (Harus Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // ==================== DASHBOARD ====================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==================== PRODUCTS (CRUD & Marketplace) ====================
    // Marketplace (halaman utama produk)
    Route::get('/marketplace', [ProductController::class, 'marketplace'])->name('marketplace');
    
    // Detail produk
    Route::get('/product/{product}', [ProductController::class, 'show'])->name('products.show');
    
    // CRUD Produk (tambah, edit, hapus)
    Route::resource('products', ProductController::class)->except(['show']);
    
    // Tambah ke keranjang dari marketplace
    Route::post('/cart/add/{product}', [ProductController::class, 'addToCart'])->name('cart.add');
    
    // Beli langsung
    Route::post('/buy/{product}', [ProductController::class, 'buyNow'])->name('buy.now');

    // ==================== CART (Keranjang Belanja) ====================
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
        Route::put('/update/{item}', [CartController::class, 'update'])->name('update');
        Route::delete('/remove/{item}', [CartController::class, 'remove'])->name('remove');
        Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
    });

    // ==================== TRANSACTIONS (Checkout, Riwayat, Update Status) ====================
    // Checkout
    Route::get('/checkout', [TransactionController::class, 'checkout'])->name('checkout');
    
    // Proses transaksi
    Route::post('/transactions/process', [TransactionController::class, 'process'])->name('transactions.process');
    
    // Riwayat transaksi
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    
    // Detail transaksi
    Route::get('/transaction/{transaction}', [TransactionController::class, 'show'])->name('transaction.show');
    
    // Update status transaksi (selesai / completed / dibatalkan)
    Route::put('/transaction/{transaction}/status', [TransactionController::class, 'updateStatus'])->name('transaction.update.status');

});

/*
|--------------------------------------------------------------------------
| CATATAN PENTING!
| Pastikan semua Controller dan Model berikut sudah dibuat:
| 
| Controllers:
| - app/Http/Controllers/AuthController.php
| - app/Http/Controllers/DashboardController.php
| - app/Http/Controllers/ProductController.php
| - app/Http/Controllers/CartController.php
| - app/Http/Controllers/TransactionController.php
|
| Models:
| - app/Models/User.php
| - app/Models/Product.php
| - app/Models/Cart.php
| - app/Models/CartItem.php
| - app/Models/Transaction.php
| - app/Models/TransactionItem.php
|
| Migrations:
| - products table
| - carts table
| - cart_items table
| - transactions table
| - transaction_items table
|--------------------------------------------------------------------------
*/