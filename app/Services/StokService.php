<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Produk;
use App\Models\StokRiwayat;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya pintu untuk mengubah stok, supaya selalu tercatat di stok_riwayats.
 * Dipakai fitur stok mitra (Holi) dan nanti oleh Pati (kurangi stok setelah bayar).
 */
class StokService
{
    public function ubah(Produk $produk, string $tipe, int $delta, ?string $ket = null, ?int $userId = null, ?int $orderId = null): StokRiwayat
    {
        return DB::transaction(function () use ($produk, $tipe, $delta, $ket, $userId, $orderId) {
            $p = Produk::whereKey($produk->id)->lockForUpdate()->firstOrFail();
            $baru = $p->stok + $delta;

            if ($baru < 0) {
                throw ValidationException::withMessages([
                    'stok' => "Stok \"{$p->nama}\" tidak cukup (tersisa {$p->stok}).",
                ]);
            }

            $riwayat = StokRiwayat::create([
                'produk_id' => $p->id,
                'user_id' => $userId,
                'order_id' => $orderId,
                'tipe' => $tipe,
                'jumlah' => $delta,
                'stok_sebelum' => $p->stok,
                'stok_sesudah' => $baru,
                'keterangan' => $ket,
            ]);

            $p->update(['stok' => $baru]);
            $produk->stok = $baru;

            return $riwayat;
        });
    }

    /** Untuk Pati: kurangi stok semua item pesanan setelah bayar. Aman dipanggil dua kali (idempoten). */
    public function kurangiUntukOrder(Order $order): void
    {
        $sudah = StokRiwayat::where('order_id', $order->id)->where('tipe', 'penjualan')->exists();
        if ($sudah) {
            return;
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items()->with('produk')->get() as $item) {
                $this->ubah($item->produk, 'penjualan', -$item->jumlah, "Pesanan {$order->order_id}", null, $order->id);
            }
        });
    }

    /** Untuk Pati: kembalikan stok jika pesanan yang sudah dibayar dibatalkan. */
    public function kembalikanUntukOrder(Order $order): void
    {
        $dikurangi = StokRiwayat::where('order_id', $order->id)->where('tipe', 'penjualan')->exists();
        $sudahKembali = StokRiwayat::where('order_id', $order->id)->where('tipe', 'pengembalian')->exists();
        if (! $dikurangi || $sudahKembali) {
            return;
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items()->with('produk')->get() as $item) {
                $this->ubah($item->produk, 'pengembalian', $item->jumlah, "Pembatalan {$order->order_id}", null, $order->id);
            }
        });
    }
}
