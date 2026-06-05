<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class UserController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        // Antisipasi jika user belum login / session habis
        if (!$userId) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil data dengan menjadikan tabel pembayaran atau tabel utama pesanan saling terikat
        $pesanan = $db->table('pesanan')
            ->select('
                pesanan.id AS pesanan_id,
                pesanan.status_pesanan,
                pembayaran.id AS pembayaran_id,
                pembayaran.status_pembayaran,
                pembayaran.metode_pembayaran,
                pembayaran.jumlah_bayar,
                pembayaran.ongkir,
                pembayaran.bukti_pembayaran,
                pembayaran.tanggal_bayar,
                produk.nama_produk,
                produk.gambar,
                detail_pesanan.jumlah
            ')
            ->join('detail_pesanan', 'detail_pesanan.pesanan_id = pesanan.id')
            ->join('produk', 'produk.id = detail_pesanan.produk_id')
            ->join('pembayaran', 'pembayaran.pesanan_id = pesanan.id', 'left') 
            ->where('pesanan.user_id', $userId)
            ->orderBy('pesanan.id', 'DESC')
            ->get()
            ->getResultArray();

//             echo "User ID yang aktif di session: " . session()->get('user_id') . "<br>";
// dd($pesanan);

        $belumBayar = [];
        $dipacking  = [];
        $dikirim    = [];
        $selesai    = [];

        foreach ($pesanan as $item) {
            // Bersihkan string status untuk menghindari salah deteksi karakter huruf besar/kecil
            $statusPembayaran = trim(strtolower($item['status_pembayaran'] ?? 'pending'));
            $statusPesanan    = trim(strtolower($item['status_pesanan'] ?? 'pending'));

            // Menggunakan pesanan_id sebagai pengelompok agar item yang se-invoice tidak duplikat di view
            $invoiceKey = $item['pesanan_id'];

            // --- 1. SELEKSI KATEGORI: BELUM BAYAR ---
            if ($statusPembayaran == 'pending' || $statusPembayaran == 'belum_bayar') {
                if (!isset($belumBayar[$invoiceKey])) {
                    $belumBayar[$invoiceKey] = $item; // Simpan data induk (termasuk data pembayaran)
                }
                // Masukkan semua produk yang dibeli dalam invoice ini ke sub-array produk_list
                $belumBayar[$invoiceKey]['produk_list'][] = $item;
            } 
            
            // --- 2. SELEKSI KATEGORI: DIPACKING ---
            elseif (($statusPembayaran == 'success' || $statusPembayaran == 'terbayar') && ($statusPesanan == 'dipacking' || $statusPesanan == 'proses')) {
                if (!isset($dipacking[$invoiceKey])) {
                    $dipacking[$invoiceKey] = $item;
                }
                $dipacking[$invoiceKey]['produk_list'][] = $item;
            } 
            
            // --- 3. SELEKSI KATEGORI: DIKIRIM ---
            elseif (($statusPembayaran == 'success' || $statusPembayaran == 'terbayar') && $statusPesanan == 'dikirim') {
                if (!isset($dikirim[$invoiceKey])) {
                    $dikirim[$invoiceKey] = $item;
                }
                $dikirim[$invoiceKey]['produk_list'][] = $item;
            } 
            
            // --- 4. SELEKSI KATEGORI: SELESAI ---
            elseif ($statusPesanan == 'selesai' || $statusPesanan == 'success') {
                if (!isset($selesai[$invoiceKey])) {
                    $selesai[$invoiceKey] = $item;
                }
                $selesai[$invoiceKey]['produk_list'][] = $item;
            }
        }

        // Kirimkan data yang sudah rapi ke view profile
        return view('profile', [
            'belumBayar' => $belumBayar,
            'dipacking'  => $dipacking,
            'dikirim'    => $dikirim,
            'selesai'    => $selesai
        ]);
    }
}