<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Mitra;
use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Http\Request;

/** Endpoint publik (tanpa login): katalog produk, mitra, kategori, ulasan. */
class KatalogController extends Controller
{
    public function kategori()
    {
        return Kategori::orderBy('nama')->get();
    }

    public function produkIndex(Request $r)
    {
        $r->validate(['sort' => 'nullable|in:terbaru,termurah,termahal,rating', 'per_page' => 'nullable|integer|min:1|max:50']);

        $q = Produk::tampil()
            ->with(['mitra:id,nama_usaha,kategori', 'kategori:id,nama', 'fotos', 'flashSaleAktif'])
            ->withAvg('ulasans as rating_rata', 'rating')
            ->withCount(['ulasans', 'wishlists'])
            ->when($r->q, fn ($x, $v) => $x->where(fn ($w) => $w->where('nama', 'like', "%$v%")->orWhere('deskripsi', 'like', "%$v%")))
            ->when($r->kategori_id, fn ($x, $v) => $x->where('kategori_id', $v))
            ->when($r->mitra_id, fn ($x, $v) => $x->where('mitra_id', $v))
            ->when($r->harga_min, fn ($x, $v) => $x->where('harga', '>=', (int) $v))
            ->when($r->harga_max, fn ($x, $v) => $x->where('harga', '<=', (int) $v))
            ->when($r->boolean('tersedia'), fn ($x) => $x->where('stok', '>', 0));

        match ($r->input('sort', 'terbaru')) {
            'termurah' => $q->orderBy('harga'),
            'termahal' => $q->orderByDesc('harga'),
            'rating' => $q->orderByDesc('rating_rata'),
            default => $q->latest(),
        };

        return $q->paginate($r->integer('per_page', 12));
    }

    public function produkShow(Produk $produk)
    {
        abort_unless($produk->aktif && $produk->mitra->status_verifikasi === 'terverifikasi', 404);

        $produk->load(['mitra:id,nama_usaha,kategori,kontak,logo', 'kategori:id,nama', 'fotos', 'flashSaleAktif'])
            ->loadAvg('ulasans as rating_rata', 'rating')
            ->loadCount(['ulasans', 'wishlists']);

        return $produk;
    }

    public function ulasanProduk(Produk $produk)
    {
        return Ulasan::where('produk_id', $produk->id)
            ->with(['user:id,name,avatar', 'fotos'])
            ->latest()
            ->paginate(10);
    }

    public function mitraIndex(Request $r)
    {
        return Mitra::terverifikasi()
            ->withCount('produks')
            ->when($r->q, fn ($x, $v) => $x->where('nama_usaha', 'like', "%$v%"))
            ->when($r->kategori, fn ($x, $v) => $x->where('kategori', $v))
            ->orderBy('nama_usaha')
            ->paginate(12);
    }

    public function mitraShow(Mitra $mitra)
    {
        abort_unless($mitra->status_verifikasi === 'terverifikasi', 404);

        return $mitra->loadCount('produks')->load(['produks' => fn ($q) => $q->where('aktif', true)->with('fotos')]);
    }
}
