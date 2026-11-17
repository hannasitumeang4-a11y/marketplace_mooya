<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\KeuanganMitra;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\Produk;
use App\Models\Ulasan;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\StokService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data contoh: 1 admin, 1 pembeli, 10 mitra (akun mitra1..mitra10) dan 3-5 produk per mitra.
 * Semua password: "password". Data asli nanti diganti lewat dashboard.
 */
class DatabaseSeeder extends Seeder
{
    public function run(StokService $stok): void
    {
        $kategori = collect(['Desain Grafis', 'Editing Video', 'Fotografi', 'Fashion', 'Kuliner', 'Kerajinan', 'Aksesoris', 'Elektronik', 'Minuman', 'Percetakan'])
            ->mapWithKeys(fn ($n) => [$n => Kategori::create(['nama' => $n, 'slug' => Str::slug($n)])]);

        User::create(['name' => 'Admin 4 Sekawan', 'email' => 'admin@4sekawan.test', 'password' => 'password', 'role' => 'admin']);
        $pembeli = User::create([
            'name' => 'Pembeli Contoh', 'email' => 'pembeli@4sekawan.test', 'password' => 'password', 'role' => 'pembeli',
            'telepon' => '081200000000', 'alamat' => 'Jl. Almamater No. 1, Medan',
        ]);

        // [nama usaha, kategori, asal, produk[[nama, harga, stok]]]
        $data = [
            ['4 Sekawan Design Studio', 'Desain Grafis', 'kelas_sendiri', [['Desain Logo', 150000, 20], ['Desain Poster', 75000, 30], ['Desain Feed Instagram (5 slide)', 100000, 25], ['Desain Kemasan', 200000, 10]]],
            ['4 Sekawan Video Edit', 'Editing Video', 'kelas_sendiri', [['Edit Video Reels 30 Detik', 80000, 20], ['Edit Video Profil Usaha', 250000, 8], ['Edit Video YouTube 5 Menit', 175000, 12]]],
            ['Medan Foto Kita', 'Fotografi', 'kelas_lain', [['Foto Produk (10 foto)', 120000, 15], ['Foto Wisuda', 300000, 6], ['Foto Pas Foto', 25000, 50], ['Sesi Foto Portrait', 200000, 10]]],
            ['Kaos Sumut', 'Fashion', 'kelas_lain', [['Kaos Polos Cotton 30s', 65000, 100], ['Kaos Sablon Custom', 95000, 60], ['Hoodie Custom', 180000, 30]]],
            ['Dapur Mama Sari', 'Kuliner', 'kelas_lain', [['Bolu Meranti Original', 45000, 40], ['Bika Ambon Mini', 35000, 35], ['Lemang Ketan', 30000, 25], ['Kue Lapis Legit', 90000, 15], ['Pancake Durian', 55000, 20]]],
            ['Kriya Batak Ulos', 'Kerajinan', 'kelas_lain', [['Gantungan Kunci Ulos', 15000, 80], ['Tas Ulos Mini', 85000, 20], ['Dompet Ulos', 60000, 25]]],
            ['Aksesori Cantik Dewi', 'Aksesoris', 'kelas_lain', [['Gelang Manik', 20000, 70], ['Kalung Mutiara Imitasi', 45000, 30], ['Bros Hijab', 12000, 100], ['Jepit Rambut Set', 18000, 60]]],
            ['Gadget Corner Polmed', 'Elektronik', 'kelas_sendiri', [['Casing HP Custom', 50000, 40], ['Kabel Data Type-C', 35000, 60], ['Tripod Mini', 70000, 20]]],
            ['Kopi Tuntungan', 'Minuman', 'kelas_lain', [['Kopi Sidikalang 200g', 55000, 50], ['Es Kopi Susu Botol', 18000, 80], ['Teh Tarik Sachet (10)', 25000, 45], ['Kopi Gayo 250g', 70000, 30]]],
            ['Cetak Cepat Medan', 'Percetakan', 'kelas_lain', [['Cetak Kartu Nama (1 box)', 40000, 50], ['Cetak Banner 1x2 m', 85000, 20], ['Cetak Stiker A3', 30000, 70]]],
        ];

        foreach ($data as $i => [$usaha, $kat, $asal, $produks]) {
            $n = $i + 1;
            $user = User::create([
                'name' => "Pemilik $usaha", 'email' => "mitra{$n}@4sekawan.test", 'password' => 'password',
                'role' => 'mitra', 'telepon' => '08130000' . str_pad($n, 4, '0', STR_PAD_LEFT),
            ]);
            $mitra = Mitra::create([
                'user_id' => $user->id, 'nama_usaha' => $usaha, 'kategori' => $kat, 'asal' => $asal,
                'kontak' => '08130000' . str_pad($n, 4, '0', STR_PAD_LEFT), 'alamat' => 'Medan, Sumatera Utara',
                'deskripsi' => "Usaha $usaha di bidang $kat.",
                // mitra ke-10 sengaja "menunggu" supaya fitur verifikasi admin bisa diuji
                'status_verifikasi' => $n === 10 ? 'menunggu' : 'terverifikasi',
                'verified_at' => $n === 10 ? null : now(),
            ]);

            foreach ($produks as [$nama, $harga, $jumlah]) {
                $p = Produk::create([
                    'mitra_id' => $mitra->id, 'kategori_id' => $kategori[$kat]->id, 'nama' => $nama,
                    'slug' => Str::slug($nama) . '-' . Str::lower(Str::random(5)),
                    'deskripsi' => "$nama dari $usaha.", 'harga' => $harga, 'stok' => 0, 'stok_minimum' => 5,
                ]);
                $stok->ubah($p, 'awal', $jumlah, 'Stok awal (data contoh)');
            }
        }

        $this->contohTransaksi($pembeli, $stok);
    }

    /** Satu pesanan terbayar + wishlist + ulasan + catatan keuangan, supaya fitur bisa langsung dicoba. */
    private function contohTransaksi(User $pembeli, StokService $stok): void
    {
        $mitra = Mitra::first();
        $p = $mitra->produks()->first();

        $order = Order::create([
            'order_id' => 'ORD-' . now()->format('Ymd') . '-CONTOH1', 'user_id' => $pembeli->id, 'mitra_id' => $mitra->id,
            'total' => $p->harga * 2, 'status' => 'selesai', 'alamat_pengiriman' => $pembeli->alamat, 'dibayar_at' => now(),
        ]);
        $order->items()->create(['produk_id' => $p->id, 'nama_produk' => $p->nama, 'harga' => $p->harga, 'jumlah' => 2]);
        $order->pembayarans()->create(['metode' => 'credit_card', 'status' => 'berhasil', 'waktu_bayar' => now()]);

        $stok->kurangiUntukOrder($order);
        app(\App\Services\KeuanganService::class)->catatPenjualan($order);

        KeuanganMitra::create(['mitra_id' => $mitra->id, 'tipe' => 'pengeluaran', 'jumlah' => 50000, 'keterangan' => 'Biaya langganan software desain', 'tanggal' => now()->toDateString()]);

        Ulasan::create(['user_id' => $pembeli->id, 'produk_id' => $p->id, 'order_id' => $order->id, 'rating' => 5, 'komentar' => 'Hasilnya bagus dan cepat!']);
        Wishlist::create(['user_id' => $pembeli->id, 'produk_id' => $mitra->produks()->skip(1)->first()->id]);
    }
}
