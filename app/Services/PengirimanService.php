<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Pengiriman;
use App\Models\PengirimanEvent;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Kurir VIRTUAL "Mooya Express" (gratis, tanpa API key, tanpa dokumen apa pun).
 *
 * - Resi dibuat otomatis saat pesanan berstatus "dikirim".
 * - Rute jalan diambil dari OSRM publik (gratis); bila gagal dipakai garis lurus.
 * - Posisi kurir dihitung dari WAKTU (bukan disimpan terus-menerus), jadi tidak perlu
 *   queue worker/websocket: setiap kali peta bertanya, server menghitung "kurir ada di mana sekarang".
 */
class PengirimanService
{
    /** [kode, batas progres 0..1, keterangan] */
    public const TAHAP = [
        ['dijemput', 0.00, 'Kurir menjemput paket di toko'],
        ['dalam_perjalanan', 0.08, 'Paket dalam perjalanan menuju alamat tujuan'],
        ['hampir_tiba', 0.90, 'Kurir hampir tiba di alamat tujuan'],
        ['tiba', 1.00, 'Paket tiba di alamat tujuan. Menunggu konfirmasi penerima'],
    ];

    /** Nilai bawaan bila config/kurir.php tidak ada (Medan, layanan peta gratis). Jika ada, isi config yang dipakai. */
    private const KONFIG_BAWAAN = [
        'durasi_simulasi_detik' => 180,
        'pusat_lat' => 3.5952,
        'pusat_lng' => 98.6722,
        'kota' => 'Medan',
        'user_agent' => 'MooyaMarketplace/1.0 (proyek kuliah)',
        'nominatim_url' => 'https://nominatim.openstreetmap.org',
        'osrm_url' => 'https://router.project-osrm.org',
    ];

    /** Menandai jaringan ke layanan peta gagal, agar tidak mengulang percobaan yang pasti gagal. */
    private bool $jaringanGagal = false;

    private static function konfig(string $kunci)
    {
        return config('kurir.' . $kunci) ?? self::KONFIG_BAWAAN[$kunci];
    }

    private const NAMA_KURIR = ['Budi Santoso', 'Rizky Lubis', 'Dimas Siregar', 'Putri Nasution', 'Agus Ginting', 'Fajar Harahap', 'Siti Rahma', 'Andre Tarigan'];
    private const KENDARAAN = ['Motor Honda Beat', 'Motor Yamaha NMAX', 'Motor Honda Vario', 'Motor Suzuki Address'];

    // ------------------------------------------------------------------
    // Membuat pengiriman + resi
    // ------------------------------------------------------------------

    public function mulai(Order $order): Pengiriman
    {
        if ($ada = Pengiriman::where('order_id', $order->id)->first()) {
            return $ada;
        }

        @set_time_limit(120); // geocoding (maks. 1 permintaan/detik) + rute bisa memakan beberapa detik

        $order->loadMissing('mitra');

        // Pemanggilan jaringan dilakukan SEBELUM transaksi database.
        [$aLat, $aLng, $aAlamat] = $this->titik($order->mitra?->alamat, 'mitra-' . $order->mitra_id, 0.4, 2.5);
        [$tLat, $tLng, $tAlamat] = $this->titik($order->alamat_pengiriman, 'order-' . $order->id, 2.0, 7.0);
        [$rute, $jarak, $durNyata] = $this->hitungRute($aLat, $aLng, $tLat, $tLng);

        $durSim = (int) self::konfig('durasi_simulasi_detik');
        $kurir = $this->kurir($order->id);

        // Pesanan lama yang sudah selesai: anggap perjalanan sudah tuntas.
        $mulai = $order->status === 'selesai' ? now()->subSeconds($durSim + 5) : now();

        return DB::transaction(function () use ($order, $aLat, $aLng, $aAlamat, $tLat, $tLng, $tAlamat, $rute, $jarak, $durNyata, $durSim, $kurir, $mulai) {
            if ($ada = Pengiriman::where('order_id', $order->id)->lockForUpdate()->first()) {
                return $ada;
            }

            $p = Pengiriman::create([
                'order_id' => $order->id,
                'resi' => $this->resiBaru(),
                'kurir_nama' => $kurir['nama'],
                'kurir_hp' => $kurir['hp'],
                'kendaraan' => $kurir['kendaraan'],
                'plat' => $kurir['plat'],
                'asal_lat' => $aLat, 'asal_lng' => $aLng, 'asal_alamat' => $aAlamat,
                'tujuan_lat' => $tLat, 'tujuan_lng' => $tLng, 'tujuan_alamat' => $tAlamat,
                'rute' => $rute,
                'jarak_m' => $jarak,
                'durasi_nyata_detik' => $durNyata,
                'durasi_simulasi_detik' => $durSim,
                'mulai_at' => $mulai,
            ]);

            $this->catat($p, 'dibuat', 'Resi dibuat otomatis. Paket diserahkan ke kurir virtual Mooya Express', $aLat, $aLng, $mulai);

            return $p;
        });
    }

    private function resiBaru(): string
    {
        do {
            $resi = 'MYA' . now()->format('ymd') . strtoupper(Str::random(7));
        } while (Pengiriman::where('resi', $resi)->exists());

        return $resi;
    }

    private function kurir(int $seed): array
    {
        $h = crc32('kurir-' . $seed);

        return [
            'nama' => self::NAMA_KURIR[$h % count(self::NAMA_KURIR)],
            'hp' => '0812' . str_pad((string) ($h % 100000000), 8, '0', STR_PAD_LEFT),
            'kendaraan' => self::KENDARAAN[($h >> 4) % count(self::KENDARAAN)],
            'plat' => 'BK ' . (1000 + $h % 8999) . ' ' . chr(65 + ($h >> 3) % 26) . chr(65 + ($h >> 7) % 26),
        ];
    }

    // ------------------------------------------------------------------
    // Posisi kurir (dihitung dari waktu)
    // ------------------------------------------------------------------

    public function progres(Pengiriman $p): float
    {
        $t = $p->mulai_at->diffInSeconds(now(), false);

        return max(0.0, min(1.0, $t / max(1, $p->durasi_simulasi_detik)));
    }

    /** Titik [lat, lng] pada rute untuk progres 0..1. */
    public function titikPada(array $rute, float $progres): array
    {
        $n = count($rute);
        if ($n < 2) {
            return $rute[0];
        }

        $jarak = [0.0];
        for ($i = 1; $i < $n; $i++) {
            $jarak[$i] = $jarak[$i - 1] + self::jarakM($rute[$i - 1][0], $rute[$i - 1][1], $rute[$i][0], $rute[$i][1]);
        }

        $target = $jarak[$n - 1] * $progres;

        for ($i = 1; $i < $n; $i++) {
            if ($jarak[$i] >= $target) {
                $panjang = max(0.0001, $jarak[$i] - $jarak[$i - 1]);
                $f = ($target - $jarak[$i - 1]) / $panjang;

                return [
                    $rute[$i - 1][0] + ($rute[$i][0] - $rute[$i - 1][0]) * $f,
                    $rute[$i - 1][1] + ($rute[$i][1] - $rute[$i - 1][1]) * $f,
                ];
            }
        }

        return $rute[$n - 1];
    }

    /** Status tahap saat ini: [kode, keterangan]. */
    public function tahapSaatIni(float $progres): array
    {
        $now = self::TAHAP[0];
        foreach (self::TAHAP as $t) {
            if ($progres >= $t[1] && ($t[0] !== 'tiba' || $progres >= 1.0)) {
                $now = $t;
            }
        }

        return [$now[0], $now[2]];
    }

    /** Menyimpan riwayat tahap yang sudah terlewati (aman dipanggil berkali-kali). */
    public function sinkron(Pengiriman $p): void
    {
        $progres = $this->progres($p);

        foreach (self::TAHAP as [$kode, $batas, $ket]) {
            if ($progres < $batas || ($kode === 'tiba' && $progres < 1.0)) {
                continue;
            }

            [$lat, $lng] = $this->titikPada($p->rute, $batas);

            try {
                PengirimanEvent::firstOrCreate(
                    ['pengiriman_id' => $p->id, 'kode' => $kode],
                    [
                        'keterangan' => $ket,
                        'lat' => $lat,
                        'lng' => $lng,
                        'waktu' => $p->mulai_at->copy()->addSeconds((int) round($batas * $p->durasi_simulasi_detik)),
                    ]
                );
            } catch (\Illuminate\Database\QueryException $e) {
                // dua permintaan bersamaan mencatat tahap yang sama: abaikan
            }
        }

        if ($progres >= 1.0 && ! $p->selesai_at) {
            $p->update(['selesai_at' => $p->mulai_at->copy()->addSeconds($p->durasi_simulasi_detik)]);
        }
    }

    private function catat(Pengiriman $p, string $kode, string $ket, float $lat, float $lng, Carbon $waktu): void
    {
        PengirimanEvent::create([
            'pengiriman_id' => $p->id, 'kode' => $kode, 'keterangan' => $ket,
            'lat' => $lat, 'lng' => $lng, 'waktu' => $waktu,
        ]);
    }

    // ------------------------------------------------------------------
    // Koordinat + rute (layanan gratis: Nominatim & OSRM)
    // ------------------------------------------------------------------

    /** @return array{0: float, 1: float, 2: ?string} lat, lng, alamat */
    private function titik(?string $alamat, string $seed, float $minKm, float $maxKm): array
    {
        if ($alamat && ($hit = $this->geocode($alamat))) {
            return [$hit[0], $hit[1], $alamat];
        }

        // Alamat tidak ditemukan (umum pada data contoh): titik tiruan yang tetap, di sekitar pusat kota.
        $h = crc32($seed);
        $sudut = (($h % 3600) / 10) * M_PI / 180;
        $km = $minKm + ((($h >> 8) % 1000) / 1000) * ($maxKm - $minKm);
        $lat0 = self::konfig('pusat_lat');
        $lng0 = self::konfig('pusat_lng');

        return [
            round($lat0 + ($km / 111.32) * cos($sudut), 7),
            round($lng0 + ($km / (111.32 * cos(deg2rad($lat0)))) * sin($sudut), 7),
            $alamat,
        ];
    }

    private function geocode(string $alamat): ?array
    {
        $kunci = 'geo:' . md5(mb_strtolower($alamat));
        $simpan = Cache::get($kunci);
        if ($simpan !== null) {
            return $simpan ?: null;
        }

        $hasil = $this->cariNominatim($alamat);
        if ($hasil === null && ! $this->jaringanGagal) {
            $hasil = $this->cariNominatim($alamat . ', ' . self::konfig('kota'));
        }

        // Hanya simpan hasil "tidak ditemukan" bila jaringannya normal; kegagalan jaringan tidak boleh di-cache 30 hari.
        if ($hasil || ! $this->jaringanGagal) {
            Cache::put($kunci, $hasil ?: false, now()->addDays(30));
        }

        return $hasil;
    }

    private function cariNominatim(string $q): ?array
    {
        try {
            $res = Http::timeout(5)
                ->withUserAgent(self::konfig('user_agent'))
                ->acceptJson()
                ->get(rtrim(self::konfig('nominatim_url'), '/') . '/search', [
                    'q' => $q, 'format' => 'jsonv2', 'limit' => 1, 'countrycodes' => 'id',
                ]);
            usleep(1_100_000); // aturan Nominatim: maksimal 1 permintaan per detik

            $hit = $res->successful() ? $res->json('0') : null;
            if (! $hit) {
                return null;
            }

            $lat = (float) $hit['lat'];
            $lng = (float) $hit['lon'];

            // Hasil yang jauh dari kota proyek dianggap salah cari.
            $jauh = self::jarakM($lat, $lng, self::konfig('pusat_lat'), self::konfig('pusat_lng')) > 60000;

            return $jauh ? null : [round($lat, 7), round($lng, 7)];
        } catch (\Throwable $e) {
            $this->jaringanGagal = true;
            report($e);

            return null;
        }
    }

    /** @return array{0: array, 1: int, 2: int} rute [[lat,lng]...], jarak meter, durasi detik */
    private function hitungRute(float $aLat, float $aLng, float $tLat, float $tLng): array
    {
        try {
            $url = rtrim(self::konfig('osrm_url'), '/') . "/route/v1/driving/{$aLng},{$aLat};{$tLng},{$tLat}";
            $res = Http::timeout(8)->withUserAgent(self::konfig('user_agent'))->acceptJson()
                ->get($url, ['overview' => 'full', 'geometries' => 'geojson']);

            if ($res->successful() && $res->json('code') === 'Ok') {
                $r = $res->json('routes.0');
                $titik = array_map(fn ($c) => [round($c[1], 6), round($c[0], 6)], $r['geometry']['coordinates']);

                return [$this->ringkas($titik), (int) round($r['distance']), (int) round($r['duration'])];
            }
        } catch (\Throwable $e) {
            report($e);
        }

        // Cadangan: garis lurus (jarak jalan diperkirakan 1,3x garis lurus, kecepatan ~25 km/jam)
        $rute = [];
        for ($i = 0; $i <= 40; $i++) {
            $f = $i / 40;
            $rute[] = [round($aLat + ($tLat - $aLat) * $f, 6), round($aLng + ($tLng - $aLng) * $f, 6)];
        }
        $jarak = (int) round(self::jarakM($aLat, $aLng, $tLat, $tLng) * 1.3);

        return [$rute, $jarak, (int) round($jarak / 6.9)];
    }

    private function ringkas(array $titik): array
    {
        $n = count($titik);
        if ($n <= 400) {
            return $titik;
        }

        $langkah = (int) ceil($n / 400);
        $hasil = [];
        for ($i = 0; $i < $n; $i += $langkah) {
            $hasil[] = $titik[$i];
        }
        $hasil[] = $titik[$n - 1];

        return $hasil;
    }

    public static function jarakM(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = M_PI / 180;
        $a = sin(($lat2 - $lat1) * $r / 2) ** 2
            + cos($lat1 * $r) * cos($lat2 * $r) * sin(($lng2 - $lng1) * $r / 2) ** 2;

        return 6371000 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}