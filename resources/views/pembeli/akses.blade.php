<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mooya - Masuk & Daftar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F8F6F1;
            color: #172C45;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a { text-decoration: none; color: inherit; }

        .navbar {
            height: 82px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 15px #172c450b;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .logo span { color: #72977A; }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
            font-size: 13px;
            font-weight: 500;
        }

        .nav-links a:hover { color: #72977A; }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            border-radius: 9px;
            background: #172C45;
            color: white;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .btn:hover {
            background: #72977A;
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            color: #172C45;
            border: 1px solid #172C45;
        }

        .btn-outline:hover { color: white; }

        .auth-container {
            flex: 1;
            padding: 55px 8%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-box {
            width: 100%;
            max-width: 1040px;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            display: grid;
            grid-template-columns: .95fr 1.05fr;
            box-shadow: 0 18px 45px #172c4512;
            border: 1px solid #ECEAE4;
        }

        .auth-visual {
            padding: 50px 44px;
            background:
                linear-gradient(155deg, rgba(23, 44, 69, .88), rgba(45, 76, 68, .82)),
                url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1000')
                center/cover;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .visual-tag {
            display: inline-block;
            align-self: flex-start;
            background: rgba(255, 255, 255, .14);
            backdrop-filter: blur(8px);
            color: #E4EDE4;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
        }

        .visual-content {
            margin: 40px 0;
        }

        .visual-content h1 {
            font-size: 34px;
            line-height: 1.28;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .visual-content h1 span {
            color: #9CC3A4;
        }

        .visual-content p {
            font-size: 13px;
            line-height: 1.9;
            color: #DCE3EA;
        }

        .visual-card {
            background: rgba(255, 255, 255, .12);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 14px;
            padding: 16px 20px;
            font-size: 12px;
            color: #EEF3EF;
        }

        .visual-card strong {
            display: block;
            font-size: 14px;
            color: white;
            margin-bottom: 2px;
        }

        .auth-form-side {
            padding: 46px 48px;
        }

        .form-head {
            margin-bottom: 22px;
        }

        .form-head h2 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .form-head p {
            font-size: 12px;
            color: #78818D;
        }

        .tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #F8F6F1;
            padding: 5px;
            border-radius: 11px;
            margin-bottom: 24px;
            border: 1px solid #ECEAE4;
        }

        .tab-btn {
            padding: 11px;
            border: none;
            background: transparent;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            color: #687486;
            border-radius: 8px;
            cursor: pointer;
            transition: .25s;
        }

        .tab-btn.active {
            background: #172C45;
            color: white;
            box-shadow: 0 4px 12px #172c4522;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.7;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FCA5A5;
        }

        .alert-success {
            background: #E4EDE4;
            color: #527B5A;
            border: 1px solid #B9C7BC;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #172C45;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #E2E5E0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            background: #F8F6F1;
            color: #172C45;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: #72977A;
            background: white;
            box-shadow: 0 0 0 3px rgba(114, 151, 122, .14);
        }

        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .role-option {
            border: 1.5px solid #E2E5E0;
            border-radius: 11px;
            padding: 12px 14px;
            text-align: center;
            cursor: pointer;
            transition: .2s;
            background: #F8F6F1;
        }

        .role-option input { display: none; }

        .role-option.selected {
            border-color: #72977A;
            background: #E4EDE4;
        }

        .role-option strong {
            display: block;
            font-size: 13px;
            color: #172C45;
        }

        .role-option span {
            font-size: 11px;
            color: #687486;
        }

        .mitra-fields {
            background: #F8F6F1;
            padding: 16px;
            border-radius: 12px;
            border: 1px dashed #B9C7BC;
            margin-bottom: 16px;
            display: none;
        }

        .mitra-fields.show { display: block; }

        .mitra-fields-title {
            font-size: 12px;
            font-weight: 700;
            color: #527B5A;
            margin-bottom: 12px;
        }

        .btn-full {
            width: 100%;
            text-align: center;
            margin-top: 8px;
            padding: 14px;
        }

        .hidden { display: none; }

        footer {
            background: #102237;
            color: white;
            padding: 40px 8%;
            display: flex;
            justify-content: space-between;
            gap: 25px;
            flex-wrap: wrap;
        }

        footer p {
            color: #B6C0CA;
            font-size: 11px;
            margin-top: 10px;
        }

        @media(max-width: 900px) {
            .navbar { padding: 0 5%; }
            .nav-links { gap: 12px; }
            .nav-links .optional { display: none; }
            .auth-container { padding: 35px 5%; }
            .auth-box { grid-template-columns: 1fr; }
            .auth-visual { padding: 36px 28px; }
            .visual-content { margin: 24px 0; }
            .visual-content h1 { font-size: 28px; }
            .auth-form-side { padding: 32px 24px; }
        }

        @media(max-width: 480px) {
            .navbar { height: 70px; }
            .logo { font-size: 22px; }
            .nav-links { font-size: 11px; }
            .role-selector { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="/" class="logo">MOO<span>YA.</span></a>

    <div class="nav-links">
        <a href="/">Beranda</a>
        <a href="/#tentang" class="optional">Tentang</a>
        <a href="/#peran" class="optional">Untuk Siapa?</a>
        <a href="/katalog" class="optional">Produk</a>
        <a href="/" class="btn btn-outline">← Kembali</a>
    </div>
</nav>

<main class="auth-container">
    <div class="auth-box">
        <div class="auth-visual">
            <span class="visual-tag">✦ Marketplace Produk Lokal</span>

            <div class="visual-content">
                <h1>
                    Temukan Lokal,<br>
                    Dukung <span>Karya Lokal.</span>
                </h1>
                <p>
                    Masuk atau buat akun baru untuk mulai menjelajahi produk
                    pilihan dan terhubung dalam ekosistem Mooya.
                </p>
            </div>

            <div class="visual-card">
                <strong>Satu Pintu Akses</strong>
                Cukup satu halaman untuk masuk ke akunmu secara otomatis.
            </div>
        </div>

        <div class="auth-form-side">
            <div class="form-head">
                <h2 id="formTitle">Selamat Datang Kembali</h2>
                <p id="formSubtitle">Silakan masuk menggunakan email dan password akunmu.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="tabs">
                <button type="button" id="tabLogin" class="tab-btn active" onclick="switchTab('login')">Masuk</button>
                <button type="button" id="tabRegister" class="tab-btn" onclick="switchTab('register')">Daftar Akun</button>
            </div>

            <!-- FORM LOGIN -->
            <form id="formLogin" action="{{ route('web.login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="login_email">Email</label>
                    <input type="email" id="login_email" name="email" class="form-control" value="{{ old('email') }}" placeholder="contoh@email.com" required>
                </div>

                <div class="form-group">
                    <label for="login_password">Password</label>
                    <input type="password" id="login_password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-full">Masuk Sekarang →</button>
            </form>

            <!-- FORM REGISTRASI -->
            <form id="formRegister" action="{{ route('web.register') }}" method="POST" class="hidden">
                @csrf
                <div class="form-group">
                    <label>Pilih Jenis Akun</label>
                    <div class="role-selector">
                        <label class="role-option selected" id="optPembeli" onclick="selectRole('pembeli')">
                            <input type="radio" name="role" value="pembeli" {{ old('role', 'pembeli') === 'pembeli' ? 'checked' : '' }}>
                            <strong>🛒 Belanja</strong>
                            <span>Jelajahi & beli produk</span>
                        </label>
                        <label class="role-option" id="optMitra" onclick="selectRole('mitra')">
                            <input type="radio" name="role" value="mitra" {{ old('role') === 'mitra' ? 'checked' : '' }}>
                            <strong>🏪 Buka Toko</strong>
                            <span>Pasarkan produk lokalmu</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="reg_name">Nama Lengkap</label>
                    <input type="text" id="reg_name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="reg_email">Email</label>
                    <input type="email" id="reg_email" name="email" class="form-control" value="{{ old('email') }}" placeholder="contoh@email.com" required>
                </div>

                <div class="form-group">
                    <label for="reg_telepon">Nomor Telepon / WhatsApp (Opsional)</label>
                    <input type="text" id="reg_telepon" name="telepon" class="form-control" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx">
                </div>

                <div id="mitraFields" class="mitra-fields">
                    <div class="mitra-fields-title">Informasi Toko / Usaha</div>

                    <div class="form-group">
                        <label for="nama_usaha">Nama Usaha</label>
                        <input type="text" id="nama_usaha" name="nama_usaha" class="form-control" value="{{ old('nama_usaha') }}" placeholder="Contoh: Kopi Nusantara">
                    </div>

                    <div class="form-group">
                        <label for="kategori">Kategori Usaha</label>
                        <input type="text" id="kategori" name="kategori" class="form-control" value="{{ old('kategori') }}" placeholder="Contoh: Makanan & Minuman, Kerajinan">
                    </div>

                    <div class="form-group">
                        <label for="asal">Asal Usaha</label>
                        <select id="asal" name="asal" class="form-control">
                            <option value="kelas_sendiri" {{ old('asal') === 'kelas_sendiri' ? 'selected' : '' }}>Kelas Sendiri</option>
                            <option value="kelas_lain" {{ old('asal') === 'kelas_lain' ? 'selected' : '' }}>Kelas Lain</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom:0">
                        <label for="kontak">Kontak Usaha (WA / IG)</label>
                        <input type="text" id="kontak" name="kontak" class="form-control" value="{{ old('kontak') }}" placeholder="08xxxxxxxxxx / @akunusaha">
                    </div>
                </div>

                <div class="form-group">
                    <label for="reg_password">Password (minimal 8 karakter)</label>
                    <input type="password" id="reg_password" name="password" class="form-control" placeholder="Buat password" required>
                </div>

                <div class="form-group">
                    <label for="reg_password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="reg_password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn btn-full">Gabung Mooya Sekarang →</button>
            </form>
        </div>
    </div>
</main>

<footer>
    <div>
        <div class="logo">MOO<span>YA.</span></div>
        <p>Marketplace lokal untuk semua.</p>
    </div>

    <div>
        <strong>Jelajahi</strong>
        <p><a href="/">Beranda</a></p>
        <p><a href="/katalog">Katalog Produk</a></p>
        <p><a href="/akses">Masuk / Daftar</a></p>
    </div>

    <div>
        <strong>Mooya Marketplace</strong>
        <p>© 2026 Mooya. All rights reserved.</p>
    </div>
</footer>

<script>
    function switchTab(tab) {
        const formLogin = document.getElementById('formLogin');
        const formRegister = document.getElementById('formRegister');
        const tabLogin = document.getElementById('tabLogin');
        const tabRegister = document.getElementById('tabRegister');
        const formTitle = document.getElementById('formTitle');
        const formSubtitle = document.getElementById('formSubtitle');

        if (tab === 'register') {
            formLogin.classList.add('hidden');
            formRegister.classList.remove('hidden');
            tabRegister.classList.add('active');
            tabLogin.classList.remove('active');
            formTitle.textContent = 'Buat Akun Baru';
            formSubtitle.textContent = 'Lengkapi data di bawah ini untuk bergabung di Mooya.';
        } else {
            formRegister.classList.add('hidden');
            formLogin.classList.remove('hidden');
            tabLogin.classList.add('active');
            tabRegister.classList.remove('active');
            formTitle.textContent = 'Selamat Datang Kembali';
            formSubtitle.textContent = 'Silakan masuk menggunakan email dan password akunmu.';
        }
    }

    function selectRole(role) {
        const optPembeli = document.getElementById('optPembeli');
        const optMitra = document.getElementById('optMitra');
        const mitraFields = document.getElementById('mitraFields');

        if (role === 'mitra') {
            optMitra.classList.add('selected');
            optPembeli.classList.remove('selected');
            optMitra.querySelector('input').checked = true;
            mitraFields.classList.add('show');
        } else {
            optPembeli.classList.add('selected');
            optMitra.classList.remove('selected');
            optPembeli.querySelector('input').checked = true;
            mitraFields.classList.remove('show');
        }
    }

    @if (old('name') || old('role'))
        switchTab('register');
        selectRole(@json(old('role', 'pembeli')));
    @endif
</script>

</body>
</html>