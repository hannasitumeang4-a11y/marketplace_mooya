<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CekMidtrans extends Command
{
    protected $signature = 'mooya:cek-midtrans';
    protected $description = 'Periksa kunci Midtrans Sandbox di .env dan koneksi ke server Midtrans';

    public function handle(): int
    {
        $server = (string) config('midtrans.server_key');
        $client = (string) config('midtrans.client_key');

        $this->line('MIDTRANS_SERVER_KEY : ' . ($server ? substr($server, 0, 12) . '…' : 'KOSONG'));
        $this->line('MIDTRANS_CLIENT_KEY : ' . ($client ? substr($client, 0, 12) . '…' : 'KOSONG'));
        $this->line('Mode                : ' . (config('midtrans.is_production') ? 'PRODUCTION' : 'Sandbox'));

        if (! $server || ! $client) {
            $this->warn('Kunci belum lengkap. Isi MIDTRANS_SERVER_KEY & MIDTRANS_CLIENT_KEY di .env lalu jalankan: php artisan config:clear');
            $this->warn('Tanpa kunci, tombol Bayar berjalan dalam mode SIMULASI (pesanan langsung dianggap dibayar).');
            return self::FAILURE;
        }
        if (! str_starts_with($server, 'SB-Mid-server-')) {
            $this->warn('Server key Sandbox biasanya diawali "SB-Mid-server-". Pastikan memakai kunci Sandbox, bukan Production.');
        }

        try {
            $res = Http::withBasicAuth($server, '')->acceptJson()->asJson()->timeout(15)
                ->post(config('midtrans.snap_url'), [
                    'transaction_details' => ['order_id' => 'CEK-' . now()->format('YmdHis'), 'gross_amount' => 10000],
                ]);
        } catch (\Throwable $e) {
            $this->error('Tidak bisa menghubungi Midtrans: ' . $e->getMessage());
            $this->warn('Jika pesannya "cURL error 60", atur curl.cainfo di php.ini ke berkas cacert.pem.');
            return self::FAILURE;
        }

        if ($res->successful() && $res->json('token')) {
            $this->info('OK. Snap token berhasil dibuat; Midtrans siap dipakai.');
            return self::SUCCESS;
        }

        $this->error('Midtrans menolak: HTTP ' . $res->status() . ' ' . ($res->json('error_messages.0') ?? $res->body()));
        $this->warn('Periksa apakah server key benar dan akun Sandbox aktif.');
        return self::FAILURE;
    }
}
