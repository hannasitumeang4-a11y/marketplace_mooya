
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\AuthWebController;

/*
|--------------------------------------------------------------------------
| MOOYA MARKETPLACE - WEB ROUTES
|--------------------------------------------------------------------------
*/

// =====================================================
// LANDING PAGE PUBLIK
// =====================================================

Route::view('/', 'landing')->name('home');


// =====================================================
// HALAMAN LOGIN DAN REGISTRASI
// =====================================================

Route::middleware('guest')->group(function () {

    Route::view('/akses', 'pembeli.akses')
        ->name('pembeli.akses');

    Route::post('/akses/login', [AuthWebController::class, 'login'])
        ->name('web.login');

    Route::post('/akses/register', [AuthWebController::class, 'register'])
        ->name('web.register');

});


// =====================================================
// LOGOUT
// =====================================================

Route::post('/logout', [AuthWebController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// =====================================================
// REDIRECT OTOMATIS BERDASARKAN ROLE
// =====================================================

Route::get('/dashboard', [DashboardController::class, 'redirect'])
    ->middleware('auth')
    ->name('dashboard.redirect');


// =====================================================
// HALAMAN KATALOG DAN DETAIL PRODUK
// =====================================================

// Katalog dapat diakses pengunjung tanpa login

Route::view('/katalog', 'pembeli.katalog')
    ->name('pembeli.katalog');

Route::get('/produk/{slug}', function ($slug) {
    return view('pembeli.detail', compact('slug'));
})->name('pembeli.detail');


// =====================================================
// HALAMAN PEMBELI
// =====================================================

Route::middleware(['auth', 'role:pembeli'])
    ->prefix('pembeli')
    ->name('pembeli.')
    ->group(function () {

        // Keranjang
        Route::view('/keranjang', 'pembeli.keranjang')
            ->name('keranjang');

        // Riwayat pesanan
        Route::view('/pesanan', 'pembeli.riwayat')
            ->name('pesanan');

    });


// =====================================================
// ALIAS URL PEMBELI
// =====================================================

Route::redirect('/keranjang', '/pembeli/keranjang');

Route::redirect('/pesanan', '/pembeli/pesanan');


// =====================================================
// HALAMAN MITRA
// =====================================================

Route::middleware(['auth', 'role:mitra'])
    ->prefix('mitra')
    ->name('mitra.')
    ->group(function () {

        // Dashboard mitra
        Route::get('/dashboard', [DashboardController::class, 'mitra'])
            ->name('dashboard');

        // Kelola produk
        Route::get('/produk', [DashboardController::class, 'produk'])
            ->name('produk');

        Route::post('/produk', [DashboardController::class, 'produkStore'])
            ->name('produk.store');

        Route::put('/produk/{id}', [DashboardController::class, 'produkUpdate'])
            ->name('produk.update');

        Route::delete('/produk/{id}', [DashboardController::class, 'produkDestroy'])
            ->name('produk.destroy');

        // Pesanan masuk dan status pengiriman
        Route::get('/pesanan', [DashboardController::class, 'pesanan'])
            ->name('pesanan');

        Route::put('/pesanan/{id}/status', [DashboardController::class, 'pesananStatus'])
            ->name('pesanan.status');

    });


// =====================================================
// HALAMAN ADMIN
// =====================================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [DashboardController::class, 'admin'])
            ->name('dashboard');

        // Manajemen mitra dan verifikasi
        Route::get('/mitra', [DashboardController::class, 'adminMitra'])
            ->name('mitra');

        Route::put('/mitra/{id}/verifikasi', [DashboardController::class, 'adminMitraVerifikasi'])
            ->name('mitra.verifikasi');

        // Manajemen produk
        Route::get('/produk', [DashboardController::class, 'adminProduk'])
            ->name('produk');

        Route::put('/produk/{id}/aktif', [DashboardController::class, 'adminProdukToggle'])
            ->name('produk.aktif');

        Route::delete('/produk/{id}', [DashboardController::class, 'adminProdukDestroy'])
            ->name('produk.destroy');

        // Monitoring transaksi
        Route::get('/transaksi', [DashboardController::class, 'transaksi'])
            ->name('transaksi');

        // Laporan penjualan
        Route::get('/laporan', [DashboardController::class, 'laporan'])
            ->name('laporan');

    });
