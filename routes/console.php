
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduler untuk mengubah pesanan yang melewati batas pembayaran menjadi kedaluwarsa
\Illuminate\Support\Facades\Schedule::command('pesanan:kedaluwarsa')->everyMinute();
