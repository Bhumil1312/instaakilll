<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::domain('admin.instaakilll.in')->group(function () {
    Route::get('/', function () {
        return view('admin');
    })->name('admin.home');
});

Route::get('/', function () {
    return view('home', ['active' => 'home']);
})->name('home');

Route::get('/about', function () {
    return view('about', ['active' => 'about']);
})->name('about');

Route::get('/products', function () {
    return view('products', ['active' => 'products']);
})->name('products');

Route::get('/contact', function () {
    return view('contact', ['active' => 'contact']);
})->name('contact');

Route::get('/insights', function () {
    return view('insights', ['active' => 'insights']);
})->name('insights');
