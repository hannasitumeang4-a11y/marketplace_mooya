<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_id')->unique(); // ID unik yang dikirim ke Midtrans
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); // pembeli
            $t->foreignId('mitra_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('total');
            $t->enum('status', ['menunggu_pembayaran', 'dibayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan', 'kedaluwarsa'])
                ->default('menunggu_pembayaran')->index();
            $t->text('alamat_pengiriman')->nullable();
            $t->text('catatan')->nullable();
            $t->timestamp('expired_at')->nullable();
            $t->timestamp('dibayar_at')->nullable();
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('produk_id')->constrained()->cascadeOnDelete();
            $t->string('nama_produk'); // snapshot
            $t->unsignedBigInteger('harga'); // snapshot
            $t->unsignedInteger('jumlah');
            $t->timestamps();
        });

        Schema::create('pembayarans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->string('snap_token')->nullable();
            $t->string('transaction_id')->nullable()->index();
            $t->string('metode')->nullable();
            $t->enum('status', ['pending', 'berhasil', 'gagal', 'kedaluwarsa', 'dibatalkan'])->default('pending');
            $t->timestamp('waktu_bayar')->nullable();
            $t->json('payload')->nullable(); // notifikasi mentah Midtrans
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
