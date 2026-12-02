<?php

namespace App\Http\Controllers\Api\Mitra;

use App\Http\Controllers\Concerns\MitraSaatIni;
use App\Http\Controllers\Controller;
use App\Services\PengirimanService;
use App\Services\PesananService;
use Illuminate\Http\Request;

/** Mitra memproses pesanan miliknya: dibayar -> diproses -> dikirim (resi + kurir virtual dibuat otomatis). */
class PesananStatusController extends Controller
{
    use MitraSaatIni;

    private const ALUR = [
        PesananService::DIBAYAR => PesananService::DIPROSES,
        PesananService::DIPROSES => PesananService::DIKIRIM,
    ];

    public function ubah(Request $r, int $id, PengirimanService $pengiriman)
    {
        $d = $r->validate(['status' => 'required|in:diproses,dikirim']);
        $order = $this->mitra($r)->orders()->findOrFail($id);   // hanya pesanan toko sendiri

        abort_unless(
            (self::ALUR[$order->status] ?? null) === $d['status'],
            422,
            "Status tidak bisa diubah dari {$order->status} ke {$d['status']}."
        );

        $order->update(['status' => $d['status']]);

        if ($d['status'] === PesananService::DIKIRIM) {
            try {
                $pengiriman->mulai($order);
            } catch (\Throwable $e) {
                report($e); // pelacakan akan membuat resi saat pertama kali dibuka
            }
        }

        return $order->load(['items', 'pengiriman']);
    }
}
