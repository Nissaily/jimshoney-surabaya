<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| HALAMAN CUSTOMER
|--------------------------------------------------------------------------
*/

// Beranda
Route::get('/', [ProductController::class, 'index'])
    ->name('home');

// Katalog produk
Route::get('/produk', [ProductController::class, 'index'])
    ->name('products.index');

// Detail produk
Route::get('/produk/{id}', [ProductController::class, 'show'])
    ->whereNumber('id')
    ->name('products.show');

// Pilih akun
Route::view('/pilih-akun', 'auth.pilih-akun')
    ->name('pilih-akun');

/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

// Halaman login admin
Route::get('/login-admin', [AdminAuthController::class, 'showLogin'])
    ->name('login.admin');

// Proses login admin
Route::post('/login-admin', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.submit');

/*
|--------------------------------------------------------------------------
| KERANJANG CUSTOMER
|--------------------------------------------------------------------------
*/

// Menampilkan keranjang
Route::get('/keranjang', [CartController::class, 'index'])
    ->name('cart.index');

// Menambahkan produk ke keranjang
Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])
    ->whereNumber('id')
    ->name('cart.add');

// Beli sekarang langsung menuju checkout
Route::post('/beli-sekarang/{id}', [CartController::class, 'buyNow'])
    ->whereNumber('id')
    ->name('cart.buyNow');

// Mengubah jumlah produk
Route::patch('/keranjang/update/{id}', [CartController::class, 'update'])
    ->whereNumber('id')
    ->name('cart.update');

// Menghapus produk dari keranjang
Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])
    ->whereNumber('id')
    ->name('cart.remove');

/*
|--------------------------------------------------------------------------
| CHECKOUT CUSTOMER
|--------------------------------------------------------------------------
*/

Route::get('/pembayaran/{order}', [PaymentController::class, 'show'])
    ->name('payment.show')->middleware('signed');
Route::post('/pembayaran/{order}', [PaymentController::class, 'upload'])
    ->name('payment.upload')->middleware('signed');

// Halaman checkout
Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

// Menyimpan pesanan
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

// Halaman pesanan berhasil
Route::get('/checkout/sukses/{id}', [CheckoutController::class, 'success'])
    ->whereNumber('id')
    ->name('checkout.success');


/*
|--------------------------------------------------------------------------
| HALAMAN ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD produk
        Route::resource('products', AdminProductController::class)
            ->except(['show']);

        // Daftar pesanan
        Route::get('/pesanan', [AdminOrderController::class, 'index'])
            ->name('pesanan.index');

        // Detail pesanan
        Route::get('/pesanan/{id}', [AdminOrderController::class, 'show'])
            ->whereNumber('id')
            ->name('pesanan.show');

        // Update status pesanan
        Route::patch('/pesanan/{id}', [AdminOrderController::class, 'updateStatus'])
            ->whereNumber('id')
            ->name('pesanan.update');

        // Logout admin
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');
    });