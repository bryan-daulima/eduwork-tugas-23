<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

// Halaman statis
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Keranjang & checkout
Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');

// Master data: kategori & produk

// Kategori produk — halaman tambah & simpan (sesuai nama route tugas)
Route::get('/product-category/create', [CategoryController::class, 'create'])->name('product-category.create');
Route::post('/product-category', [CategoryController::class, 'store'])->name('product-category.store');
Route::resource('categories', CategoryController::class)->except('show', 'create', 'store');

// Produk — halaman tambah & simpan (sesuai nama route tugas)
Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
Route::post('/product', [ProductController::class, 'store'])->name('product.store');
Route::resource('products', ProductController::class)->except('create', 'store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Area khusus Admin: dibatasi oleh middleware 'admin'
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return 'Halaman Admin — hanya bisa diakses oleh user dengan role admin.';
    })->name('dashboard');
});

require __DIR__.'/auth.php';
