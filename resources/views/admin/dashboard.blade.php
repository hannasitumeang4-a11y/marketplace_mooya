@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')

<div style="margin-bottom:24px">
    <h2 style="font-size:24px;margin-bottom:5px">Ringkasan Sistem Mooya</h2>
    <p style="font-size:12px;color:var(--muted)">Pantau pendaftaran mitra, seluruh transaksi, dan pertumbuhan penjualan marketplace.</p>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;margin-bottom:28px">
    @foreach([
        ['Total Mitra', 'store', number_format($totalMitra), $mitraPending . ' menunggu verifikasi'],
        ['Total Produk', 'package', number_format($totalProduk), 'Produk terdaftar di sistem'],
        ['Total Pembeli', 'users', number_format($totalPembeli), 'Akun pembeli terdaftar'],
        ['Transaksi Berhasil', 'shopping-bag', number_format($totalTransaksiSukses), 'Pesanan sudah dibayar'],
        ['Total Omzet', 'wallet', 'Rp ' . number_format($totalOmzet, 0, ',', '.'), 'Akumulasi penjualan'],
        ['Komisi Admin', 'badge-percent', 'Rp ' . number_format($totalKomisi, 0, ',', '.'), 'Pendapatan dari mitra'],
        ['Rating Platform', 'star', number_format($ratingPlatform, 1) . ' / 5', $jumlahUlasanPlatform . ' ulasan pengguna']
    ] as $card)
        <div class="stat">
            <div class="ic"><i data-lucide="{{ $card[1] }}"></i></div>
            <div style="font-size:11px;color:var(--muted)">{{ $card[0] }}</div>
            <h2 style="font-size:21px;margin:5px 0;color:#1F2937">{{ $card[2] }}</h2>
            <div style="font-size:10.5px;color:var(--muted)">{{ $card[3] }}</div>
        </div>
    @endforeach
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px">

    <div class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <div>
                <h3 style="font-size:15px">Mitra Menunggu Verifikasi</h3>
                <p style="font-size:11px;color:var(--muted)">Perlu persetujuan agar produk tampil.</p>
            </div>
            <a href="{{ route('admin.mitra', ['status' => 'menunggu']) }}" style="font-size:11px;color:var(--green-dark);font-weight:600">Lihat Semua <i data-lucide="arrow-right"></i></a>
        </div>

        @if($mitraMenunggu->isEmpty())
            <div style="text-align:center;padding:30px;color:var(--muted);font-size:12px;border:1px dashed var(--border);border-radius:14px">
                <i data-lucide="badge-check" style="width:28px;height:28px;color:var(--green-dark)"></i><br>Tidak ada mitra yang menunggu verifikasi.
            </div>
        @else
            @foreach($mitraMenunggu as $m)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid #F0ECE2">
                    <div>
                        <div style="font-size:13px;font-weight:600">{{ $m->nama_usaha }}</div>
                        <div style="font-size:11px;color:var(--muted)">{{ $m->kategori ?? 'Umum' }} • {{ $m->asal ?? '-' }}</div>
                    </div>
                    <form action="{{ route('admin.mitra.verifikasi', $m->id) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="status_verifikasi" value="terverifikasi">
                        <button type="submit" style="background:linear-gradient(135deg,#D4AF37 0%,#B8962E 100%);color:#1F2937;border:0;padding:8px 13px;border-radius:10px;font:600 11px 'Poppins';cursor:pointer;display:inline-flex;gap:6px;align-items:center">
                            <i data-lucide="check"></i> Verifikasi
                        </button>
                    </form>
                </div>
            @endforeach
        @endif
    </div>

    <div class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <div>
                <h3 style="font-size:15px">Transaksi Terbaru</h3>
                <p style="font-size:11px;color:var(--muted)">Aktivitas pesanan lintas mitra.</p>
            </div>
            <a href="{{ route('admin.transaksi') }}" style="font-size:11px;color:var(--green-dark);font-weight:600">Lihat Semua <i data-lucide="arrow-right"></i></a>
        </div>

        @if($transaksiTerbaru->isEmpty())
            <div style="text-align:center;padding:30px;color:var(--muted);font-size:12px;border:1px dashed var(--border);border-radius:14px">
                <i data-lucide="inbox" style="width:28px;height:28px;color:var(--green-dark)"></i><br>Belum ada transaksi masuk.
            </div>
        @else
            @foreach($transaksiTerbaru as $trx)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid #F0ECE2;font-size:12px">
                    <div>
                        <div style="font-weight:600">#{{ $trx->order_id }}</div>
                        <div style="font-size:10px;color:var(--muted)">{{ $trx->user->name ?? 'Pembeli' }} → {{ $trx->mitra->nama_usaha ?? 'Mitra' }}</div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-weight:600">Rp {{ number_format($trx->total, 0, ',', '.') }}</div>
                        <span style="font-size:10px;color:var(--green-dark);font-weight:600">{{ strtoupper(str_replace('_', ' ', $trx->status)) }}</span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

@endsection
