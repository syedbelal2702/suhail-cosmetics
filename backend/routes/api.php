<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductLineController;
use App\Http\Controllers\Api\AudienceController;

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/brands', [BrandController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::post('/orders', [OrderController::class, 'store']);

// Product Lines and Audiences
Route::get('/product-lines', [ProductLineController::class, 'index']);
Route::get('/audiences', [AudienceController::class, 'index']);

// Public auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Settings
Route::get('/settings', function() {
    return response()->json([
        'store_name' => setting('store_name'),
        'store_email' => setting('store_email'),
        'store_phone' => setting('store_phone'),
        'store_address' => setting('store_address'),
        'store_logo' => setting('store_logo') ? asset(setting('store_logo')) : null,
    ]);
});

// Protected auth routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::get('/user/orders', [OrderController::class, 'userOrders']);
    Route::post('/create-payment-intent', [PaymentController::class, 'createPaymentIntent']);
    Route::post('/confirm-payment', [PaymentController::class, 'confirmPayment']);
});