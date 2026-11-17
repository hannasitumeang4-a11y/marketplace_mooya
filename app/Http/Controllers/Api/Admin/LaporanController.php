<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /** Ringkasan platform untuk dashboard admin. Laporan transaksi lengkap dikerjakan bersama tahap order/payment. */
    public function ringkasan(Request $r)
    {
        $bayar = Order::whereIn('status', Order::STATUS_SUDAH_BAYAR)
            ->when($r->dari, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($r->sampai, fn ($q, $v) => $q->whereDate('created_at', '<=', $v));

        return [
            'pengguna' => ['pembeli' => User::where('role', 'pembeli')->count(), 'mitra' => User::where('role', 'mitra')->count()],
            'mitra' => [
                'terverifikasi' => Mitra::where('status_verifikasi', 'terverifikasi')->count(),
                'menunggu' => Mitra::where('status_verifikasi', 'menunggu')->count(),
                'ditolak' => Mitra::where('status_verifikasi', 'ditolak')->count(),
            ],
            'produk' => ['total' => Produk::count(), 'aktif' => Produk::where('aktif', true)->count()],
            'penjualan' => ['jumlah_pesanan' => (clone $bayar)->count(), 'total_nilai' => (int) (clone $bayar)->sum('total')],
            'mitra_teratas' => (clone $bayar)->selectRaw('mitra_id, count(*) as pesanan, sum(total) as omzet')
                ->groupBy('mitra_id')->orderByDesc('omzet')->with('mitra:id,nama_usaha')->limit(5)->get(),
        ];
    }
}
