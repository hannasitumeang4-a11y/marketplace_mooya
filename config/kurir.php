<?php

return [
    // Titik pusat kota (dipakai bila alamat tidak bisa dicari di peta). Ganti sesuai kota proyekmu.
    'pusat_lat' => (float) env('KURIR_PUSAT_LAT', 3.5952),
    'pusat_lng' => (float) env('KURIR_PUSAT_LNG', 98.6722),
    'kota'      => env('KURIR_KOTA', 'Medan'),

    // Lama perjalanan kurir virtual di layar (detik). Dipercepat supaya mudah didemokan.
    'durasi_simulasi_detik' => (int) env('KURIR_DURASI_DETIK', 240),

    // Layanan gratis tanpa API key
    'osrm_url'      => env('KURIR_OSRM_URL', 'https://router.project-osrm.org'),
    'nominatim_url' => env('KURIR_NOMINATIM_URL', 'https://nominatim.openstreetmap.org'),
    'user_agent'    => env('KURIR_USER_AGENT', 'Mooya-Marketplace-TugasKuliah/1.0'),
];
