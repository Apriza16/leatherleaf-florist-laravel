<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - Leatherleaf Florist</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <div class="admin-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <span class="sidebar-brand-mark" aria-hidden="true">LF</span>
                <div class="sidebar-brand-text">
                    <h2>Leatherleaf Florist</h2>
                    <span>Panel Admin &bull; Ciawigebang</span>
                </div>
            </div>

            <nav aria-label="Menu navigasi admin" class="sidebar-nav">
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="nav-item-btn {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <span class="nav-icon" aria-hidden="true">&#128202;</span>
                            <span>Dashboard Statistik</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.pesanan') }}" class="nav-item-btn {{ request()->routeIs('admin.pesanan') ? 'active' : '' }}">
                            <span class="nav-icon" aria-hidden="true">&#128230;</span>
                            <span>Kelola Pesanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.produk') }}" class="nav-item-btn {{ request()->routeIs('admin.produk') ? 'active' : '' }}">
                            <span class="nav-icon" aria-hidden="true">&#127802;</span>
                            <span>Kelola Data Produk</span>
                        </a>
                    </li>
                </ul>
            </nav>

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
                <div class="topbar-heading">
                    <span class="topbar-kicker">Panel Pengelola Toko</span>
                    <h1>@yield('page_title', 'Dashboard Admin')</h1>
                </div>
                <div class="admin-profile">
                    <div class="admin-profile-meta">
                        <strong>{{ session('admin_nama', 'Admin Leatherleaf') }}</strong>
                        <span>Administrator</span>
                    </div>
                    <span class="avatar-circle" aria-hidden="true">{{ strtoupper(substr(session('admin_nama', 'A'), 0, 1)) }}</span>
                </div>
            </header>

            <main class="content-body">
                @if(session('success'))
                    <div class="admin-alert-success" role="status">
                        <span class="admin-alert-icon" aria-hidden="true">&#10003;</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="admin-alert-error" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="admin-alert-error" role="alert">
                        <strong>Periksa kembali data yang diinput:</strong>
                        <ul class="admin-alert-list">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
