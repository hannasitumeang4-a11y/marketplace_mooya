<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Pembungkus semua komunikasi dengan Midtrans (Snap + Status API).
 * Memakai HTTP client bawaan Laravel, jadi tidak perlu install paket tambahan.
 */
class MidtransService
{
    private function kunci(): string
    {
        $k = config('midtrans.server_key');
        if (! $k) {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY belum diisi di file .env (lalu jalankan php artisan config:clear).');
        }

        return $k;
    }

    /** Request ke Midtrans memakai Basic Auth: Server Key sebagai username, password dikosongkan. */
    private function http()
    {
        return Http::withBasicAuth($this->kunci(), '')->acceptJson()->asJson()->timeout(20);
    }

    /** Buat Snap token untuk sebuah pesanan. Total & item diambil dari database (bukan dari browser). */
    public function buatSnapToken(Order $order): array
    {
        $order->loadMissing(['items', 'user']);

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_id,
                'gross_amount' => (int) $order->total,
            ],
            'item_details' => $order->items->map(fn ($i) => [
                'id' => (string) $i->produk_id,
                'price' => (int) $i->harga,
                'quantity' => (int) $i->jumlah,
                'name' => Str::limit($i->nama_produk, 50, ''),
            ])->values()->all(),
            'customer_details' => array_filter([
                'first_name' => Str::limit($order->user->name, 40, ''),
                'email' => $order->user->email,
                'phone' => $order->user->telepon,
            ]),
            // Batas bayar di Midtrans disamakan dengan expired_at di database
            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s O'),
                'unit' => 'minutes',
                'duration' => (int) config('midtrans.expiry_menit'),
            ],
        ];

        $res = $this->http()->post(config('midtrans.snap_url'), $payload);

        if ($res->failed() || ! $res->json('token')) {
            Log::error('Midtrans: gagal membuat Snap token', ['order' => $order->order_id, 'status' => $res->status(), 'body' => $res->body()]);
            throw new \RuntimeException('Midtrans menolak permintaan token: ' . ($res->json('error_messages.0') ?? 'HTTP ' . $res->status()));
        }

        return ['token' => $res->json('token'), 'redirect_url' => $res->json('redirect_url')];
    }

    /** Ambil status transaksi dari Midtrans. Mengembalikan null bila transaksi belum ada di Midtrans. */
    public function status(string $orderId): ?array
    {
        $res = $this->http()->get(rtrim(config('midtrans.api_url'), '/') . '/' . rawurlencode($orderId) . '/status');
        $json = $res->json() ?? [];

        // Midtrans kadang membalas HTTP 200 dengan status_code "404" di dalam body
        if ($res->status() === 404 || ($json['status_code'] ?? null) === '404') {
            return null;
        }
        if ($res->failed()) {
            throw new \RuntimeException('Gagal menghubungi Midtrans (HTTP ' . $res->status() . ').');
        }

        return $json;
    }

    /** Batalkan transaksi di Midtrans (best effort: kegagalan tidak menghentikan proses). */
    public function batalkan(string $orderId): void
    {
        try {
            $this->http()->post(rtrim(config('midtrans.api_url'), '/') . '/' . rawurlencode($orderId) . '/cancel');
        } catch (\Throwable $e) {
            Log::warning('Midtrans: cancel gagal (diabaikan)', ['order' => $orderId, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Cek keaslian notifikasi.
     * signature_key = SHA512( order_id + status_code + gross_amount + ServerKey )
     * gross_amount dipakai persis seperti yang dikirim Midtrans (contoh "30000.00").
     */
    public function signatureValid(array $n): bool
    {
        $hitung = hash('sha512',
            ($n['order_id'] ?? '') . ($n['status_code'] ?? '') . ($n['gross_amount'] ?? '') . $this->kunci());

        return hash_equals($hitung, (string) ($n['signature_key'] ?? ''));
    }
}
