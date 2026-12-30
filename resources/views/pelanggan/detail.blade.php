@extends('layouts.pelanggan')

@section('title', $produk['nama'] . ' - Leatherleaf Florist')

@section('content')
    <nav class="breadcrumb" aria-label="Navigasi halaman">
        <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
        <span class="breadcrumb-sep">/</span>
        <span>{{ $produk['kategori'] }}</span>
        <span class="breadcrumb-sep">/</span>
        <strong>{{ $produk['nama'] }}</strong>
    </nav>

    @if(session('success'))
        <div class="alert-success alert-flex show">
            <div class="alert-message">
                <span class="alert-icon" aria-hidden="true">&#10003;</span>
                <span>{{ session('success') }}</span>
            </div>
            <a href="{{ route('pelanggan.keranjang') }}" class="alert-cta">
                Lihat Keranjang &amp; Checkout &rarr;
            </a>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error show">
            {{ session('error') }}
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert-error show">
            <strong>Mohon lengkapi data pemesanan berikut:</strong>
            <ul class="alert-error-list">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="switcher-bar">
        <div class="switcher-label-wrap">
            <span class="switcher-eyebrow">Ganti Produk Cepat</span>
            <label for="product-switcher">Ganti Jenis Karangan Bunga:</label>
        </div>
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
        $defaultLabel = $hasVarian ? $produk['varian'][0]['label'] : $produk['kategori'];
        $defaultUkuran = $hasVarian ? ($produk['varian'][0]['label'] . ' — ' . $produk['varian'][0]['dimensi']) : $produk['ukuran'];
        $defaultEstimasi = $hasVarian ? $produk['varian'][0]['estimasi'] : $produk['estimasi'];
        $stepNo = 1;
    @endphp

    <div class="detail-grid">
        <!-- KOLOM KIRI: INFO & FOTO PRODUK -->
        <aside class="card product-info-card">
            <div class="product-preview-frame">
                <img src="{{ asset($produk['gambar']) }}" alt="{{ $produk['nama'] }}" class="product-preview-img">
                <span class="product-stock-pill">{{ $produk['stok'] }}</span>
            </div>

            <span class="badge-cat">{{ $produk['kategori'] }}</span>
            <h1 class="product-title">{{ $produk['nama'] }}</h1>

            <div class="product-price-wrap">
                <span class="product-price-label">Harga Produk</span>
                <div class="product-price" id="detail-harga">Rp {{ number_format($defaultHarga, 0, ',', '.') }}</div>
            </div>

            <p class="product-desc">{{ $produk['deskripsi'] }}</p>

            <ul class="spec-list">
                <li>
                    <span class="spec-key">Ukuran &amp; Spesifikasi</span>
                    <span class="spec-val" id="detail-ukuran">{{ $defaultUkuran }}</span>
                </li>
                <li>
                    <span class="spec-key">Estimasi Pengerjaan</span>
                    <span class="spec-val" id="detail-estimasi">{{ $defaultEstimasi }}</span>
                </li>
                <li>
                    <span class="spec-key">Ketersediaan</span>
                    <span class="spec-val spec-val-avail">{{ $produk['stok'] }}</span>
                </li>
            </ul>

            <div class="shipping-highlight-box">
                <div class="shipping-highlight-title">Info Tarif Pengiriman</div>
                <p><strong>Gratis Ongkir (Rp 0)</strong> untuk seluruh wilayah Kab. Kuningan, dan tarif tetap <strong>Rp 100.000</strong> untuk wilayah luar Kab. Kuningan.</p>
            </div>
        </aside>

        <!-- KOLOM KANAN: FORM KUSTOMISASI -->
        <section class="card order-form-card">
            <div class="form-card-header">
                <h2 class="form-section-title">Form Kustomisasi &amp; Pengiriman</h2>
                <p class="form-section-subtitle">Lengkapi detail karangan bunga di bawah ini. Semua bagian bertanda <span class="req">*</span> wajib diisi.</p>
            </div>

            <form action="{{ route('pelanggan.keranjang.tambah') }}" method="POST" class="order-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $produk['id'] }}">

                @if($hasVarian)
                    <div class="form-step-group">
                        <div class="form-step-header">
                            <span class="form-step-badge">{{ $stepNo++ }}</span>
                            <div>
                                <h3 class="form-step-title">Pilih Ukuran Bunga Papan <span class="req">*</span></h3>
                                <p class="form-step-desc">Harga dan dimensi akan otomatis menyesuaikan ukuran yang dipilih.</p>
                            </div>
                        </div>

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

                <div class="form-step-group">
                    <div class="form-step-header">
                        <span class="form-step-badge">{{ $stepNo++ }}</span>
                        <div>
                            <h3 class="form-step-title">Teks Ucapan &amp; Identitas Pengirim</h3>
                            <p class="form-step-desc">Tuliskan kalimat ucapan dan nama pengirim yang akan dicetak pada papan atau kartu.</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="input-ucapan">Teks Ucapan di Papan / Kartu <span class="req">*</span></label>
                        <textarea id="input-ucapan" name="ucapan" class="form-control" rows="3" placeholder="Contoh: Happy Wedding Ririn & Ega / Turut Berduka Cita atas meninggalnya..." required></textarea>
                        <p class="helper-text">Periksa kembali ejaan nama mempelai, almarhum, atau gelar yang tertulis.</p>
                    </div>

                    <div class="form-group form-group-last">
                        <label for="input-pengirim">Nama Pengirim (Tertulis di Papan) <span class="req">*</span></label>
                        <input type="text" id="input-pengirim" name="pengirim" class="form-control" placeholder="Contoh: Direksi & Karyawan PT. Angkasa Perkasa" required>
                    </div>
                </div>

                <div class="form-step-group">
                    <div class="form-step-header">
                        <span class="form-step-badge">{{ $stepNo++ }}</span>
                        <div>
                            <h3 class="form-step-title">Data Penerima &amp; Jadwal Pengiriman</h3>
                            <p class="form-step-desc">Kontak penerima di lokasi acara beserta tanggal dan perkiraan jam tiba.</p>
                        </div>
                    </div>

                    <div class="form-row form-row-spaced">
                        <div class="form-group">
                            <label for="input-nama-penerima">Nama Penerima / Keluarga <span class="req">*</span></label>
                            <input type="text" id="input-nama-penerima" name="nama_penerima" class="form-control" placeholder="Contoh: Keluarga Bpk. H. Maman" required>
                        </div>
                        <div class="form-group">
                            <label for="input-telp-penerima">No. HP / WhatsApp Penerima <span class="req">*</span></label>
                            <input type="tel" id="input-telp-penerima" name="telp_penerima" class="form-control" placeholder="0812xxxxxxxx" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group form-group-last">
                            <label for="input-tanggal">Tanggal Pengiriman <span class="req">*</span></label>
                            <input type="date" id="input-tanggal" name="tanggal_kirim" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group form-group-last">
                            <label for="input-jam">Estimasi Jam Tiba <span class="req">*</span></label>
                            <input type="time" id="input-jam" name="jam_kirim" class="form-control" value="08:00" required>
                        </div>
                    </div>
                </div>

                <div class="form-step-group">
                    <div class="form-step-header">
                        <span class="form-step-badge">{{ $stepNo++ }}</span>
                        <div>
                            <h3 class="form-step-title">Wilayah &amp; Alamat Pengiriman</h3>
                            <p class="form-step-desc">Pilih kecamatan/wilayah untuk menghitung ongkos kirim secara otomatis.</p>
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
                        <div class="form-row custom-area-fields">
                            <div class="form-group">
                                <label for="input-custom-lokasi">Nama Kecamatan / Kota</label>
                                <input type="text" id="input-custom-lokasi" name="custom_lokasi" class="form-control" placeholder="Contoh: Sumber Cirebon / Darma">
                            </div>
                            <div class="form-group">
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

                    <div class="form-group form-group-last">
                        <label for="input-alamat">Alamat Lengkap / Nama Gedung / Rumah Duka <span class="req">*</span></label>
                        <textarea id="input-alamat" name="alamat_kirim" class="form-control" rows="2" placeholder="Contoh: Jl. Raya Kadugede RT 01/01, Kec. Kadugede, Kab. Kuningan" required></textarea>
                    </div>
                </div>

                <!-- RINGKASAN HARGA & ONGKIR -->
                <div class="order-summary-card" aria-live="polite">
                    <div class="order-summary-head">
                        <span class="order-summary-kicker">Ringkasan Biaya Pesanan</span>
                        <span class="order-summary-pill" id="summary-ongkir-pill">Gratis Ongkir</span>
                    </div>

                    <div class="order-summary-rows">
                        <div class="summary-row">
                            <span>Harga Produk (<span id="summary-varian-label">{{ $defaultLabel }}</span>)</span>
                            <strong id="summary-harga-produk">Rp {{ number_format($defaultHarga, 0, ',', '.') }}</strong>
                        </div>
                        <div class="summary-row">
                            <span>Ongkos Kirim (<span id="summary-wilayah-label">Kec. Ciawigebang (Kab. Kuningan)</span>)</span>
                            <strong id="summary-ongkir-nilai" class="text-free">Gratis (Rp 0)</strong>
                        </div>
                    </div>

                    <div class="summary-total order-summary-total">
                        <span>Estimasi Total Item</span>
                        <span id="summary-total-estimasi">Rp {{ number_format($defaultHarga, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    + Masukkan ke Keranjang
                </button>
            </form>
        </section>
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

    // Sinkronisasi tampilan kotak Ringkasan Biaya Pesanan (hanya visual)
    (function () {
        let hargaAktif = {{ (int) $defaultHarga }};
        const elVarianLabel = document.getElementById('summary-varian-label');
        const elHargaProduk = document.getElementById('summary-harga-produk');
        const elWilayahLabel = document.getElementById('summary-wilayah-label');
        const elOngkirNilai = document.getElementById('summary-ongkir-nilai');
        const elOngkirPill = document.getElementById('summary-ongkir-pill');
        const elTotalEstimasi = document.getElementById('summary-total-estimasi');

        function formatRupiah(nominal) {
            return 'Rp ' + Number(nominal).toLocaleString('id-ID');
        }

        function updateRingkasanBiaya() {
            let ongkir = 0;
            let namaWilayah = 'Kab. Kuningan';

            if (selectWilayah.value === 'lainnya') {
                ongkir = Number(inputKategori.value) || 0;
                const lokasiInput = inputLokasi.value.trim();
                const labelArea = ongkir === 0 ? 'Dalam Kab. Kuningan' : 'Luar Kab. Kuningan';
                namaWilayah = lokasiInput ? `${lokasiInput} (${labelArea})` : labelArea;
            } else {
                const parts = selectWilayah.value.split('|');
                ongkir = Number(parts[0]) || 0;
                namaWilayah = parts[1] || 'Kab. Kuningan';
            }

            elHargaProduk.textContent = formatRupiah(hargaAktif);
            elWilayahLabel.textContent = namaWilayah;

            if (ongkir === 0) {
                elOngkirNilai.textContent = 'Gratis (Rp 0)';
                elOngkirNilai.className = 'text-free';
                elOngkirPill.textContent = 'Gratis Ongkir';
                elOngkirPill.className = 'order-summary-pill is-free';
            } else {
                elOngkirNilai.textContent = formatRupiah(ongkir);
                elOngkirNilai.className = 'text-paid';
                elOngkirPill.textContent = 'Ongkir ' + formatRupiah(ongkir);
                elOngkirPill.className = 'order-summary-pill is-paid';
            }

            elTotalEstimasi.textContent = formatRupiah(hargaAktif + ongkir);
        }

        sizeBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                hargaAktif = Number(btn.dataset.harga) || hargaAktif;
                if (elVarianLabel && btn.dataset.label) {
                    elVarianLabel.textContent = btn.dataset.label;
                }
                updateRingkasanBiaya();
            });
        });

        selectWilayah.addEventListener('change', updateRingkasanBiaya);
        inputLokasi.addEventListener('input', updateRingkasanBiaya);
        inputKategori.addEventListener('change', updateRingkasanBiaya);
        updateRingkasanBiaya();
    })();
</script>
@endpush
