@extends('layouts.admin')

@section('title', 'Manajemen Produk - Admin Mooya')
@section('header', 'Manajemen Produk Marketplace')

@section('content')
<div style="background:white; padding:24px; border-radius:16px; border:1px solid #EAE6DC; margin-bottom:22px;">
    <div style="margin-bottom:16px;">
        <h2 style="font-size:18px; font-weight:700; color:#1F2937;">Monitoring Produk Marketplace</h2>
        <p style="font-size:12px; color:#7B808A; margin-top:2px;">Daftar seluruh produk dari semua mitra yang terdaftar di Mooya.</p>
    </div>

    <form method="GET" action="{{ route('admin.produk') }}" style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
        <select name="mitra_id" style="padding:10px 14px; border:1px solid #E2DDCF; border-radius:9px; font-family:inherit; font-size:13px; background:#FAF9F6; color:#1F2937;">
            <option value="">Semua Mitra</option>
            @foreach ($mitras as $m)
                <option value="{{ $m->id }}" {{ (string) request('mitra_id') === (string) $m->id ? 'selected' : '' }}>
                    {{ $m->nama_usaha }}
                </option>
            @endforeach
        </select>

        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..."
               style="flex:1; min-width:220px; padding:10px 14px; border:1px solid #E2DDCF; border-radius:9px; font-family:inherit; font-size:13px; background:#FAF9F6; color:#1F2937;">

        <button type="submit" style="padding:10px 22px; background:#800020; color:white; border:none; border-radius:9px; font-family:inherit; font-size:13px; font-weight:600; cursor:pointer;">
            Filter
        </button>

        @if (request('q') || request('mitra_id'))
            <a href="{{ route('admin.produk') }}" style="padding:10px 16px; background:#FAF9F6; color:#1F2937; border:1px solid #E2DDCF; border-radius:9px; font-size:13px; font-weight:600;">
                Reset
            </a>
        @endif
    </form>
</div>

<div style="background:white; border-radius:16px; border:1px solid #EAE6DC; overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse; font-size:13px; text-align:left;">
        <thead>
            <tr style="border-bottom:1px solid #EAE6DC; color:#7B808A; font-size:12px;">
                <th style="padding:16px 20px;">Produk</th>
                <th style="padding:16px 14px;">Mitra / Toko</th>
                <th style="padding:16px 14px;">Harga</th>
                <th style="padding:16px 14px;">Stok</th>
                <th style="padding:16px 14px;">Status</th>
                <th style="padding:16px 20px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $produk)
                @php
                    $fotoUtama = $produk->fotos->firstWhere('is_utama', true) ?? $produk->fotos->first();
                @endphp
                <tr style="border-bottom:1px solid #F0ECE2; {{ !$produk->aktif ? 'background:#F8F6F0;' : '' }}">
                    <td style="padding:16px 20px;">
                        <div style="display:flex; align-items:center; gap:14px;">
                            @if ($fotoUtama)
                                <img src="{{ asset('storage/' . $fotoUtama->path) }}" alt="{{ $produk->nama }}"
                                     style="width:46px; height:46px; border-radius:10px; object-fit:cover; border:1px solid #EAE6DC; {{ !$produk->aktif ? 'opacity:0.5;' : '' }}">
                            @else
                                <div style="width:46px; height:46px; border-radius:10px; background:#F0ECE2; display:grid; place-items:center; color:#8B8F97; font-size:16px;">
                                    <i data-lucide="package"></i>
                                </div>
                            @endif

                            <div>
                                <strong style="display:block; color:{{ $produk->aktif ? '#800020' : '#7B808A' }};">
                                    {{ $produk->nama }}
                                </strong>
                                <span style="font-size:11px; color:#8B8F97;">
                                    {{ $produk->kategori->nama ?? 'Tanpa Kategori' }}
                                </span>
                            </div>
                        </div>
                    </td>

                    <td style="padding:16px 14px; font-weight:500;">
                        {{ $produk->mitra->nama_usaha ?? '-' }}
                    </td>

                    <td style="padding:16px 14px; font-weight:600;">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </td>

                    <td style="padding:16px 14px;">
                        {{ $produk->stok }}
                    </td>

                    <td style="padding:16px 14px;">
                        @if ($produk->aktif)
                            <span style="background:#F6EFD2; color:#8A6D1F; padding:5px 12px; border-radius:20px; font-size:11px; font-weight:700;">
                                Aktif
                            </span>
                        @else
                            <span style="background:#FEE2E2; color:#991B1B; padding:5px 12px; border-radius:20px; font-size:11px; font-weight:700;">
                                Nonaktif
                            </span>
                        @endif
                    </td>

                    <td style="padding:16px 20px;">
                        <form action="{{ route('admin.produk.aktif', $produk->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            @if ($produk->aktif)
                                <button type="submit"
                                        style="background:#FEE2E2; color:#991B1B; border:none; padding:7px 14px; border-radius:8px; font-family:inherit; font-size:12px; font-weight:600; cursor:pointer; transition:.2s;">
                                    Nonaktifkan
                                </button>
                            @else
                                <button type="submit"
                                        style="background:#D4AF37; color:white; border:none; padding:7px 14px; border-radius:8px; font-family:inherit; font-size:12px; font-weight:600; cursor:pointer; transition:.2s;">
                                    Aktifkan
                                </button>
                            @endif
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:30px; text-align:center; color:#7B808A;">
                        Belum ada produk yang terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection