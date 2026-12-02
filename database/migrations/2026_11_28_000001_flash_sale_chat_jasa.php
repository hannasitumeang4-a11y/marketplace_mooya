<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jenis produk: barang (dikirim kurir) atau jasa (tanpa alamat pengiriman)
        if (! Schema::hasColumn('produks', 'jenis')) {
            Schema::table('produks', function (Blueprint $t) {
                $t->string('jenis', 10)->default('barang')->after('slug');
            });
        }
        if (! Schema::hasColumn('orders', 'jenis')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->string('jenis', 10)->default('barang')->after('total');
            });
        }

        if (! Schema::hasTable('flash_sales')) Schema::create('flash_sales', function (Blueprint $t) {
            $t->id();
            $t->foreignId('produk_id')->constrained('produks')->cascadeOnDelete();
            $t->foreignId('mitra_id')->constrained('mitras')->cascadeOnDelete();
            $t->unsignedBigInteger('harga_promo');
            $t->unsignedInteger('stok_promo');
            $t->unsignedInteger('terjual')->default(0);
            $t->dateTime('mulai_at');
            $t->dateTime('selesai_at');
            $t->dateTime('dibatalkan_at')->nullable();
            $t->timestamps();
            $t->index(['mulai_at', 'selesai_at']);
        });

        if (! Schema::hasColumn('order_items', 'flash_sale_id')) {
            Schema::table('order_items', function (Blueprint $t) {
                $t->unsignedBigInteger('flash_sale_id')->nullable()->after('jumlah');
            });
        }

        if (! Schema::hasTable('percakapans')) Schema::create('percakapans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();        // pembeli
            $t->foreignId('mitra_id')->constrained('mitras')->cascadeOnDelete();
            $t->timestamp('terakhir_at')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'mitra_id']);
        });

        if (! Schema::hasTable('pesan_chats')) Schema::create('pesan_chats', function (Blueprint $t) {
            $t->id();
            $t->foreignId('percakapan_id')->constrained('percakapans')->cascadeOnDelete();
            $t->foreignId('pengirim_id')->constrained('users')->cascadeOnDelete();
            $t->text('isi');
            $t->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $t->timestamp('dibaca_at')->nullable();
            $t->timestamps();
            $t->index(['percakapan_id', 'id']);
        });

        $this->perbaikiKomisiLama();
    }

    /**
     * Pesanan yang dibayar saat kolom komisi belum bisa terisi (komisi = 0) dihitung ulang,
     * lengkap dengan catatan pengeluaran komisi di keuangan mitra.
     */
    private function perbaikiKomisiLama(): void
    {
        $persen = (float) (DB::table('pengaturans')->where('kunci', 'komisi_persen')->value('nilai') ?? config('komisi.persen'));

        $orders = DB::table('orders')
            ->whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])
            ->where('komisi_nominal', 0)
            ->get(['id', 'order_id', 'mitra_id', 'total']);

        foreach ($orders as $o) {
            $komisi = (int) round($o->total * $persen / 100);
            DB::table('orders')->where('id', $o->id)->update([
                'komisi_persen' => $persen, 'komisi_nominal' => $komisi, 'bersih_mitra' => $o->total - $komisi,
            ]);

            $ada = DB::table('keuangan_mitras')->where('order_id', $o->id)->where('tipe', 'pengeluaran')->exists();
            if ($komisi > 0 && ! $ada) {
                DB::table('keuangan_mitras')->insert([
                    'mitra_id' => $o->mitra_id, 'order_id' => $o->id, 'tipe' => 'pengeluaran', 'jumlah' => $komisi,
                    'keterangan' => "Komisi platform {$persen}% pesanan {$o->order_id}", 'tanggal' => now()->toDateString(),
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_chats');
        Schema::dropIfExists('percakapans');
        Schema::table('order_items', fn (Blueprint $t) => $t->dropColumn('flash_sale_id'));
        Schema::dropIfExists('flash_sales');
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn('jenis'));
        Schema::table('produks', fn (Blueprint $t) => $t->dropColumn('jenis'));
    }
};