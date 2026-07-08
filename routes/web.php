<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::domain('admin.instaakilll.in')->group(function () {
    Route::get('/', [PageController::class, 'admin'])->name('admin.home');
});

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/insights', [PageController::class, 'insights'])->name('insights');
