<?php

use Illuminate\Support\Facades\Route;

Route::apiResource('/products', App\Http\Controllers\ProductController::class);

Route::apiResource('/categories', App\Http\Controllers\CategoryController::class);

Route::apiResource('/competitors', App\Http\Controllers\CompetitorController::class);

Route::apiResource('/competitor_price_histories', App\Http\Controllers\CompetitorPriceHistoryController::class);

Route::apiResource('/competitor_products', App\Http\Controllers\CompetitorProductController::class);

Route::apiResource('/inventories', App\Http\Controllers\InventoryController::class);

Route::apiResource('/inventory_movements', App\Http\Controllers\InventoryMovementController::class);

Route::apiResource('/pricing_recommendations', App\Http\Controllers\PricingRecommendationController::class);

Route::apiResource('/pricing_strategies', App\Http\Controllers\PricingStrategyController::class);

Route::apiResource('/product_prices', App\Http\Controllers\ProductPriceController::class);

Route::apiResource('/retailers', App\Http\Controllers\RetailerController::class);

Route::apiResource('/users', App\Http\Controllers\UserController::class);
