<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use App\Services\PesananService;
use Illuminate\Http\Request;

/** Riwayat & status pesanan milik pembeli yang login (pesanan orang lain = 404). */
class PesananController extends Controller
{
    private function milik(Request $r, string $orderId): Order
    {
        return Order::where('user_id', $r->user()->id)->where('order_id', $orderId)->firstOrFail();
    }

    public function index(Request $r, PesananService $svc)
    {
        $r->validate(['status' => 'nullable|in:menunggu_pembayaran,dibayar,diproses,dikirim,selesai,dibatalkan,kedaluwarsa']);
        $svc->kedaluwarsakan();

        return Order::where('user_id', $r->user()->id)
            ->with(['items', 'mitra:id,nama_usaha', 'pembayaran'])
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(10);
    }

    public function show(Request $r, string $orderId, PesananService $svc)
    {
        $svc->kedaluwarsakan();
        $order = $this->milik($r, $orderId)->load(['items', 'mitra:id,nama_usaha,kontak', 'pembayaran']);

        $bisaBayar = $order->status === PesananService::MENUNGGU
            && $order->expired_at && $order->expired_at->isFuture()
            && $order->pembayaran?->snap_token;

        return response()->json($order->toArray() + [
            'bisa_bayar' => (bool) $bisaBayar,
            'client_key' => config('midtrans.client_key'),
            'snap_js_url' => config('midtrans.snap_js'),
        ]);
    }

    /** Tombol "Bayar": memakai ulang Snap token yang ada, atau membuat baru bila belum ada. */
    public function bayar(Request $r, string $orderId, PesananService $svc, MidtransService $midtrans)
    {
        $svc->kedaluwarsakan();
        $order = $this->milik($r, $orderId);
        abort_if($order->status !== PesananService::MENUNGGU, 422, 'Pesanan ini tidak sedang menunggu pembayaran (status: ' . $order->status . ').');

        $bayar = $order->pembayarans()->latest('id')->first();
        if (! $bayar || ! $bayar->snap_token) {
            try {
                $bayar = $svc->simpanToken($order, $midtrans->buatSnapToken($order)['token']);
            } catch (\Throwable $e) {
                report($e);
                return response()->json(['message' => 'Token pembayaran gagal dibuat. Coba lagi sebentar lagi.'], 502);
            }
        }

        return [
            'order_id' => $order->order_id,
            'total' => $order->total,
            'expired_at' => $order->expired_at,
            'snap_token' => $bayar->snap_token,
            'client_key' => config('midtrans.client_key'),
            'snap_js_url' => config('midtrans.snap_js'),
        ];
    }

    /** Cadangan bila webhook tidak masuk: tanya langsung ke Midtrans lalu perbarui status. */
    public function cekStatus(Request $r, string $orderId, PesananService $svc)
    {
        $order = $this->milik($r, $orderId);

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
