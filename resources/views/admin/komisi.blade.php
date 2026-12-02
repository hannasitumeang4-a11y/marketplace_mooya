@extends('layouts.admin')

@section('title', 'Komisi Admin - Mooya')
@section('header', 'Komisi Admin dari Mitra')

@php $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.'); @endphp

@section('content')
<div class="panel" style="margin-bottom:22px;display:flex;gap:24px;flex-wrap:wrap;align-items:center;justify-content:space-between">
    <div style="max-width:520px">
        <h3 style="font-size:16px;margin-bottom:5px">Tarif Komisi Platform</h3>
        <p style="font-size:12px;color:var(--muted);line-height:1.8">
            Setiap pesanan yang dibayar, Mooya memotong komisi dari mitra. Mitra menerima <strong>total dikurangi komisi</strong>;
            komisi tercatat sebagai pengeluaran di keuangan mitra. Perubahan tarif berlaku untuk pesanan yang dibayar setelahnya.
        </p>
    </div>
    <form method="POST" action="{{ route('admin.komisi.simpan') }}" style="display:flex;gap:10px;align-items:flex-end">
        @csrf @method('PUT')
        <div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:5px">Komisi (%)</label>
            <input type="number" name="persen" step="0.5" min="0" max="50" value="{{ $persen }}" required
                   style="width:110px;padding:12px 14px;border:1px solid #E2DDCF;border-radius:11px;font:700 16px 'Poppins';background:#FAF9F6"></div>
        <button style="padding:13px 22px;background:var(--grad-sage);color:#1F2937;border:0;border-radius:11px;font:600 13px 'Poppins';cursor:pointer">Simpan</button>
    </form>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px;margin-bottom:22px">
    @foreach ([['Komisi Periode Ini','badge-percent',$rp($totalKomisi),'Pendapatan admin'],['Omzet Mitra','wallet',$rp($totalOmzet),'Total transaksi dibayar'],['Diterima Mitra','hand-coins',$rp($totalBersih),'Setelah komisi'],['Komisi Keseluruhan','landmark',$rp($komisiSeluruhnya),'Sejak awal']] as $c)
        <div class="stat"><div class="ic"><i data-lucide="{{ $c[1] }}"></i></div>
            <div style="font-size:11px;color:var(--muted)">{{ $c[0] }}</div>
            <h2 style="font-size:21px;margin:4px 0">{{ $c[2] }}</h2><div style="font-size:10.5px;color:var(--muted)">{{ $c[3] }}</div></div>
    @endforeach
</div>

<div class="panel" style="margin-bottom:20px">
    <form method="GET" action="{{ route('admin.komisi') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
        <div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:5px">Dari (tanggal bayar)</label>
            <input type="date" name="dari" value="{{ $dari }}" style="padding:10px 13px;border:1px solid #E2DDCF;border-radius:10px;font-family:inherit;background:#FAF9F6"></div>
        <div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:5px">Sampai</label>
            <input type="date" name="sampai" value="{{ $sampai }}" style="padding:10px 13px;border:1px solid #E2DDCF;border-radius:10px;font-family:inherit;background:#FAF9F6"></div>
        <button style="padding:11px 22px;background:var(--grad-sage);color:#1F2937;border:0;border-radius:10px;font:600 13px 'Poppins';cursor:pointer">Tampilkan</button>
    </form>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:22px" class="kg-grid">
    <div class="panel"><h3 style="font-size:15px;margin-bottom:12px">Grafik Komisi Harian</h3><div style="position:relative;height:290px"><canvas id="gKomisi"></canvas></div></div>
    <div class="panel"><h3 style="font-size:15px;margin-bottom:12px">Komisi per Mitra</h3><div style="position:relative;height:290px"><canvas id="gMitra"></canvas></div></div>
</div>
<style>@media(max-width:900px){.kg-grid{grid-template-columns:1fr!important}}</style>

<div class="panel" style="padding:0;overflow-x:auto;margin-bottom:22px">
    <div style="padding:20px 22px 6px"><h3 style="font-size:15px">Komisi per Mitra</h3></div>
    <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:left">
        <thead><tr style="border-bottom:1px solid #EAE6DC;color:#7B808A;font-size:12px">
            <th style="padding:13px 22px">Mitra</th><th style="padding:13px 12px">Transaksi</th><th style="padding:13px 12px">Omzet</th><th style="padding:13px 12px">Komisi Admin</th><th style="padding:13px 22px">Diterima Mitra</th></tr></thead>
        <tbody>
        @forelse ($rekapMitra as $r)
            <tr style="border-bottom:1px solid #F0ECE2"><td style="padding:13px 22px;font-weight:600">{{ $r['mitra'] }}</td><td style="padding:13px 12px">{{ $r['transaksi'] }}</td>
                <td style="padding:13px 12px">{{ $rp($r['omzet']) }}</td><td style="padding:13px 12px;font-weight:700;color:var(--green-dark)">{{ $rp($r['komisi']) }}</td><td style="padding:13px 22px">{{ $rp($r['bersih']) }}</td></tr>
        @empty
            <tr><td colspan="5" style="padding:34px;text-align:center;color:var(--muted)">Belum ada transaksi dibayar pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="panel" style="padding:0;overflow-x:auto">
    <div style="padding:20px 22px 6px"><h3 style="font-size:15px">Rincian Komisi per Pesanan</h3></div>
    <table style="width:100%;border-collapse:collapse;font-size:12.5px;text-align:left">
        <thead><tr style="border-bottom:1px solid #EAE6DC;color:#7B808A;font-size:12px">
            <th style="padding:13px 22px">Pesanan</th><th style="padding:13px 12px">Mitra</th><th style="padding:13px 12px">Dibayar</th><th style="padding:13px 12px">Total</th><th style="padding:13px 12px">Tarif</th><th style="padding:13px 22px">Komisi</th></tr></thead>
        <tbody>
        @forelse ($orders as $o)
            <tr style="border-bottom:1px solid #F0ECE2"><td style="padding:12px 22px;font-weight:600">#{{ $o->order_id }}</td><td style="padding:12px">{{ $o->mitra->nama_usaha ?? '-' }}</td>
                <td style="padding:12px;color:var(--muted)">{{ $o->dibayar_at?->format('d M Y H:i') }}</td><td style="padding:12px">{{ $rp($o->total) }}</td>
                <td style="padding:12px">{{ rtrim(rtrim(number_format($o->komisi_persen, 2), '0'), '.') }}%</td><td style="padding:12px 22px;font-weight:700;color:var(--green-dark)">{{ $rp($o->komisi_nominal) }}</td></tr>
        @empty
            <tr><td colspan="6" style="padding:34px;text-align:center;color:var(--muted)">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const rpf = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
    new Chart(document.getElementById('gKomisi'), {
        data: { labels: @json($grafik['label']), datasets: [
            { type: 'bar', label: 'Komisi admin (Rp)', data: @json($grafik['komisi']), backgroundColor: 'rgba(128,0,32,.88)', borderRadius: 6 },
            { type: 'line', label: 'Omzet mitra (Rp)', data: @json($grafik['omzet']), borderColor: '#D4AF37', backgroundColor: '#D4AF37', tension: .35, pointRadius: 3, yAxisID: 'y1' }
        ] },
        options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
            scales: { y: { beginAtZero: true, ticks: { callback: rpf } }, y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, ticks: { callback: rpf } } },
            plugins: { tooltip: { callbacks: { label: (c) => ' ' + c.dataset.label + ': ' + rpf(c.parsed.y) } } } }
    });
    new Chart(document.getElementById('gMitra'), {
        type: 'doughnut',
        data: { labels: @json($grafik['mitraLabel']), datasets: [{ data: @json($grafik['mitraKomisi']), backgroundColor: ['#800020','#D4AF37','#991B1B','#B8962E','#5C0016','#E6D79A','#A62A2A','#1F2937'] }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }, tooltip: { callbacks: { label: (c) => ' ' + c.label + ': ' + rpf(c.parsed) } } } }
    });
</script>
@endpush
@endsection
