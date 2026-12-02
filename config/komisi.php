<?php

return [
    // Persentase komisi admin dari setiap pesanan yang sudah dibayar.
    // Nilai awal; admin bisa mengubahnya di menu "Komisi Admin" (tersimpan di tabel pengaturans).
    'persen' => (float) env('KOMISI_PERSEN', 5),
];
