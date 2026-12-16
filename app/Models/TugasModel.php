<?php

namespace App\Models;

use CodeIgniter\Model;

class TugasModel extends Model
{
    protected $table            = 'tugas';
    protected $primaryKey       = 'id_tugas';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'judul',
        'deskripsi',
        'id_kategori',
        'id_pembuat',
        'id_pelaksana',
        'id_penanggung_jawab',
        'id_divisi',
        'deadline',
        'prioritas',
        'status',
    ];

    protected $validationRules = [
        'judul'               => 'required|min_length[3]|max_length[150]',
        'id_kategori'         => 'permit_empty|integer',
        'id_pelaksana'        => 'required|integer',
        'id_penanggung_jawab' => 'required|integer|differs[id_pelaksana]',
        'deadline'            => 'required|valid_date[Y-m-d]',
        'prioritas'           => 'required|in_list[rendah,sedang,tinggi]',
        'status'              => 'permit_empty|in_list[belum,proses,menunggu_review,revisi,selesai]',
    ];

    protected $validationMessages = [
        'id_penanggung_jawab' => [
            'differs' => 'Penanggung jawab (Pemeriksa) harus berbeda orang dengan Pelaksana tugas.',
        ],
    ];

    public function getTugasLengkap(?int $idUser = null, string $role = 'Anggota'): array
    {
        $builder = $this->select('tugas.*, kategori.nama_kategori, divisi.nama_divisi,
                                pelaksana.nama AS nama_pelaksana,
                                pj.nama AS nama_penanggung_jawab')
            ->join('kategori', 'kategori.id_kategori = tugas.id_kategori', 'left')
            ->join('divisi', 'divisi.id_divisi = tugas.id_divisi', 'left')
            ->join('users pelaksana', 'pelaksana.id_user = tugas.id_pelaksana', 'left')
            ->join('users pj', 'pj.id_user = tugas.id_penanggung_jawab', 'left')
            ->orderBy('tugas.deadline', 'ASC');

        if ($role === 'Penanggung Jawab' && $idUser !== null) {
            $builder->where('tugas.id_penanggung_jawab', $idUser);
        } elseif ($role === 'Anggota' && $idUser !== null) {
            $builder->where('tugas.id_pelaksana', $idUser);
        }
        // Admin melihat semua tugas lintas divisi (mode pantau)

        return $builder->findAll();
    }

    public function getDetailTugas(int $idTugas): ?array
    {
        return $this->select('tugas.*, kategori.nama_kategori, divisi.nama_divisi,
                              pembuat.nama AS nama_pembuat,
                              pelaksana.nama AS nama_pelaksana,
                              pj.nama AS nama_penanggung_jawab')
            ->join('kategori', 'kategori.id_kategori = tugas.id_kategori', 'left')
            ->join('divisi', 'divisi.id_divisi = tugas.id_divisi', 'left')
            ->join('users pembuat', 'pembuat.id_user = tugas.id_pembuat', 'left')
            ->join('users pelaksana', 'pelaksana.id_user = tugas.id_pelaksana', 'left')
            ->join('users pj', 'pj.id_user = tugas.id_penanggung_jawab', 'left')
            ->where('tugas.id_tugas', $idTugas)
            ->first();
    }
    
    public function getStatistikTugas(?int $idUser = null, string $role = 'Anggota'): array
    {
        $all = $this->getTugasLengkap($idUser, $role);
        $today = date('Y-m-d');

        $stats = [
            'total'           => count($all),
            'belum'           => 0,
            'proses'          => 0,
            'menunggu_review' => 0,
            'revisi'          => 0,
            'selesai'         => 0,
            'terlambat'       => 0,
        ];

        foreach ($all as $t) {
            $status = $t['status'];
            if (in_array($status, ['proses', 'menunggu_review', 'revisi'], true)) {
                $stats['proses']++;
            } elseif (isset($stats[$status])) {
                $stats[$status]++;
            }

            if ($status !== 'selesai' && $t['deadline'] < $today) {
                $stats['terlambat']++;
            }
        }

        return $stats;
    }
}