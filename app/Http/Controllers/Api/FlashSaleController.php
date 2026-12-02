<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;

/** Publik (tanpa login): daftar flash sale yang sedang berjalan dan yang akan datang. */
class FlashSaleController extends Controller
{
    public function index()
    {
        $dasar = fn () => FlashSale::with(['produk.fotos', 'produk.mitra:id,nama_usaha'])
            ->whereNull('dibatalkan_at')
            ->whereHas('produk', fn ($q) => $q->tampil()->where('stok', '>', 0));

        $berjalan = $dasar()->berjalan()->whereColumn('terjual', '<', 'stok_promo')->orderBy('selesai_at')->get();
        $akanDatang = $dasar()->where('mulai_at', '>', now())->orderBy('mulai_at')->limit(20)->get();

        return response()->json([
            'sekarang' => now()->toIso8601String(),
            'berjalan' => $berjalan->map(fn ($f) => $this->bentuk($f))->values(),
            'akan_datang' => $akanDatang->map(fn ($f) => $this->bentuk($f))->values(),
        ]);
    }

    private function bentuk(FlashSale $f): array
    {
        $p = $f->produk;

        return [
            'id' => $f->id,
            'slug' => $p->slug,
            'nama' => $p->nama,
            'jenis' => $p->jenis,
            'foto_url' => $p->foto_utama_url,
            'mitra' => $p->mitra?->nama_usaha,
            'harga_normal' => $p->harga,
            'harga_promo' => $f->harga_promo,
            'diskon_persen' => (int) round(100 * (1 - $f->harga_promo / max(1, $p->harga))),
            'stok_promo' => $f->stok_promo,
            'terjual' => $f->terjual,
            'mulai_at' => $f->mulai_at->toIso8601String(),
            'selesai_at' => $f->selesai_at->toIso8601String(),
        ];
    }
}
