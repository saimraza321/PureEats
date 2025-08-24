<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\CheckoutController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\IngredientController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->get('/me', function (Request $request) {
    return response()->json($request->user());
});

// Auth routes
Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Public routes
Route::get('/products', [ProductController::class, 'index']);
Route::post('/cart', [CartController::class, 'addToCart']);
Route::get('/cartitem/{user_id}', [CartController::class, 'getUserCart']);
Route::post('/create-order', [CheckoutController::class, 'createOrder']);
Route::get('/orders/{user_id}', [OrderController::class, 'index']);

Route::patch('orders/cancel/{orderId}', [OrderController::class, 'cancelOrder']);
Route::post('/products', [ProductController::class, 'store']);

Route::post('/check-halal', [IngredientController::class, 'checkHalalStatus']);
