<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategoris', function (Blueprint $t) {
            $t->id();
            $t->string('nama')->unique();
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('mitras', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('nama_usaha');
            $t->string('kategori');
            $t->enum('asal', ['kelas_sendiri', 'kelas_lain'])->default('kelas_sendiri');
            $t->string('kontak');
            $t->text('alamat')->nullable();
            $t->text('deskripsi')->nullable();
            $t->string('logo')->nullable();
            $t->enum('status_verifikasi', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu')->index();
            $t->text('catatan_verifikasi')->nullable();
            $t->timestamp('verified_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitras');
        Schema::dropIfExists('kategoris');
    }
};
