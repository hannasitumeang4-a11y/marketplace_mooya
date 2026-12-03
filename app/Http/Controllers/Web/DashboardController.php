<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\Produk;
use App\Models\ProdukFoto;
use App\Models\StokRiwayat;
use App\Models\UlasanPlatform;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function redirect(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'pembeli' => redirect()->route('pembeli.katalog'),
            'mitra'   => redirect()->route('mitra.dashboard'),
            'admin'   => redirect()->route('admin.dashboard'),
            default   => abort(403, 'Role tidak dikenali.')
        };
    }

    private function getMitraOrFail(Request $request): Mitra
    {
        $mitra = $request->user()->mitra;
        if (! $mitra) {
            abort(403, 'Akun Anda belum terhubung dengan data Mitra.');
        }
        return $mitra;
    }

    // =====================================================
    // BAGIAN MITRA
    // =====================================================

    public function mitra(Request $request)
    {
        $mitra = $this->getMitraOrFail($request);

        $totalProduk = Produk::where('mitra_id', $mitra->id)->count();
        $pesananMasuk = Order::where('mitra_id', $mitra->id)->count();
        $pesananPerluProses = Order::where('mitra_id', $mitra->id)
            ->whereIn('status', ['dibayar', 'diproses'])
            ->count();

        $totalPenjualan = Order::where('mitra_id', $mitra->id)
            ->whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])
            ->sum('total');

        $totalKomisi = Order::where('mitra_id', $mitra->id)
            ->whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])
            ->sum('komisi_nominal');

        $pesananTerbaru = Order::with(['user', 'items'])
            ->where('mitra_id', $mitra->id)
            ->latest()
            ->take(5)
            ->get();

        return view('mitra.dashboard', compact(
            'mitra',
            'totalProduk',
            'pesananMasuk',
            'pesananPerluProses',
            'totalPenjualan',
            'totalKomisi',
            'pesananTerbaru'
        ));
    }

    public function produk(Request $request)
    {
        $mitra = $this->getMitraOrFail($request);

        $produks = Produk::with(['fotos', 'kategori'])
            ->where('mitra_id', $mitra->id)
            ->latest()
            ->get();

        $kategoris = Kategori::orderBy('nama')->get();

        // Tambah produk hanya untuk mitra yang sudah diverifikasi admin
        $bolehTambah = $mitra->status_verifikasi === 'terverifikasi';

        return view('mitra.produk', compact('mitra', 'produks', 'kategoris', 'bolehTambah'));
    }

    public function produkStore(Request $request)
    {
        $mitra = $this->getMitraOrFail($request);

        if ($mitra->status_verifikasi !== 'terverifikasi') {
            $alasan = $mitra->status_verifikasi === 'ditolak'
                ? 'Pendaftaran tokomu ditolak admin.'
                : 'Tokomu masih menunggu verifikasi admin.';

            return back()->withInput()->with('error', $alasan . ' Kamu bisa menambah produk setelah toko terverifikasi.');
        }

        $data = $request->validate([
            'nama'        => 'required|string|max:150',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'jenis'       => 'nullable|in:barang,jasa',
            'harga'       => 'required|integer|min:100',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::transaction(function () use ($request, $mitra, $data) {
            $slug = Str::slug($data['nama']) . '-' . strtolower(Str::random(5));

            $produk = Produk::create([
                'mitra_id'     => $mitra->id,
                'kategori_id'  => $data['kategori_id'] ?? null,
                'nama'         => $data['nama'],
                'slug'         => $slug,
                'deskripsi'    => $data['deskripsi'] ?? null,
                'harga'        => $data['harga'],
                'jenis'        => $data['jenis'] ?? 'barang',
                'stok'         => $data['stok'],
                'stok_minimum' => 5,
                'aktif'        => true,
            ]);

            if ($data['stok'] > 0) {
                StokRiwayat::create([
                    'produk_id'    => $produk->id,
                    'user_id'      => $request->user()->id,
                    'tipe'         => 'awal',
                    'jumlah'       => $data['stok'],
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $data['stok'],
                    'keterangan'   => 'Stok awal produk baru',
                ]);
            }

            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('produk', 'public');
                ProdukFoto::create([
                    'produk_id' => $produk->id,
                    'path'      => $path,
                    'is_utama'  => true,
                    'urutan'    => 1,
                ]);
            }
        });

        return redirect()->route('mitra.produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function produkUpdate(Request $request, int $id)
    {
        $mitra = $this->getMitraOrFail($request);
        $produk = Produk::where('mitra_id', $mitra->id)->findOrFail($id);

        $data = $request->validate([
            'nama'        => 'required|string|max:150',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'jenis'       => 'nullable|in:barang,jasa',
            'harga'       => 'required|integer|min:100',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'aktif'       => 'nullable|boolean',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        DB::transaction(function () use ($request, $produk, $data) {
            $stokLama = $produk->stok;
            $stokBaru = (int) $data['stok'];

            $produk->update([
                'nama'        => $data['nama'],
                'kategori_id' => $data['kategori_id'] ?? null,
                'jenis'       => $data['jenis'] ?? $produk->jenis,
                'harga'       => $data['harga'],
                'stok'        => $stokBaru,
                'deskripsi'   => $data['deskripsi'] ?? null,
                'aktif'       => $request->has('aktif') ? (bool) $request->aktif : $produk->aktif,
                // pilihan mitra sendiri: bukan lagi "nonaktif otomatis"
                'nonaktif_otomatis' => $request->has('aktif') ? false : $produk->nonaktif_otomatis,
            ]);

            if ($stokLama !== $stokBaru) {
                StokRiwayat::create([
                    'produk_id'    => $produk->id,
                    'user_id'      => $request->user()->id,
                    'tipe'         => 'penyesuaian',
                    'jumlah'       => $stokBaru - $stokLama,
                    'stok_sebelum' => $stokLama,
                    'stok_sesudah' => $stokBaru,
                    'keterangan'   => 'Perubahan stok melalui dashboard mitra',
                ]);
            }

            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('produk', 'public');
                ProdukFoto::where('produk_id', $produk->id)->update(['is_utama' => false]);
                ProdukFoto::create([
                    'produk_id' => $produk->id,
                    'path'      => $path,
                    'is_utama'  => true,
                    'urutan'    => 1,
                ]);
            }
        });

        return redirect()->route('mitra.produk')->with('success', 'Perubahan produk berhasil disimpan!');
    }

    public function produkDestroy(Request $request, int $id)
    {
        $mitra = $this->getMitraOrFail($request);
        $produk = Produk::with('fotos')->where('mitra_id', $mitra->id)->findOrFail($id);

        foreach ($produk->fotos as $foto) {
            Storage::disk('public')->delete($foto->path);
        }

        $produk->delete();

        return redirect()->route('mitra.produk')->with('success', 'Produk berhasil dihapus!');
    }

    public function pesanan(Request $request)
    {
        $mitra = $this->getMitraOrFail($request);

        $query = Order::with(['user', 'items.produk.fotos', 'pembayaran', 'pengiriman'])
            ->where('mitra_id', $mitra->id)
            ->latest();

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        $orders = $query->get();

        return view('mitra.pesanan', compact('mitra', 'orders'));
    }

    public function pesananStatus(Request $request, int $id)
    {
        $mitra = $this->getMitraOrFail($request);
        $order = Order::where('mitra_id', $mitra->id)->findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:diproses,dikirim,selesai',
        ]);

        if (! in_array($order->status, ['dibayar', 'diproses', 'dikirim'], true)) {
            return back()->with('error', 'Status pesanan belum bisa diubah karena pembayaran belum selesai.');
        }

        if ($order->jenis === 'jasa' && $data['status'] === 'dikirim') {
            return back()->with('error', 'Pesanan jasa tidak dikirim. Setelah dikerjakan, langsung tandai Selesai.');
        }

        $order->update(['status' => $data['status']]);

        // Resi + kurir virtual dibuat otomatis begitu pesanan dikirim.
        if ($data['status'] === 'dikirim') {
            try {
                app(\App\Services\PengirimanService::class)->mulai($order);
            } catch (\Throwable $e) {
                report($e);

                // Jangan diam: mitra perlu tahu kalau resi/kurir gagal dibuat (mis. alamat toko kosong atau rute gagal diambil).
                return back()->with('error', "Pesanan #{$order->order_id} sudah ditandai DIKIRIM, tetapi resi dan kurir gagal dibuat: "
                    . \Illuminate\Support\Str::limit($e->getMessage(), 160)
                    . ' Periksa alamat toko di Profil, lalu pembeli bisa menekan Lacak Paket untuk mencoba lagi.');
            }
        }

        return back()->with('success', "Status pesanan #{$order->order_id} diperbarui menjadi " . strtoupper($data['status']) . ".");
    }

    // =====================================================
    // BAGIAN ADMIN
    // =====================================================

    public function admin()
    {
        $totalMitra = Mitra::count();
        $mitraPending = Mitra::where('status_verifikasi', 'menunggu')->count();
        $totalProduk = Produk::count();
        $totalPembeli = User::where('role', 'pembeli')->count();

        $statusSukses = ['dibayar', 'diproses', 'dikirim', 'selesai'];
        $totalTransaksiSukses = Order::whereIn('status', $statusSukses)->count();
        $totalOmzet = Order::whereIn('status', $statusSukses)->sum('total');
        $totalKomisi = Order::whereIn('status', $statusSukses)->sum('komisi_nominal');
        $ratingPlatform = round((float) UlasanPlatform::avg('rating'), 1);
        $jumlahUlasanPlatform = UlasanPlatform::count();

        $mitraMenunggu = Mitra::with('user')
            ->where('status_verifikasi', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        $transaksiTerbaru = Order::with(['user', 'mitra'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalMitra',
            'mitraPending',
            'totalProduk',
            'totalPembeli',
            'totalTransaksiSukses',
            'totalOmzet',
            'totalKomisi',
            'ratingPlatform',
            'jumlahUlasanPlatform',
            'mitraMenunggu',
            'transaksiTerbaru'
        ));
    }

    public function adminMitra(Request $request)
    {
        $query = Mitra::with(['user'])->withCount('produks')->latest();

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status_verifikasi', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_usaha', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%")
                    ->orWhere('asal', 'like', "%{$q}%");
            });
        }

        $mitras = $query->get();

        return view('admin.mitra', compact('mitras'));
    }

    public function adminMitraVerifikasi(Request $request, int $id)
    {
        $mitra = Mitra::findOrFail($id);

        $data = $request->validate([
            'status_verifikasi'  => 'required|in:terverifikasi,ditolak,menunggu',
            'catatan_verifikasi' => 'nullable|string|max:255',
        ]);

        $mitra->update([
            'status_verifikasi'  => $data['status_verifikasi'],
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
            'verified_at'        => $data['status_verifikasi'] === 'terverifikasi' ? now() : null,
        ]);

        // Produk ikut menyesuaikan: tidak terverifikasi = semua produk nonaktif, terverifikasi = produk otomatis pulih
        app(\App\Services\AkunMitraService::class)->sinkron($mitra);

        $catatan = $data['status_verifikasi'] === 'terverifikasi' ? '' : ' Semua produknya otomatis dinonaktifkan.';

        return back()->with('success', "Status verifikasi {$mitra->nama_usaha} diubah menjadi " . strtoupper($data['status_verifikasi']) . "." . $catatan);
    }

    public function adminProduk(Request $request)
    {
        $query = Produk::with(['mitra', 'kategori', 'fotos'])->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('nama', 'like', "%{$q}%");
        }

        if ($request->filled('mitra_id')) {
            $query->where('mitra_id', $request->mitra_id);
        }

        $produks = $query->get();
        $mitras = Mitra::orderBy('nama_usaha')->get();

        return view('admin.produk', compact('produks', 'mitras'));
    }

    public function adminProdukToggle(int $id)
    {
        $produk = Produk::findOrFail($id);
        $produk->update(['aktif' => ! $produk->aktif, 'nonaktif_otomatis' => false]);

        return back()->with('success', "Status produk '{$produk->nama}' berhasil diperbarui.");
    }

    public function adminProdukDestroy(int $id)
    {
        $produk = Produk::with('fotos')->findOrFail($id);
        foreach ($produk->fotos as $foto) {
            Storage::disk('public')->delete($foto->path);
        }
        $produk->delete();

        return back()->with('success', 'Produk berhasil dihapus oleh Admin.');
    }

    public function transaksi(Request $request)
    {
        $query = Order::with(['user', 'mitra', 'items', 'pembayaran', 'pengiriman'])->latest();

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('order_id', 'like', "%{$q}%");
        }

        $orders = $query->get();

        return view('admin.transaksi', compact('orders'));
    }

    public function laporan(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $statusSukses = ['dibayar', 'diproses', 'dikirim', 'selesai'];

        $orders = Order::with(['user', 'mitra', 'items'])
            ->whereIn('status', $statusSukses)
            ->whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai)
            ->latest()
            ->get();

        $totalPendapatan = $orders->sum('total');
        $totalTransaksi = $orders->count();
        $totalItemTerjual = $orders->sum(fn ($o) => $o->items->sum('jumlah'));

        // Rekap penjualan per mitra dalam periode terpilih
        $rekapMitra = Mitra::withCount(['orders as jumlah_transaksi' => function ($q) use ($statusSukses, $dari, $sampai) {
            $q->whereIn('status', $statusSukses)
              ->whereDate('created_at', '>=', $dari)
              ->whereDate('created_at', '<=', $sampai);
        }])
        ->withSum(['orders as total_omzet' => function ($q) use ($statusSukses, $dari, $sampai) {
            $q->whereIn('status', $statusSukses)
              ->whereDate('created_at', '>=', $dari)
              ->whereDate('created_at', '<=', $sampai);
        }], 'total')
        ->orderByDesc('total_omzet')
        ->get();

        return view('admin.laporan', compact(
            'dari',
            'sampai',
            'orders',
            'totalPendapatan',
            'totalTransaksi',
            'totalItemTerjual',
            'rekapMitra'
        ));
    }
}