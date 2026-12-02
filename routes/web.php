<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/produk', [ShopController::class, 'catalog'])->name('catalog.index');
Route::redirect('/snack', '/produk?kategori=snack')->name('catalog.snack');
Route::redirect('/frozen-food', '/produk?kategori=frozen')->name('catalog.frozen');
Route::get('/paket-usaha', [ShopController::class, 'packages'])->name('packages.index');
Route::get('/tentang', [ShopController::class, 'about'])->name('about');
Route::get('/kontak', [ShopController::class, 'contact'])->name('contact');
Route::post('/kontak/kerja-sama', [ShopController::class, 'submitPartnership'])->middleware('throttle:5,1')->name('contact.partnership');
Route::get('/produk/{product:slug}', [ShopController::class, 'show'])->name('products.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/masuk', [AdminController::class, 'login'])->name('login');
    Route::post('/masuk', [AdminController::class, 'authenticate'])->middleware('throttle:5,1')->name('authenticate');
    Route::post('/keluar', [AdminController::class, 'logout'])->name('logout');
    
    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/produk', [AdminController::class, 'products'])->name('products.index');
        Route::get('/produk/baru', [AdminController::class, 'createProduct'])->name('products.create');
        Route::post('/produk', [AdminController::class, 'storeProduct'])->name('products.store');
        Route::get('/produk/{product}/ubah', [AdminController::class, 'editProduct'])->name('products.edit');
        Route::put('/produk/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
        Route::delete('/produk/{product}', [AdminController::class, 'deleteProduct'])->name('products.destroy');
    });
});
