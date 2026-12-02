<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\KeranjangItem;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/** Keranjang belanja pembeli. Satu keranjang hanya boleh berisi produk dari SATU mitra. */
class KeranjangController extends Controller
{
    private function keranjang(Request $r): Keranjang
    {
        return Keranjang::firstOrCreate(['user_id' => $r->user()->id]);
    }

    /** Item milik keranjang pembeli yang login (item orang lain = 404). */
    private function itemMilik(Request $r, int $itemId): KeranjangItem
    {
        return KeranjangItem::whereHas('keranjang', fn ($q) => $q->where('user_id', $r->user()->id))
            ->with('produk')->findOrFail($itemId);
    }

    private function ringkas(Keranjang $k): array
    {
        $k->load(['items.produk.fotos', 'items.produk.mitra:id,nama_usaha', 'items.produk.flashSaleAktif']);
        $total = 0;

        $items = $k->items->filter(fn ($i) => $i->produk)->map(function ($i) use (&$total) {
            $p = $i->produk;
            $f = $p->flashSaleAktif;
            $harga = ($f && $f->sisa >= $i->jumlah) ? (int) $f->harga_promo : (int) $p->harga;
            $subtotal = $harga * $i->jumlah;
            $total += $subtotal;
            $foto = $p->fotos->firstWhere('is_utama', true) ?? $p->fotos->first();

            return [
                'id' => $i->id,
                'produk_id' => $p->id,
                'nama' => $p->nama,
                'slug' => $p->slug,
                'mitra_id' => $p->mitra_id,
                'mitra' => $p->mitra?->nama_usaha,
                'harga' => $harga,
                'harga_normal' => (int) $p->harga,
                'jenis' => $p->jenis,
                'jumlah' => $i->jumlah,
                'subtotal' => $subtotal,
                'stok' => (int) $p->stok,
                'foto_url' => $foto ? asset('storage/' . $foto->path) : null,
                'tersedia' => (bool) $p->aktif && $p->stok >= $i->jumlah,
            ];
        })->values();

        return [
            'id' => $k->id,
            'mitra' => $items->first()['mitra'] ?? null,
            'jumlah_item' => $items->sum('jumlah'),
            'total' => $total,
            'semua_jasa' => $items->isNotEmpty() && $items->every(fn ($x) => $x['jenis'] === 'jasa'),
            'bisa_checkout' => $items->isNotEmpty() && $items->every(fn ($x) => $x['tersedia']),
            'items' => $items,
        ];
    }

    public function index(Request $r)
    {
        return $this->ringkas($this->keranjang($r));
    }

    public function tambah(Request $r)
    {
        $d = $r->validate([
            'produk_id' => 'required|integer|exists:produks,id',
            'jumlah' => 'required|integer|min:1|max:99',
        ]);

        $produk = Produk::tampil()->find($d['produk_id']);
        if (! $produk) {
            throw ValidationException::withMessages(['produk_id' => 'Produk tidak tersedia.']);
        }

        $k = $this->keranjang($r);

        $mitraLain = $k->items()->whereHas('produk', fn ($q) => $q->where('mitra_id', '!=', $produk->mitra_id))->exists();
        if ($mitraLain) {
            throw ValidationException::withMessages(['produk_id' => 'Keranjang hanya bisa berisi produk dari satu mitra. Selesaikan atau kosongkan keranjang dulu.']);
        }

        $item = $k->items()->where('produk_id', $produk->id)->first();
        $baru = ($item?->jumlah ?? 0) + $d['jumlah'];

        if ($baru > $produk->stok) {
            throw ValidationException::withMessages(['jumlah' => "Stok tersedia hanya {$produk->stok}."]);
        }

        $item ? $item->update(['jumlah' => $baru]) : $k->items()->create(['produk_id' => $produk->id, 'jumlah' => $baru]);

        return response()->json($this->ringkas($k), 201);
    }

    public function ubah(Request $r, int $itemId)
    {
        $d = $r->validate(['jumlah' => 'required|integer|min:1|max:99']);
        $item = $this->itemMilik($r, $itemId);

        if ($d['jumlah'] > $item->produk->stok) {
            throw ValidationException::withMessages(['jumlah' => "Stok tersedia hanya {$item->produk->stok}."]);
        }
        $item->update(['jumlah' => $d['jumlah']]);

        return $this->ringkas($item->keranjang);
    }

    public function hapus(Request $r, int $itemId)
    {
        $item = $this->itemMilik($r, $itemId);
        $k = $item->keranjang;
        $item->delete();

        return $this->ringkas($k);
    }

    public function kosongkan(Request $r)
    {
        $k = $this->keranjang($r);
        $k->items()->delete();

        return $this->ringkas($k);
    }
}
