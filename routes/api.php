<?php

use App\Http\Controllers\Api\Admin;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KatalogController;
use App\Http\Controllers\Api\Mitra;
use App\Http\Controllers\Api\PelacakanController;
use App\Http\Controllers\Api\Pembeli;
use App\Http\Middleware\ForceJson;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(ForceJson::class)->group(function () {
    Route::get('/', fn () => [
        'aplikasi' => '4 Sekawan Marketplace API',
        'tahap' => 'Tahap 1: database + backend dasar'
    ]);

    // Menghubungkan route transaksi Tahap 2
    require __DIR__ . '/transaksi.php';

    /* ---------- Publik ---------- */
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/login/otp', [AuthController::class, 'loginOtp'])->middleware('throttle:10,1');

    Route::get('/kategori', [KatalogController::class, 'kategori']);
    Route::get('/flash-sale', [\App\Http\Controllers\Api\FlashSaleController::class, 'index']);
    Route::get('/produk', [KatalogController::class, 'produkIndex']);
    Route::get('/produk/{produk:slug}', [KatalogController::class, 'produkShow']);
    Route::get('/produk/{produk:slug}/ulasan', [KatalogController::class, 'ulasanProduk']);
    Route::get('/mitra', [KatalogController::class, 'mitraIndex']);
    Route::get('/mitra/{mitra}', [KatalogController::class, 'mitraShow'])->whereNumber('mitra');

    /* ---------- Harus login (semua role) ---------- */
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/profil', [AuthController::class, 'updateProfil']); // POST agar bisa upload avatar
        Route::put('/password', [AuthController::class, 'gantiPassword']);

        // Pelacakan paket (pembeli: miliknya, mitra: tokonya, admin: semua)
        Route::get('/pelacakan/{orderId}', [PelacakanController::class, 'show'])->middleware('throttle:120,1');

        // Chat pembeli <-> mitra
        Route::prefix('chat')->middleware('throttle:240,1')->group(function () {
            $c = \App\Http\Controllers\Api\ChatController::class;
            Route::get('/', [$c, 'index']);
            Route::get('/belum-dibaca', [$c, 'belumDibaca']);
            Route::post('/mulai', [$c, 'mulai']);
            Route::get('/{id}/pesan', [$c, 'pesan'])->whereNumber('id');
            Route::post('/{id}/pesan', [$c, 'kirim'])->whereNumber('id');
            Route::get('/{id}/pesanan', [$c, 'pesanan'])->whereNumber('id');
        });

        /* ---------- Pembeli ---------- */
        Route::middleware(RoleMiddleware::class . ':pembeli')->group(function () {
            // "Beli Sekarang": satu produk langsung jadi pesanan (tanpa mengubah isi keranjang)
            Route::post('/checkout/langsung', [Pembeli\CheckoutController::class, 'langsung'])->middleware('throttle:30,1');

            Route::get('/wishlist', [Pembeli\WishlistController::class, 'index']);
            Route::post('/wishlist/{produk}', [Pembeli\WishlistController::class, 'toggle']);
            Route::get('/wishlist/{produk}/cek', [Pembeli\WishlistController::class, 'cek']);

            Route::get('/ulasan-saya', [Pembeli\UlasanController::class, 'index']);
            Route::post('/produk/{produk}/ulasan', [Pembeli\UlasanController::class, 'store']);
            Route::post('/ulasan/{ulasan}', [Pembeli\UlasanController::class, 'update']); // POST agar bisa upload foto
            Route::delete('/ulasan/{ulasan}', [Pembeli\UlasanController::class, 'destroy']);
            Route::delete('/ulasan/{ulasan}/foto/{fotoId}', [Pembeli\UlasanController::class, 'hapusFoto']);
        });

        /* ---------- Mitra ---------- */
        Route::middleware(RoleMiddleware::class . ':mitra')->prefix('mitra')->group(function () {
            Route::get('/dashboard', [Mitra\ProfilController::class, 'dashboard']);
            Route::get('/profil', [Mitra\ProfilController::class, 'show']);
            Route::post('/profil', [Mitra\ProfilController::class, 'update']); // POST agar bisa upload logo

            Route::get('/produk', [Mitra\ProdukController::class, 'index']);
            Route::post('/produk', [Mitra\ProdukController::class, 'store']);
            Route::get('/produk/{id}', [Mitra\ProdukController::class, 'show']);
            Route::put('/produk/{id}', [Mitra\ProdukController::class, 'update']);
            Route::delete('/produk/{id}', [Mitra\ProdukController::class, 'destroy']);
            Route::post('/produk/{id}/foto', [Mitra\ProdukController::class, 'tambahFoto']);
            Route::put('/produk/{id}/foto/{fotoId}/utama', [Mitra\ProdukController::class, 'jadikanUtama']);
            Route::delete('/produk/{id}/foto/{fotoId}', [Mitra\ProdukController::class, 'hapusFoto']);

            Route::get('/stok', [Mitra\StokController::class, 'index']);
            Route::get('/stok/riwayat', [Mitra\StokController::class, 'riwayat']);
            Route::get('/stok/{produkId}/riwayat', [Mitra\StokController::class, 'riwayat']);
            Route::post('/stok/{produkId}', [Mitra\StokController::class, 'ubah']);

            Route::get('/keuangan', [Mitra\KeuanganController::class, 'index']);
            Route::get('/keuangan/ringkasan', [Mitra\KeuanganController::class, 'ringkasan']);
            Route::post('/keuangan', [Mitra\KeuanganController::class, 'store']);
            Route::delete('/keuangan/{id}', [Mitra\KeuanganController::class, 'destroy']);

            Route::get('/pesanan', [Mitra\PesananController::class, 'index']);
            Route::get('/pesanan/{id}', [Mitra\PesananController::class, 'show']);

            Route::get('/ulasan', [Mitra\UlasanController::class, 'index']);
            Route::post('/ulasan/{id}/balas', [Mitra\UlasanController::class, 'balas']);
        });

        /* ---------- Admin ---------- */
        Route::middleware(RoleMiddleware::class . ':admin')->prefix('admin')->group(function () {
            Route::get('/ringkasan', [Admin\LaporanController::class, 'ringkasan']);

            Route::get('/mitra', [Admin\MitraController::class, 'index']);
            Route::post('/mitra', [Admin\MitraController::class, 'store']);
            Route::get('/mitra/{mitra}', [Admin\MitraController::class, 'show']);
            Route::put('/mitra/{mitra}', [Admin\MitraController::class, 'update']);
            Route::put('/mitra/{mitra}/verifikasi', [Admin\MitraController::class, 'verifikasi']);
            Route::delete('/mitra/{mitra}', [Admin\MitraController::class, 'destroy']);

            Route::get('/users', [Admin\UserController::class, 'index']);
            Route::put('/users/{user}/aktif', [Admin\UserController::class, 'toggleAktif']);

            Route::get('/produk', [Admin\ProdukController::class, 'index']);
            Route::put('/produk/{produk}/aktif', [Admin\ProdukController::class, 'toggleAktif']);
            Route::delete('/produk/{produk}', [Admin\ProdukController::class, 'destroy']);

            Route::apiResource('kategori', Admin\KategoriController::class)->except('show');
        });
    });
});