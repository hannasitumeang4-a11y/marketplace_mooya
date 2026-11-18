<?php

namespace App\Console\Commands;

use App\Services\PesananService;
use Illuminate\Console\Command;

class KedaluwarsakanPesanan extends Command
{
    protected $signature = 'pesanan:kedaluwarsa';
    protected $description = 'Ubah pesanan yang melewati batas waktu pembayaran menjadi kedaluwarsa';

    public function handle(PesananService $svc): int
    {
        $n = $svc->kedaluwarsakan();
        $this->info("{$n} pesanan diubah menjadi kedaluwarsa.");

        return self::SUCCESS;
    }
}
