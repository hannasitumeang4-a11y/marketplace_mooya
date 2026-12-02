@extends('layouts.admin')

@section('title', 'Ulasan Platform - Admin Mooya')
@section('header', 'Rating & Ulasan Platform')

@section('content')
<div style="display:grid;grid-template-columns:minmax(260px,340px) 1fr;gap:20px;margin-bottom:22px" class="ul-grid">
    <div class="panel" style="text-align:center">
        <div style="font-size:11px;color:var(--muted);font-weight:600;letter-spacing:1px">RATING RATA-RATA</div>
        <div style="font-size:54px;font-weight:800;margin:6px 0;background:var(--grad-sage);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent">{{ number_format($rata, 1) }}</div>
        <div style="display:flex;gap:4px;justify-content:center;margin-bottom:8px">
            @for ($i = 1; $i <= 5; $i++)<i data-lucide="star" style="width:22px;height:22px;color:{{ $i <= round($rata) ? '#D4AF37' : '#DDD6C5' }};{{ $i <= round($rata) ? 'fill:#D4AF37' : '' }}"></i>@endfor
        </div>
        <div style="font-size:12px;color:var(--muted)">dari {{ $jumlah }} ulasan</div>
    </div>
    <div class="panel">
        <h3 style="font-size:15px;margin-bottom:14px">Sebaran Bintang</h3>
        @foreach ($sebaran as $bintang => $n)
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;font-size:12px">
                <span style="width:46px;font-weight:600">{{ $bintang }} <i data-lucide="star" style="width:13px;height:13px"></i></span>
                <div style="flex:1;height:10px;background:#EFEADB;border-radius:8px;overflow:hidden"><div style="height:100%;width:{{ $jumlah ? round($n / $jumlah * 100) : 0 }}%;background:var(--grad-sage);border-radius:8px"></div></div>
                <span style="width:34px;text-align:right;color:var(--muted)">{{ $n }}</span>
            </div>
        @endforeach
    </div>
</div>
<style>@media(max-width:850px){.ul-grid{grid-template-columns:1fr!important}}</style>

<div class="panel">
    <h3 style="font-size:15px;margin-bottom:4px">Semua Ulasan</h3>
    <p style="font-size:12px;color:var(--muted);margin-bottom:14px">Ulasan yang ditampilkan muncul di beranda Mooya. Sembunyikan bila tidak pantas.</p>
    @forelse ($ulasan as $u)
        <div style="display:flex;justify-content:space-between;gap:18px;padding:16px 0;border-top:1px solid #F0ECE2;flex-wrap:wrap">
            <div style="flex:1;min-width:240px">
                <div style="display:flex;gap:10px;align-items:center;margin-bottom:6px">
                    <strong style="font-size:13px">{{ $u->user->name ?? 'Pengguna' }}</strong>
                    <span style="font-size:10px;background:var(--green-light);color:var(--green-dark);padding:3px 10px;border-radius:999px;font-weight:700">{{ ucfirst($u->user->role ?? '-') }}</span>
                    <span style="font-size:11px;color:var(--muted)">{{ $u->created_at->format('d M Y') }}</span>
                </div>
                <div style="display:flex;gap:2px;margin-bottom:6px">@for ($i = 1; $i <= 5; $i++)<i data-lucide="star" style="width:15px;height:15px;color:{{ $i <= $u->rating ? '#D4AF37' : '#DDD6C5' }};{{ $i <= $u->rating ? 'fill:#D4AF37' : '' }}"></i>@endfor</div>
                <p style="font-size:12.5px;line-height:1.8;color:#4B5563">{{ $u->komentar ?: 'Tanpa komentar.' }}</p>
            </div>
            <div style="display:flex;gap:8px;align-items:flex-start">
                <form method="POST" action="{{ route('admin.ulasan-platform.toggle', $u->id) }}">@csrf @method('PUT')
                    <button style="border:1px solid #E6D79A;background:#fff;color:var(--green-dark);padding:7px 13px;border-radius:10px;font:600 11px 'Poppins';cursor:pointer">{{ $u->tampil ? 'Sembunyikan' : 'Tampilkan' }}</button></form>
                <form method="POST" action="{{ route('admin.ulasan-platform.hapus', $u->id) }}" onsubmit="return confirm('Hapus ulasan ini?')">@csrf @method('DELETE')
                    <button style="border:1px solid #F8C7C1;background:#fff;color:#C5221F;padding:7px 13px;border-radius:10px;font:600 11px 'Poppins';cursor:pointer">Hapus</button></form>
            </div>
        </div>
    @empty
        <div style="text-align:center;padding:40px;color:var(--muted);font-size:13px;border:1px dashed var(--border);border-radius:14px">Belum ada ulasan platform.</div>
    @endforelse
</div>
@endsection
