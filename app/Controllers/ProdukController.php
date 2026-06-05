<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\KategoriModel;


class ProdukController extends BaseController
{
    

    public function store()
    {
        $gambar = $this->request->getFile('gambar');
        $namaGambar = null;
        if ($gambar && $gambar->isValid()) {
            $namaGambar = $gambar->getRandomName();
            $gambar->move('uploads/produk', $namaGambar);
        }
        $produkModel = new ProdukModel();
        $produkModel->save([
            'nama_produk'  => $this->request->getPost('nama_produk'),
            'harga'        => $this->request->getPost('harga'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'spesifikasi'  => $this->request->getPost('spesifikasi'),
            'gambar'       => $namaGambar,
            'stok'         => $this->request->getPost('stok'),
            'kategori_id'  => $this->request->getPost('kategori_id')
        ]);
        return redirect()->back()
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function update($id)
    {
        $produkModel = new ProdukModel();
        $produk = $produkModel->find($id);
        $gambar = $this->request->getFile('gambar');
        $namaGambar = $produk['gambar'];
        if ($gambar && $gambar->isValid()) {
            $namaGambar = $gambar->getRandomName();
            $gambar->move('uploads/produk', $namaGambar);
        }
        $produkModel->update($id, [
            'nama_produk'  => $this->request->getPost('nama_produk'),
            'harga'        => $this->request->getPost('harga'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'spesifikasi'  => $this->request->getPost('spesifikasi'),
            'gambar'       => $namaGambar,
            'stok'         => $this->request->getPost('stok'),
            'kategori_id'  => $this->request->getPost('kategori_id')
        ]);
        return redirect()->back()
            ->with('success', 'Produk berhasil diupdate');
    }

    public function delete($id)
    {
        $produkModel = new ProdukModel();
        $produk = $produkModel->find($id);
        if ($produk['gambar']) {
            $path = 'uploads/produk/' . $produk['gambar'];
            if (file_exists($path)) {
                unlink($path);
            }
        }
        $produkModel->delete($id);
        return redirect()->back()
            ->with('success', 'Produk berhasil dihapus');
    }
}