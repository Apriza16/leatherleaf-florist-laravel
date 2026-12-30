@extends('layouts.pelanggan')

@section('title', 'Lacak Status Pesanan - Leatherleaf Florist')

@section('content')
    <div class="page-header" style="text-align: center;">
        <h1>Lacak Status Pesanan Bunga</h1>
        <p>Masukkan kode pesanan Anda untuk melihat perkembangan pengerjaan dan pengiriman.</p>
    </div>

    @if(session('checkout_success'))
        <div class="alert-success show" style="max-width: 650px; margin: 0 auto 20px; text-align: center;">
            &#10003; Pesanan Anda berhasil disimpan ke sistem dengan kode <strong>{{ session('checkout_success') }}</strong>. Simpan kode ini untuk memantau progres pengerjaan.
        </div>
    @endif

    <div class="card track-search-box">
        <form action="{{ route('pelanggan.lacak') }}" method="GET" class="track-input-group">
            <input type="text" name="kode" value="{{ $kode }}" class="form-control" placeholder="Masukkan kode pesanan (contoh: LLF-007)" required>
            <button type="submit" class="btn btn-primary">Cek Status</button>
        </form>

        <div class="sample-codes">
            <span>Daftar kode terdaftar:</span>
            @foreach($orders as $ord)
                <a href="{{ route('pelanggan.lacak', ['kode' => $ord['kodePesanan']]) }}" class="code-chip">
                    {{ $ord['kodePesanan'] }}
                </a>
            @endforeach
        </div>
    </div>

    @if($kode !== '' && !$pesanan)
        <div class="card empty-state" style="max-width: 650px; margin: 0 auto;">
            <h3>Kode Pesanan "{{ $kode }}" Tidak Ditemukan</h3>
            <p>Pastikan penulisan kode pesanan benar atau pilih salah satu kode di atas.</p>
        </div>
    @endif

    @if($pesanan)
        @php
            $urutan = ['Menunggu Konfirmasi', 'Sedang Dirangkai', 'Dalam Pengiriman', 'Selesai'];
            $idxAktif = array_search($pesanan['status'], $urutan);
            if ($idxAktif === false) $idxAktif = 0;
        @endphp

        <div class="card" style="max-width: 820px; margin: 0 auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding-bottom: 14px; border-bottom: 1px solid var(--border-color);">
                <div>
                    <span class="badge-cat">Kode Pesanan</span>
                    <h2 style="font-size: 1.5rem; color: var(--primary-dark);">{{ $pesanan['kodePesanan'] }}</h2>
                </div>
                <div style="text-align: right; font-size: 0.88rem; color: var(--text-muted);">
                    <div>Waktu Order: <strong>{{ $pesanan['tanggalOrder'] }}</strong></div>
                    <div>Total Tagihan: <strong style="color: var(--primary);">Rp {{ number_format($pesanan['totalTagihan'], 0, ',', '.') }}</strong></div>
                </div>
            </div>

            <div class="stepper">
                @foreach($urutan as $i => $tahap)
                    <div class="step-item {{ $i < $idxAktif ? 'done' : ($i === $idxAktif ? 'active' : '') }}">
                        <span class="step-num">Tahap {{ $i + 1 }}</span>
                        {{ $tahap }}
                    </div>
                @endforeach
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 18px; font-size: 0.9rem;">
                <div><strong>Pemesan:</strong> {{ $pesanan['namaPemesan'] }}</div>
                <div><strong>No. WhatsApp:</strong> {{ $pesanan['noWa'] }}</div>
                <div style="grid-column: 1 / -1;"><strong>Metode Bayar:</strong> {{ $pesanan['metodeBayar'] }}</div>
            </div>

            <h3 style="font-size: 1.05rem; margin-bottom: 10px; color: var(--primary-dark);">Rincian Karangan Bunga</h3>
            @foreach($pesanan['items'] as $item)
                <div class="custom-detail-box" style="margin-bottom: 10px;">
                    <div style="font-weight: 700; color: var(--text-main);">
                        {{ $item['namaProduk'] }} (Rp {{ number_format($item['harga'], 0, ',', '.') }})
                    </div>
                    <div><strong>Teks Ucapan:</strong> "{{ $item['ucapan'] }}"</div>
                    <div><strong>Pengirim:</strong> {{ $item['pengirim'] }}</div>
                    <div><strong>Penerima:</strong> {{ $item['namaPenerima'] ?? '-' }} ({{ $item['telpPenerima'] ?? '-' }})</div>
                    <div><strong>Jadwal &amp; Alamat ({{ $item['wilayah'] }}):</strong> {{ $item['tanggalKirim'] }} ({{ $item['jamKirim'] }} WIB) — {{ $item['alamatKirim'] }}</div>
                </div>
            @endforeach
        </div>
    @endif
@endsection