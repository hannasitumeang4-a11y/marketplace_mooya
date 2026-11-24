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
            --navy: #172C45;
            --green: #72977A;
            --cream: #F8F6F1;
            --white: #FFFFFF;
            --text: #26364A;
            --muted: #8993A0;
            --border: #EAECE8;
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

        .brand span { color: #8DB496; }

        .brand-sub {
            font-size: 10px;
            color: #AEBBC7;
            padding: 0 13px;
            margin-bottom: 38px;
        }

        .menu-label {
            font-size: 10px;
            color: #8D9CAD;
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
            color: #D4DCE5;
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
            background: #30465D;
            color: white;
        }

        .menu a.active {
            border-left: 3px solid #8DB496;
        }

        .menu i {
            width: 18px;
            text-align: center;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #405267;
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
            background: #E4EDE4;
            color: var(--green);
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
            border: 1px solid #B7E1C4;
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
            color: var(--navy);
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
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">MOO<span>YA.</span></div>
    <div class="brand-sub">MITRA BUSINESS CENTER</div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="menu">
        <a href="{{ route('mitra.dashboard') }}"
           class="{{ request()->routeIs('mitra.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie"></i>
            Dashboard
        </a>

        <a href="{{ route('mitra.produk') }}"
           class="{{ request()->routeIs('mitra.produk') ? 'active' : '' }}">
            <i class="fa-solid fa-box"></i>
            Produk Saya
        </a>

        <a href="{{ route('mitra.pesanan') }}"
           class="{{ request()->routeIs('mitra.pesanan') ? 'active' : '' }}">
            <i class="fa-solid fa-cart-shopping"></i>
            Pesanan Masuk
        </a>
    </nav>

    <div class="sidebar-bottom menu">
        <a href="{{ route('home') }}">
            <i class="fa-solid fa-house"></i>
            Kembali ke Website
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                Keluar
            </button>
        </form>
    </div>

</aside>

<main class="main">

    <header class="topbar">

        <div style="display:flex;align-items:center;gap:15px">
            <button class="mobile-toggle" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                <div class="page-subtitle">
                    Mooya Marketplace / {{ auth()->user()?->mitra?->nama_usaha ?? 'Mitra' }}
                </div>
            </div>
        </div>

        <div class="profile">
            <div style="text-align:right">
                <strong>{{ auth()->user()?->mitra?->nama_usaha ?? auth()->user()?->name ?? 'Mitra Mooya' }}</strong>
                <div style="font-size:10px;color:#72977A">
                    {{ ucfirst(auth()->user()?->mitra?->status_verifikasi ?? 'Mitra') }}
                </div>
            </div>
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()?->mitra?->nama_usaha ?? auth()->user()?->name ?? 'M', 0, 1)) }}
            </div>
        </div>

    </header>

    <section class="content">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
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