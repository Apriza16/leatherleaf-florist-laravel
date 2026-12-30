@extends('layouts.admin')

@section('title', 'Kelola Data Produk')
@section('page_title', 'Kelola Data Produk')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2>Manajemen Katalog Bunga (storage/app/data/produk.json)</h2>
            <button type="button" class="btn btn-primary" onclick="bukaTambahProduk()">
                + Tambah Produk Baru
            </button>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Dasar</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produkList as $prod)
                        <tr>
                            <td><img src="{{ asset($prod['gambar']) }}" alt="{{ $prod['nama'] }}" class="thumb-img"></td>
                            <td>
                                <strong>{{ $prod['nama'] }}</strong><br>
                                <small style="color: var(--text-muted);">{{ $prod['id'] }} &bull; {{ $prod['ukuran'] }}</small>
                            </td>
                            <td>{{ $prod['kategori'] }}</td>
                            <td><strong>Rp {{ number_format($prod['harga'], 0, ',', '.') }}</strong></td>
                            <td><span class="badge badge-selesai">{{ $prod['stok'] }}</span></td>
                            <td>
                                <div style="display: flex; gap: 6px;">
                                    <button type="button" class="btn btn-sm btn-edit"
                                        data-produk="{{ json_encode($prod) }}"
                                        onclick="bukaEditProduk(this)">Edit</button>

                                    <form action="{{ route('admin.produk.hapus', ['id' => $prod['id']]) }}"
                                        method="POST"
                                        data-confirm="Hapus produk {{ $prod['id'] }} dari katalog?"
                                        onsubmit="return confirm(this.dataset.confirm)">
                                        @csrf
                                    <button type="submit" class="btn btn-sm btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted);">Belum ada produk di katalog.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH / EDIT PRODUK -->
    <div id="modal-product" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modal-product-title">Tambah Produk Baru</h3>
                <button type="button" class="modal-close" onclick="tutupModalProduk()">&times;</button>
            </div>
            <form id="form-product" action="{{ route('admin.produk.tambah') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="prod-nama">Nama Produk</label>
                    <input type="text" id="prod-nama" name="nama" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="prod-kategori">Kategori</label>
                        <select id="prod-kategori" name="kategori" class="form-control" required>
                            <option value="Papan Pernikahan">Papan Pernikahan</option>
                            <option value="Papan Duka Cita">Papan Duka Cita</option>
                            <option value="Papan Selamat & Sukses">Papan Selamat &amp; Sukses</option>
                            <option value="Hand Bouquet">Hand Bouquet</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="prod-harga">Harga Dasar (Rp)</label>
                        <input type="number" id="prod-harga" name="harga" class="form-control" value="500000" min="50000" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="prod-ukuran">Keterangan Ukuran</label>
                        <input type="text" id="prod-ukuran" name="ukuran" class="form-control" value="Tersedia Ukuran Kecil, Sedang & Besar" required>
                    </div>
                    <div class="form-group">
                        <label for="prod-estimasi">Estimasi Pengerjaan</label>
                        <input type="text" id="prod-estimasi" name="estimasi" class="form-control" value="2 - 3 Jam Pengerjaan" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="prod-stok">Status Ketersediaan</label>
                        <select id="prod-stok" name="stok" class="form-control">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Pre-Order">Pre-Order</option>
                            <option value="Habis">Habis</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="prod-gambar">Pilih Foto Produk</label>
                        <select id="prod-gambar" name="gambar" class="form-control">
                            <option value="assets/img/UKURAN BESAR 800K.jpeg">Foto Papan Pernikahan (Besar 800K)</option>
                            <option value="assets/img/UKURAN SEDANG 600K.jpeg">Foto Papan Duka Cita (Sedang 600K)</option>
                            <option value="assets/img/UKURAN KECIL 500K.jpeg">Foto Papan Selamat &amp; Sukses (Kecil 500K)</option>
                            <option value="assets/img/HAND BOUQUET.jpeg">Foto Hand Bouquet Mawar Pink &amp; Krisan</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 8px; font-weight: 500; cursor: pointer;">
                        <input type="checkbox" id="prod-pakai-varian" name="pakai_varian" value="1" checked>
                        Aktifkan 3 Pilihan Ukuran Bunga Papan (Kecil 500K, Sedang 600K, Besar 800K)
                    </label>
                </div>
                <div class="form-group">
                    <label for="prod-deskripsi">Deskripsi Produk</label>
                    <textarea id="prod-deskripsi" name="deskripsi" class="form-control" rows="3" required></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px;">
                    <button type="button" class="btn btn-outline" onclick="tutupModalProduk()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan ke JSON</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const modalProduk = document.getElementById('modal-product');
    const formProduk = document.getElementById('form-product');
    const urlTambah = "{{ route('admin.produk.tambah') }}";
    const urlUpdateBase = "{{ url('/admin/produk') }}";

    function bukaTambahProduk() {
        document.getElementById('modal-product-title').textContent = 'Tambah Produk Baru';
        formProduk.action = urlTambah;
        formProduk.reset();
        document.getElementById('prod-pakai-varian').checked = true;
        modalProduk.classList.add('show');
    }

    function bukaEditProduk(btn) {
        const prod = JSON.parse(btn.dataset.produk);
        document.getElementById('modal-product-title').textContent = 'Edit Produk (' + prod.id + ')';
        document.getElementById('prod-nama').value = prod.nama;
        document.getElementById('prod-kategori').value = prod.kategori;
        document.getElementById('prod-harga').value = prod.harga;
        document.getElementById('prod-ukuran').value = prod.ukuran;
        document.getElementById('prod-estimasi').value = prod.estimasi;
        document.getElementById('prod-stok').value = prod.stok;
        document.getElementById('prod-gambar').value = prod.gambar;
        document.getElementById('prod-deskripsi').value = prod.deskripsi;
        document.getElementById('prod-pakai-varian').checked = Array.isArray(prod.varian) && prod.varian.length > 0;
        modalProduk.classList.add('show');
    }

    function tutupModalProduk() {
        modalProduk.classList.remove('show');
    }
</script>
@endpush