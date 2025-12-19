<?php

use App\Http\Controllers\TrialController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Middleware\VerifyRequestIP;
use App\Http\Middleware\HandleSearch;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

Route::get('images/asc', [TrialController::class, 'ascending'])->name('ascending');

Route::get('images/random', [TrialController::class, 'random'])->name('random');

Route::get('images/desc', [TrialController::class, 'descending'])->name('descending');

Route::get('products', [ProductController::class, 'index'])->name('products')->middleware(HandleSearch::class);;

Route::get('products/{id}', [ProductController::class, 'show'])->name('product');

Route::get('product/{id}', [ProductController::class, 'debug'])->name('product');

Route::get('new/product', function () {
    return Inertia::render('AddProduct');
})->name('product.new')->middleware(VerifyRequestIP::class);

Route::post('new/product', [ProductController::class, 'create']);

Route::get('stats', [AnalyticsController::class, 'analytics'])->name('stats');

