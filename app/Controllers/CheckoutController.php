<?php
namespace App\Controllers;
use App\Models\PesananModel;
use App\Models\DetailPesananModel;
use App\Models\PembayaranModel;

class CheckoutController extends BaseController
{
    public function process()
    {
        $session = session();
        $cart = $session->get('cart');
        if (!$cart || count($cart) == 0) {
            return redirect()->back()->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $db = \Config\Database::connect(); 

        // ==========================================
        // 1. AMBIL & BERSIHKAN DATA INPUT FORM
        // ==========================================
        $nama             = trim($this->request->getPost('nama'));
        $nomorHp          = trim($this->request->getPost('nomor_hp'));
        $alamat           = trim($this->request->getPost('alamat'));
        $ongkir           = (int)$this->request->getPost('ongkir');
        $metodePembayaran = $this->request->getPost('metode_pembayaran');

        // ==========================================
        // 2. KALKULASI TOTAL NILAI BELANJA
        // ==========================================
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['harga'] * $item['qty']);
        }
        $ppn        = $subtotal * 0.02;
        $grandTotal = $subtotal + $ppn + $ongkir;

        // ==========================================
        // 3. SIMPAN DATA UTAMA KE TABEL PESANAN
        // ==========================================
        $pesananModel = new PesananModel();
        $pesananData = [
            'user_id'           => session()->get('user_id') ?? null, 
            'nama_penerima'     => $nama, 
            'total_harga'       => $grandTotal,
            'status_pesanan'    => 'pending',
            'alamat_pengiriman' => $alamat,
            'nomor_hp'          => $nomorHp
        ];
        $pesananModel->insert($pesananData);
        $pesananId = $pesananModel->insertID(); 

        // ==========================================
        // 4. SIMPAN DATA RINCIAN & POTONG STOK PRODUK
        // ==========================================
        $detailModel = new DetailPesananModel();
        foreach ($cart as $item) {
            // A. Masukkan data ke detail pesanan
            $detailModel->insert([
                'pesanan_id'       => $pesananId,
                'produk_id'        => $item['id'],
                'jumlah'           => $item['qty'],
                'harga_saat_beli'  => $item['harga'],
                'subtotal'         => ($item['harga'] * $item['qty'])
            ]);

            // B. Ambil data produk saat ini untuk mengecek apakah stoknya NULL
            $currentProduct = $db->table('produk')->where('id', $item['id'])->get()->getRowArray();
            
            if ($currentProduct) {
                // Jika di database statusnya NULL, kita paksa ubah dulu menjadi 0 agar bisa dikurangi
                if ($currentProduct['stok'] === null) {
                    $db->table('produk')->where('id', $item['id'])->update(['stok' => 0]);
                }
                
                // POTONG STOK OTOMATIS
                $db->table('produk')
                ->where('id', $item['id'])
                ->decrement('stok', $item['qty']); 
            }
        }

        // ==========================================
        // 5. SIMPAN DATA TRANSAKSI KE TABEL PEMBAYARAN
        // ==========================================
        $pembayaranModel = new PembayaranModel();
        $pembayaranData = [
            'pesanan_id'        => $pesananId,
            'metode_pembayaran' => $metodePembayaran,
            'jumlah_bayar'      => $grandTotal,
            'ongkir'            => $ongkir,
            'status_pembayaran' => 'belum_bayar',
            'tanggal_bayar'     => date('Y-m-d H:i:s')
        ];
        $pembayaranModel->insert($pembayaranData);

        // ==========================================
        // 6. BERSIHKAN KERANJANG & REDIRECT KE INVOICE
        // ==========================================
        $session->remove('cart');
        return redirect()->to('/invoice/' . $pesananId)->with('success', 'Pesanan berhasil dibuat!');
    }

    public function invoice($id)
    {
        $db = \Config\Database::connect();
        // 1. Ambil Data Pesanan Utama
        $pesanan = $db->table('pesanan')
                    ->where('id', $id)
                    ->get()
                    ->getRowArray();
        if (!$pesanan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Maaf, lembar invoice tidak ditemukan.");
        }
        // 2. Ambil List Item Kamar Belanja
        $detail = $db->table('detail_pesanan')
                    ->select('detail_pesanan.*, produk.nama_produk, produk.gambar')
                    ->join('produk', 'produk.id = detail_pesanan.produk_id')
                    ->where('pesanan_id', $id)
                    ->get()
                    ->getResultArray();
        // 3. Ambil Data Informasi Pembayaran Bank Rekening
        $pembayaran = $db->table('pembayaran')
                        ->where('pesanan_id', $id)
                        ->get()
                        ->getRowArray();
        return view('invoice', [
            'pesanan'       => $pesanan,
            'detailPesanan' => $detail,
            'pembayaran'    => $pembayaran
        ]);
    }
}