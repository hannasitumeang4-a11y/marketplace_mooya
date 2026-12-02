@extends('layouts.admin')

@section('title', 'Semua Transaksi')
@section('page-title', 'Semua Transaksi')

@push('styles')
<style>
    .pill {
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 11px;
        background: white;
        border: 1px solid var(--border);
    }
    .pill.active {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }
    .st-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }
    .st-menunggu_pembayaran { background: #FEF7E0; color: #B06000; }
    .st-dibayar { background: #E6F4EA; color: #1E6B38; }
    .st-diproses { background: #E8F0FE; color: #1967D2; }
    .st-dikirim { background: #F3E8FD; color: #7627BB; }
    .st-selesai { background: #F6EFD2; color: #1F2937; }
    .st-dibatalkan, .st-kedaluwarsa { background: #FCE8E6; color: #C5221F; }
</style>
@endpush

@section('content')

<div style="margin-bottom:20px">
    <h2 style="font-size:21px;margin-bottom:4px">Monitoring Semua Transaksi</h2>
    <p style="font-size:12px;color:var(--muted)">Pantau seluruh transaksi pembeli ke seluruh mitra beserta status pembayaran Midtrans.</p>
</div>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px">
    @php
        $st = request('status', 'semua');
        $tabs = [
            'semua' => 'Semua',
            'menunggu_pembayaran' => 'Menunggu Bayar',
            'dibayar' => 'Dibayar',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'kedaluwarsa' => 'Kedaluwarsa',
        ];
    @endphp
    <div style="display:flex;gap:7px;flex-wrap:wrap">
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.transaksi', ['status' => $key]) }}"
               class="pill {{ $st === $key ? 'active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.transaksi') }}" style="display:flex;gap:8px">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari Order ID..."
               style="padding:8px 12px;border:1px solid #DDD6C5;border-radius:8px;font-size:12px;font-family:inherit">
        <button type="submit" style="background:var(--navy);color:white;border:none;padding:8px 14px;border-radius:8px;font-size:12px;cursor:pointer">
            Cari
        </button>
    </form>
</div>

<div style="background:white;border:1px solid var(--border);border-radius:14px;padding:24px">
    @if($orders->isEmpty())
        <div style="text-align:center;padding:40px;color:var(--muted);font-size:13px">
            Belum ada data transaksi pada filter ini.
        </div>
    @else
        <div style="overflow-x:auto">
            <table style="width:100%;border-collapse:collapse;font-size:12px">
                <thead>
                    <tr style="border-bottom:1px solid var(--border);text-align:left;color:var(--muted);font-size:11px">
                        <th style="padding:12px 10px">Order ID</th>
                        <th style="padding:12px 10px">Pembeli</th>
                        <th style="padding:12px 10px">Mitra Tujuan</th>
                        <th style="padding:12px 10px">Item</th>
                        <th style="padding:12px 10px">Total</th>
                        <th style="padding:12px 10px">Metode Bayar</th>
                        <th style="padding:12px 10px">Status</th>
                        <th style="padding:12px 10px">Resi / Lacak</th>
                        <th style="padding:12px 10px">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $o)
                        <tr style="border-bottom:1px solid #F0ECE2">
                            <td style="padding:13px 10px;font-weight:700;color:#1F2937">#{{ $o->order_id }}</td>
                            <td style="padding:13px 10px">{{ $o->user->name ?? '-' }}</td>
                            <td style="padding:13px 10px"><strong>{{ $o->mitra->nama_usaha ?? '-' }}</strong></td>
                            <td style="padding:13px 10px">{{ $o->items->sum('jumlah') }} pcs</td>
                            <td style="padding:13px 10px;font-weight:600">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                            <td style="padding:13px 10px">
                                {{ strtoupper($o->pembayaran->metode ?? '-') }}
                            </td>
                            <td style="padding:13px 10px">
                                <span class="st-badge st-{{ $o->status }}">
                                    {{ strtoupper(str_replace('_', ' ', $o->status)) }}
                                </span>
                            </td>
                            <td style="padding:13px 10px;font-size:11px">
                                @if($o->pengiriman)
                                    <button type="button" onclick="bukaLacak('{{ $o->order_id }}')" style="border:0;background:var(--green-light);color:var(--green-dark);padding:6px 10px;border-radius:9px;font:600 11px 'Poppins';cursor:pointer">
                                        <i data-lucide="map-pin"></i> {{ $o->pengiriman->resi }}
                                    </button>
                                @else
                                    <span style="color:var(--muted)">-</span>
                                @endif
                            </td>
                            <td style="padding:13px 10px;color:var(--muted);font-size:11px">
                                {{ $o->created_at->format('d M Y, H:i') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection

@push('scripts')
    @include('partials.lacak-modal')
@endpush
