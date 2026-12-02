<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\XlsxWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** Laporan penjualan mitra: grafik di halaman + unduhan Excel. */
class MitraLaporanController extends Controller
{
    private const SUKSES = ['dibayar', 'diproses', 'dikirim', 'selesai'];

    private function mitra(Request $r)
    {
        $m = $r->user()->mitra;
        abort_unless($m, 403, 'Profil mitra tidak ditemukan.');

        return $m;
    }

    private function periode(Request $r): array
    {
        $dari = Carbon::parse($r->input('dari', now()->subDays(29)->toDateString()))->startOfDay();
        $sampai = Carbon::parse($r->input('sampai', now()->toDateString()))->endOfDay();
        if ($sampai->lt($dari)) {
            [$dari, $sampai] = [$sampai->copy()->startOfDay(), $dari->copy()->endOfDay()];
        }

        return [$dari, $sampai];
    }

    private function orders(Request $r)
    {
        [$dari, $sampai] = $this->periode($r);

        return Order::with(['user:id,name', 'items'])
            ->where('mitra_id', $this->mitra($r)->id)
            ->whereIn('status', self::SUKSES)
            ->whereBetween('dibayar_at', [$dari, $sampai])
            ->orderBy('dibayar_at');
    }

    public function index(Request $r)
    {
        [$dari, $sampai] = $this->periode($r);
        $orders = $this->orders($r)->get();

        // deret harian lengkap (hari tanpa penjualan = 0) agar grafik tidak bolong
        $harian = [];
        for ($d = $dari->copy(); $d->lte($sampai); $d->addDay()) {
            $harian[$d->toDateString()] = ['omzet' => 0, 'pesanan' => 0];
        }
        foreach ($orders as $o) {
            $k = $o->dibayar_at->toDateString();
            $harian[$k]['omzet'] += $o->total;
            $harian[$k]['pesanan']++;
        }

        $produkTerlaris = OrderItem::query()
            ->selectRaw('nama_produk, SUM(jumlah) as terjual, SUM(harga * jumlah) as omzet')
            ->whereIn('order_id', $orders->pluck('id'))
            ->groupBy('nama_produk')->orderByDesc('terjual')->limit(8)->get();

        $ringkas = [
            'pesanan' => $orders->count(),
            'omzet' => (int) $orders->sum('total'),
            'komisi' => (int) $orders->sum('komisi_nominal'),
            'bersih' => (int) $orders->sum('bersih_mitra'),
            'item' => (int) $orders->sum(fn ($o) => $o->items->sum('jumlah')),
        ];

        return view('mitra.laporan', [
            'dari' => $dari->toDateString(),
            'sampai' => $sampai->toDateString(),
            'ringkas' => $ringkas,
            'orders' => $orders->sortByDesc('dibayar_at')->values(),
            'grafikLabel' => collect($harian)->keys()->map(fn ($k) => Carbon::parse($k)->format('d M'))->values(),
            'grafikOmzet' => collect($harian)->pluck('omzet')->values(),
            'grafikPesanan' => collect($harian)->pluck('pesanan')->values(),
            'produkTerlaris' => $produkTerlaris,
        ]);
    }

    public function excel(Request $r)
    {
        [$dari, $sampai] = $this->periode($r);
        $mitra = $this->mitra($r);
        $orders = $this->orders($r)->get();

        $rowsPesanan = [['Tanggal Bayar', 'Kode Pesanan', 'Pembeli', 'Jenis', 'Status', 'Item', 'Total (Rp)', 'Komisi (Rp)', 'Diterima Mitra (Rp)']];
        foreach ($orders as $o) {
            $rowsPesanan[] = [
                $o->dibayar_at->format('d/m/Y H:i'), $o->order_id, $o->user->name ?? '-', ucfirst($o->jenis ?? 'barang'),
                $o->status, $o->items->map(fn ($i) => $i->nama_produk . ' x' . $i->jumlah)->implode(', '),
                (int) $o->total, (int) $o->komisi_nominal, (int) $o->bersih_mitra,
            ];
        }
        $rowsPesanan[] = ['', '', '', '', '', 'TOTAL', (int) $orders->sum('total'), (int) $orders->sum('komisi_nominal'), (int) $orders->sum('bersih_mitra')];

        $terlaris = OrderItem::query()
            ->selectRaw('nama_produk, SUM(jumlah) as terjual, SUM(harga * jumlah) as omzet')
            ->whereIn('order_id', $orders->pluck('id'))
            ->groupBy('nama_produk')->orderByDesc('terjual')->get();
        $rowsProduk = [['Produk', 'Terjual', 'Omzet (Rp)']];
        foreach ($terlaris as $p) {
            $rowsProduk[] = [$p->nama_produk, (int) $p->terjual, (int) $p->omzet];
        }

        $rowsRingkas = [
            ['Keterangan', 'Nilai'],
            ['Toko', $mitra->nama_usaha],
            ['Periode', $dari->format('d/m/Y') . ' - ' . $sampai->format('d/m/Y')],
            ['Jumlah pesanan', $orders->count()],
            ['Total penjualan (Rp)', (int) $orders->sum('total')],
            ['Komisi platform (Rp)', (int) $orders->sum('komisi_nominal')],
            ['Pendapatan bersih (Rp)', (int) $orders->sum('bersih_mitra')],
            ['Dicetak', now()->format('d/m/Y H:i')],
        ];

        $path = tempnam(sys_get_temp_dir(), 'lap') . '.xlsx';
        (new XlsxWriter())
            ->sheet('Ringkasan', $rowsRingkas, [26, 34])
            ->sheet('Pesanan', $rowsPesanan, [18, 22, 22, 10, 14, 50, 16, 16, 20])
            ->sheet('Produk Terlaris', $rowsProduk, [40, 12, 18])
            ->simpan($path);

        $nama = 'laporan-penjualan-' . $dari->format('Ymd') . '-' . $sampai->format('Ymd') . '.xlsx';

        return response()->download($path, $nama, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
