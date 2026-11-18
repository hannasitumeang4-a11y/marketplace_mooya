<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Alat uji: mengirim notifikasi Midtrans tiruan ke webhook sendiri (tanpa perlu tunnel).
 *
 *  php artisan midtrans:simulasi ORD-261119-ABC123                  -> settlement (berhasil)
 *  php artisan midtrans:simulasi ORD-261119-ABC123 expire           -> kedaluwarsa
 *  php artisan midtrans:simulasi ORD-261119-ABC123 settlement --palsu   -> signature salah (harus ditolak 403)
 *  Jalankan dua kali untuk menguji notifikasi ganda (tidak boleh diproses dua kali).
 */
class SimulasiNotifikasiMidtrans extends Command
{
    protected $signature = 'midtrans:simulasi {order_id} {status=settlement : settlement|pending|expire|cancel|deny} {--palsu : kirim signature yang salah} {--url= : alamat webhook}';
    protected $description = 'Kirim notifikasi Midtrans tiruan ke webhook (untuk pengujian)';

    private const KODE = ['settlement' => '200', 'pending' => '201', 'expire' => '407', 'cancel' => '200', 'deny' => '202'];

    public function handle(): int
    {
        $order = Order::where('order_id', $this->argument('order_id'))->first();
        if (! $order) {
            $this->error('Order tidak ditemukan.');
            return self::FAILURE;
        }

        $status = $this->argument('status');
        $kode = self::KODE[$status] ?? '200';
        $gross = number_format((float) $order->total, 2, '.', '');   // format Midtrans: "30000.00"
        $kunci = (string) config('midtrans.server_key');
        $waktu = now('Asia/Jakarta')->format('Y-m-d H:i:s');

        $payload = [
            'order_id' => $order->order_id,
            'transaction_id' => (string) Str::uuid(),
            'transaction_status' => $status,
            'transaction_time' => $waktu,
            'settlement_time' => $status === 'settlement' ? $waktu : null,
            'payment_type' => 'bank_transfer',
            'va_numbers' => [['bank' => 'bca', 'va_number' => '81234567890']],
            'status_code' => $kode,
            'gross_amount' => $gross,
            'fraud_status' => 'accept',
            'signature_key' => $this->option('palsu')
                ? 'signature-palsu'
                : hash('sha512', $order->order_id . $kode . $gross . $kunci),
        ];

        $url = $this->option('url') ?: rtrim(config('app.url'), '/') . '/api/midtrans/notifikasi';
        $this->line("POST {$url}");

        $res = Http::acceptJson()->post($url, array_filter($payload, fn ($v) => $v !== null));
        $this->info('HTTP ' . $res->status());
        $this->line($res->body());

        return self::SUCCESS;
    }
}
