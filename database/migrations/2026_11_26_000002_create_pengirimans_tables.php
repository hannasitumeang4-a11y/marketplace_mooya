<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengirimans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('resi', 30)->unique();
            $t->string('kurir_nama', 80);
            $t->string('kurir_hp', 20);
            $t->string('kendaraan', 40);
            $t->string('plat', 20);
            $t->decimal('asal_lat', 10, 7);
            $t->decimal('asal_lng', 10, 7);
            $t->string('asal_alamat', 255)->nullable();
            $t->decimal('tujuan_lat', 10, 7);
            $t->decimal('tujuan_lng', 10, 7);
            $t->string('tujuan_alamat', 255)->nullable();
            $t->json('rute');                                  // [[lat,lng], ...]
            $t->unsignedInteger('jarak_m');
            $t->unsignedInteger('durasi_nyata_detik');         // perkiraan perjalanan sungguhan
            $t->unsignedInteger('durasi_simulasi_detik');      // lama simulasi di layar
            $t->timestamp('mulai_at');
            $t->timestamp('selesai_at')->nullable();
            $t->timestamps();
        });

        Schema::create('pengiriman_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pengiriman_id')->constrained('pengirimans')->cascadeOnDelete();
            $t->string('kode', 30);
            $t->string('keterangan', 255);
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->timestamp('waktu');
            $t->timestamps();
            $t->unique(['pengiriman_id', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengiriman_events');
        Schema::dropIfExists('pengirimans');
    }
};
