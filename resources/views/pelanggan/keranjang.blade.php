@extends('layouts.pelanggan')

@section('title', 'Keranjang & Checkout - Leatherleaf Florist')

@section('content')
    <nav class="breadcrumb" aria-label="Navigasi halaman">
        <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
        <span class="breadcrumb-sep">/</span>
        <strong>Keranjang &amp; Checkout</strong>
    </nav>

    <div class="page-header page-header-flex">
        <div>
            <h1>Keranjang Belanja &amp; Checkout</h1>
            <p>Periksa kembali rincian teks ucapan, jadwal pengiriman, dan ongkos kirim sebelum menyelesaikan pesanan.</p>
        </div>
        @if(count($cart) > 0)
            <a href="{{ route('pelanggan.beranda') }}" class="btn btn-outline">
                + Tambah Karangan Lain
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert-success show">
            &#10003; {{ session('success') }}
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert-error show">
            <strong>Mohon lengkapi data pemesan:</strong>
            <ul class="alert-error-list">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cart-grid">
        <!-- DAFTAR ITEM KERANJANG -->
        <section class="card cart-list-card">
            <div class="section-heading-row">
                <h2 class="form-section-title">Item Pesanan Anda</h2>
                <span class="item-count-pill">{{ count($cart) }} Item</span>
            </div>

            @forelse($cart as $idx => $item)
                <article class="cart-item">
                    <img src="{{ asset($item['gambar']) }}" alt="{{ $item['namaProduk'] }}" class="cart-item-img">
                    <div class="cart-item-info">
                        <div class="cart-item-header">
                            <div>
                                <h3>{{ $item['namaProduk'] }}</h3>
                                <div class="cart-item-pricing">
                                    <span class="cart-price-main">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                                    <span class="cart-ongkir-chip {{ $item['ongkir'] == 0 ? 'is-free' : 'is-paid' }}">
                                        @if($item['ongkir'] == 0)
                                            Gratis Ongkir (Rp 0)
                                        @else
                                            + Ongkir Rp {{ number_format($item['ongkir'], 0, ',', '.') }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <form action="{{ route('pelanggan.keranjang.hapus', ['index' => $idx]) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-danger-sm">Hapus</button>
                            </form>
                        </div>

                        <div class="custom-detail-box">
                            <div class="ucapan-quote">
                                <span class="detail-label">Teks Ucapan</span>
                                <p>&ldquo;{{ $item['ucapan'] }}&rdquo;</p>
                            </div>
                            <div class="custom-meta-grid">
                                <div><strong>Pengirim di Papan:</strong> {{ $item['pengirim'] }}</div>
                                <div><strong>Penerima:</strong> {{ $item['namaPenerima'] }} ({{ $item['telpPenerima'] }})</div>
                                <div><strong>Jadwal Kirim:</strong> {{ $item['tanggalKirim'] }} pukul {{ $item['jamKirim'] }} WIB</div>
                                <div><strong>Wilayah:</strong> {{ $item['wilayah'] }}</div>
                                <div class="custom-meta-full"><strong>Alamat Tujuan:</strong> {{ $item['alamatKirim'] }}</div>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <div class="empty-state-icon" aria-hidden="true">&#127807;</div>
                    <h3>Keranjang Belanja Masih Kosong</h3>
                    <p>Pilih bunga papan atau hand bouquet dari katalog kami untuk mulai menulis ucapan.</p>
                    <a href="{{ route('pelanggan.beranda') }}" class="btn btn-primary">Lihat Katalog Bunga</a>
                </div>
            @endforelse
        </section>

        <!-- RINGKASAN TAGIHAN & FORM CHECKOUT -->
        <aside class="card checkout-card">
            <h2 class="form-section-title">Ringkasan Tagihan &amp; Checkout</h2>

            <div class="billing-summary-box">
                <div class="summary-row">
                    <span>Subtotal Produk ({{ count($cart) }} item)</span>
                    <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-row">
                    <span>Total Ongkos Kirim</span>
                    <strong class="{{ $totalOngkir == 0 && count($cart) > 0 ? 'text-free' : '' }}">
                        Rp {{ number_format($totalOngkir, 0, ',', '.') }}
                        @if($totalOngkir == 0 && count($cart) > 0)
                            <span class="free-tag">(Gratis)</span>
                        @endif
                    </strong>
                </div>
                <div class="summary-total">
                    <span>Total Tagihan</span>
                    <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="checkout-divider">
                <span>Data Pemesan &amp; Pembayaran</span>
            </div>

            <form action="{{ route('pelanggan.checkout') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="checkout-nama">Nama Lengkap Pemesan <span class="req">*</span></label>
                    <input type="text" id="checkout-nama" name="nama_pemesan" class="form-control" placeholder="Nama Anda / Instansi" required>
                </div>
                <div class="form-group">
                    <label for="checkout-wa">Nomor WhatsApp Aktif <span class="req">*</span></label>
                    <input type="tel" id="checkout-wa" name="no_wa" class="form-control" placeholder="0812xxxxxxxx" required>
                    <p class="helper-text">Digunakan untuk konfirmasi foto papan selesai dan pengiriman.</p>
                </div>
                <div class="form-group">
                    <label for="checkout-metode">Metode Pembayaran <span class="req">*</span></label>
                    <select id="checkout-metode" name="metode_bayar" class="form-control" required>
                        <option value="Transfer Bank BCA (123-456-7890 a.n Leatherleaf Florist)">Transfer Bank BCA</option>
                        <option value="Transfer Bank BRI (0987-01-002345-53-1 a.n Leatherleaf Florist)">Transfer Bank BRI</option>
                        <option value="QRIS / E-Wallet (Dana, GoPay, OVO)">QRIS / E-Wallet</option>
                        <option value="Bayar di Toko (Cash Ciawigebang)">Bayar di Toko (Cash)</option>
                    </select>
                </div>

                <div class="checkout-note">
                    Setelah menekan tombol di bawah, sistem langsung menerbitkan <strong>kode pesanan unik</strong> untuk melacak progres rangkaian Anda.
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg" {{ count($cart) === 0 ? 'disabled' : '' }}>
                    Buat Pesanan Sekarang
                </button>
            </form>
        </aside>
    </div>
@endsection
