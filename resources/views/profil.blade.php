<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Saya - Mooya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/mooya-auth.css">
    <script defer src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script defer src="/js/mooya-ui.js"></script>
    <style>
        .page{width:100%;max-width:980px;margin:0 auto;padding:10px 5% 60px;display:grid;gap:22px}
        .card{background:#fff;border:1px solid rgba(31,41,55,.07);border-radius:22px;padding:26px;box-shadow:0 2px 4px rgba(31,41,55,.04),0 18px 40px -16px rgba(31,41,55,.16)}
        .card h3{font-size:16px;margin-bottom:4px}.card .sub{font-size:12px;color:var(--muted);margin-bottom:18px;line-height:1.7}
        .grid2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .hero{display:flex;gap:20px;align-items:center;background:var(--grad-brand);color:#fff;border-radius:24px;padding:26px}
        .ava{width:84px;height:84px;border-radius:24px;background:rgba(255,255,255,.18);display:grid;place-items:center;font-size:32px;font-weight:800;overflow:hidden;flex:none}
        .ava img{width:100%;height:100%;object-fit:cover}
        .hero h2{font-size:21px}.hero p{font-size:12px;opacity:.85;margin-top:3px}
        .chip{display:inline-flex;gap:6px;align-items:center;background:rgba(255,255,255,.18);padding:5px 12px;border-radius:999px;font-size:11px;font-weight:600;margin-top:10px;margin-right:6px}
        .stars{display:flex;gap:6px;margin:6px 0 14px}
        .star{border:0;background:none;cursor:pointer;color:#D9D3C2;padding:2px}
        .star svg{width:34px;height:34px;transition:.15s}.star.on{color:#D4AF37}.star.on svg{fill:#D4AF37}.star:hover svg{transform:scale(1.15)}
        .row-info{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap}
        .badge-ok{background:#F6EFD2;color:#6B5416;padding:6px 13px;border-radius:999px;font-size:11px;font-weight:700}
        .badge-off{background:#F4F1E8;color:#6B7280;padding:6px 13px;border-radius:999px;font-size:11px;font-weight:700}
        .btn.auto{width:auto;padding:12px 22px}
        @media(max-width:700px){.grid2{grid-template-columns:1fr}.hero{flex-direction:column;text-align:center}}
    </style>
</head>
<body>
@php
    $beranda = match ($user->role) {
        'admin' => route('admin.dashboard'),
        'mitra' => route('mitra.dashboard'),
        default => route('pembeli.katalog'),
    };
@endphp
<nav class="nav">
    <a href="/" class="logo">MOO<span>YA.</span></a>
    <div style="display:flex;gap:10px;align-items:center">
        @if ($user->role === 'pembeli')
            <a href="{{ route('pembeli.pesanan') }}" class="back"><i data-lucide="receipt"></i> Pesanan</a>
            <a href="{{ route('pembeli.keranjang') }}" class="back"><i data-lucide="shopping-cart"></i> Keranjang</a>
        @endif
        <a href="{{ $beranda }}" class="back"><i data-lucide="arrow-left"></i> {{ $user->role === 'pembeli' ? 'Katalog' : 'Dashboard' }}</a>
    </div>
</nav>

<main class="page">
    @if (session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert err">@foreach ($errors->all() as $e)<div>• {{ $e }}</div>@endforeach</div>@endif

    <section class="hero">
        <div class="ava">@if ($user->avatar_url)<img src="{{ $user->avatar_url }}" alt="Foto profil">@else{{ strtoupper(mb_substr($user->name, 0, 1)) }}@endif</div>
        <div>
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>
            <span class="chip"><i data-lucide="{{ $user->role === 'admin' ? 'shield-check' : ($user->role === 'mitra' ? 'store' : 'shopping-bag') }}"></i> {{ ucfirst($user->role) }}</span>
            @if ($user->email_verified_at)<span class="chip"><i data-lucide="badge-check"></i> Email terverifikasi</span>@endif
        </div>
    </section>

    {{-- Data akun --}}
    <section class="card">
        <h3>Data Akun</h3>
        <p class="sub">Perbarui nama, kontak, dan foto profilmu. Email tidak bisa diubah karena dipakai untuk kode verifikasi.</p>
        <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="grid2">
                <div class="fg"><label for="name">Nama Lengkap</label><input class="fc" id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
                <div class="fg"><label for="telepon">No. Telepon / WhatsApp</label><input class="fc" id="telepon" name="telepon" value="{{ old('telepon', $user->telepon) }}" placeholder="08xxxxxxxxxx"></div>
            </div>
            <div class="fg"><label for="alamat">Alamat</label><textarea class="fc" id="alamat" name="alamat" rows="2" placeholder="Alamat lengkap">{{ old('alamat', $user->alamat) }}</textarea></div>
            <div class="fg"><label for="avatar">Foto Profil (maks. 2 MB)</label><input class="fc" type="file" id="avatar" name="avatar" accept="image/*"></div>
            <button class="btn auto" type="submit"><i data-lucide="save"></i> Simpan Perubahan</button>
        </form>
    </section>

    {{-- Data toko (mitra) --}}
    @if ($user->role === 'mitra' && $user->mitra)
        <section class="card">
            <h3>Data Toko</h3>
            <p class="sub">Status verifikasi: <strong>{{ ucfirst($user->mitra->status_verifikasi) }}</strong>. Informasi ini tampil di halaman produk.</p>
            <form method="POST" action="{{ route('profil.toko') }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="grid2">
                    <div class="fg"><label>Nama Usaha</label><input class="fc" name="nama_usaha" value="{{ old('nama_usaha', $user->mitra->nama_usaha) }}" required></div>
                    <div class="fg"><label>Kategori</label><input class="fc" name="kategori" value="{{ old('kategori', $user->mitra->kategori) }}" required></div>
                    <div class="fg"><label>Kontak Usaha</label><input class="fc" name="kontak" value="{{ old('kontak', $user->mitra->kontak) }}" required></div>
                    <div class="fg"><label>Logo (maks. 2 MB)</label><input class="fc" type="file" name="logo" accept="image/*"></div>
                </div>
                <div class="fg"><label>Alamat Toko <span style="font-weight:400;color:var(--muted)">(dipakai sebagai titik asal kurir)</span></label><input class="fc" name="alamat" value="{{ old('alamat', $user->mitra->alamat) }}"></div>
                <div class="fg"><label>Deskripsi</label><textarea class="fc" name="deskripsi" rows="3">{{ old('deskripsi', $user->mitra->deskripsi) }}</textarea></div>
                <button class="btn auto" type="submit"><i data-lucide="store"></i> Simpan Data Toko</button>
            </form>
        </section>
    @endif

    {{-- Keamanan --}}
    <section class="card">
        <h3>Keamanan Akun</h3>
        <p class="sub">Gunakan password yang kuat: minimal 10 karakter, kombinasi huruf besar-kecil, angka, dan simbol.</p>
        <form method="POST" action="{{ route('profil.password') }}">
            @csrf @method('PUT')
            <div class="fg"><label for="pl">Password Lama</label><input class="fc" type="password" id="pl" name="password_lama" required autocomplete="current-password"></div>
            <div class="grid2">
                <div class="fg"><label for="pb">Password Baru</label><input class="fc" type="password" id="pb" name="password" required autocomplete="new-password"></div>
                <div class="fg"><label for="pk">Ulangi Password Baru</label><input class="fc" type="password" id="pk" name="password_confirmation" required autocomplete="new-password"></div>
            </div>
            <button class="btn auto" type="submit"><i data-lucide="key-round"></i> Ganti Password</button>
        </form>

        @if ($user->role === 'pembeli')
            <hr style="border:0;border-top:1px solid var(--border);margin:24px 0">
            <div class="row-info">
                <div>
                    <strong style="font-size:14px"><i data-lucide="scan-face"></i> Verifikasi Wajah</strong>
                    <p class="sub" style="margin:4px 0 0">Masuk tanpa password dan kode email, cukup pindai wajah.</p>
                </div>
                <div style="display:flex;gap:10px;align-items:center">
                    <span class="{{ $user->wajah_aktif ? 'badge-ok' : 'badge-off' }}">{{ $user->wajah_aktif ? 'Aktif' : 'Belum aktif' }}</span>
                    <a href="{{ route('pembeli.wajah') }}" class="btn auto sage" style="text-decoration:none">{{ $user->wajah_aktif ? 'Kelola' : 'Aktifkan' }}</a>
                </div>
            </div>
        @endif
    </section>

    {{-- Ulasan platform --}}
    @if ($user->role !== 'admin')
        <section class="card">
            <h3>Nilai Mooya</h3>
            <p class="sub">Bagaimana pengalamanmu memakai platform Mooya? Penilaianmu bisa tampil di beranda dan dibaca admin.</p>
            <form method="POST" action="{{ route('profil.ulasan-platform') }}">
                @csrf
                <input type="hidden" name="rating" id="rating" value="{{ old('rating', $ulasanSaya->rating ?? 0) }}">
                <div class="stars" id="bintang">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button" class="star" data-v="{{ $i }}" aria-label="{{ $i }} bintang"><i data-lucide="star"></i></button>
                    @endfor
                </div>
                <div class="fg"><textarea class="fc" name="komentar" rows="3" maxlength="500" placeholder="Ceritakan pengalamanmu (opsional)">{{ old('komentar', $ulasanSaya->komentar ?? '') }}</textarea></div>
                <button class="btn auto" type="submit"><i data-lucide="send"></i> {{ $ulasanSaya ? 'Perbarui Penilaian' : 'Kirim Penilaian' }}</button>
            </form>
        </section>
    @endif
</main>

<script>
    const nilai = document.getElementById('rating');
    const tombol = [...document.querySelectorAll('#bintang .star')];
    const warnai = (n) => tombol.forEach(b => b.classList.toggle('on', +b.dataset.v <= n));
    if (nilai) {
        warnai(+nilai.value);
        tombol.forEach(b => {
            b.addEventListener('click', () => { nilai.value = b.dataset.v; warnai(+b.dataset.v); });
            b.addEventListener('mouseenter', () => warnai(+b.dataset.v));
            b.addEventListener('mouseleave', () => warnai(+nilai.value));
        });
    }
</script>
</body>
</html>
