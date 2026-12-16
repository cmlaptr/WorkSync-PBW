<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'kategori';
    protected $primaryKey       = 'id_kategori';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_kategori', 'id_divisi'];

    protected $validationRules = [
        'id_kategori'   => 'permit_empty|integer',
        'nama_kategori' => 'required|min_length[3]|max_length[100]|is_unique[kategori.nama_kategori,id_kategori,{id_kategori}]',
        'id_divisi'     => 'required|integer',
    ];

    protected $validationMessages = [
        'nama_kategori' => [
            'required'  => 'Nama kategori wajib diisi.',
            'is_unique' => 'Nama kategori sudah ada.',
        ],
        'id_divisi' => [
            'required' => 'Divisi wajib diisi.',
        ],
    ];

    public function getByDivisi(int $idDivisi): array
    {
        return $this->select('kategori.*, divisi.nama_divisi')
            ->join('divisi', 'divisi.id_divisi = kategori.id_divisi', 'left')
            ->where('kategori.id_divisi', $idDivisi)
            ->orderBy('kategori.nama_kategori', 'ASC')
            ->findAll();
    }
}