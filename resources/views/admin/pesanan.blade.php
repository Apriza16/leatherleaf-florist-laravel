@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page_title', 'Kelola & Update Status Pesanan')

@section('content')
    @php
        $statusList = ['Menunggu Konfirmasi', 'Sedang Dirangkai', 'Dalam Pengiriman', 'Selesai'];
    @endphp

    <div class="panel-card">
        <div class="panel-header">
            <h2>Daftar Pesanan Pelanggan</h2>
            <form action="{{ route('admin.pesanan') }}" method="GET" style="display: flex; gap: 8px; align-items: center;">
                <select name="status" class="form-control" style="width: auto;" onchange="this.form.submit()">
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
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $ord['kodePesanan'] }}</strong><br>
                                <small style="color: var(--text-muted);">{{ $ord['tanggalOrder'] }}</small>
                            </td>
                            <td>
                                {{ $ord['namaPemesan'] }}<br>
                                <small style="color: var(--text-muted);">{{ $ord['noWa'] }}</small>
                            </td>
                            <td>
                                <strong>Rp {{ number_format($ord['totalTagihan'], 0, ',', '.') }}</strong><br>
                                <small style="color: var(--text-muted);">{{ $ord['metodeBayar'] }}</small>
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
                                <div style="display: flex; gap: 6px;">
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
                            <td colspan="6" style="text-align: center; color: var(--text-muted);">Tidak ada pesanan dengan status tersebut.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL DETAIL PESANAN -->
    <div id="modal-order-detail" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="detail-order-title">Detail Pesanan</h3>
                <button type="button" class="modal-close" onclick="tutupDetailPesanan()">&times;</button>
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
                <div style="font-weight:700; margin-bottom:4px;">${item.namaProduk} — Rp ${Number(item.harga).toLocaleString('id-ID')}</div>
                <div><strong>Teks Ucapan:</strong> "${item.ucapan}"</div>
                <div><strong>Pengirim di Papan:</strong> ${item.pengirim}</div>
                <div><strong>Penerima:</strong> ${item.namaPenerima || '-'} (${item.telpPenerima || '-'})</div>
                <div><strong>Jadwal Kirim:</strong> ${item.tanggalKirim} pukul ${item.jamKirim} WIB</div>
                <div><strong>Wilayah &amp; Alamat:</strong> ${item.wilayah} — ${item.alamatKirim}</div>
                <div><strong>Ongkos Kirim:</strong> Rp ${Number(item.ongkir || 0).toLocaleString('id-ID')}</div>
            </div>
        `).join('');

        document.getElementById('detail-order-content').innerHTML = `
            <p style="margin-bottom:6px;"><strong>Pemesan:</strong> ${ord.namaPemesan} (${ord.noWa})</p>
            <p style="margin-bottom:6px;"><strong>Metode Bayar:</strong> ${ord.metodeBayar}</p>
            <p style="margin-bottom:14px;"><strong>Total Tagihan:</strong> Rp ${Number(ord.totalTagihan).toLocaleString('id-ID')} &bull; <strong>${ord.status}</strong></p>
            <h4 style="margin-bottom:8px; color:var(--primary-dark);">Daftar Item &amp; Teks Ucapan Papan:</h4>
            ${itemsHtml}
        `;
        document.getElementById('modal-order-detail').classList.add('show');
    }

    function tutupDetailPesanan() {
        document.getElementById('modal-order-detail').classList.remove('show');
    }
</script>
@endpush