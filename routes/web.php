<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\DiscoveryController;
use Illuminate\Support\Facades\Route;

Route::domain('admin.instaakilll.in')->group(function () {
    Route::get('/', [PageController::class, 'admin'])->name('admin.home');
});

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/products/catalogue/{product}/{slug?}', [CatalogueController::class, 'product'])->whereNumber('product')->name('catalogue.product');
Route::get('/products/{slug}', [CatalogueController::class, 'featured'])->name('featured.show');
Route::get('/categories/{category}/{slug?}', [CatalogueController::class, 'category'])->whereNumber('category')->name('catalogue.category');
Route::get('/wholesale', [CatalogueController::class, 'wholesale'])->name('wholesale');
Route::get('/retailers', [CatalogueController::class, 'retailers'])->name('retailers');
Route::get('/sitemap.xml', [DiscoveryController::class, 'sitemap'])->name('sitemap');
Route::get('/llms.txt', [DiscoveryController::class, 'llms'])->name('llms');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/insights', [PageController::class, 'insights'])->name('insights');
