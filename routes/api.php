<?php

use App\Http\Controllers\Api\AIController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function () {

    Route::post('auth/login', [AuthController::class, 'login']);


    Route::get('products',              [ProductController::class, 'index']);
    Route::get('products/{id}',         [ProductController::class, 'show']);
    Route::get('products/slug/{slug}',  [ProductController::class, 'showBySlug']);

    Route::get('categories',             [CategoryController::class, 'index']);
    Route::get('categories/{id}',        [CategoryController::class, 'show']);
    Route::get('categories/slug/{slug}', [CategoryController::class, 'showBySlug']);
});


Route::prefix('ai')->middleware('throttle:ai')->group(function () {
   
    Route::post('search', [AIController::class, 'search']);
    Route::post('chat',   [AIController::class, 'chat']);

    
    Route::middleware('admin_or_api')->group(function () {
        Route::post('generate-description', [AIController::class, 'generateDescription']);
        Route::post('generate-seo',         [AIController::class, 'generateSeo']);
        Route::post('generate-caption',     [AIController::class, 'generateCaption']);
        Route::post('recommend-category',   [AIController::class, 'recommendCategory']);
    });
});


Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me',      [AuthController::class, 'me']);


    Route::post('products',              [ProductController::class, 'store']);
    Route::match(['PUT', 'PATCH'], 'products/{id}', [ProductController::class, 'update']);
    Route::delete('products/{id}',       [ProductController::class, 'destroy']);
    Route::get('products/trash',         [ProductController::class, 'trash']);
    Route::post('products/{id}/restore', [ProductController::class, 'restore']);


    Route::post('categories',      [CategoryController::class, 'store']);
    Route::match(['PUT', 'PATCH'], 'categories/{id}', [CategoryController::class, 'update']);
    Route::delete('categories/{id}', [CategoryController::class, 'destroy']);
});
