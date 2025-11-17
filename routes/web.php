<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('/products', App\Http\Controllers\ProductController::class);

    Route::resource('/categories', App\Http\Controllers\CategoryController::class);

    Route::resource('/competitors', App\Http\Controllers\CompetitorController::class)
        ->except(['edit', 'update','show']);

    Route::resource('/competitor_price_histories', App\Http\Controllers\CompetitorPriceHistoryController::class);

    Route::resource('/competitor_products', App\Http\Controllers\CompetitorProductController::class);

    Route::resource('/inventories', App\Http\Controllers\InventoryController::class);

    Route::resource('/inventory_movements', App\Http\Controllers\InventoryMovementController::class);

    Route::resource('/pricing_recommendations', App\Http\Controllers\PricingRecommendationController::class);

    Route::resource('/pricing_strategies', App\Http\Controllers\PricingStrategyController::class);

    Route::resource('/product_prices', App\Http\Controllers\ProductPriceController::class);

    Route::resource('/retailers', App\Http\Controllers\RetailerController::class);

    Route::resource('/users', App\Http\Controllers\UserController::class);
    Route::post('/pricing/preview', [App\Http\Controllers\ProductPriceController::class, 'previewStrategy'])->name('pricing.preview');

    Route::post('/predict-price/{product}', [App\Http\Controllers\ProductPriceController::class, 'predict'])->name("predict");
    Route::get('/products/{product}/prices/create', [App\Http\Controllers\ProductPriceController::class, 'create'])
        ->name('products.prices.create');
    Route::get('/products/{product}/prices/edit', [App\Http\Controllers\ProductPriceController::class, 'edit'])
        ->name('products.prices.edit');

    Route::post('/products/{product}/prices', [App\Http\Controllers\ProductPriceController::class, 'store'])
        ->name('products.prices.store');

});

require __DIR__.'/auth.php';

