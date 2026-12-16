<?php

namespace App\Controllers;

use App\Models\DivisiModel;
use App\Models\KategoriModel;

class KategoriController extends BaseController
{
    public function index()
    {
        $idUser = (int) session()->get('id_user');
        $divisi = (new DivisiModel())->getDivisiByPJ($idUser);

        if (! $divisi) {
            return redirect()->to('/dashboard')->with('error', 'Akun Anda belum ditetapkan sebagai Penanggung Jawab di divisi manapun.');
        }

        return view('kategori/index', [
            'title'    => 'Kategori Tugas Divisi',
            'divisi'   => $divisi,
            'kategori' => (new KategoriModel())->getByDivisi((int) $divisi['id_divisi']),
        ]);
    }

    public function store()
    {
        $idUser = (int) session()->get('id_user');
        $divisi = (new DivisiModel())->getDivisiByPJ($idUser);

        if (! $divisi) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki divisi aktif.');
        }

        $namaKategori = trim((string) $this->request->getPost('nama_kategori'));
        if ($namaKategori === '') {
            return redirect()->back()->with('error', 'Nama kategori wajib diisi.');
        }

        (new KategoriModel())->insert([
            'nama_kategori' => $namaKategori,
            'id_divisi'     => $divisi['id_divisi'],
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil ditambahkan untuk divisi ' . $divisi['nama_divisi'] . '.');
    }

    public function delete(int $id)
    {
        $idUser        = (int) session()->get('id_user');
        $divisi        = (new DivisiModel())->getDivisiByPJ($idUser);
        $kategoriModel = new KategoriModel();
        $kategori      = $kategoriModel->find($id);

        if ($kategori && $divisi && (int) $kategori['id_divisi'] === (int) $divisi['id_divisi']) {
            $kategoriModel->delete($id);
            return redirect()->to('/kategori')->with('success', 'Kategori berhasil dihapus.');
        }

        return redirect()->to('/kategori')->with('error', 'Tidak dapat menghapus kategori divisi lain.');
    }
}