<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    /** Tombol "Bayar": memakai ulang Snap token yang ada, atau simulasi pembayaran jika Midtrans belum aktif. */
    public function bayar(Request $r, string $orderId, PesananService $svc, MidtransService $midtrans)
    {
        $svc->kedaluwarsakan();
        $order = $this->milik($r, $orderId);
        abort_if($order->status !== PesananService::MENUNGGU, 422, 'Pesanan ini tidak sedang menunggu pembayaran (status: ' . $order->status . ').');

        $serverKey = config('midtrans.server_key');
        $clientKey = config('midtrans.client_key');

        // Jika Midtrans belum dikonfigurasi di .env, jalankan simulasi pembayaran otomatis
        if (empty($serverKey) || empty($clientKey)) {
            $statusEnum = 'berhasil';
            $colInfo = DB::selectOne("SHOW COLUMNS FROM pembayarans WHERE Field = 'status'");
            if ($colInfo && isset($colInfo->Type) && preg_match("/^enum\((.*)\)$/i", $colInfo->Type, $matches)) {
                $allowed = array_map(fn ($v) => trim($v, " '\""), explode(',', $matches[1]));
                foreach (['berhasil', 'settlement', 'lunas', 'paid', 'sukses', 'capture'] as $candidate) {
                    if (in_array($candidate, $allowed, true)) {
                        $statusEnum = $candidate;
                        break;
                    }
                }
            }

            DB::transaction(function () use ($order, $statusEnum) {
                $order->update([
                    'status' => PesananService::DIBAYAR,
                    'dibayar_at' => now(),
                ]);

                $order->pembayarans()->updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'transaction_id' => 'SIM-' . $order->order_id,
                        'metode' => 'simulasi_lokal',
                        'status' => $statusEnum,
                        'waktu_bayar' => now(),
                    ]
                );
            });

            return response()->json([
                'simulated' => true,
                'message' => 'Pembayaran simulasi berhasil! Pesanan sudah dibayar.',
                'order_id' => $order->order_id,
                'status' => $order->fresh()->status,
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