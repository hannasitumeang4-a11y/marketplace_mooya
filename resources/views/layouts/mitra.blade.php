<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Mitra') - Mooya</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --navy: #800020;
            --green: #D4AF37;
            --cream: #FAF9F6;
            --white: #FFFFFF;
            --text: #374151;
            --muted: #8B8F97;
            --border: #EAE6DC;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        a { text-decoration: none; color: inherit; }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: var(--navy);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
            padding: 0 13px;
            margin-bottom: 9px;
        }

        .brand span { color: #EAD98C; }

        .brand-sub {
            font-size: 10px;
            color: #C7CBD1;
            padding: 0 13px;
            margin-bottom: 38px;
        }

        .menu-label {
            font-size: 10px;
            color: #A0A5AE;
            padding: 0 13px;
            margin-bottom: 13px;
            letter-spacing: 1.5px;
        }

        .menu a, .menu button.menu-btn {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            padding: 13px;
            font-size: 12px;
            font-family: inherit;
            color: #DDD6C5;
            background: transparent;
            border: none;
            border-radius: 9px;
            margin-bottom: 7px;
            cursor: pointer;
            text-align: left;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active,
        .menu button.menu-btn:hover {
            background: #4A0014;
            color: white;
        }

        .menu a.active {
            border-left: 3px solid #EAD98C;
        }

        .menu i {
            width: 18px;
            text-align: center;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #5C0016;
            padding-top: 18px;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 78px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
            border-bottom: 1px solid var(--border);
        }

        .page-title {
            font-size: 17px;
            font-weight: 700;
        }

        .page-subtitle {
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #F6EFD2;
            color: var(--green-dark);
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .content {
            padding: 32px 35px;
            flex: 1;
        }

        .alert {
            padding: 13px 18px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #E6F4EA;
            color: #1E6B38;
            border: 1px solid #EFE3A8;
        }

        .alert-error {
            background: #FCE8E6;
            color: #A51D24;
            border: 1px solid #F5C2C7;
        }

        .welcome {
            margin-bottom: 27px;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .welcome p {
            font-size: 12px;
            color: var(--muted);
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 21px;
            color: #1F2937;
            cursor: pointer;
        }

        .footer {
            padding: 20px 35px;
            font-size: 10px;
            color: var(--muted);
        }

        @media(max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .3s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main { margin-left: 0; }

            .mobile-toggle { display: block; }

            .topbar { padding: 0 20px; }

            .content { padding: 25px 18px; }
        }
    </style>

    @stack('styles')
    <link rel="stylesheet" href="/css/mooya-ui.css">
    <script defer src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script defer src="/js/mooya-ui.js"></script>
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">MOO<span>YA.</span></div>
    <div class="brand-sub">MITRA BUSINESS CENTER</div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="menu">
        <a href="{{ route('mitra.dashboard') }}"
           class="{{ request()->routeIs('mitra.dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            Dashboard
        </a>

        <a href="{{ route('mitra.produk') }}"
           class="{{ request()->routeIs('mitra.produk') ? 'active' : '' }}">
            <i data-lucide="package"></i>
            Produk Saya
        </a>

        <a href="{{ route('mitra.pesanan') }}"
           class="{{ request()->routeIs('mitra.pesanan') ? 'active' : '' }}">
            <i data-lucide="shopping-cart"></i>
            Pesanan Masuk
        </a>
        <a href="{{ route('mitra.chat') }}"
           class="{{ request()->routeIs('mitra.chat*') ? 'active' : '' }}">
            <i data-lucide="message-circle"></i>
            Chat Pembeli
        </a>

        <a href="{{ route('mitra.laporan') }}"
           class="{{ request()->routeIs('mitra.laporan*') ? 'active' : '' }}">
            <i data-lucide="chart-column"></i>
            Laporan &amp; Grafik
        </a>

        <a href="{{ route('mitra.flash-sale') }}"
           class="{{ request()->routeIs('mitra.flash-sale*') ? 'active' : '' }}">
            <i data-lucide="zap"></i>
            Flash Sale
        </a>

    <a href="{{ route('mitra.ulasan') }}"
           class="{{ request()->routeIs('mitra.ulasan*') ? 'active' : '' }}">
            <i data-lucide="star"></i>
            Ulasan Produk
        </a>

        <a href="{{ route('profil') }}"
           class="{{ request()->routeIs('profil*') ? 'active' : '' }}">
            <i data-lucide="user-round"></i>
            Profil Toko
        </a>

    </nav>

    <div class="sidebar-bottom menu">
        <a href="{{ route('home') }}">
            <i data-lucide="house"></i>
            Kembali ke Website
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu-btn">
                <i data-lucide="log-out"></i>
                Keluar
            </button>
        </form>
    </div>

</aside>

<main class="main">

    <header class="topbar">

        <div style="display:flex;align-items:center;gap:15px">
            <button class="mobile-toggle" onclick="toggleSidebar()">
                <i data-lucide="menu"></i>
            </button>

            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                <div class="page-subtitle">
                    Mooya Marketplace / {{ auth()->user()?->mitra?->nama_usaha ?? 'Mitra' }}
                </div>
            </div>
        </div>

        <a href="{{ route('profil') }}" class="profile" style="text-decoration:none;color:inherit">
            <div style="text-align:right">
                <strong>{{ auth()->user()?->mitra?->nama_usaha ?? auth()->user()?->name ?? 'Mitra Mooya' }}</strong>
                <div style="font-size:10px;color:#D4AF37">
                    {{ ucfirst(auth()->user()?->mitra?->status_verifikasi ?? 'Mitra') }}
                </div>
            </div>
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()?->mitra?->nama_usaha ?? auth()->user()?->name ?? 'M', 0, 1)) }}
            </div>
        </a>

    </header>

    <section class="content">
        @if(session('success'))
            <div class="alert alert-success">
                <i data-lucide="circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i data-lucide="circle-alert"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error" style="flex-direction:column;align-items:flex-start">
                <strong>Terjadi kesalahan input:</strong>
                <ul style="margin-left:18px;margin-top:4px">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </section>

    <footer class="footer">
        © 2026 Mooya Marketplace. All rights reserved.
    </footer>

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }
</script>

@stack('scripts')

</body>
</html>