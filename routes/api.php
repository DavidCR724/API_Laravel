<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok'], 200));

Route::prefix('articles')->group(function () {
    Route::get('/', [ApiController::class, 'indexArticles']);
    Route::post('/', [ApiController::class, 'storeArticle']);
    Route::get('/{id}', [ApiController::class, 'showArticle']);
    Route::put('/{id}', [ApiController::class, 'updateArticle']);
    Route::delete('/{id}', [ApiController::class, 'destroyArticle']);
});

Route::prefix('users')->group(function () {
    Route::get('/', [ApiController::class, 'indexUsers']);
    Route::post('/', [ApiController::class, 'storeUser']);
    Route::get('/{id}', [ApiController::class, 'showUser']);
    Route::put('/{id}', [ApiController::class, 'updateUser']);
    Route::delete('/{id}', [ApiController::class, 'destroyUser']);
});

Route::prefix('carts')->group(function () {
    Route::get('/', [ApiController::class, 'indexCarts']);
    Route::post('/', [ApiController::class, 'storeCart']);
    Route::get('/{id}', [ApiController::class, 'showCart']);
    Route::put('/{id}', [ApiController::class, 'updateCart']);
    Route::delete('/{id}', [ApiController::class, 'destroyCart']);
});

Route::prefix('cart-items')->group(function () {
    Route::get('/', [ApiController::class, 'indexCartItems']);
    Route::post('/', [ApiController::class, 'storeCartItem']);
    Route::get('/{id}', [ApiController::class, 'showCartItem']);
    Route::put('/{id}', [ApiController::class, 'updateCartItem']);
    Route::delete('/{id}', [ApiController::class, 'destroyCartItem']);
});
