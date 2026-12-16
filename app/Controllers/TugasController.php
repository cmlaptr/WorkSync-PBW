<?php

namespace App\Controllers;

use App\Models\DivisiModel;
use App\Models\KategoriModel;
use App\Models\NotifikasiModel;
use App\Models\PengumpulanModel;
use App\Models\RiwayatStatusModel;
use App\Models\TugasModel;
use App\Models\UserModel;

class TugasController extends BaseController
{
    protected TugasModel $tugasModel;
    protected RiwayatStatusModel $riwayatModel;
    protected PengumpulanModel $pengumpulanModel;
    protected DivisiModel $divisiModel;
    protected NotifikasiModel $notifModel;

    public function __construct()
    {
        $this->tugasModel       = new TugasModel();
        $this->riwayatModel     = new RiwayatStatusModel();$this->pengumpulanModel = new PengumpulanModel();
        $this->divisiModel      = new DivisiModel();$this->notifModel       = new NotifikasiModel();
    }

    public function index()
    {
        $idUser = (int) session()->get('id_user');$role   = (string) session()->get('nama_role');

        $divisiPJ = null;
        if ($role === 'Penanggung Jawab') {$divisiPJ = $this->divisiModel->getDivisiByPJ($idUser);
        }

        return view('tugas/index', [
            'title'    => 'Daftar Tugas',
            'tugas'    => $this->tugasModel->getTugasLengkap($idUser,$role),
            'divisiPJ' => $divisiPJ,
        ]);
    }

    public function detail(int $id)
    {
        $tugas = $this->tugasModel->getDetailTugas($id);
        if (! $tugas) {
            return redirect()->to('/tugas')->with('error', 'Tugas tidak ditemukan.');
        }

        $idUser = (int) session()->get('id_user');$role   = (string) session()->get('nama_role');

        $isPelaksana = ($idUser === (int) $tugas['id_pelaksana']);$isReviewer  = ($idUser === (int)$tugas['id_penanggung_jawab']);
        $isAdmin     = ($role === 'Admin');

        if (! $isAdmin && ! $isPelaksana && !$isReviewer) {
            return redirect()->to('/tugas')->with('error', 'Anda tidak memiliki akses ke tugas ini.');
        }

        return view('tugas/detail', [
            'title'       => 'Detail Tugas',
            'tugas'       => $tugas,
            'riwayat'     => $this->riwayatModel->getRiwayatByTugas($id),
            'pengumpulan' => $this->pengumpulanModel->getByTugas($id),
            'isPelaksana' => $isPelaksana,
            'isReviewer'  => $isReviewer,
            'isAdmin'     => $isAdmin,
        ]);
    }

    /**
     * KHUSUS PENANGGUNG JAWAB: Form buat tugas otomatis sesuai divisinya
     */
    public function create()
    {
        $idUser = (int) session()->get('id_user');$divisi = $this->divisiModel->getDivisiByPJ($idUser);

        if (! $divisi) {
            return redirect()->to('/tugas')->with('error', 'Akun Anda belum ditetapkan sebagai Penanggung Jawab di divisi manapun. Hubungi Admin.');
        }

        return view('tugas/create', [
            'title'    => 'Tambah Tugas Divisi',
            'divisi'   => $divisi,
            'kategori' => (new KategoriModel())->getByDivisi((int) $divisi['id_divisi']),
            'anggota'  => (new UserModel())->getAnggotaByDivisi((int) $divisi['id_divisi']),
        ]);
    }

    public function store()
    {
        $idUser = (int) session()->get('id_user');$divisi = $this->divisiModel->getDivisiByPJ($idUser);

        if (! $divisi) {
            return redirect()->to('/tugas')->with('error', 'Anda tidak memiliki divisi aktif.');
        }

        $data = [
            'judul'               => $this->request->getPost('judul'),
            'deskripsi'           => $this->request->getPost('deskripsi'),
            'id_kategori'         => $this->request->getPost('id_kategori') ?: null,
            'id_divisi'           => $divisi['id_divisi'],
            'id_pembuat'          => $idUser,
            'id_pelaksana'        => $this->request->getPost('id_pelaksana'),
            'id_penanggung_jawab' => $idUser,
            'deadline'            => $this->request->getPost('deadline'),
            'prioritas'           => $this->request->getPost('prioritas'),
            'status'              => 'belum',
        ];

        if (! $this->tugasModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->tugasModel->errors());
        }

        $idTugasBaru = (int)$this->tugasModel->getInsertID();

        $this->riwayatModel->insert([
            'id_tugas'          => $idTugasBaru,
            'id_user'           => $idUser,
            'status_lama'       => null,
            'status_baru'       => 'belum',
            'tanggal_perubahan' => date('Y-m-d H:i:s'),
        ]);

        // Kirim notifikasi tugas baru ke Anggota pelaksana
        $this->notifModel->insert([
            'id_user'  => $data['id_pelaksana'],
            'id_tugas' => $idTugasBaru,
            'judul'    => 'Tugas Baru (' . $divisi['nama_divisi'] . ')',
            'pesan'    => 'Anda ditugaskan mengerjakan: "' . $data['judul'] . '" (Deadline: ' . $data['deadline'] . ').',
            'tipe'     => 'info',
        ]);

        return redirect()->to('/tugas')->with('success', 'Tugas berhasil dibuat dan notifikasi dikirim ke anggota.');
    }

    public function edit(int $id)
    {
        $idUser = (int) session()->get('id_user');$tugas  = $this->tugasModel->find($id);

        if (! $tugas || (int) $tugas['id_penanggung_jawab'] !==$idUser) {
            return redirect()->to('/tugas')->with('error', 'Tugas tidak ditemukan atau bukan wewenang divisi Anda.');
        }

        $divisi = $this->divisiModel->find($tugas['id_divisi']);

        return view('tugas/edit', [
            'title'    => 'Edit Tugas',
            'tugas'    => $tugas,
            'divisi'   => $divisi,
            'kategori' => (new KategoriModel())->getByDivisi((int) $tugas['id_divisi']),
            'anggota'  => (new UserModel())->getAnggotaByDivisi((int) $tugas['id_divisi']),
        ]);
    }

    public function update(int $id)
    {
        $idUser    = (int) session()->get('id_user');$tugasLama = $this->tugasModel->find($id);

        if (! $tugasLama || (int) $tugasLama['id_penanggung_jawab'] !==$idUser) {
            return redirect()->to('/tugas')->with('error', 'Akses ditolak.');
        }

        $data = [
            'judul'               => $this->request->getPost('judul'),
            'deskripsi'           => $this->request->getPost('deskripsi'),
            'id_kategori'         => $this->request->getPost('id_kategori') ?: null,
            'id_pelaksana'        => $this->request->getPost('id_pelaksana'),
            'id_penanggung_jawab' => $idUser,
            'deadline'            => $this->request->getPost('deadline'),
            'prioritas'           => $this->request->getPost('prioritas'),
            'status'              => $this->request->getPost('status'),
        ];

        if (! $this->tugasModel->update($id,$data)) {
            return redirect()->back()->withInput()->with('errors', $this->tugasModel->errors());
        }

        if ($tugasLama['status'] !== $data['status']) {$this->riwayatModel->insert([
                'id_tugas'          => $id,
                'id_user'           => $idUser,
                'status_lama'       => $tugasLama['status'],
                'status_baru'       => $data['status'],
                'tanggal_perubahan' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to('/tugas')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $idUser = (int) session()->get('id_user');$tugas  = $this->tugasModel->find($id);

        if ($tugas && (int) $tugas['id_penanggung_jawab'] ===$idUser) {
            $this->tugasModel->delete($id);
            return redirect()->to('/tugas')->with('success', 'Tugas berhasil dihapus.');
        }

        return redirect()->to('/tugas')->with('error', 'Tidak dapat menghapus tugas ini.');
    }

    /**
     * KHUSUS PENANGGUNG JAWAB: Ubah status tugas secara langsung
     */
    public function updateStatus(int $id)
    {
        $tugas  =$this->tugasModel->find($id);$idUser = (int) session()->get('id_user');

        if (! $tugas || (int) $tugas['id_penanggung_jawab'] !==$idUser) {
            return redirect()->back()->with('error', 'Hanya Penanggung Jawab divisi yang dapat mengubah status tugas.');
        }

        $statusBaru  = (string) $this->request->getPost('status');$validStatus = ['belum', 'proses', 'menunggu_review', 'revisi', 'selesai'];
        if (! in_array($statusBaru,$validStatus, true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        if ($tugas['status'] !==$statusBaru) {
            $this->tugasModel->update($id, ['status' => $statusBaru]);$this->riwayatModel->insert([
                'id_tugas'          => $id,
                'id_user'           => $idUser,
                'status_lama'       => $tugas['status'],
                'status_baru'       => $statusBaru,
                'tanggal_perubahan' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->back()->with('success', 'Status tugas diperbarui.');
    }

    /**
     * KHUSUS ANGGOTA (PELAKSANA): Upload hasil kerja & kirim notif ke PJ
     */
    public function uploadHasil(int $idTugas)
    {
        $tugas  =$this->tugasModel->find($idTugas);$idUser = (int) session()->get('id_user');

        if (! $tugas || $idUser !== (int)$tugas['id_pelaksana']) {
            return redirect()->back()->with('error', 'Hanya Pelaksana tugas yang dapat mengunggah hasil pekerjaan.');
        }

        $rules = [
            'file_tugas' => [
                'rules'  => 'uploaded[file_tugas]|max_size[file_tugas,5120]|ext_in[file_tugas,pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png]',
                'errors' => [
                    'uploaded' => 'File hasil pekerjaan wajib dipilih.',
                    'max_size' => 'Ukuran file maksimal 5 MB.',
                    'ext_in'   => 'Format file harus PDF, Office, ZIP/RAR, atau Gambar.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $uploadPath = FCPATH . 'uploads/tugas';
        if (! is_dir($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        $file     = $this->request->getFile('file_tugas');$namaBaru = $file->getRandomName();$file->move($uploadPath,$namaBaru);

        $this->pengumpulanModel->insert([
            'id_tugas'      => $idTugas,
            'id_user'       => $idUser,
            'nama_file'     => $namaBaru,
            'catatan_kerja' => $this->request->getPost('catatan_kerja'),
            'status_review' => 'menunggu',
            'tgl_upload'    => date('Y-m-d H:i:s'),
        ]);

        if ($tugas['status'] !== 'menunggu_review') {$this->tugasModel->update($idTugas, ['status' => 'menunggu_review']);$this->riwayatModel->insert([
                'id_tugas'          => $idTugas,
                'id_user'           => $idUser,
                'status_lama'       => $tugas['status'],
                'status_baru'       => 'menunggu_review',
                'tanggal_perubahan' => date('Y-m-d H:i:s'),
            ]);
        }

        // Kirim notifikasi ke Penanggung Jawab bahwa hasil sudah dikumpulkan
        $this->notifModel->insert([
            'id_user'  => $tugas['id_penanggung_jawab'],
            'id_tugas' => $idTugas,
            'judul'    => 'Hasil Tugas Dikumpulkan',
            'pesan'    => session()->get('nama') . ' telah mengunggah hasil tugas "' . $tugas['judul'] . '".',
            'tipe'     => 'info',
        ]);

        return redirect()->to('/tugas/detail/' . $idTugas)->with('success', 'Hasil pekerjaan berhasil diunggah dan menunggu pemeriksaan.');
    }

    /**
     * KHUSUS PENANGGUNG JAWAB: Review hasil kerja, beri feedback, & kirim notif Revisi/ACC
     */
    public function reviewHasil(int $idPengumpulan)
    {
        $pengumpulan = $this->pengumpulanModel->find($idPengumpulan);
        if (! $pengumpulan) {
            return redirect()->to('/tugas')->with('error', 'Data pengumpulan tidak ditemukan.');
        }

        $tugas  =$this->tugasModel->find($pengumpulan['id_tugas']);$idUser = (int) session()->get('id_user');

        if ($idUser !== (int)$tugas['id_penanggung_jawab']) {
            return redirect()->back()->with('error', 'Hanya Penanggung Jawab divisi yang dapat memeriksa pekerjaan ini.');
        }

        $keputusan = (string)$this->request->getPost('status_review');
        $feedback  = (string)$this->request->getPost('feedback_review');

        if (! in_array($keputusan, ['revisi', 'disetujui'], true)) {
            return redirect()->back()->with('error', 'Keputusan pemeriksaan tidak valid.');
        }

        $this->pengumpulanModel->update($idPengumpulan, [
            'status_review'   => $keputusan,
            'feedback_review' => $feedback,
            'tgl_review'      => date('Y-m-d H:i:s'),
        ]);

        $isAcc           = ($keputusan === 'disetujui');
        $statusTugasBaru =$isAcc ? 'selesai' : 'revisi';

        if ($tugas['status'] !==$statusTugasBaru) {
            $this->tugasModel->update($tugas['id_tugas'], ['status' => $statusTugasBaru]);$this->riwayatModel->insert([
                'id_tugas'          => $tugas['id_tugas'],
                'id_user'           => $idUser,
                'status_lama'       => $tugas['status'],
                'status_baru'       => $statusTugasBaru,
                'tanggal_perubahan' => date('Y-m-d H:i:s'),
            ]);
        }

        // Kirim notifikasi Revisi atau ACC ke Anggota pelaksana
        $this->notifModel->insert([
            'id_user'  => $tugas['id_pelaksana'],
            'id_tugas' => $tugas['id_tugas'],
            'judul'    => $isAcc ? 'Tugas Disetujui (ACC)' : 'Tugas Perlu Revisi',
            'pesan'    => ($isAcc ? 'Selamat! Tugas "' : 'Perlu perbaikan pada tugas "') . $tugas['judul'] . '". Catatan: ' . $feedback,
            'tipe'     => $isAcc ? 'acc' : 'revisi',
        ]);

        return redirect()->to('/tugas/detail/' . $tugas['id_tugas'])->with('success', 'Hasil pemeriksaan dan notifikasi berhasil dikirim.');
    }
}