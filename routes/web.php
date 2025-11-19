<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;

// ✅ Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// ✅ Halaman daftar user — bisa diakses tanpa login
Route::get('/users', [UserController::class, 'index'])->name('users.index');

// ✅ Group route yang butuh login (auth + verified)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ✅ Products (pakai resource route)
    Route::resource('products', ProductController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->names([
            'index' => 'products.index',
            'create' => 'products.create',
            'store' => 'products.store',
            'destroy' => 'products.destroy',
        ]);

    // ✅ Tambah stok produk
    Route::post('/products/{id}/increase-stock', [ProductController::class, 'increaseStock'])
        ->name('products.increaseStock');

    // ✅ Kurangi stok produk
    Route::post('/products/{id}/decrease-stock', [ProductController::class, 'decreaseStock'])
        ->name('products.decreaseStock');

    // ✅ Profile user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ Auth route bawaan Laravel Breeze / Jetstream
require __DIR__ . '/auth.php';
