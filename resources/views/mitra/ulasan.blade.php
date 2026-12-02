@extends('layouts.mitra')

@section('title', 'Ulasan Produk')
@section('page-title', 'Ulasan Produk')

@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:22px">
    @foreach ([['Rating Rata-rata','star',number_format($ringkas['rata'],1).' / 5'],['Total Ulasan','message-square-text',$ringkas['jumlah']],['Belum Dibalas','message-circle-reply',$ringkas['belum']]] as $c)
        <div style="background:#fff;border:1px solid #EAE6DC;border-radius:16px;padding:20px">
            <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#D4AF37 0%,#B8962E 100%);color:#1F2937;display:grid;place-items:center;margin-bottom:12px"><i data-lucide="{{ $c[1] }}"></i></div>
            <div style="font-size:11px;color:#7B808A">{{ $c[0] }}</div><div style="font-size:22px;font-weight:700;margin-top:3px">{{ $c[2] }}</div>
        </div>
    @endforeach
</div>

<div style="display:flex;gap:10px;margin-bottom:18px">
    <a href="{{ route('mitra.ulasan') }}" style="padding:9px 18px;border-radius:999px;font-size:12px;font-weight:600;text-decoration:none;{{ ! request()->boolean('belum') ? 'background:linear-gradient(135deg,#D4AF37 0%,#B8962E 100%);color:#1F2937' : 'background:#fff;border:1px solid #EAE6DC;color:#1F2937' }}">Semua</a>
    <a href="{{ route('mitra.ulasan', ['belum' => 1]) }}" style="padding:9px 18px;border-radius:999px;font-size:12px;font-weight:600;text-decoration:none;{{ request()->boolean('belum') ? 'background:linear-gradient(135deg,#D4AF37 0%,#B8962E 100%);color:#1F2937' : 'background:#fff;border:1px solid #EAE6DC;color:#1F2937' }}">Belum Dibalas</a>
</div>

@forelse ($ulasan as $u)
    <article style="background:#fff;border:1px solid #EAE6DC;border-radius:18px;padding:22px;margin-bottom:16px">
        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:10px">
            <div>
                <strong style="font-size:14px">{{ $u->produk->nama ?? 'Produk' }}</strong>
                <div style="font-size:11px;color:#7B808A;margin-top:2px">oleh {{ $u->user->name ?? 'Pembeli' }} &middot; {{ $u->created_at->format('d M Y, H:i') }}</div>
            </div>
            <div style="display:flex;gap:2px">@for ($i = 1; $i <= 5; $i++)<i data-lucide="star" style="width:17px;height:17px;color:{{ $i <= $u->rating ? '#D4AF37' : '#DDD6C5' }};{{ $i <= $u->rating ? 'fill:#D4AF37' : '' }}"></i>@endfor</div>
        </div>

        <p style="font-size:13px;line-height:1.8;color:#4B5563">{{ $u->komentar ?: 'Pembeli tidak menulis komentar.' }}</p>

        @if ($u->fotos->isNotEmpty())
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:12px">
                @foreach ($u->fotos as $f)
                    <a href="{{ $f->url }}" target="_blank" rel="noopener"><img src="{{ $f->url }}" alt="Foto ulasan" style="width:96px;height:96px;object-fit:cover;border-radius:12px;border:1px solid #EAE6DC"></a>
                @endforeach
            </div>
        @endif

        @if ($u->balasan_mitra)
            <div style="margin-top:14px;background:#FAF9F6;border-left:3px solid #D4AF37;border-radius:10px;padding:12px 15px;font-size:12.5px;line-height:1.7">
                <strong style="font-size:11px;color:#8A6D1F">Balasan tokomu &middot; {{ $u->balasan_at?->format('d M Y') }}</strong><br>{{ $u->balasan_mitra }}
            </div>
        @endif

        <form method="POST" action="{{ route('mitra.ulasan.balas', $u->id) }}" style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap">
            @csrf
            <input type="text" name="balasan" maxlength="1000" required placeholder="{{ $u->balasan_mitra ? 'Ubah balasan...' : 'Tulis balasan untuk pembeli...' }}"
                   style="flex:1;min-width:220px;padding:11px 14px;border:1px solid #E2DDCF;border-radius:11px;font-family:inherit;font-size:13px;background:#FAF9F6">
            <button style="padding:11px 20px;background:linear-gradient(135deg,#D4AF37 0%,#B8962E 100%);color:#1F2937;border:0;border-radius:11px;font:600 12px 'Poppins';cursor:pointer">{{ $u->balasan_mitra ? 'Perbarui' : 'Balas' }}</button>
        </form>
    </article>
@empty
    <div style="text-align:center;padding:60px 20px;background:#fff;border:1px dashed #DDD6C5;border-radius:18px;color:#7B808A">
        <i data-lucide="message-square-text" style="width:40px;height:40px;color:#D4AF37"></i>
        <p style="margin-top:10px;font-size:13px">Belum ada ulasan untuk produkmu.</p>
    </div>
@endforelse

{{ $ulasan->links() }}
@endsection
