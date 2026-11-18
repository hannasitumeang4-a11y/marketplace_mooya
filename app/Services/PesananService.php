<?php

namespace App\Services;

use App\Models\Keranjang;
use App\Models\KeuanganMitra;
use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Otak alur pesanan -> pembayaran.
 *
 * Keranjang --checkout--> Order (menunggu_pembayaran)
 *          --bayar--> dibayar --> diproses --> dikirim --> selesai
 *          --lewat batas waktu--> kedaluwarsa
 *          --dibatalkan / ditolak--> dibatalkan
 */
class PesananService
{
    public const MENUNGGU = 'menunggu_pembayaran';
    public const DIBAYAR = 'dibayar';
    public const DIPROSES = 'diproses';
    public const DIKIRIM = 'dikirim';
    public const SELESAI = 'selesai';
    public const DIBATALKAN = 'dibatalkan';
    public const KEDALUWARSA = 'kedaluwarsa';

    public function __construct(private StokService $stok, private MidtransService $midtrans)
    {
    }

    // ------------------------------------------------------------------
    // 1. CHECKOUT: keranjang -> pesanan
    // ------------------------------------------------------------------

    /**
     * Membuat pesanan dari keranjang.
     * Semua harga & stok dibaca dari DATABASE (bukan dari browser).
     * Seluruh proses dalam satu transaksi.
     */
    public function buatDariKeranjang(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            $keranjang = Keranjang::where('user_id', $user->id)
                ->with('items')
                ->lockForUpdate()
                ->first();

            if (! $keranjang || $keranjang->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'keranjang' => 'Keranjang masih kosong.'
                ]);
            }

            $tabel = (new Produk)->getTable();

            $produks = Produk::tampil()
                ->whereIn($tabel . '.id', $keranjang->items->pluck('produk_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $pesan = [];
            $baris = [];
            $total = 0;

            foreach ($keranjang->items as $item) {
                $p = $produks->get($item->produk_id);

                if (! $p) {
                    $pesan[] = 'Ada produk di keranjang yang sudah tidak tersedia. Hapus produk tersebut lalu coba lagi.';
                    continue;
                }

                if ($p->stok < $item->jumlah) {
                    $pesan[] = "Stok \"{$p->nama}\" tidak cukup (tersisa {$p->stok}).";
                    continue;
                }

                $total += $p->harga * $item->jumlah;

                $baris[] = [
                    'produk_id' => $p->id,
                    'nama_produk' => $p->nama,
                    'harga' => $p->harga,
                    'jumlah' => $item->jumlah
                ];
            }

            if ($produks->pluck('mitra_id')->unique()->count() > 1) {
                $pesan[] = 'Keranjang berisi produk dari lebih dari satu mitra. Kosongkan keranjang lalu belanja per mitra.';
            }

            if ($pesan) {
                throw ValidationException::withMessages([
                    'keranjang' => array_values(array_unique($pesan))
                ]);
            }

            $order = Order::create([
                'order_id' => $this->kodeBaru(),
                'user_id' => $user->id,
                'mitra_id' => $produks->first()->mitra_id,
                'total' => $total,
                'status' => self::MENUNGGU,
                'alamat_pengiriman' => $data['alamat_pengiriman'],
                'catatan' => $data['catatan'] ?? null,
                'expired_at' => now()->addMinutes(
                    (int) config('midtrans.expiry_menit')
                ),
            ]);

            foreach ($baris as $b) {
                $order->items()->create($b);
            }

            $keranjang->items()->delete();

            return $order->load('items');
        });
    }

    private function kodeBaru(): string
    {
        do {
            $kode = 'ORD-' . now()->format('ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_id', $kode)->exists());

        return $kode;
    }

    public function simpanToken(Order $order, string $token): Pembayaran
    {
        return Pembayaran::updateOrCreate(
            ['order_id' => $order->id],
            [
                'snap_token' => $token,
                'status' => 'pending'
            ]
        );
    }

    // ------------------------------------------------------------------
    // 2. NOTIFIKASI / STATUS MIDTRANS -> STATUS PESANAN
    // ------------------------------------------------------------------

    /**
     * Terjemahkan status Midtrans ke status pesanan kita.
     * null = tidak diproses.
     */
    public static function petakan(array $n): ?string
    {
        $ts = $n['transaction_status'] ?? '';
        $fraud = $n['fraud_status'] ?? 'accept';

        return match ($ts) {
            'settlement' => self::DIBAYAR,

            'capture' => $fraud === 'challenge'
                ? self::MENUNGGU
                : self::DIBAYAR,

            'pending' => self::MENUNGGU,
            'expire' => self::KEDALUWARSA,

            'cancel', 'deny', 'failure' => self::DIBATALKAN,

            default => null,
        };
    }

    /**
     * Dipakai oleh webhook Midtrans DAN tombol cek status.
     * Aman dipanggil berkali-kali (idempoten).
     */
    public function terapkanStatusMidtrans(array $n): Order
    {
        return DB::transaction(function () use ($n) {
            $order = Order::where('order_id', $n['order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $nominal = (int) round((float) ($n['gross_amount'] ?? 0));

            if ($nominal !== (int) $order->total) {
                Log::warning(
                    'Midtrans: nominal tidak sama dengan total pesanan',
                    [
                        'order' => $order->order_id,
                        'nominal' => $nominal,
                        'total' => $order->total
                    ]
                );

                throw new \UnexpectedValueException(
                    'Nominal tidak sama dengan total pesanan.'
                );
            }

            // Sudah dibayar sebelumnya: notifikasi ganda diabaikan.
            if (in_array($order->status, Order::STATUS_SUDAH_BAYAR, true)) {
                return $order;
            }

            $baru = self::petakan($n);

            if ($baru === null) {
                Log::info(
                    'Midtrans: status tidak ditangani',
                    [
                        'order' => $order->order_id,
                        'status' => $n['transaction_status'] ?? null
                    ]
                );

                return $order;
            }

            $this->catatPembayaran($order, $n, $baru);

            if ($baru === self::DIBAYAR) {
                // Pembayaran yang masuk tepat di batas waktu tetap diterima.
                $this->prosesBerhasil($order);

            } elseif (
                in_array($baru, [self::KEDALUWARSA, self::DIBATALKAN], true)
                && $order->status === self::MENUNGGU
            ) {
                $order->update(['status' => $baru]);
            }

            return $order->refresh();
        });
    }

    /**
     * Mencatat pembayaran dengan status internal database,
     * bukan menyimpan status mentah dari Midtrans.
     */
    private function catatPembayaran(Order $order, array $n, string $baru): void
    {
        $bayar = $order->pembayarans()->latest('id')->first()
            ?? new Pembayaran(['order_id' => $order->id]);

        $metode = $n['payment_type'] ?? null;

        if (
            $metode === 'bank_transfer'
            && ! empty($n['va_numbers'][0]['bank'])
        ) {
            $metode .= ' ' . strtoupper($n['va_numbers'][0]['bank']);
        }

        // Pemetaan status Midtrans ke ENUM pembayarans.status.
        $statusMidtrans = $n['transaction_status'] ?? '';

        $statusPembayaran = match ($statusMidtrans) {
            'settlement' => 'berhasil',

            'capture' => ($n['fraud_status'] ?? '') === 'challenge'
                ? 'pending'
                : 'berhasil',

            'pending' => 'pending',
            'expire' => 'kedaluwarsa',
            'cancel' => 'dibatalkan',
            'deny', 'failure' => 'gagal',

            // Jika status tidak dikenal, pertahankan status sebelumnya.
            default => $bayar->status ?? 'pending',
        };

        $bayar->fill([
            'transaction_id' => $n['transaction_id'] ?? $bayar->transaction_id,
            'metode' => $metode ?? $bayar->metode,
            'status' => $statusPembayaran,

            'waktu_bayar' => $statusPembayaran === 'berhasil'
                ? $this->waktuMidtrans(
                    $n['settlement_time']
                    ?? $n['transaction_time']
                    ?? null
                )
                : $bayar->waktu_bayar,

            'payload' => $n,
        ])->save();
    }

    /**
     * Waktu dari Midtrans memakai WIB.
     * Dikonversi ke zona waktu aplikasi sebelum disimpan.
     */
    private function waktuMidtrans(?string $t): Carbon
    {
        return $t
            ? Carbon::parse($t, 'Asia/Jakarta')->setTimezone(config('app.timezone'))
            : now();
    }

    /**
     * Pesanan dibayar:
     * ubah status, kurangi stok, catat pemasukan mitra.
     */
    private function prosesBerhasil(Order $order): void
    {
        $order->loadMissing('items');

        $peringatan = [];

        foreach ($order->items as $item) {
            $produk = Produk::whereKey($item->produk_id)
                ->lockForUpdate()
                ->first();

            if (! $produk) {
                continue;
            }

            if ($produk->stok >= $item->jumlah) {
                $this->stok->ubah(
                    $produk,
                    'keluar',
                    -$item->jumlah,
                    "Pesanan {$order->order_id}",
                    $order->user_id
                );
            } else {
                $peringatan[] = "STOK KURANG: {$produk->nama}";
            }
        }

        $catatan = $order->catatan;

        if ($peringatan) {
            $catatan = Str::limit(
                trim(
                    ($catatan ? $catatan . ' | ' : '')
                    . '[SISTEM] '
                    . implode('; ', $peringatan)
                ),
                250,
                ''
            );
        }

        $order->update([
            'status' => self::DIBAYAR,
            'dibayar_at' => now(),
            'catatan' => $catatan
        ]);

        // FirstOrCreate mencegah pemasukan tercatat dua kali.
        KeuanganMitra::firstOrCreate(
            [
                'order_id' => $order->id,
                'tipe' => 'pemasukan'
            ],
            [
                'mitra_id' => $order->mitra_id,
                'jumlah' => $order->total,
                'keterangan' => "Pesanan {$order->order_id}",
                'tanggal' => now()->toDateString()
            ]
        );
    }

    // ------------------------------------------------------------------
    // 3. KEDALUWARSA, SINKRON, BATAL
    // ------------------------------------------------------------------

    /**
     * Pesanan yang lewat batas bayar menjadi kedaluwarsa.
     * Dipanggil scheduler + setiap pembeli membuka pesanan.
     */
    public function kedaluwarsakan(): int
    {
        $ids = Order::where('status', self::MENUNGGU)
            ->where('expired_at', '<', now())
            ->pluck('id');

        if ($ids->isEmpty()) {
            return 0;
        }

        Order::whereIn('id', $ids)
            ->where('status', self::MENUNGGU)
            ->update([
                'status' => self::KEDALUWARSA
            ]);

        // Gunakan nilai ENUM database, bukan status mentah Midtrans.
        Pembayaran::whereIn('order_id', $ids)
            ->where('status', 'pending')
            ->update([
                'status' => 'kedaluwarsa'
            ]);

        return $ids->count();
    }

    /**
     * Tanya langsung ke Midtrans.
     * Cadangan bila webhook tidak masuk.
     */
    public function sinkronStatus(Order $order): Order
    {
        $this->kedaluwarsakan();

        $order->refresh();

        if (in_array($order->status, Order::STATUS_SUDAH_BAYAR, true)) {
            return $order;
        }

        $n = $this->midtrans->status($order->order_id);

        if ($n && isset($n['transaction_status'], $n['gross_amount'])) {
            $this->terapkanStatusMidtrans($n);
        }

        return $order->refresh();
    }

    /**
     * Pembeli membatalkan pesanan yang belum dibayar.
     */
    public function batalkan(Order $order): Order
    {
        $order = $this->sinkronStatus($order);

        if ($order->status !== self::MENUNGGU) {
            throw ValidationException::withMessages([
                'status' => 'Hanya pesanan yang menunggu pembayaran yang bisa dibatalkan (status sekarang: ' . $order->status . ').'
            ]);
        }

        $this->midtrans->batalkan($order->order_id);

        $order->update([
            'status' => self::DIBATALKAN
        ]);

        // Gunakan nilai ENUM database, bukan status mentah Midtrans.
        Pembayaran::where('order_id', $order->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'dibatalkan'
            ]);

        return $order->refresh();
    }
}
