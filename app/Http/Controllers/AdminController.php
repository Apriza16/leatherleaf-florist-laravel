<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    private function bacaProduk(): array
    {
        if (!Storage::disk('local')->exists('data/produk.json')) {
            return [];
        }
        $data = json_decode(Storage::disk('local')->get('data/produk.json'), true);
        return is_array($data) ? $data : [];
    }

    private function simpanProduk(array $produk): void
    {
        Storage::disk('local')->put(
            'data/produk.json',
            json_encode(array_values($produk), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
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

    private function defaultVarianPapan(): array
    {
        return [
            [
                'kode' => 'kecil',
                'label' => 'Ukuran Kecil',
                'harga' => 500000,
                'dimensiSingkat' => '2,0 m x 1,25 m',
                'dimensi' => '2,0 m x 1,25 m (3 Titik Bunga Atas + 1 Bawah)',
                'estimasi' => '2 Jam Pengerjaan',
            ],
            [
                'kode' => 'sedang',
                'label' => 'Ukuran Sedang',
                'harga' => 600000,
                'dimensiSingkat' => '2,2 m x 1,35 m',
                'dimensi' => '2,2 m x 1,35 m (Rangkaian Bunga Lebih Padat)',
                'estimasi' => '2 - 3 Jam Pengerjaan',
            ],
            [
                'kode' => 'besar',
                'label' => 'Ukuran Besar',
                'harga' => 800000,
                'dimensiSingkat' => '2,5 m x 1,5 m',
                'dimensi' => '2,5 m x 1,5 m (5 Titik Atas-Samping + 1 Bawah)',
                'estimasi' => '3 Jam Pengerjaan',
            ],
        ];
    }

    /* UC-06: Dashboard Statistik */
    public function dashboard()
    {
        $produkList = $this->bacaProduk();
        $pesananList = $this->bacaPesanan();

        $pesananAktif = 0;
        $totalOmzet = 0;

        foreach ($pesananList as $ord) {
            if (($ord['status'] ?? '') !== 'Selesai') {
                $pesananAktif++;
            }
            $totalOmzet += (int) ($ord['totalTagihan'] ?? 0);
        }

        return view('admin.dashboard', [
            'totalProduk' => count($produkList),
            'totalPesanan' => count($pesananList),
            'pesananAktif' => $pesananAktif,
            'totalOmzet' => $totalOmzet,
            'pesananTerbaru' => array_slice($pesananList, 0, 5),
        ]);
    }

    /* UC-08: Kelola Pesanan */
    public function pesanan(Request $request)
    {
        $allOrders = $this->bacaPesanan();
        $statusFilter = $request->query('status', 'Semua');

        $orders = ($statusFilter === 'Semua')
            ? $allOrders
            : array_values(array_filter($allOrders, fn($o) => $o['status'] === $statusFilter));

        return view('admin.pesanan', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function updateStatusPesanan(Request $request, $kode)
    {
        $request->validate(['status' => 'required|string']);

        $orders = $this->bacaPesanan();
        foreach ($orders as &$ord) {
            if (strtoupper($ord['kodePesanan']) === strtoupper($kode)) {
                $ord['status'] = $request->status;
                break;
            }
        }
        unset($ord);

        $this->simpanPesanan($orders);

        return back()->with('success', "Status pesanan {$kode} berhasil diubah menjadi \"{$request->status}\".");
    }

    public function hapusPesanan($kode)
    {
        $orders = $this->bacaPesanan();
        $filtered = array_filter($orders, fn($o) => strtoupper($o['kodePesanan']) !== strtoupper($kode));
        $this->simpanPesanan($filtered);

        return back()->with('success', "Pesanan {$kode} berhasil dihapus.");
    }

    /* UC-07: Kelola Data Produk (CRUD JSON) */
    public function produk()
    {
        return view('admin.produk', [
            'produkList' => $this->bacaProduk(),
        ]);
    }

    public function tambahProduk(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'kategori' => 'required|string',
            'harga' => 'required|numeric',
            'ukuran' => 'required|string',
            'estimasi' => 'required|string',
            'stok' => 'required|string',
            'gambar' => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        $produkList = $this->bacaProduk();

        $maxNum = 0;
        foreach ($produkList as $p) {
            if (preg_match('/^PRD-(\d+)$/i', $p['id'], $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }
        $newId = 'PRD-' . str_pad($maxNum + 1, 3, '0', STR_PAD_LEFT);

        $produkList[] = [
            'id' => $newId,
            'nama' => trim($request->nama),
            'kategori' => trim($request->kategori),
            'harga' => (int) $request->harga,
            'ukuran' => trim($request->ukuran),
            'estimasi' => trim($request->estimasi),
            'stok' => trim($request->stok),
            'deskripsi' => trim($request->deskripsi),
            'gambar' => trim($request->gambar),
            'varian' => $request->has('pakai_varian') ? $this->defaultVarianPapan() : null,
        ];

        $this->simpanProduk($produkList);

        return back()->with('success', "Produk baru ({$newId}) berhasil ditambahkan ke data/produk.json.");
    }

    public function updateProduk(Request $request, $id)
    {
        $produkList = $this->bacaProduk();

        foreach ($produkList as &$p) {
            if ($p['id'] === $id) {
                $p['nama'] = trim($request->nama);
                $p['kategori'] = trim($request->kategori);
                $p['harga'] = (int) $request->harga;
                $p['ukuran'] = trim($request->ukuran);
                $p['estimasi'] = trim($request->estimasi);
                $p['stok'] = trim($request->stok);
                $p['gambar'] = trim($request->gambar);
                $p['deskripsi'] = trim($request->deskripsi);
                $p['varian'] = $request->has('pakai_varian') ? $this->defaultVarianPapan() : null;
                break;
            }
        }
        unset($p);

        $this->simpanProduk($produkList);

        return back()->with('success', "Data produk {$id} berhasil diperbarui.");
    }

    public function hapusProduk($id)
    {
        $produkList = $this->bacaProduk();
        $filtered = array_filter($produkList, fn($p) => $p['id'] !== $id);
        $this->simpanProduk($filtered);

        return back()->with('success', "Produk {$id} berhasil dihapus.");
    }
}