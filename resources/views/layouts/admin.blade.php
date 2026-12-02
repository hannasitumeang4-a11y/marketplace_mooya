<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Mooya')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script defer src="/js/mooya-ui.js"></script>
    <style>
        :root{
            --navy:#800020; --navy-dark:#4A0014; --green:#D4AF37; --green-dark:#8A6D1F; --green-light:#F6EFD2;
            --cream:#FAF9F6; --border:#EAE6DC; --muted:#6B7280; --text:#1F2937;
            --grad-brand:linear-gradient(160deg,#4A0014 0%,#800020 55%,#991B1B 100%);
            --grad-sage:linear-gradient(135deg,#D4AF37 0%,#B8962E 100%);
            --shadow-sm:0 1px 2px rgba(31,41,55,.05),0 6px 18px rgba(31,41,55,.05);
        }
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Poppins',sans-serif;color:#1F2937;min-height:100vh;display:flex;-webkit-font-smoothing:antialiased;
            background:radial-gradient(800px 420px at 100% -5%,rgba(212,175,55,.16),transparent 60%),var(--cream)}
        a{text-decoration:none;color:inherit}
        svg.lucide{width:1.15em;height:1.15em;vertical-align:-.2em;flex:none}

        .sidebar{width:268px;background:var(--grad-brand);color:#fff;display:flex;flex-direction:column;justify-content:space-between;
            padding:26px 18px;position:fixed;inset:0 auto 0 0;z-index:100}
        .sidebar::after{content:'';position:absolute;inset:0;pointer-events:none;background:radial-gradient(260px 260px at 0% 100%,rgba(212,175,55,.28),transparent 70%)}
        .sidebar>*{position:relative;z-index:1}
        .brand{font-size:24px;font-weight:800;letter-spacing:3px;padding:0 12px 22px;border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:20px;display:block}
        .brand span{color:#EAD98C}
        .brand small{display:block;font-size:10px;font-weight:500;letter-spacing:1.5px;color:#F3E3E6;margin-top:3px;text-transform:uppercase}
        .nav-menu{display:flex;flex-direction:column;gap:5px}
        .nav-item{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:13px;font-size:13px;font-weight:500;color:#F3E3E6;transition:.2s}
        .nav-item:hover{background:rgba(255,255,255,.08);color:#fff;transform:translateX(3px)}
        .nav-item.active{background:linear-gradient(135deg,#D4AF37 0%,#B8962E 100%);color:#1F2937;font-weight:600;box-shadow:0 10px 22px -10px rgba(0,0,0,.6)}
        .sidebar-footer{border-top:1px solid rgba(255,255,255,.1);padding-top:16px}
        .user-info{display:flex;gap:11px;align-items:center;padding:0 6px 14px}
        .av{width:38px;height:38px;border-radius:12px;background:var(--grad-sage);display:grid;place-items:center;font-weight:700;flex:none}
        .user-info strong{display:block;font-size:13px}.user-info span{color:#F3E3E6;font-size:11px;word-break:break-all}
        .btn-logout{width:100%;display:flex;align-items:center;justify-content:center;gap:8px;padding:11px;border-radius:12px;border:1px solid rgba(255,255,255,.22);
            background:transparent;color:#fff;font:600 13px 'Poppins';cursor:pointer;transition:.2s}
        .btn-logout:hover{background:#D64B3A;border-color:#D64B3A}

        .main-content{margin-left:268px;flex:1;display:flex;flex-direction:column;min-width:0}
        .topbar{height:72px;background:rgba(255,255,255,.75);backdrop-filter:saturate(160%) blur(14px);padding:0 36px;display:flex;align-items:center;
            justify-content:space-between;border-bottom:1px solid rgba(31,41,55,.06);position:sticky;top:0;z-index:50}
        .topbar h1{font-size:18px;font-weight:700}
        .topbar-link{font-size:12px;font-weight:600;color:var(--green-dark);background:var(--green-light);padding:9px 16px;border-radius:999px;display:inline-flex;gap:7px;align-items:center}
        .content-wrap{padding:30px 36px 50px}
        .alert{padding:13px 16px;border-radius:12px;font-size:13px;margin-bottom:20px}
        .alert-success{background:var(--green-light);color:#6B5416;border:1px solid #E6D79A}
        .alert-error{background:#FEE9E7;color:#9B2C1F;border:1px solid #F8C7C1}

        /* Kartu statistik admin */
        .stat{background:#fff;padding:22px;border-radius:20px;border:1px solid rgba(31,41,55,.06);box-shadow:var(--shadow-sm);position:relative;overflow:hidden;transition:.3s}
        .stat:hover{transform:translateY(-5px);box-shadow:0 22px 40px -16px rgba(31,41,55,.25)}
        .stat::after{content:'';position:absolute;right:-30px;top:-30px;width:100px;height:100px;border-radius:50%;background:radial-gradient(circle,rgba(212,175,55,.22),transparent 70%)}
        .stat .ic{width:44px;height:44px;border-radius:13px;background:var(--grad-sage);color:#1F2937;display:grid;place-items:center;margin-bottom:15px;box-shadow:0 10px 18px -8px rgba(184,150,46,.8)}
        .stat .ic svg{width:21px;height:21px}
        .panel{background:#fff;border:1px solid rgba(31,41,55,.06);border-radius:20px;padding:22px;box-shadow:var(--shadow-sm)}

        .sidebar{height:100vh;overflow:hidden;padding:22px 16px 16px}
        .sidebar-top{flex:1;min-height:0;overflow-y:auto;padding-right:4px;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.3) transparent}
        .brand{padding-bottom:16px;margin-bottom:14px}
        .nav-menu{gap:3px}
        .nav-item{padding:10px 14px}
        .sidebar-footer{flex:none;padding-top:12px}
        .user-info{padding-bottom:10px}
        @media(max-height:760px){.nav-item{padding:8px 12px;font-size:12.5px}}
        @media(max-width:850px){.sidebar{height:auto;overflow:visible}.sidebar-top{overflow:visible}
            .sidebar{position:static;width:100%}body{flex-direction:column}.main-content{margin-left:0}
            .content-wrap,.topbar{padding-left:18px;padding-right:18px}
        }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-top">
        <a href="{{ route('admin.dashboard') }}" class="brand">MOO<span>YA.</span><small>Panel Administrator</small></a>
        <nav class="nav-menu">
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard"></i> Dashboard</a>
            <a href="{{ route('admin.mitra') }}" class="nav-item {{ request()->routeIs('admin.mitra*') ? 'active' : '' }}"><i data-lucide="store"></i> Manajemen Mitra</a>
            <a href="{{ route('admin.produk') }}" class="nav-item {{ request()->routeIs('admin.produk*') ? 'active' : '' }}"><i data-lucide="package"></i> Manajemen Produk</a>
            <a href="{{ route('admin.transaksi') }}" class="nav-item {{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}"><i data-lucide="credit-card"></i> Monitoring Transaksi</a>
            <a href="{{ route('admin.laporan') }}" class="nav-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}"><i data-lucide="trending-up"></i> Laporan Penjualan</a>
            <a href="{{ route('admin.pengguna') }}" class="nav-item {{ request()->routeIs('admin.pengguna*') ? 'active' : '' }}"><i data-lucide="users"></i> Pengguna</a>
            <a href="{{ route('admin.komisi') }}" class="nav-item {{ request()->routeIs('admin.komisi*') ? 'active' : '' }}"><i data-lucide="badge-percent"></i> Komisi Admin</a>
            <a href="{{ route('admin.ulasan-platform') }}" class="nav-item {{ request()->routeIs('admin.ulasan-platform*') ? 'active' : '' }}"><i data-lucide="star"></i> Ulasan Platform</a>
            <a href="{{ route('profil') }}" class="nav-item {{ request()->routeIs('profil*') ? 'active' : '' }}"><i data-lucide="user-round"></i> Profil Saya</a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="av">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
            <div><strong>{{ auth()->user()->name ?? 'Admin' }}</strong><span>{{ auth()->user()->email ?? '' }}</span></div>
        </div>
        <form action="{{ route('logout') }}" method="POST" onsubmit="sessionStorage.removeItem('mooya_token')">
            @csrf
            <button type="submit" class="btn-logout"><i data-lucide="log-out"></i> Logout</button>
        </form>
    </div>
</aside>

<div class="main-content">
    <header class="topbar">
        <h1>@hasSection('header')@yield('header')@else @yield('page-title', 'Dashboard Admin')@endif</h1>
        <a href="/" class="topbar-link">Lihat Beranda <i data-lucide="arrow-up-right"></i></a>
    </header>

    <main class="content-wrap">
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        @if ($errors->any())
            <div class="alert alert-error">@foreach ($errors->all() as $error)<div>• {{ $error }}</div>@endforeach</div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
