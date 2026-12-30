@extends('layouts.admin')

@section('title', 'Dashboard Statistik')
@section('page_title', 'Dashboard Statistik')

@section('content')
    <section class="stats-grid" aria-label="Ringkasan statistik toko">
        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Katalog Produk</span>
                <span class="stat-icon" aria-hidden="true">&#127802;</span>
            </div>
            <div class="stat-value">{{ $totalProduk }}</div>
            <div class="stat-foot">Produk aktif di katalog JSON</div>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pesanan Masuk</span>
                <span class="stat-icon" aria-hidden="true">&#128230;</span>
            </div>
            <div class="stat-value">{{ $totalPesanan }}</div>
            <div class="stat-foot">Seluruh transaksi tercatat</div>
        </article>

        <article class="stat-card stat-card-accent">
            <div class="stat-top">
                <span class="stat-label">Perlu Diproses / Kirim</span>
                <span class="stat-icon stat-icon-accent" aria-hidden="true">&#9203;</span>
            </div>
            <div class="stat-value">{{ $pesananAktif }}</div>
            <div class="stat-foot">Menunggu proses hingga selesai</div>
        </article>

        <article class="stat-card stat-card-primary">
            <div class="stat-top">
                <span class="stat-label">Estimasi Total Omzet</span>
                <span class="stat-icon" aria-hidden="true">&#128176;</span>
            </div>
            <div class="stat-value stat-value-currency">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
            <div class="stat-foot">Akumulasi total tagihan pesanan</div>
        </article>
    </section>

    <section class="panel-card">
        <div class="panel-header">
            <div class="panel-title-wrap">
                <h2>Pesanan Masuk Terbaru</h2>
                <span class="panel-subtitle">Sumber data: <code>storage/app/data/pesanan.json</code></span>
            </div>
            <a href="{{ route('admin.pesanan') }}" class="btn btn-outline btn-sm">Lihat Semua Pesanan &rarr;</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pemesan</th>
                        <th>Waktu Order</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesananTerbaru as $ord)
                        @php
                            $badgeClass = 'badge-selesai';
                            if ($ord['status'] === 'Menunggu Konfirmasi') $badgeClass = 'badge-pending';
                            elseif ($ord['status'] === 'Sedang Dirangkai') $badgeClass = 'badge-proses';
                            elseif ($ord['status'] === 'Dalam Pengiriman') $badgeClass = 'badge-kirim';
                            elseif (stripos($ord['status'], 'Batal') !== false) $badgeClass = 'badge-batal';
                        @endphp
                        <tr>
                            <td><strong class="code-text">{{ $ord['kodePesanan'] }}</strong></td>
                            <td>{{ $ord['namaPemesan'] }}</td>
                            <td class="cell-muted">{{ $ord['tanggalOrder'] }}</td>
                            <td><strong class="price-text">Rp {{ number_format($ord['totalTagihan'], 0, ',', '.') }}</strong></td>
                            <td><span class="badge {{ $badgeClass }}">{{ $ord['status'] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-empty">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
