<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class CartController extends BaseController
{
    public function add()
    {
        $id = $this->request->getPost('produk_id');

        $produkModel = new \App\Models\ProdukModel();

        $produk = $produkModel->find($id);

        if (!$produk)
        {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Produk tidak ditemukan'
            ]);
        }

        $cart = session()->get('cart') ?? [];

        if (isset($cart[$id]))
        {
            $cart[$id]['qty'] += 1;
        }
        else
        {
            $cart[$id] = [
                'id' => $produk['id'],
                'nama_produk' => $produk['nama_produk'],
                'harga' => $produk['harga'],
                'gambar' => $produk['gambar'],
                'qty' => 1
            ];
        }

        session()->set('cart', $cart);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Produk berhasil ditambahkan'
        ]);
    }

    public function getCart()
    {
        return $this->response->setJSON([
            'status' => true,
            'cart' => session()->get('cart') ?? []
        ]);
    }

    public function update()
    {
        $id = $this->request->getPost('id');
        $qty = $this->request->getPost('qty');

        $cart = session()->get('cart') ?? [];

        if (isset($cart[$id]))
        {
            $cart[$id]['qty'] = $qty;

            session()->set('cart', $cart);
        }

        return $this->response->setJSON([
            'status' => true
        ]);
    }

    public function delete()
    {
        $id = $this->request->getPost('id');

        $cart = session()->get('cart') ?? [];

        if (isset($cart[$id]))
        {
            unset($cart[$id]);

            session()->set('cart', $cart);
        }

        return $this->response->setJSON([
            'status' => true
        ]);
    }
}