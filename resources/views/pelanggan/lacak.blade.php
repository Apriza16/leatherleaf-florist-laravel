@extends('layouts.pelanggan')

@section('title', 'Lacak Status Pesanan - Leatherleaf Florist')

@section('content')
    <nav class="breadcrumb" aria-label="Navigasi halaman">
        <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
        <span class="breadcrumb-sep">/</span>
        <strong>Lacak Pesanan</strong>
    </nav>

    <div class="page-header page-header-centered">
        <span class="hero-badge">Pelacakan Pesanan Tanpa Login</span>
        <h1>Lacak Status Pesanan Bunga</h1>
        <p>Masukkan kode pesanan unik Anda untuk memantau tahap perangkaian hingga pengiriman ke lokasi acara.</p>
    </div>

    @if(session('checkout_success'))
        <div class="checkout-success-banner">
            <div class="checkout-success-icon" aria-hidden="true">&#10003;</div>
            <div class="checkout-success-body">
                <strong>Pesanan Berhasil Disimpan!</strong>
                <p>Simpan kode pesanan unik di bawah ini untuk memantau perkembangan pengerjaan bunga Anda kapan saja.</p>
                <div class="order-code-highlight order-code-inline">{{ session('checkout_success') }}</div>
            </div>
        </div>
    @endif

    <section class="card track-search-box">
        <form action="{{ route('pelanggan.lacak') }}" method="GET" class="track-input-group">
            <input type="text" name="kode" value="{{ $kode }}" class="form-control" placeholder="Masukkan kode pesanan (contoh: LLF-007)" required>
            <button type="submit" class="btn btn-primary">Cek Status</button>
        </form>

        <div class="sample-codes">
            <span class="sample-codes-label">Daftar kode terdaftar:</span>
            @foreach($orders as $ord)
                <a href="{{ route('pelanggan.lacak', ['kode' => $ord['kodePesanan']]) }}"
                   class="code-chip {{ strtoupper($ord['kodePesanan']) === $kode ? 'active' : '' }}">
                    {{ $ord['kodePesanan'] }}
                </a>
            @endforeach
        </div>
    </section>

    @if($kode !== '' && !$pesanan)
        <section class="card empty-state track-not-found">
            <div class="empty-state-icon" aria-hidden="true">&#128269;</div>
            <h3>Kode Pesanan &ldquo;{{ $kode }}&rdquo; Tidak Ditemukan</h3>
            <p>Pastikan penulisan kode pesanan sudah sesuai atau pilih salah satu kode terdaftar di atas.</p>
        </section>
    @endif

    @if($pesanan)
        @php
            $urutan = ['Menunggu Konfirmasi', 'Sedang Dirangkai', 'Dalam Pengiriman', 'Selesai'];
            $idxAktif = array_search($pesanan['status'], $urutan);
            if ($idxAktif === false) $idxAktif = 0;

            $statusClass = 'status-pending';
            if ($pesanan['status'] === 'Sedang Dirangkai' || $pesanan['status'] === 'Dalam Pengiriman') {
                $statusClass = 'status-process';
            } elseif ($pesanan['status'] === 'Selesai') {
                $statusClass = 'status-done';
            } elseif (stripos($pesanan['status'], 'Batal') !== false) {
                $statusClass = 'status-cancel';
            }
        @endphp

        <article class="card track-result-card">
            <div class="track-order-header">
                <div class="track-code-block">
                    <span class="track-code-label">Kode Pesanan Unik</span>
                    <div class="track-code-row">
                        <h2 class="track-code-value">{{ $pesanan['kodePesanan'] }}</h2>
                        <span class="status-pill {{ $statusClass }}">{{ $pesanan['status'] }}</span>
                    </div>
                </div>

                <div class="track-total-block">
                    <div class="track-order-time">Waktu Order: <strong>{{ $pesanan['tanggalOrder'] }}</strong></div>
                    <div class="track-order-total">
                        <span>Total Tagihan</span>
                        <strong>Rp {{ number_format($pesanan['totalTagihan'], 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            <div class="stepper" role="list" aria-label="Tahapan pengerjaan pesanan">
                @foreach($urutan as $i => $tahap)
                    @php
                        $stepState = $i < $idxAktif ? 'done' : ($i === $idxAktif ? 'active' : '');
                    @endphp
                    <div class="step-item {{ $stepState }}" role="listitem">
                        <span class="step-indicator" aria-hidden="true">
                            @if($i < $idxAktif)
                                &#10003;
                            @else
                                {{ $i + 1 }}
                            @endif
                        </span>
                        <span class="step-num">Tahap {{ $i + 1 }}</span>
                        <span class="step-title">{{ $tahap }}</span>
                    </div>
                @endforeach
            </div>

            <div class="track-meta-grid">
                <div class="track-meta-tile">
                    <span class="track-meta-label">Nama Pemesan</span>
                    <strong>{{ $pesanan['namaPemesan'] }}</strong>
                </div>
                <div class="track-meta-tile">
                    <span class="track-meta-label">Nomor WhatsApp</span>
                    <strong>{{ $pesanan['noWa'] }}</strong>
                </div>
                <div class="track-meta-tile track-meta-full">
                    <span class="track-meta-label">Metode Pembayaran</span>
                    <strong>{{ $pesanan['metodeBayar'] }}</strong>
                </div>
            </div>

            <div class="track-items-section">
                <h3 class="track-items-heading">Rincian Karangan Bunga ({{ count($pesanan['items']) }})</h3>
                <div class="track-items-list">
                    @foreach($pesanan['items'] as $item)
                        @php
                            $itemOngkir = (int) ($item['ongkir'] ?? 0);
                        @endphp
                        <div class="custom-detail-box track-item-card">
                            <div class="track-item-top">
                                <h4 class="track-item-name">{{ $item['namaProduk'] }}</h4>
                                <div class="track-item-prices">
                                    <span class="cart-price-main">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                                    <span class="cart-ongkir-chip {{ $itemOngkir === 0 ? 'is-free' : 'is-paid' }}">
                                        @if($itemOngkir === 0)
                                            Gratis Ongkir
                                        @else
                                            + Ongkir Rp {{ number_format($itemOngkir, 0, ',', '.') }}
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="ucapan-quote">
                                <span class="detail-label">Teks Ucapan</span>
                                <p>&ldquo;{{ $item['ucapan'] }}&rdquo;</p>
                            </div>

                            <div class="custom-meta-grid">
                                <div><strong>Pengirim:</strong> {{ $item['pengirim'] }}</div>
                                <div><strong>Penerima:</strong> {{ $item['namaPenerima'] ?? '-' }} ({{ $item['telpPenerima'] ?? '-' }})</div>
                                <div><strong>Jadwal Kirim:</strong> {{ $item['tanggalKirim'] }} ({{ $item['jamKirim'] }} WIB)</div>
                                <div><strong>Wilayah:</strong> {{ $item['wilayah'] }}</div>
                                <div class="custom-meta-full"><strong>Alamat Tujuan:</strong> {{ $item['alamatKirim'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="track-footer-actions">
                <a href="{{ route('pelanggan.beranda') }}" class="btn btn-outline">&larr; Kembali ke Katalog Bunga</a>
                <a href="{{ route('pelanggan.detail') }}" class="btn btn-primary">Pesan Karangan Baru</a>
            </div>
        </article>
    @endif
@endsection
