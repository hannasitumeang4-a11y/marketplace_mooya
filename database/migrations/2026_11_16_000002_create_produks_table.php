<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mitra_id')->constrained()->cascadeOnDelete();
            $t->foreignId('kategori_id')->nullable()->constrained('kategoris')->nullOnDelete();
            $t->string('nama');
            $t->string('slug')->unique();
            $t->text('deskripsi')->nullable();
            $t->unsignedBigInteger('harga');
            $t->unsignedInteger('stok')->default(0);
            $t->unsignedInteger('stok_minimum')->default(5);
            $t->boolean('aktif')->default(true);
            $t->timestamps();
            $t->index(['mitra_id', 'aktif']);
        });

        Schema::create('produk_fotos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('produk_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->boolean('is_utama')->default(false);
            $t->unsignedTinyInteger('urutan')->default(0);
            $t->timestamps();
        });

        Schema::create('stok_riwayats', function (Blueprint $t) {
            $t->id();
            $t->foreignId('produk_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedBigInteger('order_id')->nullable();
            $t->enum('tipe', ['awal', 'masuk', 'keluar', 'penyesuaian', 'penjualan', 'pengembalian']);
            $t->integer('jumlah'); // selisih (+/-)
            $t->unsignedInteger('stok_sebelum');
            $t->unsignedInteger('stok_sesudah');
            $t->string('keterangan')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_riwayats');
        Schema::dropIfExists('produk_fotos');
        Schema::dropIfExists('produks');
    }
};
