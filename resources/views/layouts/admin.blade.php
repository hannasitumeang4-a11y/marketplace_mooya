<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Mooya')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F8F6F1;
            color: #172C45;
            min-height: 100vh;
            display: flex;
        }

        a { text-decoration: none; color: inherit; }

        .sidebar {
            width: 260px;
            background: #172C45;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 28px 20px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
        }

        .brand {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 2px;
            padding: 0 12px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
            margin-bottom: 22px;
            display: block;
        }

        .brand span { color: #72977A; }

        .brand small {
            display: block;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0;
            color: #B6C0CA;
            margin-top: 2px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: #D1D9E0;
            transition: .2s;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, .08);
            color: white;
        }

        .nav-item.active {
            background: #72977A;
            color: white;
            font-weight: 600;
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, .1);
            padding-top: 18px;
        }

        .user-info {
            padding: 0 10px 14px;
            font-size: 12px;
        }

        .user-info strong {
            display: block;
            font-size: 13px;
            color: white;
        }

        .user-info span {
            color: #B6C0CA;
            font-size: 11px;
        }

        .btn-logout {
            width: 100%;
            padding: 11px;
            border-radius: 9px;
            border: 1px solid rgba(255, 255, 255, .25);
            background: transparent;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-logout:hover {
            background: #DC2626;
            border-color: #DC2626;
        }

        .main-content {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            height: 74px;
            background: white;
            padding: 0 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #ECEAE4;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar h1 {
            font-size: 18px;
            font-weight: 700;
        }

        .topbar-link {
            font-size: 12px;
            font-weight: 600;
            color: #527B5A;
            background: #E4EDE4;
            padding: 8px 16px;
            border-radius: 20px;
        }

        .content-wrap {
            padding: 32px 36px 50px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #E4EDE4;
            color: #527B5A;
            border: 1px solid #B9C7BC;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FCA5A5;
        }

        @media (max-width: 850px) {
            .sidebar {
                position: static;
                width: 100%;
            }
            body {
                flex-direction: column;
            }
            .main-content {
                margin-left: 0;
            }
            .content-wrap, .topbar {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <div>
        <a href="{{ route('admin.dashboard') }}" class="brand">
            MOO<span>YA.</span>
            <small>Panel Administrator</small>
        </a>

        <nav class="nav-menu">
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                📊 Dashboard
            </a>
            <a href="{{ route('admin.mitra') }}" class="nav-item {{ request()->routeIs('admin.mitra*') ? 'active' : '' }}">
                🏪 Manajemen Mitra
            </a>
            <a href="{{ route('admin.produk') }}" class="nav-item {{ request()->routeIs('admin.produk*') ? 'active' : '' }}">
                📦 Manajemen Produk
            </a>
            <a href="{{ route('admin.transaksi') }}" class="nav-item {{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}">
                💳 Monitoring Transaksi
            </a>
            <a href="{{ route('admin.laporan') }}" class="nav-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                📈 Laporan Penjualan
            </a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
            <span>{{ auth()->user()->email ?? '' }}</span>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</aside>

<div class="main-content">
    <header class="topbar">
        <h1>@yield('header', 'Dashboard Admin')</h1>
        <a href="/" class="topbar-link">Lihat Beranda →</a>
    </header>

    <main class="content-wrap">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>