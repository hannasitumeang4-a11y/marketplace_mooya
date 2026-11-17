<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjangs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('keranjang_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('keranjang_id')->constrained()->cascadeOnDelete();
            $t->foreignId('produk_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('jumlah')->default(1);
            $t->timestamps();
            $t->unique(['keranjang_id', 'produk_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang_items');
        Schema::dropIfExists('keranjangs');
    }
};
