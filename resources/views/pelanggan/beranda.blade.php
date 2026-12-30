@extends('layouts.pelanggan')

@section('title', 'Beranda & Katalog - Leatherleaf Florist Ciawigebang')

@section('hero')
    <section class="hero-section">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="hero-badge">Florist Lokal Ciawigebang &bull; Kab. Kuningan</span>
                <h1>Pesan Bunga Papan &amp; Karangan Bunga Lebih Praktis</h1>
                <p>
                    Tulis teks ucapan, pilih ukuran papan sesuai kebutuhan, dan pantau proses pengerjaan hingga sampai ke lokasi acara tanpa perlu antre chat.
                </p>
                <div class="hero-actions">
                    <a href="#katalog-bunga" class="btn btn-primary">Lihat Katalog Bunga</a>
                    <a href="{{ route('pelanggan.lacak') }}" class="btn btn-outline">Lacak Status Pesanan</a>
                </div>
                <div class="hero-features">
                    <span class="feature-pill">Gratis Ongkir Kab. Kuningan</span>
                    <span class="feature-pill">Pengerjaan 2–3 Jam</span>
                    <span class="feature-pill">Bebas Kustom Ucapan</span>
                </div>
            </div>

            <aside class="hero-highlight-card">
                <span class="highlight-kicker">Keunggulan Layanan</span>
                <h3>Informasi Layanan Toko</h3>
                <ul>
                    <li><strong>3 Pilihan Ukuran Papan:</strong> Kecil (Rp 500.000), Sedang (Rp 600.000), dan Besar (Rp 800.000).</li>
                    <li><strong>Tarif Pengiriman Transparan:</strong> Gratis Ongkir seluruh wilayah Kab. Kuningan; Rp 100.000 untuk luar Kab. Kuningan.</li>
                    <li><strong>Tanpa Wajib Daftar Akun:</strong> Pelanggan dapat langsung memilih produk, checkout, dan memantau progres lewat kode pesanan.</li>
                </ul>
            </aside>
        </div>
    </section>
@endsection

@section('content')
    <section id="katalog-bunga" class="catalog-section">
        <div class="catalog-header">
            <div class="page-header catalog-heading">
                <h1>Katalog Bunga Leatherleaf Florist</h1>
                <p>Pilih kategori atau cari jenis karangan bunga yang Anda butuhkan.</p>
            </div>

            <form action="{{ route('pelanggan.beranda') }}" method="GET" class="search-box-wrap">
                <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                <input type="text" name="q" value="{{ $keyword }}" class="form-control" placeholder="Cari papan / bouquet...">
                <button type="submit" class="btn btn-primary search-submit-btn">Cari</button>
            </form>
        </div>

        @php
            $daftarKategori = ['Semua', 'Papan Pernikahan', 'Papan Duka Cita', 'Papan Selamat & Sukses', 'Hand Bouquet'];
        @endphp

        <div class="catalog-toolbar">
            <div class="filter-tabs" role="tablist" aria-label="Filter kategori produk">
                @foreach($daftarKategori as $kat)
                    <a href="{{ route('pelanggan.beranda', ['kategori' => $kat, 'q' => $keyword]) }}"
                       class="filter-btn {{ $kategoriAktif === $kat ? 'active' : '' }}">
                        {{ $kat }}
                    </a>
                @endforeach
            </div>

            <div class="catalog-result-info">
                Menampilkan <strong>{{ count($produkList) }}</strong> produk
                @if($keyword !== '' || $kategoriAktif !== 'Semua')
                    <a href="{{ route('pelanggan.beranda') }}#katalog-bunga" class="catalog-reset-link">Reset filter</a>
                @endif
            </div>
        </div>

        <div class="product-grid">
            @forelse($produkList as $prod)
                @php
                    $hasVarian = !empty($prod['varian']) && is_array($prod['varian']);
                    $hargaTampil = $hasVarian
                        ? 'Mulai Rp ' . number_format($prod['varian'][0]['harga'], 0, ',', '.')
                        : 'Rp ' . number_format($prod['harga'], 0, ',', '.');
                @endphp
                <article class="product-card">
                    <div class="product-card-media">
                        <img src="{{ asset($prod['gambar']) }}" alt="{{ $prod['nama'] }}" class="product-card-img">
                        @if(!empty($prod['stok']))
                            <span class="product-card-stock">{{ $prod['stok'] }}</span>
                        @endif
                    </div>

                    <div class="product-card-body">
                        <span class="badge-cat product-card-badge">{{ $prod['kategori'] }}</span>
                        <h3 class="product-card-title">{{ $prod['nama'] }}</h3>

                        @if($hasVarian)
                            <div class="variant-pills">
                                @foreach($prod['varian'] as $v)
                                    <span class="variant-pill">
                                        {{ str_replace('Ukuran ', '', $v['label']) }} &bull; {{ $v['harga'] / 1000 }}K
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <div class="product-card-meta"><strong>Ukuran:</strong> {{ $prod['ukuran'] }}</div>
                        @endif

                        <div class="product-card-meta"><strong>Estimasi:</strong> {{ $prod['estimasi'] }}</div>

                        <div class="product-card-footer">
                            <div class="product-card-price">{{ $hargaTampil }}</div>
                            <a href="{{ route('pelanggan.detail', ['id' => $prod['id']]) }}" class="btn btn-primary btn-block">
                                Pesan &amp; Pilih Ukuran
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="card empty-state catalog-empty-state">
                    <div class="empty-state-icon" aria-hidden="true">&#127807;</div>
                    <h3>Produk Tidak Ditemukan</h3>
                    <p>Coba pilih kategori lain atau hapus kata kunci pencarian untuk melihat seluruh koleksi kami.</p>
                    <a href="{{ route('pelanggan.beranda') }}#katalog-bunga" class="btn btn-outline">Tampilkan Semua Produk</a>
                </div>
            @endforelse
        </div>
    </section>

    <section class="steps-section">
        <div class="page-header page-header-centered">
            <span class="hero-badge">Alur Pemesanan Singkat</span>
            <h1>Cara Pemesanan di Leatherleaf Florist</h1>
            <p>Tiga langkah mudah dari pemilihan bunga hingga pengantaran ke lokasi acara.</p>
        </div>
        <div class="guide-grid">
            <div class="guide-card">
                <span class="guide-num">1</span>
                <h3>Pilih Produk &amp; Ukuran</h3>
                <p>Tentukan jenis bunga papan (Kecil, Sedang, atau Besar) maupun Hand Bouquet sesuai acara.</p>
            </div>
            <div class="guide-card">
                <span class="guide-num">2</span>
                <h3>Isi Ucapan &amp; Lokasi Kirim</h3>
                <p>Lengkapi teks ucapan, nama pengirim di papan, kontak penerima, serta jadwal pengantaran.</p>
            </div>
            <div class="guide-card">
                <span class="guide-num">3</span>
                <h3>Checkout &amp; Lacak Progres</h3>
                <p>Dapatkan kode pesanan singkat (misal <strong>LLF-008</strong>) untuk memantau status rangkaian secara langsung.</p>
            </div>
        </div>
    </section>
@endsection
