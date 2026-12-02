<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->longText('wajah_descriptor')->nullable()->after('password'); // terenkripsi (cast encrypted:array)
            $t->timestamp('wajah_aktif_at')->nullable()->after('wajah_descriptor');
        });

        Schema::create('kode_otps', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('tujuan', 20);            // login | daftar
            $t->string('kode_hash', 64);         // HMAC, kode asli tidak disimpan
            $t->timestamp('kedaluwarsa_at');
            $t->unsignedTinyInteger('percobaan')->default(0);
            $t->timestamp('dipakai_at')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'tujuan']);
        });

        // Akun lama (seeder) dianggap sudah terverifikasi agar tidak terkunci.
        DB::table('users')->whereNull('email_verified_at')->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        Schema::dropIfExists('kode_otps');
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['wajah_descriptor', 'wajah_aktif_at']);
        });
    }
};
