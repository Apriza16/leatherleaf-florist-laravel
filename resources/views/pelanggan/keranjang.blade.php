@extends('layouts.pelanggan')

@section('title', 'Keranjang & Checkout - Leatherleaf Florist')

@section('content')
    <div class="page-header">
        <h1>Keranjang Belanja &amp; Checkout</h1>
        <p>Periksa kembali rincian teks ucapan dan alamat pengiriman sebelum membuat pesanan.</p>
    </div>

    @if(session('success'))
        <div class="alert-success show">{{ session('success') }}</div>
    @endif

    <div class="cart-grid">
        <!-- DAFTAR ITEM KERANJANG -->
        <div class="card">
            <h2 class="form-section-title">Item Pesanan Anda ({{ count($cart) }})</h2>

            @forelse($cart as $idx => $item)
                <div class="cart-item">
                    <img src="{{ asset($item['gambar']) }}" alt="{{ $item['namaProduk'] }}" class="cart-item-img">
                    <div class="cart-item-info">
                        <div style="display: flex; justify-content: space-between; align-items: start; gap: 10px;">
                            <h3>{{ $item['namaProduk'] }}</h3>
                            <form action="{{ route('pelanggan.keranjang.hapus', ['index' => $idx]) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-danger-sm">Hapus</button>
                            </form>
                        </div>
                        <div style="font-weight: 700; color: var(--primary); font-size: 0.95rem;">
                            Rp {{ number_format($item['harga'], 0, ',', '.') }}
                            <span style="font-weight: 400; color: var(--text-muted); font-size: 0.84rem;">
                                (+ Ongkir Rp {{ number_format($item['ongkir'], 0, ',', '.') }})
                            </span>
                        </div>
                        <div class="custom-detail-box">
                            <div><strong>Ucapan:</strong> "{{ $item['ucapan'] }}"</div>
                            <div><strong>Pengirim di Papan:</strong> {{ $item['pengirim'] }}</div>
                            <div><strong>Penerima:</strong> {{ $item['namaPenerima'] }} ({{ $item['telpPenerima'] }})</div>
                            <div><strong>Jadwal Kirim:</strong> {{ $item['tanggalKirim'] }} pukul {{ $item['jamKirim'] }} WIB</div>
                            <div><strong>Tujuan ({{ $item['wilayah'] }}):</strong> {{ $item['alamatKirim'] }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <p style="margin-bottom: 14px;">Keranjang belanja Anda masih kosong.</p>
                    <a href="{{ route('pelanggan.beranda') }}" class="btn btn-primary">Lihat Katalog Bunga</a>
                </div>
            @endforelse
        </div>

        <!-- RINGKASAN TAGIHAN & FORM CHECKOUT -->
        <div class="card">
            <h2 class="form-section-title">Data Pemesan &amp; Pembayaran</h2>

            <div class="summary-row">
                <span>Subtotal Produk</span>
                <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
            </div>
            <div class="summary-row">
                <span>Total Ongkos Kirim</span>
                <strong>Rp {{ number_format($totalOngkir, 0, ',', '.') }}</strong>
            </div>
            <div class="summary-total" style="margin-bottom: 22px;">
                <span>Total Tagihan</span>
                <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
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

                <button type="submit" class="btn btn-primary btn-block" style="padding: 13px;" {{ count($cart) === 0 ? 'disabled' : '' }}>
                    Buat Pesanan Sekarang
                </button>
            </form>
        </div>
    </div>
@endsection