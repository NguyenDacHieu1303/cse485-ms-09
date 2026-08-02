<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Lab\CategoryLabController;
use App\Http\Controllers\Lab\ProductLabController;

Route::get('/', function () {
    return view('welcome');
});

// Nhóm các route dành cho Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/about', [DashboardController::class, 'about'])->name('about');

});

Route::prefix('lab')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
    ->group(function () {
        
    // Category Lab Routes
    Route::get('/categories', [CategoryLabController::class, 'index']);
    Route::post('/categories', [CategoryLabController::class, 'store']);
    Route::get('/categories/{id}', [CategoryLabController::class, 'show']);
    Route::put('/categories/{id}', [CategoryLabController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryLabController::class, 'destroy']);

    // Product Lab Routes
    Route::get('/products', [ProductLabController::class, 'index']);
    Route::post('/products', [ProductLabController::class, 'store']);
    Route::get('/products/{id}', [ProductLabController::class, 'show']);
    Route::put('/products/{id}', [ProductLabController::class, 'update']);
    Route::delete('/products/{id}', [ProductLabController::class, 'destroy']);
});