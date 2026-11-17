<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuangan_mitras', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mitra_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $t->enum('tipe', ['pemasukan', 'pengeluaran', 'penarikan']);
            $t->unsignedBigInteger('jumlah');
            $t->string('keterangan')->nullable();
            $t->date('tanggal');
            $t->timestamps();
            $t->index(['mitra_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan_mitras');
    }
};
