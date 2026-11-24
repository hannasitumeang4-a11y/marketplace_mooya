@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:14px;margin-bottom:24px">
    <div>
        <h2 style="font-size:21px;margin-bottom:4px">Laporan Penjualan Marketplace</h2>
        <p style="font-size:12px;color:var(--muted)">
            Rekapitulasi transaksi terbayar periode <strong>{{ \Carbon\Carbon::parse($dari)->format('d M Y') }}</strong>
            s/d <strong>{{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}</strong>.
        </p>
    </div>

    <div class="no-print" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
        <form method="GET" action="{{ route('admin.laporan') }}" style="display:flex;gap:8px;align-items:flex-end;flex-wrap:wrap">
            <div>
                <label style="display:block;font-size:10px;color:var(--muted);margin-bottom:4px">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}"
                       style="padding:8px 11px;border:1px solid #D8DDD6;border-radius:8px;font-size:12px;font-family:inherit">
            </div>
            <div>
                <label style="display:block;font-size:10px;color:var(--muted);margin-bottom:4px">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}"
                       style="padding:8px 11px;border:1px solid #D8DDD6;border-radius:8px;font-size:12px;font-family:inherit">
            </div>
            <button type="submit" style="background:var(--navy);color:white;border:none;padding:9px 15px;border-radius:8px;font-size:12px;cursor:pointer">
                Tampilkan
            </button>
        </form>

        <button type="button" onclick="window.print()"
                style="background:var(--green);color:white;border:none;padding:9px 15px;border-radius:8px;font-size:12px;cursor:pointer">
            <i class="fa-solid fa-print"></i> Cetak Laporan
        </button>
    </div>
</div>

<!-- RINGKASAN PERIODE -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-bottom:26px">
    <div style="background:white;padding:22px;border-radius:13px;border:1px solid var(--border)">
        <div style="font-size:11px;color:var(--muted)">Total Pendapatan Terkonfirmasi</div>
        <h2 style="font-size:22px;color:var(--navy);margin-top:6px">
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </h2>
    </div>

    <div style="background:white;padding:22px;border-radius:13px;border:1px solid var(--border)">
        <div style="font-size:11px;color:var(--muted)">Jumlah Transaksi Sukses</div>
        <h2 style="font-size:22px;color:var(--navy);margin-top:6px">
            {{ number_format($totalTransaksi) }} Transaksi
        </h2>
    </div>

    <div style="background:white;padding:22px;border-radius:13px;border:1px solid var(--border)">
        <div style="font-size:11px;color:var(--muted)">Total Produk Terjual</div>
        <h2 style="font-size:22px;color:var(--navy);margin-top:6px">
            {{ number_format($totalItemTerjual) }} Item
        </h2>
    </div>
</div>

<!-- REKAP PENDAPATAN PER MITRA -->
<div style="background:white;border:1px solid var(--border);border-radius:14px;padding:24px;margin-bottom:24px">
    <h3 style="font-size:15px;margin-bottom:4px">Rekapitulasi Penjualan per Mitra</h3>
    <p style="font-size:11px;color:var(--muted);margin-bottom:16px">Performa masing-masing mitra dalam periode laporan yang dipilih.</p>

    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:12px">
            <thead>
                <tr style="border-bottom:1px solid var(--border);text-align:left;color:var(--muted);font-size:11px">
                    <th style="padding:11px 10px">No</th>
                    <th style="padding:11px 10px">Nama Usaha Mitra</th>
                    <th style="padding:11px 10px">Kategori</th>
                    <th style="padding:11px 10px">Asal</th>
                    <th style="padding:11px 10px">Jumlah Transaksi</th>
                    <th style="padding:11px 10px;text-align:right">Total Omzet</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekapMitra as $index => $m)
                    <tr style="border-bottom:1px solid #F3F4F2">
                        <td style="padding:12px 10px">{{ $index + 1 }}</td>
                        <td style="padding:12px 10px;font-weight:600;color:var(--navy)">{{ $m->nama_usaha }}</td>
                        <td style="padding:12px 10px">{{ $m->kategori ?? '-' }}</td>
                        <td style="padding:12px 10px">{{ $m->asal ?? '-' }}</td>
                        <td style="padding:12px 10px">{{ $m->jumlah_transaksi }} transaksi</td>
                        <td style="padding:12px 10px;text-align:right;font-weight:600">
                            Rp {{ number_format($m->total_omzet ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- RINCIAN TRANSAKSI -->
<div style="background:white;border:1px solid var(--border);border-radius:14px;padding:24px">
    <h3 style="font-size:15px;margin-bottom:4px">Rincian Transaksi Lunas</h3>
    <p style="font-size:11px;color:var(--muted);margin-bottom:16px">Daftar seluruh pesanan yang masuk ke dalam perhitungan laporan.</p>

    @if($orders->isEmpty())
        <div style="text-align:center;padding:35px;color:var(--muted);font-size:12px">
            Tidak ada transaksi lunas pada rentang tanggal tersebut.
        </div>
    @else
        <div style="overflow-x:auto">
            <table style="width:100%;border-collapse:collapse;font-size:12px">
                <thead>
                    <tr style="border-bottom:1px solid var(--border);text-align:left;color:var(--muted);font-size:11px">
                        <th style="padding:11px 10px">Tanggal</th>
                        <th style="padding:11px 10px">Order ID</th>
                        <th style="padding:11px 10px">Mitra</th>
                        <th style="padding:11px 10px">Pembeli</th>
                        <th style="padding:11px 10px">Status</th>
                        <th style="padding:11px 10px;text-align:right">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $o)
                        <tr style="border-bottom:1px solid #F3F4F2">
                            <td style="padding:12px 10px;font-size:11px;color:var(--muted)">{{ $o->created_at->format('d/m/Y H:i') }}</td>
                            <td style="padding:12px 10px;font-weight:600">#{{ $o->order_id }}</td>
                            <td style="padding:12px 10px">{{ $o->mitra->nama_usaha ?? '-' }}</td>
                            <td style="padding:12px 10px">{{ $o->user->name ?? '-' }}</td>
                            <td style="padding:12px 10px">{{ strtoupper($o->status) }}</td>
                            <td style="padding:12px 10px;text-align:right;font-weight:600">
                                Rp {{ number_format($o->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection