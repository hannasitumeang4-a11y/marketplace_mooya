@extends('layouts.mitra')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.'); @endphp

<div style="background:#fff;border:1px solid #EAE6DC;border-radius:18px;padding:18px 20px;margin-bottom:20px;display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end;justify-content:space-between">
    <form method="GET" action="{{ route('mitra.laporan') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
        <div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:5px">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="form-control"></div>
        <div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:5px">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="form-control"></div>
        <button style="border:0;background:linear-gradient(135deg,#800020,#991B1B);color:#fff;padding:12px 22px;border-radius:11px;font:700 13px 'Poppins',sans-serif;cursor:pointer">Tampilkan</button>
    </form>
    <a href="{{ route('mitra.laporan.excel', ['dari' => $dari, 'sampai' => $sampai]) }}"
       style="text-decoration:none;background:#D4AF37;color:#1F2937;padding:12px 22px;border-radius:11px;font:700 13px 'Poppins',sans-serif;display:inline-flex;gap:8px;align-items:center">
        <i data-lucide="file-spreadsheet"></i> Unduh Excel
    </a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:16px;margin-bottom:22px">
    @foreach ([['Pesanan','shopping-bag',number_format($ringkas['pesanan'])],['Total Penjualan','wallet',$rp($ringkas['omzet'])],['Komisi Platform','badge-percent',$rp($ringkas['komisi'])],['Pendapatan Bersih','hand-coins',$rp($ringkas['bersih'])],['Item Terjual','package',number_format($ringkas['item'])]] as $c)
        <div style="background:#fff;border:1px solid #EAE6DC;border-radius:16px;padding:18px">
            <div style="width:38px;height:38px;border-radius:11px;background:linear-gradient(135deg,#800020,#991B1B);color:#fff;display:grid;place-items:center;margin-bottom:10px"><i data-lucide="{{ $c[1] }}"></i></div>
            <div style="font-size:11px;color:#6B7280">{{ $c[0] }}</div><div style="font-size:19px;font-weight:700;margin-top:2px">{{ $c[2] }}</div>
        </div>
    @endforeach
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:22px" class="lp-grid">
    <div style="background:#fff;border:1px solid #EAE6DC;border-radius:18px;padding:20px">
        <h3 style="font-size:14px;margin-bottom:12px">Grafik Penjualan Harian</h3>
        <div style="position:relative;height:290px"><canvas id="gOmzet"></canvas></div>
    </div>
    <div style="background:#fff;border:1px solid #EAE6DC;border-radius:18px;padding:20px">
        <h3 style="font-size:14px;margin-bottom:12px">Produk Terlaris</h3>
        <div style="position:relative;height:290px"><canvas id="gProduk"></canvas></div>
    </div>
</div>
<style>@media(max-width:900px){.lp-grid{grid-template-columns:1fr!important}}</style>

<div style="background:#fff;border:1px solid #EAE6DC;border-radius:18px;overflow-x:auto">
    <div style="padding:18px 20px 6px"><h3 style="font-size:14px">Rincian Pesanan</h3></div>
    <table style="width:100%;border-collapse:collapse;font-size:12.5px;text-align:left">
        <thead><tr style="color:#6B7280;border-bottom:1px solid #EAE6DC"><th style="padding:12px 20px">Tanggal</th><th>Kode</th><th>Pembeli</th><th>Total</th><th>Komisi</th><th style="padding-right:20px">Diterima</th></tr></thead>
        <tbody>
        @forelse ($orders as $o)
            <tr style="border-bottom:1px solid #F0ECE2"><td style="padding:11px 20px;color:#6B7280">{{ $o->dibayar_at->format('d M Y H:i') }}</td><td style="font-weight:600">#{{ $o->order_id }}</td><td>{{ $o->user->name ?? '-' }}</td>
                <td>{{ $rp($o->total) }}</td><td>{{ $rp($o->komisi_nominal) }}</td><td style="padding-right:20px;font-weight:700">{{ $rp($o->bersih_mitra) }}</td></tr>
        @empty
            <tr><td colspan="6" style="padding:34px;text-align:center;color:#6B7280">Belum ada penjualan pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const rp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
    new Chart(document.getElementById('gOmzet'), {
        data: {
            labels: @json($grafikLabel),
            datasets: [
                { type: 'bar', label: 'Penjualan (Rp)', data: @json($grafikOmzet), backgroundColor: 'rgba(128,0,32,.85)', borderRadius: 6, yAxisID: 'y' },
                { type: 'line', label: 'Jumlah pesanan', data: @json($grafikPesanan), borderColor: '#D4AF37', backgroundColor: '#D4AF37', tension: .35, pointRadius: 3, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
            scales: { y: { beginAtZero: true, ticks: { callback: (v) => rp(v) } }, y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, ticks: { precision: 0 } } },
            plugins: { tooltip: { callbacks: { label: (c) => c.dataset.yAxisID === 'y' ? ' ' + rp(c.parsed.y) : ' ' + c.parsed.y + ' pesanan' } } }
        }
    });
    new Chart(document.getElementById('gProduk'), {
        type: 'bar',
        data: { labels: @json($produkTerlaris->pluck('nama_produk')), datasets: [{ label: 'Terjual', data: @json($produkTerlaris->pluck('terjual')), backgroundColor: '#D4AF37', borderRadius: 6 }] },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
</script>
@endpush
@endsection
