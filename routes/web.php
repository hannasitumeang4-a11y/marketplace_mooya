<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\OtpController;
use App\Http\Controllers\Web\WajahController;
use App\Http\Controllers\Web\GoogleController;
use App\Http\Controllers\Web\ProfilController;
use App\Http\Controllers\Web\AdminExtraController;
use App\Http\Controllers\Web\MitraUlasanController;
use App\Http\Controllers\Web\MitraFlashSaleController;
use App\Http\Controllers\Web\MitraLaporanController;
use App\Models\UlasanPlatform;

/*
|--------------------------------------------------------------------------
| MOOYA MARKETPLACE - WEB ROUTES
|--------------------------------------------------------------------------
*/

// =====================================================
// LANDING PAGE PUBLIK
// =====================================================

Route::get('/', function () {
    $ulasanAktif = UlasanPlatform::where('tampil', true);
    $ratingPlatform = round((float) (clone $ulasanAktif)->avg('rating'), 1);
    $jumlahUlasanPlatform = (clone $ulasanAktif)->count();
    $ulasanPlatform = (clone $ulasanAktif)->with('user:id,name,role')->latest()->take(6)->get();

    $stat = [
        'mitra' => \App\Models\Mitra::terverifikasi()->count(),
        'produk' => \App\Models\Produk::tampil()->count(),
        'pesanan' => \App\Models\Order::whereIn('status', \App\Models\Order::STATUS_SUDAH_BAYAR)->count(),
    ];
    $unggulan = \App\Models\Produk::tampil()->where('stok', '>', 0)
        ->with(['fotos', 'mitra:id,nama_usaha', 'flashSaleAktif'])->latest()->take(4)->get();

    return view('landing', compact('ratingPlatform', 'jumlahUlasanPlatform', 'ulasanPlatform', 'stat', 'unggulan'));
})->name('home');


// =====================================================
// HALAMAN LOGIN DAN REGISTRASI
// =====================================================

Route::middleware('guest')->group(function () {

    Route::view('/akses', 'pembeli.akses')
        ->name('pembeli.akses');

    Route::post('/akses/login', [AuthWebController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('web.login');

    // Kode OTP email (verifikasi pendaftaran)
    Route::get('/akses/otp', [OtpController::class, 'form'])->name('otp.form');
    Route::post('/akses/otp', [OtpController::class, 'verifikasi'])->middleware('throttle:15,1')->name('otp.verifikasi');
    Route::post('/akses/otp/kirim-ulang', [OtpController::class, 'kirimUlang'])->middleware('throttle:5,1')->name('otp.kirim-ulang');
    Route::post('/akses/otp/batal', [OtpController::class, 'batal'])->name('otp.batal');

    // Login dengan akun Google
    Route::get('/akses/google', [GoogleController::class, 'redirect'])->middleware('throttle:20,1')->name('google.redirect');
    Route::get('/akses/google/callback', [GoogleController::class, 'callback'])->middleware('throttle:20,1')->name('google.callback');

    // Login dengan wajah (khusus pembeli yang sudah mengaktifkannya)
    Route::post('/akses/wajah', [WajahController::class, 'masuk'])->middleware('throttle:20,1')->name('wajah.masuk');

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
// PROFIL (semua peran) + PENILAIAN PLATFORM
// =====================================================

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'password'])->name('profil.password');
    Route::put('/profil/toko', [ProfilController::class, 'toko'])->name('profil.toko');
    Route::post('/profil/ulasan-platform', [ProfilController::class, 'ulasanPlatform'])->name('profil.ulasan-platform');
});


// =====================================================
// HALAMAN KATALOG DAN DETAIL PRODUK
// =====================================================

// Katalog dapat diakses pengunjung tanpa login

Route::view('/katalog', 'pembeli.katalog')
    ->name('pembeli.katalog');

Route::view('/flash-sale', 'pembeli.flash-sale')
    ->name('pembeli.flash-sale');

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

        // Verifikasi wajah
        Route::get('/wajah', [WajahController::class, 'halaman'])->name('wajah');
        Route::post('/wajah', [WajahController::class, 'simpan'])->name('wajah.simpan');
        Route::delete('/wajah', [WajahController::class, 'hapus'])->name('wajah.hapus');
        Route::post('/wajah/tunda', [WajahController::class, 'tunda'])->name('wajah.tunda');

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

        // Ulasan produk dari pembeli (lengkap dengan foto) + balasan
        Route::get('/ulasan', [MitraUlasanController::class, 'index'])->name('ulasan');

        // Chat dengan pembeli
        Route::view('/chat', 'mitra.chat')->name('chat');

        // Laporan penjualan (grafik + Excel)
        Route::get('/laporan', [MitraLaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/excel', [MitraLaporanController::class, 'excel'])->name('laporan.excel');

        // Flash sale
        Route::get('/flash-sale', [MitraFlashSaleController::class, 'index'])->name('flash-sale');
        Route::post('/flash-sale', [MitraFlashSaleController::class, 'store'])->name('flash-sale.store');
        Route::put('/flash-sale/{id}/batal', [MitraFlashSaleController::class, 'batal'])->name('flash-sale.batal');
        Route::post('/ulasan/{id}/balas', [MitraUlasanController::class, 'balas'])->name('ulasan.balas');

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

        // Pengguna
        Route::get('/pengguna', [AdminExtraController::class, 'pengguna'])->name('pengguna');
        Route::put('/pengguna/{id}/aktif', [AdminExtraController::class, 'penggunaToggle'])->name('pengguna.toggle');

        // Komisi admin dari mitra
        Route::get('/komisi', [AdminExtraController::class, 'komisi'])->name('komisi');
        Route::put('/komisi', [AdminExtraController::class, 'komisiSimpan'])->name('komisi.simpan');

        // Rating & ulasan platform
        Route::get('/ulasan-platform', [AdminExtraController::class, 'ulasanPlatform'])->name('ulasan-platform');
        Route::put('/ulasan-platform/{id}/tampil', [AdminExtraController::class, 'ulasanPlatformToggle'])->name('ulasan-platform.toggle');
        Route::delete('/ulasan-platform/{id}', [AdminExtraController::class, 'ulasanPlatformHapus'])->name('ulasan-platform.hapus');

    });