<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class KategoriController extends BaseController
{
    

    public function store()
    {
        $rules = [
            'nama_kategori' => [
                'rules' => 'required|min_length[3]|max_length[100]|is_unique[kategori.nama_kategori]',
                'errors' => [
                    'required' => 'Nama kategori wajib diisi',
                    'min_length' => 'Minimal 3 karakter',
                    'max_length' => 'Maksimal 100 karakter',
                    'is_unique' => 'Kategori sudah tersedia'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', $this->validator->getError('nama_kategori'));
        }

        $kategoriModel = new KategoriModel();

        $kategoriModel->save([
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);

        return redirect()->back()
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update($id)
    {
        $kategoriModel = new KategoriModel();

        $kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);

        return redirect()->back()
            ->with('success', 'Kategori berhasil diupdate');
    }

    public function delete($id)
    {
        $kategoriModel = new KategoriModel();

        $kategoriModel->delete($id);

        return redirect()->back()
            ->with('success', 'Kategori berhasil dihapus');
    }

}