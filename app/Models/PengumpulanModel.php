<?php

namespace App\Models;

use CodeIgniter\Model;

class PengumpulanModel extends Model
{
    protected $table            = 'pengumpulan_tugas';
    protected $primaryKey       = 'id_pengumpulan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_tugas',
        'id_user',
        'nama_file',
        'catatan_kerja',
        'feedback_review',
        'status_review',
        'tgl_upload',
        'tgl_review',
    ];

    /**
     * Ambil seluruh riwayat pengumpulan & feedback untuk 1 tugas
     */
    public function getByTugas(int $idTugas): array
    {
        return $this->select('pengumpulan_tugas.*, users.nama AS nama_pengumpul')
            ->join('users', 'users.id_user = pengumpulan_tugas.id_user', 'left')
            ->where('pengumpulan_tugas.id_tugas', $idTugas)
            ->orderBy('pengumpulan_tugas.tgl_upload', 'DESC')
            ->findAll();
    }
}