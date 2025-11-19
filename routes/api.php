<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Laravel\Sanctum\Http\Controllers\CsrfCookieController;

// ✅ Route untuk handle CSRF token Sanctum
Route::get('/sanctum/csrf-cookie', [CsrfCookieController::class, 'show']);

// ✅ Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ✅ ROUTE PUBLIK (untuk React)
Route::get('/products', [ProductController::class, 'getProducts']);
Route::post('/buy', [ProductController::class, 'buyProduct']);

// ✅ ROUTE PROTEKSI LOGIN
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/users', [UserController::class, 'getAllUsers']);
});
