<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\KategoriModel;

class Home extends BaseController
{
    public function index()
    {
        $produkModel = new ProdukModel();
        $kategoriModel = new KategoriModel();

        $data['produk'] = $produkModel
            ->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->orderBy('produk.id', 'DESC')
            ->paginate(16, 'shop'); 

        $data['pager_shop'] = $produkModel->pager;

        $data['kategori'] = $kategoriModel
            ->orderBy('nama_kategori', 'ASC')
            ->findAll();

        return view('home', $data);
    }

    public function tentang(){
        return view('tentang');
    }
}