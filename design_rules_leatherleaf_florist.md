# DESIGN RULES — Leatherleaf Florist Ciawigebang

Panduan ini menjadi acuan wajib untuk setiap perbaikan tampilan (HTML/PHP/Blade & CSS) pada proyek **Sistem Informasi Pemesanan Bunga Papan dan Karangan Bunga pada Leatherleaf Florist Ciawigebang**.

---

## 1. Konteks Sistem
- **Stack:** PHP Native + Vanilla JS + CSS3 **atau** Laravel 8 (Blade) + Vanilla JS + CSS3.
- **Penyimpanan Data:** File JSON lokal di sisi server (TANPA database MySQL).
- **Aktor:**
  1. **Pelanggan Publik:** Melihat katalog, detail produk, dan langsung memesan tanpa login.
  2. **Admin Florist:** Login ke panel privat untuk mengelola katalog produk dan status pesanan.

---

## 2. Design System (Botanical Modern & Elegan)

### Palet Warna (Wajib pakai CSS Variables di `:root`)
```css
:root {
  /* Background (60%) */
  --bg-main: #FAF9F6;       /* Warm Off-White */
  --bg-surface: #FFFFFF;    /* Kartu, modal, form */
  --bg-subtle: #EBF2EE;     /* Soft Sage untuk aksen latar / hover */

  /* Brand & Aksen (30% & 10%) */
  --primary: #1E4D3B;       /* Deep Botanical / Leatherleaf Green */
  --primary-hover: #163A2C;
  --accent: #C59B43;        /* Warm Gold untuk highlight & badge penting */
  --accent-hover: #AD8433;

  /* Tipografi & Border */
  --text-main: #1F2933;     /* Charcoal gelap */
  --text-muted: #5F6C7B;    /* Teks sekunder / label */
  --border: #E2E8F0;

  /* Status Pesanan (Panel Admin) */
  --status-pending-bg: #FEF3C7;
  --status-pending-text: #92400E;
  --status-process-bg: #DBEAFE;
  --status-process-text: #1E40AF;
  --status-done-bg: #D1FAE5;
  --status-done-text: #065F46;
  --status-cancel-bg: #FEE2E2;
  --status-cancel-text: #991B1B;

  /* Bentuk & Bayangan */
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 16px;
  --shadow-sm: 0 2px 8px rgba(31, 41, 51, 0.06);
  --shadow-md: 0 10px 25px rgba(31, 41, 51, 0.10);
  --transition: 0.2s ease;
}
```

### Tipografi
- **Judul / Brand:** `Playfair Display`, serif.
- **Isi, Harga, Form, Tabel:** `Plus Jakarta Sans` atau `Inter`, sans-serif.
- Pastikan kontras teks tinggi, `line-height` nyaman (`1.5–1.6`), dan ukuran font memiliki hierarki yang jelas.

### Layout & Responsivitas
- Gunakan CSS Grid / Flexbox dengan *whitespace* yang lapang.
- Wajib responsif di desktop maupun mobile (`360px+`) tanpa *horizontal scroll* pada `body`.
- Semua elemen interaktif (tombol, link, input, kartu) wajib punya transisi halus serta state `:hover` dan `:focus`.

---

## 3. Standar Komponen UI
- **Portal & Navbar:** Bedakan secara visual tombol utama untuk Pelanggan (CTA hijau utama) dan tautan masuk untuk Admin (sekunder/outline).
- **Katalog Produk (Bunga Papan Kecil/Sedang/Besar & Hand Bouquet):**
  - Grid kartu sejajar dengan tinggi seragam.
  - Foto produk wajib pakai `aspect-ratio` (misal `4 / 3` atau `1 / 1`) dan `object-fit: cover` agar gambar tidak gepeng atau terpotong aneh.
  - Tonjolkan nama produk, kategori ukuran, dan harga dengan jelas.
- **Form Pemesanan & Ongkir:**
  - Kelompokkan input secara logis (data pemesan, data penerima, teks ucapan, wilayah/jarak pengiriman).
  - Tampilkan ringkasan harga, rincian ongkir, dan kode pesanan unik dalam kotak ringkasan yang menonjol.
- **Modal Detail:**
  - Tampil proporsional di tengah layar dengan overlay gelap transparan.
  - Wajib memiliki `max-height` dan `overflow-y: auto` agar tetap bisa di-scroll di layar kecil.
- **Panel Admin (Tabel & CRUD):**
  - Bungkus tabel dalam container `overflow-x: auto`.
  - Gunakan *pill badge* berwarna sesuai variabel status untuk status pesanan.
  - Rapikan tombol aksi (edit/hapus/ubah status) agar sejajar dan tidak bertumpuk.

---

## 4. Aturan Ketat (WAJIB DIPATUHI AI AGENT)
1. **DILARANG** mengubah, menghapus, atau merusak logika backend:
   - Sintaks PHP Native (`<?php ... ?>`, variabel, `$_POST`, `$_GET`, baca/tulis JSON).
   - Sintaks Laravel Blade (`{{ ... }}`, `@csrf`, `@method`, `@if`, `@foreach`, `route()`, `asset()`, middleware/session).
2. **PERTAHANKAN SEMUA** atribut fungsional yang sudah ada: `id`, `name`, `value`, `action`, `method`, `data-*`, path gambar/aset, serta event handler dan selector DOM JavaScript (terutama untuk modal detail dan kalkulasi ongkir).
3. **JANGAN** mengubah struktur data JSON atau aturan perhitungan ongkir.
4. Fokuskan perubahan hanya pada struktur tampilan HTML/Blade dan styling CSS.
5. Kerjakan **hanya file atau halaman yang diminta** pada instruksi user; jangan mengacak-acak file lain di luar scope.
6. Saat menambahkan gaya baru, prioritaskan pengisian di file CSS utama daripada menumpuk inline CSS.