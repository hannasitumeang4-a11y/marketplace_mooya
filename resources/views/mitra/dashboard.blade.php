@extends('layouts.mitra')

@section('title', 'Dashboard Mitra')
@section('page-title', 'Dashboard')

@section('content')

<div class="welcome">
    <h2>Halo, {{ $mitra->nama_usaha }}!</h2>
    <p>Pantau perkembangan usaha dan aktivitas tokomu hari ini.</p>
</div>

@if($mitra->status_verifikasi !== 'terverifikasi')
    <div style="background:#F7F5EF;border:1px solid #F5D98E;color:#855E00;padding:15px 20px;border-radius:12px;font-size:12px;margin-bottom:22px;display:flex;align-items:center;gap:12px">
        <i data-lucide="clock" style="font-size:18px"></i>
        <div>
            <strong>Status Toko: {{ strtoupper($mitra->status_verifikasi) }}</strong><br>
            Produkmu baru akan muncul di katalog pembeli setelah akun mitra diverifikasi oleh Admin.
        </div>
    </div>
@endif

<div style="
    background:linear-gradient(120deg,#800020 0%,#991B1B 100%);
    color:white;
    padding:28px;
    border-radius:15px;
    margin-bottom:28px;
">
    <div style="font-size:11px;color:#EAD98C;font-weight:600;letter-spacing:1px;margin-bottom:8px">
        MITRA BUSINESS CENTER • {{ strtoupper($mitra->kategori ?? 'UMKM LOKAL') }}
    </div>

    <h2 style="font-size:23px;margin-bottom:9px">
        Kembangkan Usahamu Bersama Mooya
    </h2>

    <p style="font-size:12px;color:#F3E3E6;line-height:1.8">
        Kelola produk, pantau pesanan masuk, dan proses pengiriman pelangganmu melalui satu dashboard terpadu.
    </p>
</div>

<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:18px;
">

    @foreach([
        ['Total Produk', 'package', number_format($totalProduk), 'Produk terdaftar di tokomu'],
        ['Total Pesanan', 'shopping-cart', number_format($pesananMasuk), 'Semua pesanan pelanggan'],
        ['Perlu Diproses', 'history', number_format($pesananPerluProses), 'Pesanan dibayar / diproses'],
        ['Total Penjualan', 'wallet', 'Rp ' . number_format($totalPenjualan, 0, ',', '.'), 'Pendapatan terkonfirmasi'],
        ['Komisi Platform', 'badge-percent', 'Rp ' . number_format($totalKomisi, 0, ',', '.'), 'Dipotong dari penjualan'],
        ['Pendapatan Bersih', 'hand-coins', 'Rp ' . number_format($totalPenjualan - $totalKomisi, 0, ',', '.'), 'Setelah komisi']
    ] as $item)

        <div style="
            background:white;
            padding:23px;
            border-radius:13px;
            border:1px solid #EAE6DC;
        ">
            <div style="
                width:42px;
                height:42px;
                background:linear-gradient(135deg,#D4AF37 0%,#B8962E 100%);
                color:#1F2937;
                border-radius:10px;
                display:grid;
                place-items:center;
                margin-bottom:17px;
            ">
                <i data-lucide="{{ $item[1] }}"></i>
            </div>

            <div style="font-size:11px;color:#8B8F97">
                {{ $item[0] }}
            </div>

            <h2 style="font-size:22px;margin:6px 0">
                {{ $item[2] }}
            </h2>

            <div style="font-size:10px;color:#8B8F97">
                {{ $item[3] }}
            </div>
        </div>

    @endforeach

</div>

<div style="
    background:white;
    border:1px solid #EAE6DC;
    border-radius:13px;
    padding:25px;
    margin-top:27px;
">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:10px">
        <div>
            <h3 style="font-size:15px;margin-bottom:4px">Pesanan Terbaru</h3>
            <p style="font-size:11px;color:#8B8F97">5 transaksi terakhir yang masuk ke tokomu.</p>
        </div>
        <div style="display:flex;gap:10px">
            <a href="{{ route('mitra.produk') }}"
               style="background:#800020;color:white;padding:10px 16px;border-radius:8px;font-size:11px;font-weight:500">
                <i data-lucide="plus"></i> Tambah Produk
            </a>
            <a href="{{ route('mitra.pesanan') }}"
               style="background:#D4AF37;color:white;padding:10px 16px;border-radius:8px;font-size:11px;font-weight:500">
                Lihat Semua Pesanan
            </a>
        </div>
    </div>

    @if($pesananTerbaru->isEmpty())
        <div style="text-align:center;padding:30px;color:#8B8F97;font-size:12px;border:1px dashed #EAE6DC;border-radius:10px">
            Belum ada pesanan yang masuk ke tokomu.
        </div>
    @else
        <div style="overflow-x:auto">
            <table style="width:100%;border-collapse:collapse;font-size:12px">
                <thead>
                    <tr style="border-bottom:1px solid #EAE6DC;text-align:left;color:#8B8F97;font-size:11px">
                        <th style="padding:10px 8px">Order ID</th>
                        <th style="padding:10px 8px">Pembeli</th>
                        <th style="padding:10px 8px">Total</th>
                        <th style="padding:10px 8px">Status</th>
                        <th style="padding:10px 8px">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesananTerbaru as $order)
                        <tr style="border-bottom:1px solid #F0ECE2">
                            <td style="padding:12px 8px;font-weight:600">#{{ $order->order_id }}</td>
                            <td style="padding:12px 8px">{{ $order->user->name ?? '-' }}</td>
                            <td style="padding:12px 8px;font-weight:600">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td style="padding:12px 8px">
                                <span style="padding:4px 10px;border-radius:20px;font-size:10px;font-weight:600;background:#F6EFD2;color:#1F2937">
                                    {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td style="padding:12px 8px;color:#8B8F97;font-size:11px">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection