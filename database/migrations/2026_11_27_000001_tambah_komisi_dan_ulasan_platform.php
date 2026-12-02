<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturans', function (Blueprint $t) {
            $t->id();
            $t->string('kunci', 60)->unique();
            $t->text('nilai')->nullable();
            $t->timestamps();
        });

        Schema::table('orders', function (Blueprint $t) {
            $t->decimal('komisi_persen', 5, 2)->default(0)->after('total');
            $t->unsignedBigInteger('komisi_nominal')->default(0)->after('komisi_persen');
            $t->unsignedBigInteger('bersih_mitra')->default(0)->after('komisi_nominal');
        });

        // Penilaian & ulasan untuk PLATFORM Mooya (bukan produk): satu per pengguna.
        Schema::create('ulasan_platforms', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('rating');
            $t->text('komentar')->nullable();
            $t->boolean('tampil')->default(true);
            $t->timestamps();
        });

        $persen = (float) config('komisi.persen');
        DB::table('pengaturans')->insert([
            'kunci' => 'komisi_persen', 'nilai' => (string) $persen, 'created_at' => now(), 'updated_at' => now(),
        ]);

        // Pesanan lama yang sudah dibayar ikut dihitung komisinya (agar dashboard tidak kosong).
        DB::table('orders')->whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])->update([
            'komisi_persen' => $persen,
            'komisi_nominal' => DB::raw('ROUND(total * ' . $persen . ' / 100)'),
            'bersih_mitra' => DB::raw('total - ROUND(total * ' . $persen . ' / 100)'),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan_platforms');
        Schema::table('orders', function (Blueprint $t) {
            $t->dropColumn(['komisi_persen', 'komisi_nominal', 'bersih_mitra']);
        });
        Schema::dropIfExists('pengaturans');
    }
};
