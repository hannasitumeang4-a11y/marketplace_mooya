@extends('layouts.admin')

@section('title', 'Pengguna - Admin Mooya')
@section('header', 'Manajemen Pengguna')

@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:16px;margin-bottom:22px">
    @foreach ([['Total Pengguna','users',$ringkas['total']],['Pembeli','shopping-bag',$ringkas['pembeli']],['Mitra','store',$ringkas['mitra']],['Nonaktif','user-x',$ringkas['nonaktif']]] as $c)
        <div class="stat"><div class="ic"><i data-lucide="{{ $c[1] }}"></i></div>
            <div style="font-size:11px;color:var(--muted)">{{ $c[0] }}</div>
            <h2 style="font-size:24px;margin-top:4px">{{ number_format($c[2]) }}</h2></div>
    @endforeach
</div>

<div class="panel" style="margin-bottom:20px">
    <form method="GET" action="{{ route('admin.pengguna') }}" style="display:flex;gap:12px;flex-wrap:wrap">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
               style="flex:1;min-width:220px;padding:11px 14px;border:1px solid #E2DDCF;border-radius:11px;font-family:inherit;font-size:13px;background:#FAF9F6">
        <select name="role" style="padding:11px 14px;border:1px solid #E2DDCF;border-radius:11px;font-family:inherit;font-size:13px;background:#FAF9F6">
            @foreach (['semua' => 'Semua Peran', 'pembeli' => 'Pembeli', 'mitra' => 'Mitra', 'admin' => 'Admin'] as $v => $l)
                <option value="{{ $v }}" {{ request('role', 'semua') === $v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
        <button type="submit" style="padding:11px 22px;background:var(--grad-sage);color:#1F2937;border:0;border-radius:11px;font:600 13px 'Poppins';cursor:pointer">Filter</button>
    </form>
</div>

<div class="panel" style="padding:0;overflow-x:auto">
    <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:left">
        <thead><tr style="border-bottom:1px solid #EAE6DC;color:#7B808A;font-size:12px">
            <th style="padding:15px 20px">Pengguna</th><th style="padding:15px 12px">Peran</th><th style="padding:15px 12px">Toko / Pesanan</th>
            <th style="padding:15px 12px">Bergabung</th><th style="padding:15px 12px">Status</th><th style="padding:15px 20px;text-align:right">Aksi</th>
        </tr></thead>
        <tbody>
        @forelse ($users as $u)
            <tr style="border-bottom:1px solid #F0ECE2">
                <td style="padding:14px 20px"><div style="display:flex;gap:12px;align-items:center">
                    <div style="width:38px;height:38px;border-radius:12px;background:var(--grad-sage);color:#1F2937;display:grid;place-items:center;font-weight:700;overflow:hidden;flex:none">
                        @if ($u->avatar_url)<img src="{{ $u->avatar_url }}" style="width:100%;height:100%;object-fit:cover" alt="">@else{{ strtoupper(mb_substr($u->name, 0, 1)) }}@endif</div>
                    <div><strong>{{ $u->name }}</strong><div style="font-size:11px;color:var(--muted)">{{ $u->email }}</div></div></div></td>
                <td style="padding:14px 12px"><span style="background:var(--green-light);color:var(--green-dark);padding:5px 12px;border-radius:999px;font-size:11px;font-weight:700">{{ ucfirst($u->role) }}</span></td>
                <td style="padding:14px 12px;font-size:12px">
                    @if ($u->mitra)<strong>{{ $u->mitra->nama_usaha }}</strong><div style="font-size:11px;color:var(--muted)">{{ ucfirst($u->mitra->status_verifikasi) }}</div>
                    @else {{ $u->orders_count }} pesanan @endif</td>
                <td style="padding:14px 12px;font-size:11px;color:var(--muted)">{{ $u->created_at->format('d M Y') }}</td>
                <td style="padding:14px 12px"><span style="font-size:11px;font-weight:700;color:{{ $u->is_active ? '#1E6B38' : '#C5221F' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td style="padding:14px 20px;text-align:right">
                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.pengguna.toggle', $u->id) }}" onsubmit="return confirm('{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?')">
                            @csrf @method('PUT')
                            <button style="border:1px solid {{ $u->is_active ? '#F8C7C1' : '#E6D79A' }};background:#fff;color:{{ $u->is_active ? '#C5221F' : 'var(--green-dark)' }};padding:7px 13px;border-radius:10px;font:600 11px 'Poppins';cursor:pointer">
                                {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                    @else <span style="font-size:11px;color:var(--muted)">Kamu</span> @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" style="padding:40px;text-align:center;color:var(--muted)">Tidak ada pengguna yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
