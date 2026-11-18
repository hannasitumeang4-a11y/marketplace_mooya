<?php

/*
| Route Tahap 2 (order + payment) - dikerjakan Hanna Pati.
| File ini di-require dari routes/api.php (lihat PANDUAN langkah 4), sehingga otomatis berada di dalam
| grup ForceJson dan berawalan /api.
*/

use App\Http\Controllers\Api\Admin;
use App\Http\Controllers\Api\Mitra;
use App\Http\Controllers\Api\MidtransNotificationController;
use App\Http\Controllers\Api\Pembeli;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

/* ---------- Webhook Midtrans (publik; diamankan signature) ---------- */
Route::post('/midtrans/notifikasi', [MidtransNotificationController::class, 'handle'])->middleware('throttle:120,1');

Route::middleware('auth:sanctum')->group(function () {

    /* ---------- Pembeli: keranjang, checkout, pesanan ---------- */
    Route::middleware(RoleMiddleware::class . ':pembeli')->group(function () {
        Route::get('/keranjang', [Pembeli\KeranjangController::class, 'index']);
        Route::post('/keranjang', [Pembeli\KeranjangController::class, 'tambah']);
        Route::delete('/keranjang', [Pembeli\KeranjangController::class, 'kosongkan']);
        Route::put('/keranjang/{itemId}', [Pembeli\KeranjangController::class, 'ubah'])->whereNumber('itemId');
        Route::delete('/keranjang/{itemId}', [Pembeli\KeranjangController::class, 'hapus'])->whereNumber('itemId');

        Route::post('/checkout', [Pembeli\CheckoutController::class, 'checkout'])->middleware('throttle:20,1');

        Route::get('/pesanan', [Pembeli\PesananController::class, 'index']);
        Route::get('/pesanan/{orderId}', [Pembeli\PesananController::class, 'show']);
        Route::post('/pesanan/{orderId}/bayar', [Pembeli\PesananController::class, 'bayar']);
        Route::post('/pesanan/{orderId}/cek-status', [Pembeli\PesananController::class, 'cekStatus']);
        Route::post('/pesanan/{orderId}/batalkan', [Pembeli\PesananController::class, 'batalkan']);
        Route::post('/pesanan/{orderId}/terima', [Pembeli\PesananController::class, 'terima']);
    });

    /* ---------- Mitra: memproses pesanan miliknya ---------- */
    Route::middleware(RoleMiddleware::class . ':mitra')->prefix('mitra')->group(function () {
        Route::put('/pesanan/{id}/status', [Mitra\PesananStatusController::class, 'ubah'])->whereNumber('id');
    });

    /* ---------- Admin: melihat semua transaksi (hanya baca) ---------- */
    Route::middleware(RoleMiddleware::class . ':admin')->prefix('admin')->group(function () {
        Route::get('/transaksi', [Admin\TransaksiController::class, 'index']);
        Route::get('/transaksi/{id}', [Admin\TransaksiController::class, 'show'])->whereNumber('id');
    });
});
