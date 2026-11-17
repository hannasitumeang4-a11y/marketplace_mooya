<?php

namespace App\Services;

use App\Models\KeuanganMitra;
use App\Models\Order;

class KeuanganService
{
    /** Untuk Pati: catat pemasukan mitra otomatis saat pesanan dibayar. Idempoten. */
    public function catatPenjualan(Order $order): KeuanganMitra
    {
        return KeuanganMitra::firstOrCreate(
            ['order_id' => $order->id, 'tipe' => 'pemasukan'],
            [
                'mitra_id' => $order->mitra_id,
                'jumlah' => $order->total,
                'keterangan' => "Penjualan {$order->order_id}",
                'tanggal' => now()->toDateString(),
            ]
        );
    }

    /** Ringkasan saldo & arus kas satu mitra, opsional dibatasi tanggal. */
    public function ringkasan(int $mitraId, ?string $dari = null, ?string $sampai = null): array
    {
        $q = KeuanganMitra::where('mitra_id', $mitraId)
            ->when($dari, fn ($x) => $x->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn ($x) => $x->whereDate('tanggal', '<=', $sampai));

        $rows = $q->get(['tipe', 'jumlah', 'tanggal']);
        $total = fn (string $tipe) => (int) $rows->where('tipe', $tipe)->sum('jumlah');

        $pemasukan = $total('pemasukan');
        $pengeluaran = $total('pengeluaran');
        $penarikan = $total('penarikan');

        $perBulan = $rows->groupBy(fn ($r) => $r->tanggal->format('Y-m'))->map(fn ($g, $bulan) => [
            'bulan' => $bulan,
            'pemasukan' => (int) $g->where('tipe', 'pemasukan')->sum('jumlah'),
            'pengeluaran' => (int) $g->where('tipe', 'pengeluaran')->sum('jumlah'),
            'penarikan' => (int) $g->where('tipe', 'penarikan')->sum('jumlah'),
        ])->sortKeys()->values();

        return [
            'total_pemasukan' => $pemasukan,
            'total_pengeluaran' => $pengeluaran,
            'total_penarikan' => $penarikan,
            'laba_bersih' => $pemasukan - $pengeluaran,
            'saldo' => $pemasukan - $pengeluaran - $penarikan,
            'per_bulan' => $perBulan,
        ];
    }

    public function saldo(int $mitraId): int
    {
        return $this->ringkasan($mitraId)['saldo'];
    }
}
