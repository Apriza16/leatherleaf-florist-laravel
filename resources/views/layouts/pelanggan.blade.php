<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Leatherleaf Florist Ciawigebang')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="container nav-wrapper">
            <a href="{{ route('pelanggan.beranda') }}" class="brand">
                <span class="brand-title">Leatherleaf Florist</span>
                <span class="brand-sub">Ciawigebang &bull; Kabupaten Kuningan</span>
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
                    <a href="{{ route('portal') }}">Portal Akses</a>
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
            <div>
                <h4>Leatherleaf Florist Ciawigebang</h4>
                <p>Jl. Raya Siliwangi, Kec. Ciawigebang, Kab. Kuningan, Jawa Barat</p>
                <p>Spesialis Bunga Papan Pernikahan, Duka Cita, Selamat &amp; Sukses, serta Hand Bouquet.</p>
            </div>
            <div>
                <h4>Layanan Pelanggan</h4>
                <p>WhatsApp: 0812-3456-7890 &bull; Buka Setiap Hari (07.00 – 21.00 WIB)</p>
                <p style="margin-top: 6px;">
                    <a href="{{ route('admin.login') }}" style="color: #A7D7BE; text-decoration: underline; font-size: 0.85rem;">
                        Login Admin (Khusus Pengelola)
                    </a>
                </p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>