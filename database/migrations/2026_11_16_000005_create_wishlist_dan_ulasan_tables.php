<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('produk_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['user_id', 'produk_id']);
        });

        Schema::create('ulasans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('produk_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedTinyInteger('rating');
            $t->text('komentar')->nullable();
            $t->text('balasan_mitra')->nullable();
            $t->timestamp('balasan_at')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'produk_id']);
        });

        Schema::create('ulasan_fotos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ulasan_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan_fotos');
        Schema::dropIfExists('ulasans');
        Schema::dropIfExists('wishlists');
    }
};
