<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // 1. Isi Nama, Email, dan Password di sini (Password: password123)
        $users = [
            [
                'id_user'  => 1,
                'nama'     => 'Admin WorkSync',
                'email'    => 'admin@worksync.test',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
            ],
            [
                'id_user'  => 2,
                'nama'     => 'Dina Camelia',
                'email'    => 'dina@worksync.test',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        // 2. Relasi ke tabel roles (1 = Admin, 2 = Anggota)
        $userRoles = [
            ['id_user' => 1, 'id_role' => 1],
            ['id_user' => 2, 'id_role' => 2],
        ];
        $this->db->table('user_roles')->insertBatch($userRoles);

        // 3. Insert Kategori Contoh
        $kategori = [
            ['id_kategori' => 1, 'nama_kategori' => 'Pengembangan Sistem'],
            ['id_kategori' => 2, 'nama_kategori' => 'Dokumentasi & Laporan'],
        ];
        $this->db->table('kategori')->insertBatch($kategori);

        // 4. Insert Tugas Contoh
        $tugas = [
            [
                'id_tugas'            => 1,
                'judul'               => 'Membuat Fitur Login & Role Filter',
                'deskripsi'           => 'Implementasi autentikasi pengguna dan pembatasan akses Admin/Anggota.',
                'id_kategori'         => 1,
                'id_pembuat'          => 1,
                'id_penanggung_jawab' => 2,
                'deadline'            => date('Y-m-d', strtotime('+7 days')),
                'prioritas'           => 'tinggi',
                'status'              => 'proses',
            ],
        ];
        $this->db->table('tugas')->insertBatch($tugas);

        // 5. Insert Riwayat Status Awal
        $riwayat = [
            [
                'id_tugas'    => 1,
                'id_user'     => 1,
                'status_lama' => null,
                'status_baru' => 'belum',
            ],
            [
                'id_tugas'    => 1,
                'id_user'     => 2,
                'status_lama' => 'belum',
                'status_baru' => 'proses',
            ],
        ];
        $this->db->table('riwayat_status')->insertBatch($riwayat);
    }
}