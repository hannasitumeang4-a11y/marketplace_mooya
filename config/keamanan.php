<?php

return [
    // Kode OTP email
    'otp_menit'           => (int) env('OTP_MENIT', 5),          // masa berlaku kode
    'otp_maks_percobaan'  => (int) env('OTP_MAKS_PERCOBAAN', 5), // salah input lebih dari ini = kode hangus
    'otp_jeda_kirim'      => (int) env('OTP_JEDA_KIRIM', 60),    // detik sebelum boleh kirim ulang

    // Verifikasi wajah: makin kecil makin ketat (face-api.js: 0.6 longgar, 0.45 seimbang, 0.4 ketat)
    'wajah_ambang'        => (float) env('WAJAH_AMBANG', 0.45),
];
