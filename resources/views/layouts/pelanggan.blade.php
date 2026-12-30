<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Leatherleaf Florist Ciawigebang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar" aria-label="Navigasi utama">
        <div class="container nav-wrapper">
            <a href="{{ route('pelanggan.beranda') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">LF</span>
                <span class="brand-text">
                    <span class="brand-title">Leatherleaf Florist</span>
                    <span class="brand-sub">Ciawigebang &bull; Kabupaten Kuningan</span>
                </span>
            </a>

            <ul class="nav-links">
                <li>
                    <a href="{{ route('pelanggan.beranda') }}" class="{{ request()->routeIs('pelanggan.beranda') ? 'active' : '' }}">
                        Beranda
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelanggan.detail') }}" class="{{ request()->routeIs('pelanggan.detail') ? 'active' : '' }}">
                        Pesan &amp; Kustomisasi
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelanggan.lacak') }}" class="{{ request()->routeIs('pelanggan.lacak') ? 'active' : '' }}">
                        Lacak Pesanan
                    </a>
                </li>
                <li>
                    <a href="{{ route('portal') }}" class="nav-portal-link">Portal Akses</a>
                </li>
                <li>
                    <a href="{{ route('pelanggan.keranjang') }}" class="cart-link">
                        Keranjang <span class="badge-count">{{ $cartCount ?? count(session('cart', [])) }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    @yield('hero')

    <main>
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <h4>Leatherleaf Florist Ciawigebang</h4>
                <p>Jl. Raya Siliwangi, Kec. Ciawigebang, Kab. Kuningan, Jawa Barat</p>
                <p>Spesialis Bunga Papan Pernikahan, Duka Cita, Selamat &amp; Sukses, serta Hand Bouquet.</p>
            </div>
            <div class="footer-col footer-col-right">
                <h4>Layanan Pelanggan</h4>
                <p>WhatsApp: 0812-3456-7890 &bull; Buka Setiap Hari (07.00 – 21.00 WIB)</p>
                <div class="footer-admin-wrap">
                    <a href="{{ route('admin.login') }}" class="footer-admin-link">
                        Login Admin (Khusus Pengelola)
                    </a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
