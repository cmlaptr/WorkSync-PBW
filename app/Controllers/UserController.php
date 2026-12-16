<?php

namespace App\Controllers;

use App\Models\DivisiModel;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        return view('users/index', [
            'title'  => 'Manajemen Pengguna',
            'users'  => (new UserModel())->getUsersWithRole(),
            'roles'  => $db->table('roles')->get()->getResultArray(),
            'divisi' => (new DivisiModel())->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'id_role'  => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $idDivisi  = $this->request->getPost('id_divisi') ?: null;
        $idRole    = (int) $this->request->getPost('id_role');

        $userModel->insert([
            'nama'      => $this->request->getPost('nama'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'id_divisi' => $idDivisi,
        ]);

        $idUserBaru = (int) $userModel->getInsertID();

        $db = \Config\Database::connect();
        $db->table('user_roles')->insert([
            'id_user' => $idUserBaru,
            'id_role' => $idRole,
        ]);

        // Jika role adalah Penanggung Jawab dan memilih divisi, jadikan ia PJ di divisi tersebut
        if ($idRole === 3 && $idDivisi !== null) {
            (new DivisiModel())->update($idDivisi, ['id_penanggung_jawab' => $idUserBaru]);
        }

        return redirect()->to('/users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function delete(int $id)
    {
        if ($id === (int) session()->get('id_user')) {
            return redirect()->to('/users')->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        (new UserModel())->delete($id);
        return redirect()->to('/users')->with('success', 'Pengguna berhasil dihapus.');
    }
}