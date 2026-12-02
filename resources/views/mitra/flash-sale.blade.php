@extends('layouts.mitra')

@section('title', 'Flash Sale')
@section('page-title', 'Flash Sale')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.'); @endphp

<div style="display:grid;grid-template-columns:minmax(300px,420px) 1fr;gap:22px;align-items:start" class="fsm-grid">
    <div style="background:#fff;border:1px solid #EAE6DC;border-radius:20px;padding:24px">
        <h3 style="font-size:16px;margin-bottom:4px">Buat Flash Sale</h3>
        <p style="font-size:12px;color:#6B7280;margin-bottom:16px;line-height:1.7">Pilih produk, tentukan harga promo dan jam tayang. Promo tampil otomatis di halaman Flash Sale pembeli.</p>

        <form method="POST" action="{{ route('mitra.flash-sale.store') }}">
            @csrf
            <div class="form-group">
                <label>Produk</label>
                <select name="produk_id" id="fsProduk" class="form-control" required>
                    <option value="">-- Pilih produk --</option>
                    @foreach ($produks as $p)
                        <option value="{{ $p->id }}" data-harga="{{ $p->harga }}" data-stok="{{ $p->stok }}" @selected(old('produk_id') == $p->id)>{{ $p->nama }} (Rp {{ number_format($p->harga, 0, ',', '.') }})</option>
                    @endforeach
                </select>
                <small id="fsInfo" style="color:#6B7280;font-size:11px"></small>
            </div>
            <div class="grid-2">
                <div class="form-group"><label>Harga Promo (Rp)</label><input type="number" name="harga_promo" id="fsHarga" class="form-control" min="100" value="{{ old('harga_promo') }}" required></div>
                <div class="form-group"><label>Kuota Promo</label><input type="number" name="stok_promo" id="fsKuota" class="form-control" min="1" value="{{ old('stok_promo') }}" required></div>
            </div>
            <div class="grid-2">
                <div class="form-group"><label>Mulai</label><input type="datetime-local" name="mulai_at" class="form-control" value="{{ old('mulai_at') }}" required></div>
                <div class="form-group"><label>Selesai</label><input type="datetime-local" name="selesai_at" class="form-control" value="{{ old('selesai_at') }}" required></div>
            </div>
            <div id="fsDiskon" style="font-size:12px;font-weight:700;color:#800020;margin-bottom:12px"></div>
            <button type="submit" style="width:100%;border:0;background:linear-gradient(135deg,#800020,#991B1B);color:#fff;padding:13px;border-radius:12px;font:700 13px 'Poppins',sans-serif;cursor:pointer">
                <i data-lucide="zap"></i> Jadwalkan Flash Sale
            </button>
        </form>

        <div style="margin-top:18px;background:#F6EFD2;border-radius:12px;padding:13px 15px;font-size:11.5px;line-height:1.8;color:#5C0016">
            <strong>Ketentuan</strong><br>
            • Diskon minimal 5% dan maksimal 90% dari harga normal<br>
            • Durasi 1 sampai 24 jam, dijadwalkan maksimal 14 hari ke depan<br>
            • Kuota promo tidak boleh melebihi stok<br>
            • Produk tidak boleh punya dua flash sale di jam yang sama<br>
            • Setelah kuota habis atau waktu berakhir, harga kembali normal otomatis
        </div>
    </div>

    <div>
        @forelse ($flashSales as $f)
            @php
                $label = $f->status_label;
                $warna = ['berjalan' => ['#E6F4EA', '#1E6B38', 'Berjalan'], 'akan_datang' => ['#F6EFD2', '#6B5416', 'Akan datang'], 'habis' => ['#F0ECE2', '#4B5563', 'Kuota habis'], 'berakhir' => ['#F0ECE2', '#4B5563', 'Berakhir'], 'dibatalkan' => ['#FEE9E7', '#9B2C1F', 'Dibatalkan']][$label];
                $persen = min(100, round($f->terjual / max(1, $f->stok_promo) * 100));
            @endphp
            <div style="background:#fff;border:1px solid #EAE6DC;border-radius:18px;padding:20px;margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap">
                    <div>
                        <strong style="font-size:14px">{{ $f->produk->nama ?? 'Produk' }}</strong>
                        <div style="font-size:12px;margin-top:3px"><span style="font-weight:800;color:#800020">{{ $rp($f->harga_promo) }}</span>
                            <s style="color:#8B8F97">{{ $rp($f->produk->harga ?? 0) }}</s></div>
                    </div>
                    <span style="background:{{ $warna[0] }};color:{{ $warna[1] }};padding:6px 13px;border-radius:999px;font-size:11px;font-weight:700;height:fit-content">{{ $warna[2] }}</span>
                </div>
                <div style="font-size:11.5px;color:#6B7280;margin:10px 0 8px">
                    {{ $f->mulai_at->format('d M Y H:i') }} &rarr; {{ $f->selesai_at->format('d M Y H:i') }}
                </div>
                <div style="height:10px;background:#EAE6DC;border-radius:8px;overflow:hidden"><div style="height:100%;width:{{ $persen }}%;background:linear-gradient(90deg,#991B1B,#800020)"></div></div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;font-size:11.5px;color:#6B7280">
                    <span>Terjual {{ $f->terjual }} dari {{ $f->stok_promo }}</span>
                    @if (in_array($label, ['berjalan', 'akan_datang'], true))
                        <form method="POST" action="{{ route('mitra.flash-sale.batal', $f->id) }}" onsubmit="return confirm('Batalkan flash sale ini?')">
                            @csrf @method('PUT')
                            <button style="border:1px solid #F8C7C1;background:#fff;color:#C5221F;padding:6px 14px;border-radius:9px;font:700 11px 'Poppins',sans-serif;cursor:pointer">Batalkan</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div style="text-align:center;padding:60px 20px;background:#fff;border:1px dashed #DDD6C5;border-radius:18px;color:#6B7280">
                <i data-lucide="zap" style="width:40px;height:40px;color:#D4AF37"></i>
                <p style="margin-top:10px;font-size:13px">Belum ada flash sale. Buat yang pertama di formulir samping.</p>
            </div>
        @endforelse
    </div>
</div>
<style>@media(max-width:900px){.fsm-grid{grid-template-columns:1fr!important}}</style>

@push('scripts')
<script>
    const sel = document.getElementById('fsProduk'), harga = document.getElementById('fsHarga'), kuota = document.getElementById('fsKuota');
    function info() {
        const o = sel.selectedOptions[0]; const normal = +(o?.dataset.harga || 0), stok = +(o?.dataset.stok || 0);
        document.getElementById('fsInfo').textContent = normal ? `Harga normal Rp ${normal.toLocaleString('id-ID')} · stok ${stok}` : '';
        if (normal) { harga.max = Math.floor(normal * 0.95); kuota.max = stok; }
        const h = +harga.value;
        document.getElementById('fsDiskon').textContent = (normal && h) ? `Diskon ${Math.round((1 - h / normal) * 100)}%` : '';
    }
    sel.addEventListener('change', info); harga.addEventListener('input', info); info();
</script>
@endpush
@endsection
