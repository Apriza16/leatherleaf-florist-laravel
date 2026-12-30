@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page_title', 'Kelola & Update Status Pesanan')

@section('content')
    @php
        $statusList = ['Menunggu Konfirmasi', 'Sedang Dirangkai', 'Dalam Pengiriman', 'Selesai'];
    @endphp

    <section class="panel-card">
        <div class="panel-header">
            <div class="panel-title-wrap">
                <div class="panel-title-row">
                    <h2>Daftar Pesanan Pelanggan</h2>
                    <span class="count-pill">{{ count($orders) }} Pesanan</span>
                </div>
                <span class="panel-subtitle">Perbarui status pengerjaan secara langsung atau lihat rincian teks ucapan papan.</span>
            </div>

            <form action="{{ route('admin.pesanan') }}" method="GET" class="filter-bar">
                <label for="filter-status-pesanan" class="filter-label">Filter Status:</label>
                <select id="filter-status-pesanan" name="status" class="form-control filter-select" onchange="this.form.submit()">
                    <option value="Semua" {{ $statusFilter === 'Semua' ? 'selected' : '' }}>Semua Status</option>
                    @foreach($statusList as $st)
                        <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pemesan &amp; WA</th>
                        <th>Total &amp; Metode</th>
                        <th>Status Saat Ini</th>
                        <th>Ubah Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $ord)
                        @php
                            $badgeClass = 'badge-selesai';
                            if ($ord['status'] === 'Menunggu Konfirmasi') $badgeClass = 'badge-pending';
                            elseif ($ord['status'] === 'Sedang Dirangkai') $badgeClass = 'badge-proses';
                            elseif ($ord['status'] === 'Dalam Pengiriman') $badgeClass = 'badge-kirim';
                            elseif (stripos($ord['status'], 'Batal') !== false) $badgeClass = 'badge-batal';
                        @endphp
                        <tr>
                            <td>
                                <strong class="code-text">{{ $ord['kodePesanan'] }}</strong>
                                <span class="cell-sub">{{ $ord['tanggalOrder'] }}</span>
                            </td>
                            <td>
                                <span class="cell-primary">{{ $ord['namaPemesan'] }}</span>
                                <span class="cell-sub">{{ $ord['noWa'] }}</span>
                            </td>
                            <td>
                                <strong class="price-text">Rp {{ number_format($ord['totalTagihan'], 0, ',', '.') }}</strong>
                                <span class="cell-sub">{{ $ord['metodeBayar'] }}</span>
                            </td>
                            <td><span class="badge {{ $badgeClass }}">{{ $ord['status'] }}</span></td>
                            <td>
                                <form action="{{ route('admin.pesanan.status', ['kode' => $ord['kodePesanan']]) }}" method="POST">
                                    @csrf
                                    <select name="status" class="status-select" onchange="this.form.submit()">
                                        @foreach($statusList as $st)
                                            <option value="{{ $st }}" {{ $ord['status'] === $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <button type="button"
                                            class="btn btn-sm btn-edit"
                                            data-order="{{ json_encode($ord) }}"
                                            onclick="bukaDetailPesanan(this)">
                                        Detail
                                    </button>
                                    <form action="{{ route('admin.pesanan.hapus', ['kode' => $ord['kodePesanan']]) }}"
                                          method="POST"
                                          data-confirm="Hapus permanen pesanan {{ $ord['kodePesanan'] }}?"
                                          onsubmit="return confirm(this.dataset.confirm)">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Tidak ada pesanan dengan status tersebut.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- MODAL DETAIL PESANAN -->
    <div id="modal-order-detail" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="detail-order-title">Detail Pesanan</h3>
                <button type="button" class="modal-close" onclick="tutupDetailPesanan()" aria-label="Tutup modal">&times;</button>
            </div>
            <div id="detail-order-content"></div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function bukaDetailPesanan(btn) {
        const ord = JSON.parse(btn.dataset.order);
        document.getElementById('detail-order-title').textContent = 'Rincian Pesanan ' + ord.kodePesanan;

        const itemsHtml = (ord.items || []).map(item => `
            <div class="detail-item-card">
                <div class="detail-item-title">${item.namaProduk} — Rp ${Number(item.harga).toLocaleString('id-ID')}</div>
                <div class="detail-ucapan"><strong>Teks Ucapan:</strong> "${item.ucapan}"</div>
                <div><strong>Pengirim di Papan:</strong> ${item.pengirim}</div>
                <div><strong>Penerima:</strong> ${item.namaPenerima || '-'} (${item.telpPenerima || '-'})</div>
                <div><strong>Jadwal Kirim:</strong> ${item.tanggalKirim} pukul ${item.jamKirim} WIB</div>
                <div><strong>Wilayah &amp; Alamat:</strong> ${item.wilayah} — ${item.alamatKirim}</div>
                <div><strong>Ongkos Kirim:</strong> Rp ${Number(item.ongkir || 0).toLocaleString('id-ID')}</div>
            </div>
        `).join('');

        document.getElementById('detail-order-content').innerHTML = `
            <div class="modal-order-meta">
                <div><span>Pemesan</span><strong>${ord.namaPemesan} (${ord.noWa})</strong></div>
                <div><span>Status</span><strong>${ord.status}</strong></div>
                <div><span>Metode Bayar</span><strong>${ord.metodeBayar}</strong></div>
                <div><span>Total Tagihan</span><strong class="price-text">Rp ${Number(ord.totalTagihan).toLocaleString('id-ID')}</strong></div>
            </div>
            <h4 class="modal-section-title">Daftar Item &amp; Teks Ucapan Papan:</h4>
            ${itemsHtml}
        `;
        document.getElementById('modal-order-detail').classList.add('show');
    }

    function tutupDetailPesanan() {
        document.getElementById('modal-order-detail').classList.remove('show');
    }
</script>
@endpush
