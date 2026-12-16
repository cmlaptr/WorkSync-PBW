<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatStatusModel extends Model
{
    protected $table            = 'riwayat_status';
    protected $primaryKey       = 'id_riwayat';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_tugas',
        'id_user',
        'status_lama',
        'status_baru',
        'tanggal_perubahan',
    ];

    /**
     * Mengambil histori perubahan status untuk 1 tugas tertentu
     */
    public function getRiwayatByTugas(int $idTugas): array
    {
        return $this->select('riwayat_status.*, users.nama AS nama_pengubah')
            ->join('users', 'users.id_user = riwayat_status.id_user', 'left')
            ->where('riwayat_status.id_tugas', $idTugas)
            ->orderBy('riwayat_status.tanggal_perubahan', 'DESC')
            ->findAll();
    }
}