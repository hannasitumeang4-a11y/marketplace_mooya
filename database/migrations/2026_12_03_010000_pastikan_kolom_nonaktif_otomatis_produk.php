<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Penanda: produk dinonaktifkan OTOMATIS (akun mitra nonaktif / mitra belum terverifikasi),
        // supaya saat akun diaktifkan lagi hanya produk itu yang dipulihkan. Produk yang sengaja
        // dimatikan mitra atau admin tidak ikut menyala.
        // Aman dijalankan berulang: kolom hanya ditambah bila belum ada.
        if (! Schema::hasColumn('produks', 'nonaktif_otomatis')) {
            Schema::table('produks', function (Blueprint $t) {
                $t->boolean('nonaktif_otomatis')->default(false)->after('aktif');
            });
        }

        // Data lama: produk milik mitra yang akunnya nonaktif atau belum terverifikasi ikut dinonaktifkan.
        if (Schema::hasTable('mitras')) {
            $idMitra = DB::table('mitras')
                ->join('users', 'users.id', '=', 'mitras.user_id')
                ->where(function ($q) {
                    $q->where('users.is_active', false)->orWhere('mitras.status_verifikasi', '!=', 'terverifikasi');
                })
                ->pluck('mitras.id');

            if ($idMitra->isNotEmpty()) {
                DB::table('produks')->whereIn('mitra_id', $idMitra)->where('aktif', true)
                    ->update(['aktif' => false, 'nonaktif_otomatis' => true]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('produks', 'nonaktif_otomatis')) {
            Schema::table('produks', function (Blueprint $t) {
                $t->dropColumn('nonaktif_otomatis');
            });
        }
    }
};