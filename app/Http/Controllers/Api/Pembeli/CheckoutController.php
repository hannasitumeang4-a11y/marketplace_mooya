<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Order;
use App\Models\Produk;
use App\Services\MidtransService;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /** True bila SEMUA isi keranjang adalah layanan jasa (tidak perlu alamat pengiriman). */
    private function semuaJasa(Request $r): bool
    {
        $items = Keranjang::where('user_id', $r->user()->id)->with('items.produk:id,jenis')->first()?->items ?? collect();

        return $items->isNotEmpty() && $items->every(fn ($i) => $i->produk && $i->produk->jenis === 'jasa');
    }

    /**
     * Keranjang -> pesanan (menunggu_pembayaran) -> Snap token.
     * Total dihitung di SERVER dari harga database (termasuk harga flash sale yang sedang berjalan).
     */
    public function checkout(Request $r, PesananService $svc, MidtransService $midtrans)
    {
        $jasa = $this->semuaJasa($r);

        $d = $r->validate([
            // Jasa: alamat tidak diperlukan. Barang: alamat bawaan profil, bisa diganti khusus untuk pesanan ini.
            'alamat_pengiriman' => [$jasa ? 'nullable' : 'required', 'string', 'min:10', 'max:500'],
            'catatan' => 'nullable|string|max:255',
        ]);
        $d['alamat_pengiriman'] = $d['alamat_pengiriman'] ?? null;

        $order = $svc->buatDariKeranjang($r->user(), $d);

        return $this->responBayar($order, $svc, $midtrans);
    }

    /**
     * "Beli Sekarang": satu produk langsung jadi pesanan tanpa lewat keranjang.
     * Isi keranjang pembeli TIDAK berubah (dipindah sementara lalu dikembalikan dalam satu transaksi),
     * jadi seluruh aturan stok, flash sale, dan komisi tetap memakai PesananService::buatDariKeranjang.
     */
    public function langsung(Request $r, PesananService $svc, MidtransService $midtrans)
    {
        $user = $r->user();

        $d = $r->validate([
            'produk_id' => 'required|integer|exists:produks,id',
            'jumlah' => 'required|integer|min:1|max:99',
            'alamat_pengiriman' => 'nullable|string|min:10|max:500',
            'catatan' => 'nullable|string|max:255',
        ]);

        $produk = Produk::tampil()->find($d['produk_id']);
        if (! $produk) {
            throw ValidationException::withMessages(['produk_id' => 'Produk tidak tersedia.']);
        }
        if ($d['jumlah'] > $produk->stok) {
            throw ValidationException::withMessages(['jumlah' => "Stok tersedia hanya {$produk->stok}."]);
        }
        if ($produk->jenis !== 'jasa' && empty($d['alamat_pengiriman'])) {
            throw ValidationException::withMessages(['alamat_pengiriman' => 'Alamat pengiriman wajib diisi (minimal 10 karakter).']);
        }

        $data = [
            'alamat_pengiriman' => $produk->jenis === 'jasa' ? null : ($d['alamat_pengiriman'] ?? null),
            'catatan' => $d['catatan'] ?? null,
        ];

        $order = DB::transaction(function () use ($user, $produk, $d, $data, $svc) {
            $keranjang = Keranjang::firstOrCreate(['user_id' => $user->id]);

            // 1. Simpan isi keranjang asli, lalu kosongkan sementara
            $simpanan = $keranjang->items()->get(['produk_id', 'jumlah'])
                ->map(fn ($i) => ['produk_id' => $i->produk_id, 'jumlah' => $i->jumlah])->all();
            $keranjang->items()->delete();

            // 2. Isi hanya dengan produk yang dibeli sekarang
            $keranjang->items()->create(['produk_id' => $produk->id, 'jumlah' => $d['jumlah']]);

            // 3. Buat pesanan lewat alur yang sama dengan checkout keranjang
            $order = $svc->buatDariKeranjang($user, $data);

            // 4. Kembalikan isi keranjang seperti semula
            $keranjang = Keranjang::firstOrCreate(['user_id' => $user->id]);
            $keranjang->items()->delete();
            foreach ($simpanan as $row) {
                $keranjang->items()->create($row);
            }

            return $order;
        });

        return $this->responBayar($order, $svc, $midtrans);
    }

    /** Pesanan sudah ada -> minta Snap token -> kirim ke browser (dipakai checkout keranjang dan Beli Sekarang). */
    private function responBayar(Order $order, PesananService $svc, MidtransService $midtrans)
    {
        try {
            $snap = $midtrans->buatSnapToken($order);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Pesanan dibuat, tetapi token pembayaran gagal dibuat. Buka pesanan lalu tekan Bayar untuk mencoba lagi.',
                'order' => $order,
            ], 502);
        }

        $svc->simpanToken($order, $snap['token']);

        return response()->json([
            'message' => 'Pesanan dibuat. Silakan selesaikan pembayaran.',
            'order' => $order,
            'snap_token' => $snap['token'],
            'redirect_url' => $snap['redirect_url'],
            'client_key' => config('midtrans.client_key'),
            'snap_js_url' => config('midtrans.snap_js'),
        ], 201);
    }
}