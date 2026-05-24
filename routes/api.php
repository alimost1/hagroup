<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuoteController;

Route::prefix('v1')->group(function () {
    Route::get('/products', [ProductController::class, 'api'])->name('api.products');
    Route::post('/quote/add', [QuoteController::class, 'addItem'])->name('api.quote.add');
    Route::post('/quote/remove', [QuoteController::class, 'removeItem'])->name('api.quote.remove');
    Route::get('/quote/cart', [QuoteController::class, 'getCart'])->name('api.quote.cart');
});
