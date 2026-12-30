@extends('layouts.pelanggan')

@section('title', $produk['nama'] . ' - Leatherleaf Florist')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
        <span>/</span>
        <span>{{ $produk['kategori'] }}</span>
        <span>/</span>
        <strong>{{ $produk['nama'] }}</strong>
    </div>

    @if(session('success'))
        <div class="alert-success show">
            &#10003; {{ session('success') }}
            <a href="{{ route('pelanggan.keranjang') }}" style="text-decoration: underline; font-weight: 700; margin-left: 8px;">
                Lihat Keranjang &amp; Checkout &rarr;
            </a>
        </div>
    @endif

    <div class="switcher-bar">
        <label for="product-switcher">Ganti Jenis Karangan Bunga:</label>
        <select id="product-switcher" onchange="window.location.href = this.value;">
            @foreach($allProduk as $item)
                <option value="{{ route('pelanggan.detail', ['id' => $item['id']]) }}" {{ $item['id'] === $produk['id'] ? 'selected' : '' }}>
                    {{ $item['nama'] }}
                </option>
            @endforeach
        </select>
    </div>

    @php
        $hasVarian = !empty($produk['varian']) && is_array($produk['varian']);
        $defaultHarga = $hasVarian ? $produk['varian'][0]['harga'] : $produk['harga'];
        $defaultUkuran = $hasVarian ? ($produk['varian'][0]['label'] . ' — ' . $produk['varian'][0]['dimensi']) : $produk['ukuran'];
        $defaultEstimasi = $hasVarian ? $produk['varian'][0]['estimasi'] : $produk['estimasi'];
    @endphp

    <div class="detail-grid">
        <!-- KOLOM KIRI: INFO & FOTO PRODUK -->
        <div class="card">
            <img src="{{ asset($produk['gambar']) }}" alt="{{ $produk['nama'] }}" class="product-preview-img">
            <span class="badge-cat">{{ $produk['kategori'] }}</span>
            <h1 class="product-title">{{ $produk['nama'] }}</h1>
            <div class="product-price" id="detail-harga">Rp {{ number_format($defaultHarga, 0, ',', '.') }}</div>
            <p style="font-size: 0.92rem; color: var(--text-muted);">{{ $produk['deskripsi'] }}</p>

            <ul class="spec-list">
                <li><strong>Ukuran &amp; Spesifikasi:</strong> <span id="detail-ukuran">{{ $defaultUkuran }}</span></li>
                <li><strong>Estimasi Pengerjaan:</strong> <span id="detail-estimasi">{{ $defaultEstimasi }}</span></li>
                <li><strong>Ketersediaan:</strong> {{ $produk['stok'] }}</li>
            </ul>
        </div>

        <!-- KOLOM KANAN: FORM KUSTOMISASI -->
        <div class="card">
            <h2 class="form-section-title">Form Kustomisasi &amp; Pengiriman</h2>

            <form action="{{ route('pelanggan.keranjang.tambah') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $produk['id'] }}">

                @if($hasVarian)
                    <div class="form-group">
                        <label>Pilih Ukuran Bunga Papan <span class="req">*</span></label>
                        <input type="hidden" name="varian_kode" id="input-varian-kode" value="{{ $produk['varian'][0]['kode'] }}">
                        <div class="size-options-grid">
                            @foreach($produk['varian'] as $idx => $v)
                                <button type="button"
                                        class="size-option-card {{ $idx === 0 ? 'active' : '' }}"
                                        data-kode="{{ $v['kode'] }}"
                                        data-harga="{{ $v['harga'] }}"
                                        data-label="{{ $v['label'] }}"
                                        data-dimensi="{{ $v['dimensi'] }}"
                                        data-estimasi="{{ $v['estimasi'] }}">
                                    <span class="size-opt-title">{{ $v['label'] }}</span>
                                    <span class="size-opt-price">Rp {{ number_format($v['harga'], 0, ',', '.') }}</span>
                                    <span class="size-opt-dim">{{ $v['dimensiSingkat'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="form-group">
                    <label for="input-ucapan">Teks Ucapan di Papan / Kartu <span class="req">*</span></label>
                    <textarea id="input-ucapan" name="ucapan" class="form-control" rows="3" placeholder="Contoh: Happy Wedding Ririn & Ega / Turut Berduka Cita atas meninggalnya..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="input-pengirim">Nama Pengirim (Tertulis di Papan) <span class="req">*</span></label>
                    <input type="text" id="input-pengirim" name="pengirim" class="form-control" placeholder="Contoh: Direksi & Karyawan PT. Angkasa Perkasa" required>
                </div>

                <div class="sub-form-box">
                    <div class="sub-form-title">Data Penerima di Lokasi Acara</div>
                    <div class="form-row">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="input-nama-penerima">Nama Penerima / Keluarga <span class="req">*</span></label>
                            <input type="text" id="input-nama-penerima" name="nama_penerima" class="form-control" placeholder="Contoh: Keluarga Bpk. H. Maman" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="input-telp-penerima">No. HP / WhatsApp Penerima <span class="req">*</span></label>
                            <input type="tel" id="input-telp-penerima" name="telp_penerima" class="form-control" placeholder="0812xxxxxxxx" required>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="input-tanggal">Tanggal Pengiriman <span class="req">*</span></label>
                        <input type="date" id="input-tanggal" name="tanggal_kirim" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="input-jam">Estimasi Jam Tiba <span class="req">*</span></label>
                        <input type="time" id="input-jam" name="jam_kirim" class="form-control" value="08:00" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="input-wilayah">Wilayah Pengiriman <span class="req">*</span></label>
                    <select id="input-wilayah" name="wilayah_select" class="form-control" required>
                        <option value="0|Kec. Ciawigebang (Kab. Kuningan)">Kec. Ciawigebang (Kab. Kuningan) — GRATIS ONGKIR</option>
                        <option value="0|Kuningan Kota / Kramatmulya (Kab. Kuningan)">Kuningan Kota / Kramatmulya (Kab. Kuningan) — GRATIS ONGKIR</option>
                        <option value="0|Kadugede / Cilimus / Jalaksana (Kab. Kuningan)">Kadugede / Cilimus / Jalaksana (Kab. Kuningan) — GRATIS ONGKIR</option>
                        <option value="0|Luragung / Cidahu / Lebakwangi (Kab. Kuningan)">Luragung / Cidahu / Lebakwangi (Kab. Kuningan) — GRATIS ONGKIR</option>
                        <option value="100000|Luar Kab. Kuningan (Cirebon / Majalengka / Ciamis)">Luar Kab. Kuningan (Cirebon / Majalengka / Ciamis) — Rp 100.000</option>
                        <option value="lainnya">Lainnya (Ketik Lokasi &amp; Cek Google Maps)</option>
                    </select>
                </div>

                <!-- PANEL LOKASI KUSTOM + GOOGLE MAPS -->
                <div id="custom-area-box" class="custom-area-panel" style="display: none;">
                    <div class="custom-area-header">
                        <strong>Lokasi Pengiriman Lainnya</strong>
                        <a href="https://www.google.com/maps/dir/?api=1&origin=Leatherleaf+Florist+Ciawigebang&destination=Kabupaten+Kuningan"
                           target="_blank" id="btn-check-maps" class="btn-maps">
                            Cek Rute di Google Maps &#8599;
                        </a>
                    </div>
                    <div class="form-row" style="margin-top: 10px;">
                        <div class="form-group" style="margin-bottom: 8px;">
                            <label for="input-custom-lokasi">Nama Kecamatan / Kota</label>
                            <input type="text" id="input-custom-lokasi" name="custom_lokasi" class="form-control" placeholder="Contoh: Sumber Cirebon / Darma">
                        </div>
                        <div class="form-group" style="margin-bottom: 8px;">
                            <label for="input-custom-kategori">Kategori Wilayah</label>
                            <select id="input-custom-kategori" name="custom_kategori" class="form-control">
                                <option value="0">Dalam Kab. Kuningan (Gratis Ongkir)</option>
                                <option value="100000">Luar Kab. Kuningan (Rp 100.000)</option>
                            </select>
                        </div>
                    </div>
                    <div id="live-ongkir-info" class="live-ongkir-badge">
                        Tarif Pengiriman: <strong style="color: var(--success);">Gratis Ongkir (Rp 0)</strong> — Wilayah Dalam Kab. Kuningan
                    </div>
                </div>

                <div class="form-group">
                    <label for="input-alamat">Alamat Lengkap / Nama Gedung / Rumah Duka <span class="req">*</span></label>
                    <textarea id="input-alamat" name="alamat_kirim" class="form-control" rows="2" placeholder="Contoh: Jl. Raya Kadugede RT 01/01, Kec. Kadugede, Kab. Kuningan" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="padding: 13px;">
                    + Masukkan ke Keranjang
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Interaktivitas tombol pilih 3 ukuran papan (Kecil / Sedang / Besar)
    const sizeBtns = document.querySelectorAll('.size-option-card');
    const hiddenVarian = document.getElementById('input-varian-kode');
    sizeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            sizeBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            hiddenVarian.value = btn.dataset.kode;
            document.getElementById('detail-harga').textContent = 'Rp ' + Number(btn.dataset.harga).toLocaleString('id-ID');
            document.getElementById('detail-ukuran').textContent = btn.dataset.label + ' — ' + btn.dataset.dimensi;
            document.getElementById('detail-estimasi').textContent = btn.dataset.estimasi;
        });
    });

    // Interaktivitas Wilayah Lainnya & Google Maps
    const selectWilayah = document.getElementById('input-wilayah');
    const customBox = document.getElementById('custom-area-box');
    const inputLokasi = document.getElementById('input-custom-lokasi');
    const inputKategori = document.getElementById('input-custom-kategori');
    const btnMaps = document.getElementById('btn-check-maps');
    const liveInfo = document.getElementById('live-ongkir-info');

    function updateMaps() {
        const dest = encodeURIComponent(inputLokasi.value.trim() || 'Kabupaten Kuningan');
        const orig = encodeURIComponent('Leatherleaf Florist Ciawigebang, Kuningan');
        btnMaps.href = `https://www.google.com/maps/dir/?api=1&origin=${orig}&destination=${dest}&travelmode=driving`;
    }

    function updateOngkirLabel() {
        if (Number(inputKategori.value) === 100000) {
            liveInfo.innerHTML = 'Tarif Pengiriman: <strong style="color: var(--primary);">Rp 100.000</strong> — Wilayah Luar Kab. Kuningan';
        } else {
            liveInfo.innerHTML = 'Tarif Pengiriman: <strong style="color: var(--success);">Gratis Ongkir (Rp 0)</strong> — Wilayah Dalam Kab. Kuningan';
        }
    }

    selectWilayah.addEventListener('change', () => {
        if (selectWilayah.value === 'lainnya') {
            customBox.style.display = 'block';
            inputLokasi.required = true;
            updateMaps();
            updateOngkirLabel();
        } else {
            customBox.style.display = 'none';
            inputLokasi.required = false;
        }
    });

    inputLokasi.addEventListener('input', () => {
        updateMaps();
        const teks = inputLokasi.value.toLowerCase();
        const luar = ['cirebon', 'majalengka', 'ciamis', 'brebes', 'indramayu', 'banjar', 'tasik', 'sumedang'];
        if (luar.some(k => teks.includes(k))) {
            inputKategori.value = '100000';
        } else if (teks.includes('kuningan') || teks.includes('ciawigebang')) {
            inputKategori.value = '0';
        }
        updateOngkirLabel();
    });

    inputKategori.addEventListener('change', updateOngkirLabel);
</script>
@endpush