<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::middleware('api')->group(function () {
    Route::get('/health', function (Request $request) {
        return response()->json(['success' => true, 'message' => 'OK']);
    });

    // Auth
    Route::post('/auth/register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
    Route::post('/auth/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
    Route::post('/auth/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/me', [\App\Http\Controllers\Api\AuthController::class, 'me'])->middleware('auth:sanctum');

    // Public products and categories
    Route::get('/products', [\App\Http\Controllers\Api\ProductController::class, 'index']);
    Route::get('/products/{slug}', [\App\Http\Controllers\Api\ProductController::class, 'show']);

    Route::get('/categories', [\App\Http\Controllers\Api\CategoryController::class, 'index']);

    // Cart (authenticated or guest via token)
    Route::get('/cart', [\App\Http\Controllers\Api\CartController::class, 'show']);
    Route::post('/cart/items', [\App\Http\Controllers\Api\CartController::class, 'addItem']);
    Route::patch('/cart/items/{id}', [\App\Http\Controllers\Api\CartController::class, 'updateItem']);
    Route::delete('/cart/items/{id}', [\App\Http\Controllers\Api\CartController::class, 'removeItem']);

    // Checkout
    Route::post('/checkout', [\App\Http\Controllers\Api\CheckoutController::class, 'checkout']);

    // Admin routes (protected)
    Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::apiResource('products', \App\Http\Controllers\Api\Admin\ProductAdminController::class);
        Route::apiResource('categories', \App\Http\Controllers\Api\Admin\CategoryAdminController::class);
    });
});
