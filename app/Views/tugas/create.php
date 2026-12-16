<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Tambah Tugas - WorkSync') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .ws-form-control, .ws-form-select {
            border-radius: 12px;
            padding: 10px 14px;
            border: 1.5px solid #E6EAF4;
            background-color: #F9FAFD;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        .ws-form-control:focus, .ws-form-select:focus {
            background-color: #FFFFFF;
            border-color: var(--ws-primary);
            box-shadow: 0 0 0 4px rgba(75, 116, 255, 0.12);
        }
    </style>
</head>
<body>
<?= $this->include('layout/navbar') ?>

<div style="max-width: 820px;">
    <!-- BAR NAVIGASI ATAS FORM -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <a href="<?= site_url('tugas') ?>" class="btn btn-sm bg-white border rounded-pill px-3 py-2 fw-semibold text-secondary shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Tugas
        </a>

        <?php if (! empty($divisi)): ?>
            <span class="ws-badge ws-badge-purple px-3 py-2">
                <i class="bi bi-building"></i> Divisi: <strong><?= esc($divisi['nama_divisi']) ?></strong>
            </span>
        <?php endif; ?>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger border-0 rounded-4 shadow-sm py-3 px-4 mb-4">
            <div class="fw-bold small mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali isian berikut:</div>
            <ul class="mb-0 small">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- KARTU FORM TAMBAH TUGAS -->
    <div class="ws-card">
        <div class="ws-card-header pb-3 border-bottom">
            <div class="d-flex align-items-center gap-3">
                <div class="ws-stat-icon text-white" style="background: linear-gradient(135deg, #8B6EFF 0%, #6A98FF 100%); width: 42px; height: 42px;">
                    <i class="bi bi-plus-circle-fill"></i>
                </div>
                <div>
                    <h2 class="ws-card-title">Buat & Tugaskan Pekerjaan Baru</h2>
                    <small class="text-muted">Isi detail tugas dan pilih anggota divisi yang bertanggung jawab mengerjakannya</small>
                </div>
            </div>
        </div>

        <form action="<?= site_url('tugas/store') ?>" method="post" class="mt-3">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Judul Tugas <span class="text-danger">*</span></label>
                <input type="text" name="judul" class="form-control ws-form-control" value="<?= old('judul') ?>" placeholder="Contoh: Desain Wireframe Halaman Utama" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Deskripsi / Instruksi Pengerjaan</label>
                <textarea name="deskripsi" rows="3" class="form-control ws-form-control" placeholder="Tuliskan detail instruksi, referensi, atau kriteria penyelesaian tugas..."><?= old('deskripsi') ?></textarea>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Kategori</label>
                    <select name="id_kategori" class="form-select ws-form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id_kategori'] ?>" <?= old('id_kategori') == $k['id_kategori'] ? 'selected' : '' ?>>
                                <?= esc($k['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Pelaksana (Anggota Divisi) <span class="text-danger">*</span></label>
                    <select name="id_pelaksana" class="form-select ws-form-select" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php foreach ($anggota as $a): ?>
                            <option value="<?= $a['id_user'] ?>" <?= old('id_pelaksana') == $a['id_user'] ? 'selected' : '' ?>>
                                <?= esc($a['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Deadline <span class="text-danger">*</span></label>
                    <input type="date" name="deadline" class="form-control ws-form-control" value="<?= old('deadline') ?>" required>
                </div>
            </div>

            <div class="mb-4" style="max-width: 360px;">
                <label class="form-label small fw-bold text-secondary">Tingkat Prioritas</label>
                <select name="prioritas" class="form-select ws-form-select">
                    <option value="rendah" <?= old('prioritas') === 'rendah' ? 'selected' : '' ?>>Rendah</option>
                    <option value="sedang" <?= old('prioritas', 'sedang') === 'sedang' ? 'selected' : '' ?>>Sedang</option>
                    <option value="tinggi" <?= old('prioritas') === 'tinggi' ? 'selected' : '' ?>>Tinggi</option>
                </select>
            </div>

            <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                <button type="submit" class="btn rounded-pill px-4 py-2 text-white fw-semibold shadow-sm"
                        style="background: linear-gradient(135deg, #8B6EFF 0%, #4B74FF 100%); border: none;">
                    <i class="bi bi-send-check me-1"></i> Simpan & Tugaskan
                </button>
                <a href="<?= site_url('tugas') ?>" class="btn btn-light border rounded-pill px-4 py-2 fw-semibold text-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

    </main>
</div>
</body>
</html>