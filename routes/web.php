<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/our-products', function () {
    return view('our-products');
})->name('our.products');

Route::get('/admin', function () {
    return redirect('/admin/dashboard');
});

Route::get('/', fn () => view('home'))->name('home');
Route::get('/produk-baru', fn () => 'Produk baru')->name('products.new');
Route::get('/tentang', fn () => 'Tentang Evoste')->name('about');
Route::get('/kontak', fn () => 'Kontak')->name('contact');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::view('/variant/floral', 'variants.floral')->name('variant.floral');
Route::view('/variant/woody', 'variants.woody')->name('variant.woody');
Route::view('/variant/fresh', 'variants.fresh')->name('variant.fresh');
Route::view('/variant/spicy', 'variants.spicy')->name('variant.spicy');
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');



