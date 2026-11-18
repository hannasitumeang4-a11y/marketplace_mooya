<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tahap 2 (order + payment). Migrasi ini AMAN dijalankan walau tabel buatan Holi sudah ada:
 * setiap langkah dicek dulu (hanya membuat / menambah yang belum ada, tidak mengubah yang sudah ada).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('keranjangs')) {
            Schema::create('keranjangs', function (Blueprint $t) {
                $t->id();
                $t->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('keranjang_items')) {
            Schema::create('keranjang_items', function (Blueprint $t) {
                $t->id();
                $t->foreignId('keranjang_id')->constrained('keranjangs')->cascadeOnDelete();
                $t->foreignId('produk_id')->constrained('produks')->cascadeOnDelete();
                $t->unsignedInteger('jumlah');
                $t->timestamps();
                $t->unique(['keranjang_id', 'produk_id']);
            });
        }

        // Kolom yang dipakai kode Tahap 2 pada tabel orders (ditambah hanya jika belum ada)
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $t) {
                if (! Schema::hasColumn('orders', 'alamat_pengiriman')) {
                    $t->text('alamat_pengiriman')->nullable();
                }
                if (! Schema::hasColumn('orders', 'catatan')) {
                    $t->string('catatan', 255)->nullable();
                }
                if (! Schema::hasColumn('orders', 'expired_at')) {
                    $t->timestamp('expired_at')->nullable();
                }
                if (! Schema::hasColumn('orders', 'dibayar_at')) {
                    $t->timestamp('dibayar_at')->nullable();
                }
            });
        }

        // Kolom yang dipakai webhook pada tabel pembayarans
        if (Schema::hasTable('pembayarans')) {
            Schema::table('pembayarans', function (Blueprint $t) {
                if (! Schema::hasColumn('pembayarans', 'snap_token')) {
                    $t->string('snap_token', 100)->nullable();
                }
                if (! Schema::hasColumn('pembayarans', 'transaction_id')) {
                    $t->string('transaction_id', 80)->nullable();
                }
                if (! Schema::hasColumn('pembayarans', 'metode')) {
                    $t->string('metode', 60)->nullable();
                }
                if (! Schema::hasColumn('pembayarans', 'waktu_bayar')) {
                    $t->timestamp('waktu_bayar')->nullable();
                }
                if (! Schema::hasColumn('pembayarans', 'payload')) {
                    $t->json('payload')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        // Sengaja kosong: tidak menghapus tabel/kolom yang mungkin milik tahap sebelumnya.
    }
};
