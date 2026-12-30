<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - Leatherleaf Florist</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <div class="admin-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h2>Leatherleaf Florist</h2>
                <span>Panel Admin &bull; Ciawigebang</span>
            </div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item-btn {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        &#128202; Dashboard Statistik
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pesanan') }}" class="nav-item-btn {{ request()->routeIs('admin.pesanan') ? 'active' : '' }}">
                        &#128230; Kelola Pesanan
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.produk') }}" class="nav-item-btn {{ request()->routeIs('admin.produk') ? 'active' : '' }}">
                        &#127802; Kelola Data Produk
                    </a>
                </li>
            </ul>
            <div class="sidebar-footer">
                <a href="{{ route('pelanggan.beranda') }}" class="btn-sidebar-public" target="_blank">
                    Lihat Web Pelanggan &#8599;
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" onsubmit="return confirm('Yakin ingin keluar dari Panel Admin?')">
                    @csrf
                    <button type="submit" class="btn-logout">Logout Admin</button>
                </form>
            </div>
        </aside>

        <!-- AREA KONTEN UTAMA -->
        <div class="main-area">
            <header class="topbar">
                <h1>@yield('page_title', 'Dashboard Admin')</h1>
                <div class="admin-profile">
                    <span>{{ session('admin_nama', 'Admin Leatherleaf') }}</span>
                    <span class="avatar-circle">A</span>
                </div>
            </header>

            <main class="content-body">
                @if(session('success'))
                    <div style="background: #E7F4EC; border: 1px solid #B6D1C0; color: #1F613B; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 0.9rem;">
                        &#10003; {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>