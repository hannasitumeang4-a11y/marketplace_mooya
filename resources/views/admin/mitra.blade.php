@extends('layouts.admin')

@section('title', 'Manajemen Mitra - Admin Mooya')
@section('header', 'Manajemen & Verifikasi Mitra')

@section('content')
<div style="background:white; padding:24px; border-radius:16px; border:1px solid #EAE6DC; margin-bottom:22px;">
    <form method="GET" action="{{ route('admin.mitra') }}" style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama usaha, kategori, asal..."
               style="flex:1; min-width:220px; padding:10px 14px; border:1px solid #E2DDCF; border-radius:9px; font-family:inherit; font-size:13px; background:#FAF9F6;">

        <select name="status" style="padding:10px 14px; border:1px solid #E2DDCF; border-radius:9px; font-family:inherit; font-size:13px; background:#FAF9F6;">
            <option value="semua" {{ request('status', 'semua') === 'semua' ? 'selected' : '' }}>Semua Status</option>
            <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
            <option value="terverifikasi" {{ request('status') === 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
            <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>

        <button type="submit" style="padding:10px 20px; background:#800020; color:white; border:none; border-radius:9px; font-family:inherit; font-size:13px; font-weight:600; cursor:pointer;">
            Filter
        </button>
    </form>
</div>

<div style="background:white; border-radius:16px; border:1px solid #EAE6DC; overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse; font-size:13px; text-align:left;">
        <thead>
            <tr style="border-bottom:1px solid #EAE6DC; color:#7B808A; font-size:12px;">
                <th style="padding:16px 20px;">Nama Usaha & Pemilik</th>
                <th style="padding:16px 14px;">Kategori</th>
                <th style="padding:16px 14px;">Asal</th>
                <th style="padding:16px 14px;">Kontak</th>
                <th style="padding:16px 14px;">Produk</th>
                <th style="padding:16px 14px;">Status</th>
                <th style="padding:16px 20px;">Aksi Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mitras as $mitra)
                <tr style="border-bottom:1px solid #F0ECE2;">
                    <td style="padding:16px 20px;">
                        <strong style="display:block; color:#1F2937;">{{ $mitra->nama_usaha }}</strong>
                        <span style="font-size:11px; color:#7B808A;">
                            Akun: {{ $mitra->user->name ?? '-' }} ({{ $mitra->user->email ?? '-' }})
                        </span>
                    </td>
                    <td style="padding:16px 14px;">{{ $mitra->kategori }}</td>
                    <td style="padding:16px 14px;">{{ $mitra->asal }}</td>
                    <td style="padding:16px 14px;">{{ $mitra->kontak }}</td>
                    <td style="padding:16px 14px;">{{ $mitra->produks_count }} item</td>
                    <td style="padding:16px 14px;">
                        @if ($mitra->status_verifikasi === 'terverifikasi')
                            <span style="background:#F6EFD2; color:#8A6D1F; padding:5px 11px; border-radius:20px; font-size:11px; font-weight:700;">
                                TERVERIFIKASI
                            </span>
                        @elseif ($mitra->status_verifikasi === 'ditolak')
                            <span style="background:#FEE2E2; color:#991B1B; padding:5px 11px; border-radius:20px; font-size:11px; font-weight:700;">
                                DITOLAK
                            </span>
                        @else
                            <span style="background:#FEF3C7; color:#92400E; padding:5px 11px; border-radius:20px; font-size:11px; font-weight:700;">
                                MENUNGGU
                            </span>
                        @endif
                    </td>
                    <td style="padding:16px 20px;">
                        <div style="display:flex; gap:8px; align-items:center;">
                            @if ($mitra->status_verifikasi !== 'terverifikasi')
                                <form action="{{ route('admin.mitra.verifikasi', $mitra->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status_verifikasi" value="terverifikasi">
                                    <button type="submit" style="background:#D4AF37; color:white; border:none; padding:7px 14px; border-radius:8px; font-family:inherit; font-size:12px; font-weight:600; cursor:pointer;">
                                        Verifikasi
                                    </button>
                                </form>
                            @endif

                            @if ($mitra->status_verifikasi !== 'ditolak')
                                <form action="{{ route('admin.mitra.verifikasi', $mitra->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status_verifikasi" value="ditolak">
                                    <button type="submit" style="background:#FEE2E2; color:#991B1B; border:none; padding:7px 14px; border-radius:8px; font-family:inherit; font-size:12px; font-weight:600; cursor:pointer;">
                                        Tolak
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding:30px; text-align:center; color:#7B808A;">
                        Belum ada data mitra ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection