<?php

namespace App\Http\Controllers\Api\Mitra;

use App\Http\Controllers\Concerns\MitraSaatIni;
use App\Http\Controllers\Controller;
use App\Models\StokRiwayat;
use App\Services\StokService;
use Illuminate\Http\Request;

class StokController extends Controller
{
    use MitraSaatIni;

    /** Daftar stok semua produk; ?menipis=1 untuk yang stoknya <= batas minimum. */
    public function index(Request $r)
    {
        return $this->mitra($r)->produks()
            ->select('id', 'nama', 'stok', 'stok_minimum', 'aktif')
            ->when($r->boolean('menipis'), fn ($q) => $q->whereColumn('stok', '<=', 'stok_minimum'))
            ->orderBy('stok')->paginate(20);
    }

    /**
     * tipe: masuk (tambah), keluar (kurangi, mis. rusak/hilang), penyesuaian (isi dengan angka stok sebenarnya).
     */
    public function ubah(Request $r, int $produkId, StokService $stok)
    {
        $produk = $this->mitra($r)->produks()->findOrFail($produkId);

        $d = $r->validate([
            'tipe' => 'required|in:masuk,keluar,penyesuaian',
            'jumlah' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:200',
        ]);

        $delta = match ($d['tipe']) {
            'masuk' => $d['jumlah'],
            'keluar' => -$d['jumlah'],
            'penyesuaian' => $d['jumlah'] - $produk->stok,
        };

        abort_if($delta === 0, 422, 'Tidak ada perubahan stok.');

        $riwayat = $stok->ubah($produk, $d['tipe'], $delta, $d['keterangan'] ?? null, $r->user()->id);

        return response()->json(['stok_sekarang' => $produk->stok, 'riwayat' => $riwayat]);
    }

    public function riwayat(Request $r, ?int $produkId = null)
    {
        $ids = $this->mitra($r)->produks()->when($produkId, fn ($q) => $q->whereKey($produkId))->pluck('id');
        abort_if($produkId && $ids->isEmpty(), 404);

        return StokRiwayat::whereIn('produk_id', $ids)->with('produk:id,nama')->latest()->paginate(20);
    }
}
