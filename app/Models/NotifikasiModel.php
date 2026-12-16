<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table            = 'notifikasi';
    protected $primaryKey       = 'id_notifikasi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_user',
        'id_tugas',
        'judul',
        'pesan',
        'tipe',
        'is_read',
        'created_at',
    ];

    public function getNotifUser(int $idUser, int $limit = 10): array
    {
        return $this->where('id_user', $idUser)
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }

    public function countUnread(int $idUser): int
    {
        return $this->where('id_user', $idUser)
            ->where('is_read', 0)
            ->countAllResults();
    }
}