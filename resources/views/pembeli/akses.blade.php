<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mooya - Masuk & Daftar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/mooya-auth.css">
    <script defer src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script defer src="/js/mooya-ui.js"></script>
</head>
<body>
<nav class="nav">
    <a href="/" class="logo">MOO<span>YA.</span></a>
    <a href="/" class="back"><i data-lucide="arrow-left"></i> Beranda</a>
</nav>

<main class="wrap">
    <div class="box">
        <div class="visual">
            <span class="pill"><i data-lucide="sparkles"></i> Marketplace Produk Lokal</span>
            <div>
                <h1>Temukan Lokal,<br>Dukung <span>Karya Lokal.</span></h1>
                <p>Masuk dengan email atau no. HP, akun Google, atau cukup pindai wajah untuk pembeli.</p>
                <div class="vcards">
                    <div class="vcard"><div class="i"><i data-lucide="mail-check"></i></div><div><b>Daftar dengan aman</b>Kode OTP dikirim ke emailmu</div></div>
                    <div class="vcard"><div class="i"><i data-lucide="scan-face"></i></div><div><b>Masuk dengan wajah</b>Tanpa password, tanpa kode</div></div>
                    <div class="vcard"><div class="i"><i data-lucide="map-pin"></i></div><div><b>Lacak kurir langsung</b>Pantau paket di peta</div></div>
                </div>
            </div>
        </div>

        <div class="side">
            <div class="head">
                <h2 id="judul">Selamat Datang Kembali</h2>
                <p id="sub">Masuk dengan email atau no. HP dan password.</p>
            </div>

            <div class="tabs">
                <button type="button" id="tabLogin" class="tab on" onclick="ganti('login')">Masuk</button>
                <button type="button" id="tabReg" class="tab" onclick="ganti('register')">Daftar Akun</button>
            </div>

            @if ($errors->any())
                <div class="alert err">@foreach ($errors->all() as $e)<div>• {{ $e }}</div>@endforeach</div>
            @endif
            @if (session('success'))<div class="alert ok">{{ session('success') }}</div>@endif

            {{-- LOGIN --}}
            <form id="formLogin" action="{{ route('web.login') }}" method="POST">
                @csrf
                <div class="fg"><label for="le">Email atau No. HP</label>
                    <div class="inp"><i data-lucide="user"></i><input class="fc" type="text" id="le" name="identifier" value="{{ old('identifier') }}" placeholder="nama@email.com atau 08xxxxxxxxxx" required autocomplete="username"></div>
                </div>
                <div class="fg"><label for="lp">Password</label>
                    <div class="inp"><i data-lucide="lock"></i><input class="fc" type="password" id="lp" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                        <button type="button" class="eye" onclick="lihat('lp',this)" aria-label="Tampilkan password"><i data-lucide="eye" style="position:static;transform:none"></i></button></div>
                </div>
                <button type="submit" class="btn">Masuk <i data-lucide="arrow-right"></i></button>

                <div class="divider">atau</div>
                <a href="{{ route('google.redirect') }}" class="btn ghost" style="text-decoration:none;margin-bottom:10px">
                    <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
                    Masuk dengan Google
                </a>
                <button type="button" id="btnWajah" class="btn ghost"><i data-lucide="scan-face"></i> Masuk dengan Wajah</button>
                <p class="mute center" style="margin-top:8px">Khusus pembeli yang sudah mengaktifkan verifikasi wajah.</p>
            </form>

            {{-- PANEL KAMERA (login wajah) --}}
            <div id="panelWajah" class="hide">
                <div class="cam scan" id="cam"><video id="video" playsinline muted></video></div>
                <div class="camstat" id="camStat">Menyiapkan kamera…</div>
                <button type="button" id="btnBatalWajah" class="btn ghost" style="margin-top:14px">Kembali ke Password</button>
            </div>

            {{-- REGISTRASI --}}
            <form id="formRegister" action="{{ route('web.register') }}" method="POST" enctype="multipart/form-data" class="hide">
                @csrf
                <div class="fg"><label>Jenis Akun</label>
                    <div class="roles">
                        <label class="role sel" id="optPembeli" onclick="peran('pembeli')"><input type="radio" name="role" value="pembeli" {{ old('role','pembeli')==='pembeli'?'checked':'' }}><strong><i data-lucide="shopping-bag"></i> Belanja</strong><span>Jelajahi & beli produk</span></label>
                        <label class="role" id="optMitra" onclick="peran('mitra')"><input type="radio" name="role" value="mitra" {{ old('role')==='mitra'?'checked':'' }}><strong><i data-lucide="store"></i> Buka Toko</strong><span>Pasarkan produk lokalmu</span></label>
                    </div>
                </div>
                <div class="fg"><label for="rn">Nama Lengkap</label><div class="inp"><i data-lucide="user"></i><input class="fc" id="rn" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required></div></div>
                <div class="fg"><label for="re">Email Aktif</label><div class="inp"><i data-lucide="mail"></i><input class="fc" type="email" id="re" name="email" value="{{ old('email') }}" placeholder="Wajib email asli, kode OTP dikirim ke sini" required></div></div>
                <div class="fg"><label for="rt">No. Telepon / WhatsApp (opsional, bisa dipakai untuk masuk)</label><div class="inp"><i data-lucide="phone"></i><input class="fc" id="rt" name="telepon" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx"></div></div>
                <div class="fg"><label for="ra"><span id="lblAlamat">Alamat</span> (opsional, bisa diisi nanti di profil)</label><textarea class="fc" id="ra" name="alamat" rows="2" placeholder="Jalan, nomor, kelurahan, kecamatan, kota">{{ old('alamat') }}</textarea></div>
                <div class="fg"><label for="rf"><span id="lblFoto">Foto Profil</span> (opsional, maks. 2 MB)</label><input class="fc" type="file" id="rf" name="foto" accept="image/*"></div>

                <div id="mitraFields" class="mitra">
                    <h4>Informasi Toko / Usaha</h4>
                    <div class="fg"><label>Nama Usaha</label><input class="fc" name="nama_usaha" value="{{ old('nama_usaha') }}" placeholder="Contoh: Kopi Nusantara"></div>
                    <div class="fg"><label>Kategori Usaha</label>
                        @php $kategoriUsaha = ['Makanan & Minuman','Fashion & Aksesoris','Kerajinan Tangan','Kecantikan & Perawatan','Kesehatan & Herbal','Elektronik & Gadget','Rumah & Dekorasi','Pertanian & Hasil Bumi','Mainan & Hobi','Buku & Alat Tulis','Jasa & Layanan','Lainnya']; @endphp
                        <select class="fc" name="kategori" id="kategoriUsaha" onchange="kategoriLain()">
                            <option value="">-- Pilih kategori --</option>
                            @foreach ($kategoriUsaha as $k)<option value="{{ $k }}" {{ old('kategori') === $k ? 'selected' : '' }}>{{ $k }}</option>@endforeach
                        </select>
                        <input class="fc hide" style="margin-top:10px" name="kategori_lain" id="kategoriLain" value="{{ old('kategori_lain') }}" placeholder="Tuliskan kategori usahamu"></div>
                    <div class="fg"><label>Asal Usaha</label><select class="fc" name="asal"><option value="kelas_sendiri" {{ old('asal')==='kelas_sendiri'?'selected':'' }}>Kelas Sendiri</option><option value="kelas_lain" {{ old('asal')==='kelas_lain'?'selected':'' }}>Kelas Lain</option></select></div>
                    <div class="fg" style="margin:0"><label>Kontak Usaha (WA / IG)</label><input class="fc" name="kontak" value="{{ old('kontak') }}" placeholder="08xxxxxxxxxx / @akunusaha"></div>
                </div>

                <div class="fg"><label for="rp">Password</label>
                    <div class="inp"><i data-lucide="lock"></i><input class="fc" type="password" id="rp" name="password" placeholder="Buat password yang kuat" required autocomplete="new-password">
                        <button type="button" class="eye" onclick="lihat('rp',this)" aria-label="Tampilkan password"><i data-lucide="eye" style="position:static;transform:none"></i></button></div>
                    <div class="meter"><i id="meterBar"></i></div>
                    <ul class="rules" id="rules">
                        <li data-r="len"><i data-lucide="circle"></i> Min. 10 karakter</li>
                        <li data-r="up"><i data-lucide="circle"></i> Huruf besar</li>
                        <li data-r="low"><i data-lucide="circle"></i> Huruf kecil</li>
                        <li data-r="num"><i data-lucide="circle"></i> Angka</li>
                        <li data-r="sym"><i data-lucide="circle"></i> Simbol (! @ # $)</li>
                        <li data-r="rep"><i data-lucide="circle"></i> Tanpa 3 huruf sama berurutan</li>
                    </ul>
                </div>
                <div class="fg"><label for="rc">Konfirmasi Password</label><div class="inp"><i data-lucide="lock-keyhole"></i><input class="fc" type="password" id="rc" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password"></div></div>
                <button type="submit" class="btn">Daftar & Verifikasi Email <i data-lucide="arrow-right"></i></button>
            </form>
        </div>
    </div>
</main>

<footer><div>© 2026 Mooya Marketplace</div><div>Marketplace lokal untuk semua.</div></footer>

<script src="/js/mooya-face.js"></script>
<script>
    const $ = (i) => document.getElementById(i);
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    function ganti(t) {
        const reg = t === 'register';
        $('formLogin').classList.toggle('hide', reg);
        $('formRegister').classList.toggle('hide', !reg);
        $('panelWajah').classList.add('hide');
        $('tabLogin').classList.toggle('on', !reg);
        $('tabReg').classList.toggle('on', reg);
        $('judul').textContent = reg ? 'Buat Akun Baru' : 'Selamat Datang Kembali';
        $('sub').textContent = reg ? 'Gunakan email asli: kami mengirim kode verifikasi ke sana.' : 'Masuk dengan email atau no. HP dan password.';
        stopWajah();
    }

    function kategoriLain() {
        const lain = $('kategoriUsaha').value === 'Lainnya';
        $('kategoriLain').classList.toggle('hide', !lain);
        $('kategoriLain').required = lain;
    }

    function peran(r) {
        const m = r === 'mitra';
        $('optMitra').classList.toggle('sel', m); $('optPembeli').classList.toggle('sel', !m);
        (m ? $('optMitra') : $('optPembeli')).querySelector('input').checked = true;
        $('mitraFields').classList.toggle('show', m);
        $('lblAlamat').textContent = m ? 'Alamat Toko' : 'Alamat';
        $('lblFoto').textContent = m ? 'Logo / Foto Toko' : 'Foto Profil';
        $('kategoriUsaha').required = m;
        kategoriLain();
    }

    function lihat(id, btn) {
        const i = $(id); i.type = i.type === 'password' ? 'text' : 'password';
        btn.innerHTML = '<i data-lucide="' + (i.type === 'password' ? 'eye' : 'eye-off') + '" style="position:static;transform:none"></i>';
        lucide.createIcons();
    }

    // ---- Kekuatan password (sama dengan aturan server) ----
    const aturan = {
        len: (p) => p.length >= 10, up: (p) => /[A-Z]/.test(p), low: (p) => /[a-z]/.test(p),
        num: (p) => /\d/.test(p), sym: (p) => /[^A-Za-z0-9]/.test(p), rep: (p) => p.length > 0 && !/(.)\1{2,}/u.test(p)
    };
    $('rp').addEventListener('input', function () {
        let lolos = 0;
        document.querySelectorAll('#rules li').forEach((li) => {
            const ok = aturan[li.dataset.r](this.value);
            li.classList.toggle('ok', ok); if (ok) lolos++;
            li.querySelector('svg, i').outerHTML = '<i data-lucide="' + (ok ? 'circle-check' : 'circle') + '"></i>';
        });
        lucide.createIcons();
        const bar = $('meterBar'); bar.style.width = (lolos / 6 * 100) + '%';
        bar.style.background = lolos <= 2 ? '#991B1B' : lolos <= 4 ? '#E6A23C' : lolos === 5 ? '#8CB36A' : '#D4AF37';
    });

    // ---- Login dengan wajah ----
    let sedangPindai = false;
    function statWajah(t, err) { const s = $('camStat'); s.textContent = t; s.classList.toggle('err', !!err); }
    function stopWajah() { sedangPindai = false; if (window.MooyaFace) MooyaFace.matikan($('video')); }

    $('btnBatalWajah').addEventListener('click', () => { stopWajah(); $('panelWajah').classList.add('hide'); $('formLogin').classList.remove('hide'); });

    $('btnWajah').addEventListener('click', async () => {
        const identifier = $('le').value.trim();
        if (!identifier) { $('le').focus(); $('le').reportValidity(); return; }

        $('formLogin').classList.add('hide'); $('panelWajah').classList.remove('hide');
        sedangPindai = true;
        try {
            statWajah('Memuat pemindai wajah…');
            await MooyaFace.siapkan();
            await MooyaFace.nyalakan($('video'));
            const descriptor = await MooyaFace.pindaiDenganKedip($('video'), statWajah);
            statWajah('Memverifikasi…');
            const res = await fetch(@json(route('wajah.masuk')), {
                method: 'POST', credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ identifier, descriptor })
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && data.ok) { statWajah('Berhasil! Mengalihkan…'); location.href = data.redirect; return; }
            statWajah(data.message || 'Wajah tidak dikenali.', true);
        } catch (e) {
            statWajah(e.message || 'Terjadi kesalahan.', true);
        } finally {
            if (!document.querySelector('#camStat').textContent.startsWith('Berhasil')) MooyaFace.matikan($('video'));
        }
    });

    @if (old('name') || old('role'))
        ganti('register'); peran(@json(old('role', 'pembeli')));
    @endif
</script>
</body>
</html>