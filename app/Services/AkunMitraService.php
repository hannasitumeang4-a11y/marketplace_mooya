<?php

namespace App\Services;

use App\Models\Mitra;
use App\Models\Produk;

/**
 * Menyelaraskan produk dengan status akun mitra.
 * Produk mitra hanya boleh aktif bila akun pemiliknya aktif DAN mitra sudah diverifikasi admin.
 * Penonaktifan otomatis ditandai (nonaktif_otomatis) agar bisa dipulihkan tanpa menyalakan produk
 * yang memang sengaja dimatikan.
 */
class AkunMitraService
{
    public function bolehTayang(Mitra $mitra): bool
    {
        $mitra->loadMissing('user');

        return $mitra->status_verifikasi === 'terverifikasi' && (bool) ($mitra->user?->is_active);
    }

    /** Nonaktifkan semua produk aktif milik mitra. Mengembalikan jumlah produk yang diubah. */
    public function nonaktifkanProduk(Mitra $mitra): int
    {
        return Produk::where('mitra_id', $mitra->id)->where('aktif', true)
            ->update(['aktif' => false, 'nonaktif_otomatis' => true]);
    }

    /** Nyalakan kembali HANYA produk yang tadi dinonaktifkan otomatis. */
    public function pulihkanProduk(Mitra $mitra): int
    {
        return Produk::where('mitra_id', $mitra->id)->where('nonaktif_otomatis', true)
            ->update(['aktif' => true, 'nonaktif_otomatis' => false]);
    }

    /** Pilih tindakan sesuai keadaan terkini akun mitra. */
    public function sinkron(Mitra $mitra): int
    {
        $mitra->unsetRelation('user');

        return $this->bolehTayang($mitra) ? $this->pulihkanProduk($mitra) : $this->nonaktifkanProduk($mitra);
    }
}