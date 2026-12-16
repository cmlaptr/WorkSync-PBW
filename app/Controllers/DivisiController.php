<?php

namespace App\Controllers;

use App\Models\DivisiModel;
use App\Models\UserModel;

class DivisiController extends BaseController
{
    public function index()
    {
        $divisiModel = new DivisiModel();
        $userModel   = new UserModel();

        $daftarDivisi = $divisiModel->getDivisiLengkap();
        $semuaUser    = $userModel->getUsersWithRole();

        // Kelompokkan anggota ke masing-masing divisi untuk ditampilkan di kartu/tabel
        foreach ($daftarDivisi as &$d) {
            $d['anggota'] = array_filter($semuaUser, static function ($u) use ($d) {
                return (int) $u['id_divisi'] === (int) $d['id_divisi'] && $u['nama_role'] === 'Anggota';
            });
        }

        // Ambil user dengan role 'Penanggung Jawab' untuk dropdown kepala divisi
        $calonPJ = array_filter($semuaUser, static fn($u) => $u['nama_role'] === 'Penanggung Jawab');
        // Ambil user dengan role 'Anggota' untuk ditambahkan ke divisi
        $calonAnggota = array_filter($semuaUser, static fn($u) => $u['nama_role'] === 'Anggota');

        return view('divisi/index', [
            'title'        => 'Manajemen Divisi',
            'divisi'       => $daftarDivisi,
            'calonPJ'      => $calonPJ,
            'calonAnggota' => $calonAnggota,
        ]);
    }

    public function store()
    {
        $divisiModel = new DivisiModel();
        $userModel   = new UserModel();

        $namaDivisi = (string) $this->request->getPost('nama_divisi');
        $idPj       = $this->request->getPost('id_penanggung_jawab') ?: null;

        if (trim($namaDivisi) === '') {
            return redirect()->back()->with('error', 'Nama divisi wajib diisi.');
        }

        $divisiModel->insert([
            'nama_divisi'         => $namaDivisi,
            'id_penanggung_jawab' => $idPj,
        ]);

        $idDivisiBaru = $divisiModel->getInsertID();
        // Otomatis ikat user Penanggung Jawab ke divisi tersebut
        if ($idPj) {
            $userModel->update($idPj, ['id_divisi' => $idDivisiBaru]);
        }

        return redirect()->to('/divisi')->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function assignAnggota(int $idDivisi)
    {
        $idUser = (int) $this->request->getPost('id_user');
        if ($idUser > 0) {
            (new UserModel())->update($idUser, ['id_divisi' => $idDivisi]);
        }
        return redirect()->to('/divisi')->with('success', 'Anggota berhasil dimasukkan ke divisi.');
    }

    public function delete(int $idDivisi)
    {
        (new DivisiModel())->delete($idDivisi);
        return redirect()->to('/divisi')->with('success', 'Divisi berhasil dihapus.');
    }
}