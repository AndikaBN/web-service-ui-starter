<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'storefront.index')->name('home');
Route::view('/products', 'storefront.index')->name('products.index');
Route::get('/products/{slug}', fn () => view('storefront.show'))->name('products.show');

Route::view('/login', 'auth.login')->name('login');
Route::post('/login', fn () => redirect('/')->with('success', 'Berhasil masuk ke akun.'))->name('login.store');

Route::view('/register', 'auth.register')->name('register');
Route::post('/register', fn () => redirect('/')->with('success', 'Akun berhasil dibuat.'))->name('register.store');

Route::post('/logout', fn () => redirect('/')->with('success', 'Anda sudah keluar dari akun.'))->name('logout');

Route::view('/cart', 'cart.index')->name('cart.index');
Route::post('/cart/{slug}', fn () => redirect('/cart')->with('success', 'Produk ditambahkan ke keranjang.'))->name('cart.store');
Route::patch('/cart/items/{id}', fn () => back()->with('success', 'Jumlah barang diperbarui.'))->name('cart.update');
Route::delete('/cart/items/{id}', fn () => back()->with('success', 'Produk dihapus dari keranjang.'))->name('cart.destroy');
Route::post('/checkout', fn () => redirect('/orders/TN261202101544R3V9Q')->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.'))->name('checkout.store');

Route::view('/orders', 'orders.index')->name('orders.index');
Route::get('/orders/{order_number}', fn () => view('orders.show'))->name('orders.show');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::view('/', 'admin.dashboard')->name('dashboard');

    Route::view('/categories', 'admin.categories.index')->name('categories.index');
    Route::view('/categories/create', 'admin.categories.form')->name('categories.create');
    Route::post('/categories', fn () => redirect('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.'))->name('categories.store');
    Route::get('/categories/{id}/edit', fn () => view('admin.categories.form'))->name('categories.edit');
    Route::match(['put', 'patch'], '/categories/{id}', fn () => redirect('/admin/categories')->with('success', 'Kategori berhasil diperbarui.'))->name('categories.update');
    Route::delete('/categories/{id}', fn () => back()->with('success', 'Kategori dihapus.'))->name('categories.destroy');

    Route::view('/products', 'admin.products.index')->name('products.index');
    Route::view('/products/create', 'admin.products.form')->name('products.create');
    Route::post('/products', fn () => redirect('/admin/products')->with('success', 'Produk berhasil ditambahkan.'))->name('products.store');
    Route::get('/products/{id}/edit', fn () => view('admin.products.form'))->name('products.edit');
    Route::match(['put', 'patch'], '/products/{id}', fn () => redirect('/admin/products')->with('success', 'Produk berhasil diperbarui.'))->name('products.update');
    Route::delete('/products/{id}', fn () => back()->with('success', 'Produk dinonaktifkan.'))->name('products.destroy');

    Route::view('/orders', 'admin.orders.index')->name('orders.index');
    Route::patch('/orders/{id}', fn () => back()->with('success', 'Status pesanan diperbarui.'))->name('orders.update');
});
