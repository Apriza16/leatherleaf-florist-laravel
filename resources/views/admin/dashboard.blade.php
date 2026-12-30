@extends('layouts.admin')

@section('title', 'Dashboard Statistik')
@section('page_title', 'Dashboard Statistik')

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Katalog Produk</div>
            <div class="stat-value">{{ $totalProduk }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Pesanan Masuk</div>
            <div class="stat-value">{{ $totalPesanan }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Perlu Diproses / Kirim</div>
            <div class="stat-value">{{ $pesananAktif }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Estimasi Total Omzet</div>
            <div class="stat-value" style="font-size: 1.35rem;">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-header">
            <h2>Pesanan Masuk Terbaru (storage/app/data/pesanan.json)</h2>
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
                        @endphp
                        <tr>
                            <td><strong>{{ $ord['kodePesanan'] }}</strong></td>
                            <td>{{ $ord['namaPemesan'] }}</td>
                            <td>{{ $ord['tanggalOrder'] }}</td>
                            <td><strong>Rp {{ number_format($ord['totalTagihan'], 0, ',', '.') }}</strong></td>
                            <td><span class="badge {{ $badgeClass }}">{{ $ord['status'] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection