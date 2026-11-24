<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Marketplace Mooya
|--------------------------------------------------------------------------
*/

// Halaman utama Marketplace
Route::get('/', function () {
    return view('pembeli.katalog');
})->name('home');

// Halaman katalog produk
Route::get('/katalog', function () {
    return view('pembeli.katalog');
})->name('pembeli.katalog');

// Halaman detail produk
Route::get('/produk/{slug}', function ($slug) {
    return view('pembeli.detail', [
        'slug' => $slug
    ]);
})->name('pembeli.detail');

// Halaman login dan registrasi pembeli
Route::get('/akses', function () {
    return view('pembeli.akses');
})->name('pembeli.akses');

// Halaman keranjang
Route::get('/keranjang', function () {
    return view('pembeli.keranjang');
})->name('pembeli.keranjang');

// Halaman riwayat pesanan pembeli
Route::get('/pesanan', function () {
    return view('pembeli.riwayat');
})->name('pembeli.pesanan');
