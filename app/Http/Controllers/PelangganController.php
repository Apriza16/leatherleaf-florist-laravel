<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PelangganController extends Controller
{
    private function bacaProduk(): array
    {
        if (!Storage::disk('local')->exists('data/produk.json')) {
            return [];
        }
        $data = json_decode(Storage::disk('local')->get('data/produk.json'), true);
        return is_array($data) ? $data : [];
    }

    private function bacaPesanan(): array
    {
        if (!Storage::disk('local')->exists('data/pesanan.json')) {
            return [];
        }
        $data = json_decode(Storage::disk('local')->get('data/pesanan.json'), true);
        return is_array($data) ? $data : [];
    }

    private function simpanPesanan(array $orders): void
    {
        Storage::disk('local')->put(
            'data/pesanan.json',
            json_encode(array_values($orders), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
    }

    /* Layar Awal: Portal Pilihan 2 Aktor */
    public function portal()
    {
        return view('portal');
    }

    /* UC-01: Beranda & Katalog Bunga (Tanpa Login) */
    public function beranda(Request $request)
    {
        $allProduk = $this->bacaProduk();
        $kategoriAktif = $request->query('kategori', 'Semua');
        $keyword = trim($request->query('q', ''));

        $produkList = array_filter($allProduk, function ($p) use ($kategoriAktif, $keyword) {
            $cocokKategori = ($kategoriAktif === 'Semua') || ($p['kategori'] === $kategoriAktif);
            $cocokKeyword = ($keyword === '') ||
                stripos($p['nama'], $keyword) !== false ||
                stripos($p['kategori'], $keyword) !== false;
            return $cocokKategori && $cocokKeyword;
        });

        return view('pelanggan.beranda', [
            'produkList' => array_values($produkList),
            'kategoriAktif' => $kategoriAktif,
            'keyword' => $keyword,
            'cartCount' => count(session('cart', [])),
        ]);
    }

    /* UC-02: Detail Produk, Pilih Ukuran & Form Kustomisasi */
    public function detail($id = null)
    {
        $allProduk = $this->bacaProduk();
        if (empty($allProduk)) {
            abort(404, 'Data produk belum tersedia.');
        }

        $produk = $allProduk[0];
        if ($id) {
            foreach ($allProduk as $item) {
                if ($item['id'] === $id) {
                    $produk = $item;
                    break;
                }
            }
        }

        return view('pelanggan.detail', [
            'produk' => $produk,
            'allProduk' => $allProduk,
            'cartCount' => count(session('cart', [])),
        ]);
    }

    /* UC-02 -> UC-03: Tambah Item Kustom ke Session Keranjang */
    public function tambahKeranjang(Request $request)
    {
        $request->validate([
            'product_id' => 'required|string',
            'ucapan' => 'required|string',
            'pengirim' => 'required|string',
            'nama_penerima' => 'required|string',
            'telp_penerima' => 'required|string',
            'tanggal_kirim' => 'required|string',
            'jam_kirim' => 'required|string',
            'wilayah_select' => 'required|string',
            'alamat_kirim' => 'required|string',
        ]);

        $allProduk = $this->bacaProduk();
        $produk = null;
        foreach ($allProduk as $p) {
            if ($p['id'] === $request->product_id) {
                $produk = $p;
                break;
            }
        }

        if (!$produk) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        // Tentukan harga berdasarkan varian ukuran jika ada
        $hargaFinal = (int) $produk['harga'];
        $namaProdukFinal = $produk['nama'];

        if (!empty($produk['varian']) && is_array($produk['varian'])) {
            $kodeVarian = $request->input('varian_kode', $produk['varian'][0]['kode']);
            foreach ($produk['varian'] as $v) {
                if ($v['kode'] === $kodeVarian) {
                    $hargaFinal = (int) $v['harga'];
                    $namaProdukFinal = $produk['nama'] . ' — ' . $v['label'];
                    break;
                }
            }
        }

        // Hitung ongkir (Gratis Kab. Kuningan, Rp 100.000 Luar Kab. Kuningan)
        if ($request->wilayah_select === 'lainnya') {
            $ongkir = (int) $request->input('custom_kategori', 0);
            $labelWilayah = $ongkir === 0 ? 'Dalam Kab. Kuningan' : 'Luar Kab. Kuningan';
            $namaWilayah = trim($request->input('custom_lokasi', 'Kuningan')) . " ({$labelWilayah})";
        } else {
            $parts = explode('|', $request->wilayah_select);
            $ongkir = (int) ($parts[0] ?? 0);
            $namaWilayah = $parts[1] ?? 'Kab. Kuningan';
        }

        $cart = session('cart', []);
        $cart[] = [
            'productId' => $produk['id'],
            'namaProduk' => $namaProdukFinal,
            'gambar' => $produk['gambar'],
            'harga' => $hargaFinal,
            'ongkir' => $ongkir,
            'wilayah' => $namaWilayah,
            'ucapan' => trim($request->ucapan),
            'pengirim' => trim($request->pengirim),
            'namaPenerima' => trim($request->nama_penerima),
            'telpPenerima' => trim($request->telp_penerima),
            'tanggalKirim' => $request->tanggal_kirim,
            'jamKirim' => $request->jam_kirim,
            'alamatKirim' => trim($request->alamat_kirim),
        ];

        session(['cart' => $cart]);

        return redirect()->route('pelanggan.detail', ['id' => $produk['id']])
            ->with('success', 'Pesanan bunga berhasil ditambahkan ke keranjang!');
    }

    /* UC-03: Halaman Keranjang & Checkout */
    public function keranjang()
    {
        $cart = session('cart', []);
        $subtotal = 0;
        $totalOngkir = 0;

        foreach ($cart as $item) {
            $subtotal += (int) $item['harga'];
            $totalOngkir += (int) $item['ongkir'];
        }

        return view('pelanggan.keranjang', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'totalOngkir' => $totalOngkir,
            'grandTotal' => $subtotal + $totalOngkir,
            'cartCount' => count($cart),
        ]);
    }

    public function hapusKeranjang($index)
    {
        $cart = session('cart', []);
        if (isset($cart[$index])) {
            unset($cart[$index]);
            session(['cart' => array_values($cart)]);
        }

        return redirect()->route('pelanggan.keranjang')
            ->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    /* UC-03: Simpan Checkout Permanen ke storage/app/data/pesanan.json */
    public function checkout(Request $request)
    {
        $request->validate([
            'nama_pemesan' => 'required|string',
            'no_wa' => 'required|string',
            'metode_bayar' => 'required|string',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('pelanggan.keranjang');
        }

        $grandTotal = 0;
        foreach ($cart as $item) {
            $grandTotal += ((int) $item['harga']) + ((int) $item['ongkir']);
        }

        $orders = $this->bacaPesanan();

        // Generate kode pesanan berurutan (LLF-008, LLF-009, dst.)
        $maxNum = 0;
        foreach ($orders as $ord) {
            if (preg_match('/^LLF-(\d+)$/i', $ord['kodePesanan'], $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }
        $kodeBaru = 'LLF-' . str_pad($maxNum + 1, 3, '0', STR_PAD_LEFT);

        date_default_timezone_set('Asia/Jakarta');
        $pesananBaru = [
            'kodePesanan' => $kodeBaru,
            'namaPemesan' => trim($request->nama_pemesan),
            'noWa' => trim($request->no_wa),
            'metodeBayar' => trim($request->metode_bayar),
            'tanggalOrder' => date('d M Y, H:i') . ' WIB',
            'status' => 'Menunggu Konfirmasi',
            'totalTagihan' => $grandTotal,
            'items' => $cart,
        ];

        array_unshift($orders, $pesananBaru);
        $this->simpanPesanan($orders);
        $request->session()->forget('cart');

        return redirect()->route('pelanggan.lacak', ['kode' => $kodeBaru])
            ->with('checkout_success', $kodeBaru);
    }

    /* UC-04: Lacak Status Pesanan */
    public function lacak(Request $request)
    {
        $orders = $this->bacaPesanan();
        $kode = strtoupper(trim($request->query('kode', '')));
        $pesananDitemukan = null;

        if ($kode !== '') {
            foreach ($orders as $ord) {
                if (strtoupper($ord['kodePesanan']) === $kode) {
                    $pesananDitemukan = $ord;
                    break;
                }
            }
        }

        return view('pelanggan.lacak', [
            'orders' => $orders,
            'kode' => $kode,
            'pesanan' => $pesananDitemukan,
            'cartCount' => count(session('cart', [])),
        ]);
    }
}