@extends('layouts.mitra')

@section('title', 'Pesanan Masuk')
@section('page-title', 'Pesanan Masuk')

@push('styles')
<style>
    .filter-bar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .filter-pill {
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
        background: white;
        border: 1px solid var(--border);
        color: var(--text);
        transition: .2s;
    }

    .filter-pill.active, .filter-pill:hover {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }

    .order-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 16px;
    }

    .order-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--border);
        margin-bottom: 14px;
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .st-menunggu_pembayaran { background: #FEF7E0; color: #B06000; }
    .st-dibayar { background: #E6F4EA; color: #1E6B38; }
    .st-diproses { background: #E8F0FE; color: #1967D2; }
    .st-dikirim { background: #F3E8FD; color: #7627BB; }
    .st-selesai { background: #F6EFD2; color: #1F2937; }
    .st-dibatalkan, .st-kedaluwarsa { background: #FCE8E6; color: #C5221F; }

    .btn-action {
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        font-family: inherit;
        color: white;
    }
</style>
@endpush

@section('content')

<div style="margin-bottom:18px">
    <h2 style="font-size:21px;margin-bottom:4px">Pesanan Masuk</h2>
    <p style="font-size:12px;color:var(--muted)">Daftar pesanan pelanggan khusus untuk {{ $mitra->nama_usaha }} beserta status pembayarannya.</p>
</div>

@php
    $currentStatus = request('status', 'semua');
    $tabs = [
        'semua' => 'Semua Pesanan',
        'menunggu_pembayaran' => 'Belum Bayar',
        'dibayar' => 'Perlu Diproses (Dibayar)',
        'diproses' => 'Sedang Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
    ];
@endphp

<div class="filter-bar">
    @foreach($tabs as $key => $label)
        <a href="{{ route('mitra.pesanan', ['status' => $key]) }}"
           class="filter-pill {{ $currentStatus === $key ? 'active' : '' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

@if($orders->isEmpty())
    <div style="background:white;border:1px solid var(--border);border-radius:14px;padding:45px 20px;text-align:center;color:var(--muted)">
        <i data-lucide="receipt" style="font-size:36px;margin-bottom:12px;color:#C7CBD1"></i>
        <p style="font-size:13px">Tidak ada pesanan pada kategori ini.</p>
    </div>
@else
    @foreach($orders as $order)
        <div class="order-card">
            <div class="order-head">
                <div>
                    <span style="font-weight:700;font-size:13px;color:#1F2937">#{{ $order->order_id }}</span>
                    <span style="font-size:11px;color:var(--muted);margin-left:8px">
                        • {{ $order->created_at->format('d M Y, H:i') }}
                    </span>
                    <div style="font-size:12px;margin-top:4px">
                        Pembeli: <strong>{{ $order->user->name ?? 'Pelanggan' }}</strong>
                        @if($order->user?->telepon)
                            <span style="color:var(--muted)">({{ $order->user->telepon }})</span>
                        @endif
                    </div>
                </div>

                <div style="text-align:right">
                    <span class="status-badge st-{{ $order->status }}">
                        {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                    </span>
                    @if($order->pembayaran)
                        <div style="font-size:10px;color:var(--muted);margin-top:5px">
                            Pembayaran: <strong>{{ strtoupper($order->pembayaran->metode ?? 'Midtrans') }}</strong>
                            ({{ $order->pembayaran->status }})
                        </div>
                    @endif
                </div>
            </div>

            <div style="margin-bottom:14px">
                @foreach($order->items as $item)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px dashed #F0F1EF;font-size:12px">
                        <div>
                            <strong>{{ $item->nama_produk }}</strong>
                            <span style="color:var(--muted)"> x {{ $item->jumlah }}</span>
                        </div>
                        <div>Rp {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>

            <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:14px">
                <div style="font-size:11px;color:var(--muted);max-width:480px">
                    @if($order->jenis === 'jasa')
                        <div><strong>Jenis:</strong> Layanan jasa (tanpa pengiriman)</div>
                    @elseif($order->alamat_pengiriman)
                        <div><strong>Alamat:</strong> {{ $order->alamat_pengiriman }}</div>
                    @endif
                    @if($order->pengiriman)
                        <div><strong>Resi:</strong> {{ $order->pengiriman->resi }} &middot; Kurir {{ $order->pengiriman->kurir_nama }}
                            <button type="button" class="btn-action" style="background:linear-gradient(135deg,#D4AF37 0%,#B8962E 100%);margin-left:6px" onclick="bukaLacak('{{ $order->order_id }}')">
                                <i data-lucide="map-pin"></i> Pantau Kurir
                            </button>
                        </div>
                    @endif
                    @if($order->catatan)
                        <div><strong>Catatan:</strong> {{ $order->catatan }}</div>
                    @endif
                </div>

                <div style="display:flex;align-items:center;gap:16px">
                    <div style="text-align:right">
                        <div style="font-size:10px;color:var(--muted)">Total Pesanan</div>
                        <div style="font-size:16px;font-weight:700;color:#1F2937">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </div>
                    </div>

                    @if($order->status === 'dibayar')
                        <form action="{{ route('mitra.pesanan.status', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="diproses">
                            <button type="submit" class="btn-action" style="background:#1967D2">
                                <i data-lucide="package-open"></i> Terima & Proses
                            </button>
                        </form>
                    @elseif($order->status === 'diproses' && $order->jenis === 'jasa')
                        <form action="{{ route('mitra.pesanan.status', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="selesai">
                            <button type="submit" class="btn-action" style="background:var(--green)">
                                <i data-lucide="check-check"></i> Layanan Selesai
                            </button>
                        </form>
                    @elseif($order->status === 'diproses')
                        <form action="{{ route('mitra.pesanan.status', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="dikirim">
                            <button type="submit" class="btn-action" style="background:#7627BB">
                                <i data-lucide="truck"></i> Tandai Dikirim
                            </button>
                        </form>
                    @elseif($order->status === 'dikirim')
                        <form action="{{ route('mitra.pesanan.status', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="selesai">
                            <button type="submit" class="btn-action" style="background:var(--green)">
                                <i data-lucide="check-check"></i> Tandai Selesai
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
@endif

@endsection

@push('scripts')
    @include('partials.lacak-modal')
@endpush
