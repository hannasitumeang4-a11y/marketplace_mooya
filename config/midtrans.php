<?php

/*
| Konfigurasi Midtrans (Sandbox). Nilai diambil dari file .env (JANGAN commit .env ke GitHub).
| Setelah mengubah .env jalankan:  php artisan config:clear
*/
$produksi = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);

return [
    'server_key'    => env('MIDTRANS_SERVER_KEY'),
    'client_key'    => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => $produksi,

    // Batas waktu bayar (menit). Midtrans mensyaratkan minimal 5 menit.
    'expiry_menit'  => max(5, (int) env('MIDTRANS_EXPIRY_MENIT', 60)),

    'snap_url' => $produksi
        ? 'https://app.midtrans.com/snap/v1/transactions'
        : 'https://app.sandbox.midtrans.com/snap/v1/transactions',
    'api_url'  => $produksi
        ? 'https://api.midtrans.com/v2'
        : 'https://api.sandbox.midtrans.com/v2',
    'snap_js'  => $produksi
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js',
];
