<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Akses - Leatherleaf Florist Ciawigebang</title>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>

    <div class="portal-wrapper">
        <header class="portal-header">
            <span class="portal-pill">Sistem Informasi Pemesanan Bunga Papan &amp; Karangan Bunga</span>
            <h1>Leatherleaf Florist Ciawigebang</h1>
            <p>Silakan pilih akses masuk di bawah ini untuk melanjutkan pemesanan atau mengelola toko.</p>
        </header>

        <main class="portal-grid">
            <!-- KARTU KIRI: PELANGGAN (TANPA LOGIN) -->
            <section class="portal-card customer-card">
                <div class="card-top">
                    <span class="role-badge badge-public">AKSES PUBLIK &bull; TANPA LOGIN</span>
                    <h2>Pelanggan</h2>
                    <p class="role-desc">
                        Ingin memesan bunga papan atau karangan bunga? Anda tidak perlu membuat akun atau login terlebih dahulu.
                    </p>
                </div>

                <ul class="access-list">
                    <li>&#10003; Melihat katalog &amp; 3 pilihan ukuran papan (Kecil, Sedang, Besar)</li>
                    <li>&#10003; Mengisi teks ucapan kustom &amp; data penerima acara</li>
                    <li>&#10003; Gratis ongkir wilayah Kab. Kuningan &amp; cek rute Maps</li>
                    <li>&#10003; Langsung checkout &amp; melacak status pengerjaan bunga</li>
                </ul>

                <div class="customer-actions">
                    <a href="{{ route('pelanggan.beranda') }}" class="btn btn-primary btn-block">
                        Langsung Pesan Tanpa Login &rarr;
                    </a>
                    <a href="{{ route('pelanggan.lacak') }}" class="btn btn-outline btn-block">
                        Lacak Status Pesanan
                    </a>
                </div>
            </section>

            <!-- KARTU KANAN: ADMIN FLORIST (WAJIB LOGIN) -->
            <section class="portal-card admin-card">
                <div class="card-top">
                    <span class="role-badge badge-private">AKSES PRIVAT &bull; WAJIB LOGIN</span>
                    <h2>Login Admin Florist</h2>
                    <p class="role-desc">
                        Khusus pemilik atau staf Leatherleaf Florist untuk mengelola katalog produk dan memproses pesanan masuk.
                    </p>
                </div>

                @if(session('admin_logged_in'))
                    <div class="logged-info-box">
                        Sesi admin Anda masih aktif sebagai <strong>{{ session('admin_nama') }}</strong>.
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-block" style="margin-top: 8px;">
                            Lanjut ke Dashboard Admin &rarr;
                        </a>
                    </div>
                @endif

                @if(session('error'))
                    <div class="login-error show">{{ session('error') }}</div>
                @endif

                <form action="{{ route('admin.login.proses') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="login-username">Username Admin</label>
                        <input type="text" id="login-username" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>
                    <div class="form-group">
                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-dark btn-block">
                        Masuk sebagai Admin
                    </button>
                </form>

                <div class="demo-hint">
                    <strong>Akun Demo Admin:</strong> Username <code>admin</code> &nbsp;|&nbsp; Password <code>123</code>
                </div>
            </section>
        </main>

        <footer class="portal-footer">
            Jl. Raya Siliwangi, Kec. Ciawigebang, Kab. Kuningan &bull; Buka Setiap Hari 07.00 – 21.00 WIB
        </footer>
    </div>

</body>
</html>