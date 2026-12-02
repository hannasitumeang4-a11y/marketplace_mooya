<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PengirimanService;
use Illuminate\Http\Request;

/** Pelacakan paket. Pembeli: pesanan sendiri. Mitra: pesanan tokonya. Admin: semua. Selain itu 404. */
class PelacakanController extends Controller
{
    public function show(Request $r, string $orderId, PengirimanService $svc)
    {
        $user = $r->user();
        $q = Order::where('order_id', $orderId);

        if ($user->role === 'pembeli') {
            $q->where('user_id', $user->id);
        } elseif ($user->role === 'mitra') {
            $q->where('mitra_id', $user->mitra?->id ?? 0);
        }

        $order = $q->firstOrFail();
        $p = $order->pengiriman;

        // Cadangan: bila resi belum terbentuk (mis. jaringan gagal saat dikirim), buat sekarang.
        if (! $p && in_array($order->status, ['dikirim', 'selesai'], true)) {
            $p = $svc->mulai($order);
        }

        if (! $p) {
            return response()->json([
                'ada' => false,
                'order_id' => $order->order_id,
                'status_pesanan' => $order->status,
                'pesan' => 'Resi dibuat otomatis begitu mitra menandai pesanan sebagai dikirim.',
            ]);
        }

        $svc->sinkron($p);

        $progres = $svc->progres($p);
        [$kodeTahap, $labelTahap] = $svc->tahapSaatIni($progres);
        [$lat, $lng] = $svc->titikPada($p->rute, $progres);
        $sisa = max(0, (int) round($p->durasi_simulasi_detik * (1 - $progres)));

        $hasil = [
            'ada' => true,
            'order_id' => $order->order_id,
            'status_pesanan' => $order->status,
            'resi' => $p->resi,
            'status' => ['kode' => $kodeTahap, 'label' => $labelTahap],
            'kurir' => ['nama' => $p->kurir_nama, 'hp' => $p->kurir_hp, 'kendaraan' => $p->kendaraan, 'plat' => $p->plat],
            'asal' => ['lat' => $p->asal_lat, 'lng' => $p->asal_lng, 'alamat' => $p->asal_alamat],
            'tujuan' => ['lat' => $p->tujuan_lat, 'lng' => $p->tujuan_lng, 'alamat' => $p->tujuan_alamat],
            'posisi' => ['lat' => round($lat, 6), 'lng' => round($lng, 6)],
            'progres' => round($progres, 4),
            'sisa_detik' => $sisa,
            'jarak_km' => round($p->jarak_m / 1000, 1),
            'estimasi_nyata_menit' => (int) ceil($p->durasi_nyata_detik / 60),
            'simulasi' => true,
            'events' => $p->events()->get()->map(fn ($e) => [
                'kode' => $e->kode, 'keterangan' => $e->keterangan, 'waktu' => $e->waktu->toIso8601String(),
            ]),
        ];

        // Rute berat; klien memintanya sekali saja (?rute=1), selanjutnya hanya posisi.
        if ($r->boolean('rute')) {
            $hasil['rute'] = $p->rute;
        }

        return response()->json($hasil);
    }
}
