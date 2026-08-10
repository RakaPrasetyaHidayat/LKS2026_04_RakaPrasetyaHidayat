<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{product:slug}', [HomeController::class, 'show'])->name('product.show');
Route::post('/search', [HomeController::class, 'search'])->name('search')->middleware('throttle:60,1');

// Short URL for admin access
Route::redirect('/admin', '/CatalogOfUmkmMajalengka/dashboard');


Route::middleware(['auth:admin'])->prefix('CatalogOfUmkmMajalengka')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    
    Route::resource('categories', CategoryController::class);

    
    Route::resource('products', ProductController::class);
    Route::get('products/trash', [ProductController::class, 'trash'])->name('products.trash');
    Route::post('products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
    Route::delete('products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.force-delete');
});


Route::get('CatalogOfUmkmMajalengka', function () {
    return view('auth.login');
})->name('login')->middleware('guest:admin');

Route::post('CatalogOfUmkmMajalengka', [\App\Http\Controllers\Auth\LoginController::class, 'store'])->name('login.store');
Route::post('CatalogOfUmkmMajalengka/logout', [\App\Http\Controllers\Auth\LoginController::class, 'destroy'])->name('logout')->middleware('auth:admin');
