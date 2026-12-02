<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Ulasan;
use App\Services\MidtransService;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Riwayat & status pesanan milik pembeli yang login (pesanan orang lain = 404). */
class PesananController extends Controller
{
    private function milik(Request $r, string $orderId): Order
    {
        return Order::where('user_id', $r->user()->id)->where('order_id', $orderId)->firstOrFail();
    }

    /**
     * Sinkron otomatis ke Midtrans untuk pesanan yang masih menunggu pembayaran.
     * Webhook Midtrans tidak bisa menjangkau 127.0.0.1, jadi tanpa ini pembeli harus menekan "Cek Status" manual.
     * Dibatasi 1x per 8 detik per pesanan. Gagal/belum ada transaksi di Midtrans = diabaikan.
     * Mengembalikan true bila sinkron dicoba (model perlu di-refresh).
     */
    private function sinkronOtomatis(Order $order, PesananService $svc): bool
    {
        if ($order->status !== PesananService::MENUNGGU || empty(config('midtrans.server_key'))) {
            return false;
        }
        if (! Cache::add('sinkron-midtrans:' . $order->id, 1, 8)) {
            return false;
        }

        try {
            $svc->sinkronStatus($order);
        } catch (\Throwable $e) {
            return false;
        }

        return true;
    }

    public function index(Request $r, PesananService $svc)
    {
        $r->validate(['status' => 'nullable|in:menunggu_pembayaran,dibayar,diproses,dikirim,selesai,dibatalkan,kedaluwarsa']);
        $svc->kedaluwarsakan();

        $halaman = Order::where('user_id', $r->user()->id)
            ->with(['items', 'mitra:id,nama_usaha', 'pembayaran', 'pengiriman:id,order_id,resi,kurir_nama'])
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(10);

        // Perbarui status pesanan yang masih menunggu (maks. 5 per halaman agar cepat)
        $dicek = 0;
        $halaman->getCollection()->each(function ($o) use ($svc, &$dicek) {
            if ($dicek < 5 && $this->sinkronOtomatis($o, $svc)) {
                $o->refresh();
                $dicek++;
            }
        });

        // Tandai item yang sudah diulas, supaya tombol "Beri Ulasan" tidak muncul dua kali.
        $diulas = Ulasan::where('user_id', $r->user()->id)->pluck('produk_id')->all();
        $halaman->getCollection()->each(fn ($o) => $o->items->each(
            fn ($i) => $i->setAttribute('sudah_diulas', in_array($i->produk_id, $diulas))
        ));

        return $halaman;
    }

    public function show(Request $r, string $orderId, PesananService $svc)
    {
        $svc->kedaluwarsakan();
        $order = $this->milik($r, $orderId);
        if ($this->sinkronOtomatis($order, $svc)) {
            $order->refresh();
        }
        $order->load(['items', 'mitra:id,nama_usaha,kontak', 'pembayaran', 'pengiriman:id,order_id,resi,kurir_nama']);

        $bisaBayar = $order->status === PesananService::MENUNGGU
            && $order->expired_at && $order->expired_at->isFuture()
            && $order->pembayaran?->snap_token;

        return response()->json($order->toArray() + [
            'bisa_bayar' => (bool) $bisaBayar,
            'client_key' => config('midtrans.client_key'),
            'snap_js_url' => config('midtrans.snap_js'),
        ]);
    }

    /** Tombol "Bayar": memakai ulang Snap token yang ada, atau simulasi pembayaran jika Midtrans belum aktif. */
    public function bayar(Request $r, string $orderId, PesananService $svc, MidtransService $midtrans)
    {
        $svc->kedaluwarsakan();
        $order = $this->milik($r, $orderId);
        abort_if($order->status !== PesananService::MENUNGGU, 422, 'Pesanan ini tidak sedang menunggu pembayaran (status: ' . $order->status . ').');

        $serverKey = config('midtrans.server_key');
        $clientKey = config('midtrans.client_key');

        // Midtrans belum dikonfigurasi: simulasi lewat jalur yang sama dengan pembayaran sungguhan
        if (empty($serverKey) || empty($clientKey)) {
            $order = $svc->bayarSimulasi($order);

            return response()->json([
                'simulated' => true,
                'message' => 'Pembayaran simulasi berhasil! Pesanan sudah dibayar.',
                'order_id' => $order->order_id,
                'status' => $order->status,
            ]);
        }

        $bayar = $order->pembayarans()->latest('id')->first();
        if (! $bayar || ! $bayar->snap_token) {
            try {
                $bayar = $svc->simpanToken($order, $midtrans->buatSnapToken($order)['token']);
            } catch (\Throwable $e) {
                report($e);
                return response()->json(['message' => 'Token pembayaran gagal dibuat. Periksa MIDTRANS_SERVER_KEY di .env.'], 502);
            }
        }

        return [
            'order_id' => $order->order_id,
            'total' => $order->total,
            'expired_at' => $order->expired_at,
            'snap_token' => $bayar->snap_token,
            'client_key' => $clientKey,
            'snap_js_url' => config('midtrans.snap_js'),
        ];
    }

    /** Cadangan bila webhook tidak masuk: tanya langsung ke Midtrans lalu perbarui status. */
    public function cekStatus(Request $r, string $orderId, PesananService $svc)
    {
        $order = $this->milik($r, $orderId);

        if (empty(config('midtrans.server_key'))) {
            return [
                'order_id' => $order->order_id,
                'status' => $order->status,
                'dibayar_at' => $order->dibayar_at,
                'pembayaran' => $order->pembayarans()->latest('id')->first()?->only(['metode', 'status', 'waktu_bayar']),
            ];
        }

        try {
            $order = $svc->sinkronStatus($order);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gagal menghubungi Midtrans. Coba lagi sebentar lagi.'], 502);
        }

        return [
            'order_id' => $order->order_id,
            'status' => $order->status,
            'dibayar_at' => $order->dibayar_at,
            'pembayaran' => $order->pembayarans()->latest('id')->first()?->only(['metode', 'status', 'waktu_bayar']),
        ];
    }

    public function batalkan(Request $r, string $orderId, PesananService $svc)
    {
        $order = $this->milik($r, $orderId);

        try {
            $order = $svc->batalkan($order);
        } catch (\RuntimeException $e) {
            report($e);
            return response()->json(['message' => 'Gagal menghubungi Midtrans. Coba lagi sebentar lagi.'], 502);
        }

        return ['message' => 'Pesanan dibatalkan.', 'status' => $order->status];
    }

    /** Pembeli mengonfirmasi pesanan sudah diterima. */
    public function terima(Request $r, string $orderId)
    {
        $order = $this->milik($r, $orderId);
        abort_if($order->status !== PesananService::DIKIRIM, 422, 'Hanya pesanan berstatus "dikirim" yang bisa dikonfirmasi diterima.');
        $order->update(['status' => PesananService::SELESAI]);

        return ['message' => 'Terima kasih! Pesanan selesai.', 'status' => $order->status];
    }
}