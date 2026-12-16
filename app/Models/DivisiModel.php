<?php

namespace App\Models;

use CodeIgniter\Model;

class DivisiModel extends Model
{
    protected $table            = 'divisi';
    protected $primaryKey       = 'id_divisi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_divisi', 'id_penanggung_jawab'];

    /**
     * Ambil daftar semua divisi beserta nama Penanggung Jawab & jumlah anggotanya
     */
    public function getDivisiLengkap(): array
    {
        return $this->select('divisi.*, users.nama AS nama_pj, users.email AS email_pj')
            ->join('users', 'users.id_user = divisi.id_penanggung_jawab', 'left')
            ->orderBy('divisi.nama_divisi', 'ASC')
            ->findAll();
    }

    /**
     * Ambil data divisi berdasarkan id_penanggung_jawab yang sedang login
     */
    public function getDivisiByPJ(int $idPj): ?array
    {
        return $this->where('id_penanggung_jawab', $idPj)->first();
    }
}