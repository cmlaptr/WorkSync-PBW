<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Daftar Tugas - WorkSync') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?= $this->include('layout/navbar') ?>

<?php $role = session()->get('nama_role'); ?>

<!-- HEADER HALAMAN & TOMBOL TAMBAH -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <?php if ($role === 'Penanggung Jawab' && ! empty($divisiPJ)): ?>
            <span class="ws-badge ws-badge-purple px-3 py-2">
                <i class="bi bi-building"></i> Divisi: <strong><?= esc($divisiPJ['nama_divisi']) ?></strong>
            </span>
        <?php endif; ?>
        <span class="ws-badge ws-badge-blue px-3 py-2">
            Total: <strong><?= count($tugas ?? []) ?></strong> Tugas
        </span>
    </div>

    <?php if ($role === 'Penanggung Jawab'): ?>
        <a href="<?= site_url('tugas/create') ?>" class="btn rounded-pill px-4 py-2 text-white fw-semibold shadow-sm"
           style="background: linear-gradient(135deg, #8B6EFF 0%, #4B74FF 100%); border: none;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tugas Baru
        </a>
    <?php endif; ?>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success border-0 rounded-4 shadow-sm py-3 px-4 mb-4">
        <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger border-0 rounded-4 shadow-sm py-3 px-4 mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<!-- KARTU TABEL DAFTAR TUGAS -->
<div class="ws-card">
    <div class="ws-card-header">
        <div>
            <h2 class="ws-card-title">
                <?= $role === 'Admin' ? 'Monitoring Tugas Lintas Divisi' : ($role === 'Penanggung Jawab' ? 'Kelola Tugas Divisi' : 'Daftar & Tracking Tugas Saya') ?>
            </h2>
            <small class="text-muted">Pantau status pengerjaan, tenggat waktu, dan detail pengumpulan</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="ws-table">
            <thead>
                <tr>
                    <th style="width: 45px;">#</th>
                    <th>Divisi</th>
                    <th>Judul & Kategori</th>
                    <th>Pelaksana</th>
                    <th>Penanggung Jawab</th>
                    <th>Deadline</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tugas)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-folder2-open fs-2 d-block mb-2 opacity-50"></i>
                            Belum ada data tugas.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    $avatarColors = ['#9874FF', '#6A98FF', '#FFB547', '#FF71C1'];
                    foreach ($tugas as $i => $row):
                        $bgColor   = $avatarColors[$i % count($avatarColors)];
                        $pelaksana = $row['nama_pelaksana'] ?? '-';
                        $initPel   = strtoupper(substr($pelaksana, 0, 2));

                        $prioClass = match (strtolower($row['prioritas'])) {
                            'tinggi' => 'ws-badge-pink',
                            'sedang' => 'ws-badge-amber',
                            default  => 'ws-badge-blue',
                        };

                        $statusClass = match ($row['status']) {
                            'selesai'         => 'ws-badge-green',
                            'revisi'          => 'ws-badge-red',
                            'menunggu_review' => 'ws-badge-purple',
                            'proses'          => 'ws-badge-amber',
                            default           => 'ws-badge-gray',
                        };
                    ?>
                        <tr>
                            <td class="text-muted fw-semibold"><?= $i + 1 ?></td>
                            <td>
                                <span class="ws-badge ws-badge-purple">
                                    <?= esc($row['nama_divisi'] ?? 'Umum') ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= site_url('tugas/detail/' . $row['id_tugas']) ?>" class="fw-bold text-dark text-decoration-none d-block">
                                    <?= esc($row['judul']) ?>
                                </a>
                                <?php if (! empty($row['nama_kategori'])): ?>
                                    <span class="text-muted small"><i class="bi bi-tag me-1"></i><?= esc($row['nama_kategori']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="ws-pill-initial" style="background: <?= $bgColor ?>;"><?= esc($initPel) ?></span>
                                    <span class="fw-medium"><?= esc($pelaksana) ?></span>
                                </div>
                            </td>
                            <td class="text-secondary small fw-medium"><?= esc($row['nama_penanggung_jawab'] ?? '-') ?></td>
                            <td class="text-nowrap">
                                <span class="small fw-semibold text-secondary">
                                    <i class="bi bi-calendar-event me-1"></i><?= date('d M Y', strtotime($row['deadline'])) ?>
                                </span>
                            </td>
                            <td>
                                <span class="ws-badge <?= $prioClass ?>">
                                    <span class="ws-badge-dot"></span><?= esc(ucfirst($row['prioritas'])) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($role === 'Penanggung Jawab' && (int) session()->get('id_user') === (int) $row['id_penanggung_jawab']): ?>
                                    <form action="<?= site_url('tugas/update-status/' . $row['id_tugas']) ?>" method="post" class="d-flex align-items-center gap-1">
                                        <?= csrf_field() ?>
                                        <select name="status" class="form-select form-select-sm rounded-pill border-secondary-subtle" style="width: 145px; font-size: 12px;">
                                            <option value="belum" <?= $row['status'] === 'belum' ? 'selected' : '' ?>>Belum</option>
                                            <option value="proses" <?= $row['status'] === 'proses' ? 'selected' : '' ?>>Proses</option>
                                            <option value="menunggu_review" <?= $row['status'] === 'menunggu_review' ? 'selected' : '' ?>>Menunggu Review</option>
                                            <option value="revisi" <?= $row['status'] === 'revisi' ? 'selected' : '' ?>>Revisi</option>
                                            <option value="selesai" <?= $row['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-light border rounded-circle" title="Simpan Status">
                                            <i class="bi bi-check2 text-primary"></i>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="ws-badge <?= $statusClass ?>">
                                        <?= esc(str_replace('_', ' ', ucfirst($row['status']))) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="<?= site_url('tugas/detail/' . $row['id_tugas']) ?>"
                                       class="btn btn-sm rounded-pill px-3 fw-semibold"
                                       style="background: #EEF3FF; color: #4B74FF;">
                                        <?= $role === 'Anggota' ? 'Kerjakan' : 'Detail' ?>
                                    </a>

                                    <?php if ($role === 'Penanggung Jawab' && (int) session()->get('id_user') === (int) $row['id_penanggung_jawab']): ?>
                                        <a href="<?= site_url('tugas/edit/' . $row['id_tugas']) ?>"
                                           class="btn btn-sm btn-light border rounded-circle" title="Edit Tugas">
                                            <i class="bi bi-pencil text-warning"></i>
                                        </a>
                                        <form action="<?= site_url('tugas/delete/' . $row['id_tugas']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus tugas ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-light border rounded-circle" title="Hapus Tugas">
                                                <i class="bi bi-trash text-danger"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

    </main>
</div>
</body>
</html>