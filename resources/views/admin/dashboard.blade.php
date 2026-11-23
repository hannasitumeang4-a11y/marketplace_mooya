@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')

<div style="margin-bottom:24px">
    <h2 style="font-size:23px;margin-bottom:5px">Ringkasan Sistem Mooya</h2>
    <p style="font-size:12px;color:var(--muted)">Pantau pendaftaran mitra, seluruh transaksi, dan pertumbuhan penjualan marketplace.</p>
</div>

<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(195px,1fr));
    gap:18px;
    margin-bottom:28px;
">
    @foreach([
        ['Total Mitra', 'fa-store', number_format($totalMitra), $mitraPending . ' menunggu verifikasi'],
        ['Total Produk', 'fa-box', number_format($totalProduk), 'Produk terdaftar di sistem'],
        ['Total Pembeli', 'fa-users', number_format($totalPembeli), 'Akun pembeli aktif'],
        ['Transaksi Berhasil', 'fa-bag-shopping', number_format($totalTransaksiSukses), 'Pesanan sudah dibayar'],
        ['Total Omzet', 'fa-sack-dollar', 'Rp ' . number_format($totalOmzet, 0, ',', '.'), 'Akumulasi penjualan']
    ] as $card)
        <div style="background:white;padding:22px;border-radius:13px;border:1px solid var(--border)">
            <div style="width:40px;height:40px;background:#E4EDE4;color:var(--green);border-radius:10px;display:grid;place-items:center;margin-bottom:14px">
                <i class="fa-solid {{ $card[1] }}"></i>
            </div>
            <div style="font-size:11px;color:var(--muted)">{{ $card[0] }}</div>
            <h2 style="font-size:20px;margin:5px 0;color:var(--navy)">{{ $card[2] }}</h2>
            <div style="font-size:10px;color:var(--muted)">{{ $card[3] }}</div>
        </div>
    @endforeach
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px">

    <!-- MITRA MENUNGGU VERIFIKASI -->
    <div style="background:white;border:1px solid var(--border);border-radius:14px;padding:22px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <div>
                <h3 style="font-size:15px">Mitra Menunggu Verifikasi</h3>
                <p style="font-size:11px;color:var(--muted)">Perlu persetujuan agar produk tampil.</p>
            </div>
            <a href="{{ route('admin.mitra', ['status' => 'pending']) }}" style="font-size:11px;color:var(--green);font-weight:600">
                Lihat Semua →
            </a>
        </div>

        @if($mitraMenunggu->isEmpty())
            <div style="text-align:center;padding:28px;color:var(--muted);font-size:12px;border:1px dashed var(--border);border-radius:10px">
                Tidak ada mitra yang menunggu verifikasi.
            </div>
        @else
            @foreach($mitraMenunggu as $m)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid #F3F4F2">
                    <div>
                        <div style="font-size:13px;font-weight:600">{{ $m->nama_usaha }}</div>
                        <div style="font-size:11px;color:var(--muted)">{{ $m->kategori ?? 'Umum' }} • {{ $m->asal ?? '-' }}</div>
                    </div>
                    <form action="{{ route('admin.mitra.verifikasi', $m->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status_verifikasi" value="terverifikasi">
                        <button type="submit" style="background:var(--green);color:white;border:none;padding:7px 12px;border-radius:7px;font-size:11px;cursor:pointer">
                            <i class="fa-solid fa-check"></i> Verifikasi
                        </button>
                    </form>
                </div>
            @endforeach
        @endif
    </div>

    <!-- TRANSAKSI TERBARU -->
    <div style="background:white;border:1px solid var(--border);border-radius:14px;padding:22px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <div>
                <h3 style="font-size:15px">Transaksi Terbaru</h3>
                <p style="font-size:11px;color:var(--muted)">Aktivitas pesanan lintas mitra.</p>
            </div>
            <a href="{{ route('admin.transaksi') }}" style="font-size:11px;color:var(--green);font-weight:600">
                Lihat Semua →
            </a>
        </div>

        @if($transaksiTerbaru->isEmpty())
            <div style="text-align:center;padding:28px;color:var(--muted);font-size:12px;border:1px dashed var(--border);border-radius:10px">
                Belum ada transaksi masuk.
            </div>
        @else
            @foreach($transaksiTerbaru as $trx)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid #F3F4F2;font-size:12px">
                    <div>
                        <div style="font-weight:600">#{{ $trx->order_id }}</div>
                        <div style="font-size:10px;color:var(--muted)">
                            {{ $trx->user->name ?? 'Pembeli' }} → {{ $trx->mitra->nama_usaha ?? 'Mitra' }}
                        </div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-weight:600">Rp {{ number_format($trx->total, 0, ',', '.') }}</div>
                        <span style="font-size:10px;color:var(--green);font-weight:600">
                            {{ strtoupper(str_replace('_', ' ', $trx->status)) }}
                        </span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

</div>

@endsection