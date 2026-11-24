<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mooya - Marketplace Lokal</title>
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

        .hero {
            padding: 90px 8%;
            min-height: 570px;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 50px;
        }

        .tag {
            display: inline-block;
            background: #E4EDE4;
            color: #527B5A;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 60px);
            line-height: 1.2;
            margin-bottom: 22px;
            font-weight: 800;
        }

        .hero h1 span { color: #72977A; }

        .hero p {
            color: #687486;
            font-size: 14px;
            line-height: 2;
            max-width: 520px;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 13px;
            flex-wrap: wrap;
        }

        .hero-image {
            min-height: 390px;
            border-radius: 25px;
            background:
                linear-gradient(140deg, #243C4D55, #72977A33),
                url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1000')
                center/cover;
            position: relative;
        }

        .floating {
            position: absolute;
            bottom: 25px;
            left: -25px;
            background: white;
            border-radius: 13px;
            padding: 17px 22px;
            box-shadow: 0 8px 30px #172c451c;
            font-size: 12px;
        }

        .floating strong {
            display: block;
            font-size: 17px;
            color: #72977A;
        }

        section { padding: 85px 8%; }

        .section-heading {
            text-align: center;
            max-width: 620px;
            margin: 0 auto 45px;
        }

        .section-heading h2 {
            font-size: 32px;
            margin-bottom: 13px;
        }

        .section-heading p {
            color: #78818D;
            font-size: 13px;
            line-height: 1.9;
        }

        .about {
            background: white;
        }

        .about-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .about-card {
            padding: 30px;
            background: #F8F6F1;
            border-radius: 15px;
        }

        .about-card .symbol {
            font-size: 30px;
            margin-bottom: 18px;
        }

        .about-card h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .about-card p {
            font-size: 12px;
            line-height: 1.9;
            color: #78818D;
        }

        .roles { background: #F8F6F1; }

        .role-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .role-card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            border: 1px solid #ECEAE4;
            transition: .3s;
        }

        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px #172c4510;
        }

        .role-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            background: #E4EDE4;
            border-radius: 14px;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .role-card h3 {
            font-size: 20px;
            margin-bottom: 12px;
        }

        .role-card p {
            color: #78818D;
            font-size: 12px;
            line-height: 1.9;
            margin-bottom: 22px;
        }

        .cta {
            background: #172C45;
            color: white;
            text-align: center;
        }

        .cta h2 {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .cta p {
            font-size: 13px;
            color: #D1D9E0;
            margin-bottom: 28px;
        }

        .cta .btn {
            background: #72977A;
        }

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

        @media(max-width: 800px) {
            .navbar { padding: 0 5%; }
            .nav-links { gap: 12px; }
            .nav-links .optional { display: none; }
            .hero {
                grid-template-columns: 1fr;
                padding: 65px 6%;
            }
            .hero-image { min-height: 300px; }
            .floating { left: 10px; }
            section { padding: 65px 6%; }
            .about-grid { grid-template-columns: 1fr; }
            .role-grid { grid-template-columns: 1fr; }
        }

        @media(max-width: 480px) {
            .navbar { height: 70px; }
            .logo { font-size: 22px; }
            .nav-links { font-size: 11px; }
            .nav-links .optional { display: none; }
            .hero h1 { font-size: 39px; }
            .section-heading h2 { font-size: 26px; }
            .cta h2 { font-size: 27px; }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="/" class="logo">MOO<span>YA.</span></a>

    <div class="nav-links">
        <a href="/">Beranda</a>
        <a href="#tentang" class="optional">Tentang</a>
        <a href="#peran" class="optional">Untuk Siapa?</a>
        <a href="/katalog" class="optional">Produk</a>
        @auth
            <a href="{{ route('dashboard.redirect') }}" class="btn">Dashboard ({{ auth()->user()->name }})</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline" onsubmit="sessionStorage.removeItem('mooya_token')">
                @csrf
                <button type="submit" class="btn btn-outline" style="padding:11px 18px">Logout</button>
            </form>
        @else
            <a href="/akses" class="btn">Masuk / Daftar</a>
        @endauth
    </div>
</nav>

<header class="hero">
    <div>
        <span class="tag">✦ Marketplace Produk Lokal</span>

        <h1>
            Temukan Lokal,<br>
            Dukung <span>Karya Lokal.</span>
        </h1>

        <p>
            Mooya hadir sebagai ruang digital yang mempertemukan
            pembeli dengan mitra usaha lokal. Jelajahi produk,
            temukan kebutuhanmu, dan dukung pertumbuhan usaha lokal
            dalam satu platform.
        </p>

        <div class="hero-buttons">
            <a href="/katalog" class="btn">Jelajahi Produk →</a>
            @auth
                <a href="{{ route('dashboard.redirect') }}" class="btn btn-outline">Ke Halaman Saya</a>
            @else
                <a href="/akses" class="btn btn-outline">Gabung Mooya</a>
            @endauth
        </div>
    </div>

    <div class="hero-image">
        <div class="floating">
            <strong>Local Products</strong>
            Mendukung usaha lokal bersama Mooya.
        </div>
    </div>
</header>

<section class="about" id="tentang">
    <div class="section-heading">
        <span class="tag">TENTANG MOOYA</span>
        <h2>Satu Platform, Banyak Peluang</h2>
        <p>
            Kami percaya setiap usaha lokal memiliki potensi untuk
            berkembang. Mooya menjadi jembatan antara penjual dan pembeli
            melalui pengalaman belanja yang praktis.
        </p>
    </div>

    <div class="about-grid">
        <div class="about-card">
            <div class="symbol">🛍️</div>
            <h3>Belanja Lebih Mudah</h3>
            <p>
                Temukan berbagai produk dari mitra lokal dalam satu
                tempat dengan pengalaman belanja yang nyaman.
            </p>
        </div>

        <div class="about-card">
            <div class="symbol">🌱</div>
            <h3>Dukung Usaha Lokal</h3>
            <p>
                Bantu usaha lokal berkembang dan jangkau lebih banyak
                pelanggan melalui platform digital.
            </p>
        </div>

        <div class="about-card">
            <div class="symbol">🤝</div>
            <h3>Terhubung Bersama</h3>
            <p>
                Mempertemukan pembeli, mitra usaha, dan pengelola
                platform dalam satu ekosistem.
            </p>
        </div>
    </div>
</section>

<section class="roles" id="peran">
    <div class="section-heading">
        <span class="tag">GABUNG BERSAMA KAMI</span>
        <h2>Mooya Untuk Semua</h2>
        <p>
            Apapun peranmu, ada tempat untukmu di Mooya.
            Mulai perjalananmu bersama kami.
        </p>
    </div>

    <div class="role-grid">
        <div class="role-card">
            <div class="role-icon">🛒</div>
            <h3>Untuk Pembeli</h3>
            <p>
                Jelajahi berbagai produk lokal, temukan kebutuhanmu,
                masukkan produk ke keranjang, dan nikmati kemudahan
                berbelanja.
            </p>
            <a href="{{ auth()->check() ? '/katalog' : '/akses' }}" class="btn">Mulai Belanja →</a>
        </div>

        <div class="role-card">
            <div class="role-icon">🏪</div>
            <h3>Untuk Mitra Usaha</h3>
            <p>
                Kembangkan usahamu, tampilkan produk, kelola stok,
                dan jangkau pelanggan lebih luas bersama Mooya.
            </p>
            <a href="{{ auth()->check() ? route('dashboard.redirect') : '/akses' }}" class="btn">Gabung Sebagai Mitra →</a>
        </div>
    </div>
</section>

<section class="cta">
    <h2>Perjalanan Lokal Dimulai di Sini.</h2>
    <p>
        Mari tumbuh dan berkembang bersama dalam ekosistem Mooya.
    </p>
    <a href="{{ auth()->check() ? '/katalog' : '/akses' }}" class="btn">
        {{ auth()->check() ? 'Mulai Belanja Sekarang →' : 'Bergabung Sekarang →' }}
    </a>
</section>

<footer>
    <div>
        <div class="logo">MOO<span>YA.</span></div>
        <p>Marketplace lokal untuk semua.</p>
    </div>

    <div>
        <strong>Jelajahi</strong>
        <p><a href="/">Beranda</a></p>
        <p><a href="/katalog">Katalog Produk</a></p>
        @auth
            <p><a href="{{ route('dashboard.redirect') }}">Dashboard Akun</a></p>
        @else
            <p><a href="/akses">Masuk / Daftar</a></p>
        @endauth
    </div>

    <div>
        <strong>Mooya Marketplace</strong>
        <p>© 2026 Mooya. All rights reserved.</p>
    </div>
</footer>

</body>
</html>