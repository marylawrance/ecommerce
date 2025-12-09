<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\OrderApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public API Routes (no authentication required)
Route::prefix('v1')->group(function () {
    // Products API
    Route::get('/products', [ProductApiController::class, 'index']);
    Route::get('/products/featured', [ProductApiController::class, 'featured']);
    Route::get('/products/search', [ProductApiController::class, 'search']);
    Route::get('/products/filters', [ProductApiController::class, 'filters']);
    Route::get('/products/{slug}', [ProductApiController::class, 'show']);
    
    // Categories API
    Route::get('/categories', [ProductApiController::class, 'categories']);
});

// Protected API Routes (authentication required)
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    // User profile
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Cart operations
    Route::post('/cart/add', [CartApiController::class, 'add']);
    Route::get('/cart', [CartApiController::class, 'index']);
    Route::put('/cart/update/{id}', [CartApiController::class, 'update']);
    Route::delete('/cart/remove/{id}', [CartApiController::class, 'remove']);
    Route::delete('/cart/clear', [CartApiController::class, 'clear']);

    // Order operations
    Route::post('/orders', [OrderApiController::class, 'store']);
    Route::get('/orders', [OrderApiController::class, 'index']);
    Route::get('/orders/{id}', [OrderApiController::class, 'show']);
});

// Fallback route for undefined API routes
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'API route not found'
    ], 404);
});
