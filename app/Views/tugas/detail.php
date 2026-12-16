<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Detail Tugas - WorkSync') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .ws-detail-banner {
            background: linear-gradient(135deg, #8B6EFF 0%, #6A98FF 100%);
            border-radius: 18px;
            padding: 24px 26px;
            color: #FFFFFF;
            margin-bottom: 22px;
            box-shadow: 0 10px 26px rgba(106, 152, 255, 0.2);
        }
        .ws-upload-zone {
            border: 1.5px dashed #C7D4F5;
            background: #F8FAFF;
            border-radius: 14px;
            padding: 18px;
            transition: all 0.2s ease;
        }
        .ws-upload-zone:hover {
            border-color: var(--ws-primary);
            background: #F2F6FF;
        }
        .ws-submission-item {
            border: 1px solid var(--ws-border);
            border-radius: 16px;
            padding: 18px 20px;
            background: #FFFFFF;
            margin-bottom: 16px;
            transition: box-shadow 0.2s ease;
        }
        .ws-submission-item:hover {
            box-shadow: 0 8px 22px rgba(30, 36, 56, 0.05);
        }
        /* Timeline Riwayat Status Vertikal ala Referensi */
        .ws-timeline {
            position: relative;
            padding-left: 24px;
            margin: 0;
            list-style: none;
        }
        .ws-timeline::before {
            content: "";
            position: absolute;
            left: 7px;
            top: 6px;
            bottom: 6px;
            width: 2px;
            background: #E2E8F5;
        }
        .ws-timeline-item {
            position: relative;
            padding-bottom: 18px;
        }
        .ws-timeline-item:last-child {
            padding-bottom: 0;
        }
        .ws-timeline-dot {
            position: absolute;
            left: -24px;
            top: 4px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 3px solid var(--ws-primary);
        }
        .ws-meta-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 11px 0;
            border-bottom: 1px solid #F2F4F9;
            font-size: 13.5px;
        }
        .ws-meta-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
    </style>
</head>
<body>
<?= $this->include('layout/navbar') ?>

<!-- TOMBOL KEMBALI & NOTIFIKASI FLASH -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="<?= site_url('tugas') ?>" class="btn btn-sm btn-white bg-white border rounded-pill px-3 py-2 fw-semibold text-secondary shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Tugas
    </a>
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
<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger border-0 rounded-4 shadow-sm py-3 px-4 mb-4">
        <ul class="mb-0 small">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- KOLOM KIRI: INSTRUKSI, UPLOAD & HASIL PENGUMPULAN -->
    <div class="col-lg-8">
        <!-- 1. BANNER JUDUL & INSTRUKSI TUGAS -->
        <div class="ws-detail-banner">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge rounded-pill px-3 py-1" style="background: rgba(255,255,255,0.22); font-weight: 600;">
                    <i class="bi bi-building me-1"></i> Divisi <?= esc($tugas['nama_divisi'] ?? 'Umum') ?>
                </span>
                <?php if (! empty($tugas['nama_kategori'])): ?>
                    <span class="badge rounded-pill px-3 py-1" style="background: rgba(255,255,255,0.16); font-weight: 500;">
                        <i class="bi bi-tag me-1"></i> <?= esc($tugas['nama_kategori']) ?>
                    </span>
                <?php endif; ?>
            </div>
            <h3 class="fw-bold mb-1" style="letter-spacing: -0.4px;"><?= esc($tugas['judul']) ?></h3>
            <div class="small opacity-90">
                <i class="bi bi-calendar-event me-1"></i> Tenggat: <strong><?= date('d M Y', strtotime($tugas['deadline'])) ?></strong>
            </div>
        </div>

        <div class="ws-card mb-4">
            <div class="ws-card-header mb-2">
                <h2 class="ws-card-title"><i class="bi bi-file-text text-primary me-2"></i>Deskripsi & Instruksi Pengerjaan</h2>
            </div>
            <div class="text-secondary" style="font-size: 14.5px; line-height: 1.7;">
                <?= nl2br(esc($tugas['deskripsi'] ?? 'Tidak ada catatan instruksi tambahan.')) ?>
            </div>
        </div>

        <!-- 2. FORM UPLOAD HASIL KERJA (ANGGOTA PELAKSANA) -->
        <?php if ($isPelaksana && $tugas['status'] !== 'selesai'): ?>
            <div class="ws-card mb-4" style="border-color: #D5E1FF;">
                <div class="ws-card-header">
                    <div>
                        <h2 class="ws-card-title text-primary">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i>
                            <?= $tugas['status'] === 'revisi' ? 'Kumpulkan Perbaikan (Revisi)' : 'Kumpulkan Hasil Pekerjaan' ?>
                        </h2>
                        <small class="text-muted">Format didukung: PDF, DOCX, XLSX, ZIP, JPG/PNG (Maks. 5MB)</small>
                    </div>
                    <?php if ($tugas['status'] === 'revisi'): ?>
                        <span class="ws-badge ws-badge-red">Perlu Revisi</span>
                    <?php endif; ?>
                </div>

                <form action="<?= site_url('tugas/upload/' . $tugas['id_tugas']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="ws-upload-zone mb-3">
                        <label class="form-label small fw-bold text-dark mb-2">Pilih File Hasil Kerja</label>
                        <input type="file" name="file_tugas" class="form-control bg-white" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Catatan Pengerjaan</label>
                        <textarea name="catatan_kerja" rows="2" class="form-control rounded-3" placeholder="Tuliskan ringkasan hasil pekerjaan atau bagian yang sudah diperbaiki..."></textarea>
                    </div>
                    <button type="submit" class="btn rounded-pill px-4 py-2 text-white fw-semibold"
                            style="background: linear-gradient(135deg, #8B6EFF 0%, #4B74FF 100%); border: none;">
                        <i class="bi bi-send-fill me-1"></i> Kirim untuk Diperiksa
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <!-- 3. HASIL PENGUMPULAN & PANEL REVIEW PENANGGUNG JAWAB -->
        <div class="ws-card">
            <div class="ws-card-header">
                <div>
                    <h2 class="ws-card-title"><i class="bi bi-folder-check text-primary me-2"></i>Hasil Pengumpulan & Evaluasi</h2>
                    <small class="text-muted">Riwayat file yang diunggah beserta catatan review Penanggung Jawab</small>
                </div>
                <span class="ws-badge ws-badge-blue"><?= count($pengumpulan ?? []) ?> Pengumpulan</span>
            </div>

            <?php if (empty($pengumpulan)): ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-cloud-slash fs-2 d-block mb-2 opacity-50"></i>
                    Belum ada file hasil pekerjaan yang diunggah oleh pelaksana.
                </div>
            <?php else: ?>
                <?php foreach ($pengumpulan as $p): ?>
                    <?php
                    $revBadge = match ($p['status_review']) {
                        'disetujui' => 'ws-badge-green',
                        'revisi'    => 'ws-badge-red',
                        default     => 'ws-badge-amber',
                    };
                    $revLabel = $p['status_review'] === 'disetujui' ? 'Disetujui (ACC)' : ucfirst($p['status_review']);
                    ?>
                    <div class="ws-submission-item">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="ws-pill-initial" style="background: #6A98FF;">
                                    <?= strtoupper(substr($p['nama_pengumpul'] ?? 'U', 0, 2)) ?>
                                </span>
                                <div>
                                    <div class="fw-bold text-dark small"><?= esc($p['nama_pengumpul']) ?></div>
                                    <div class="text-muted" style="font-size: 11.5px;">
                                        <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($p['tgl_upload'])) ?>
                                    </div>
                                </div>
                            </div>
                            <span class="ws-badge <?= $revBadge ?>">
                                <span class="ws-badge-dot"></span><?= esc($revLabel) ?>
                            </span>
                        </div>

                        <div class="p-3 rounded-3 mb-3" style="background: #F8FAFD; font-size: 13.5px;">
                            <div class="text-muted small fw-semibold mb-1">Catatan Pelaksana:</div>
                            <div class="text-dark"><?= esc($p['catatan_kerja'] ?: '-') ?></div>
                        </div>

                        <div class="mb-3">
                            <a href="<?= base_url('uploads/tugas/' . $p['nama_file']) ?>" target="_blank"
                               class="btn btn-sm rounded-pill px-3 py-2 fw-semibold"
                               style="background: #E8F8F0; color: #16A34A;">
                                <i class="bi bi-file-earmark-arrow-down-fill me-1"></i> Unduh / Lihat File (<?= esc($p['nama_file']) ?>)
                            </a>
                        </div>

                        <?php if (! empty($p['feedback_review'])): ?>
                            <div class="p-3 rounded-3 mb-2 <?= $p['status_review'] === 'disetujui' ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis' ?>" style="font-size: 13.5px;">
                                <div class="fw-bold small mb-1">
                                    <i class="bi bi-chat-left-quote-fill me-1"></i>
                                    Feedback Penanggung Jawab (<?= esc($p['tgl_review']) ?>):
                                </div>
                                <?= nl2br(esc($p['feedback_review'])) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($isReviewer): ?>
                            <form action="<?= site_url('tugas/review/' . $p['id_pengumpulan']) ?>" method="post" class="mt-3 pt-3 border-top">
                                <?= csrf_field() ?>
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-secondary">Feedback / Catatan Evaluasi</label>
                                        <input type="text" name="feedback_review" class="form-control form-control-sm rounded-3" value="<?= esc($p['feedback_review'] ?? '') ?>" placeholder="Tulis catatan revisi atau persetujuan..." required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-bold text-secondary">Keputusan</label>
                                        <select name="status_review" class="form-select form-select-sm rounded-3" required>
                                            <option value="revisi" <?= $p['status_review'] === 'revisi' ? 'selected' : '' ?>>Perlu Revisi</option>
                                            <option value="disetujui" <?= $p['status_review'] === 'disetujui' ? 'selected' : '' ?>>Disetujui (ACC)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="submit" class="btn btn-sm btn-primary rounded-3 w-100 fw-semibold" style="background: #4B74FF; border: none;">
                                            Simpan Review
                                        </button>
                                    </div>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- KOLOM KANAN: RINGKASAN INFO & TIMELINE STATUS -->
    <div class="col-lg-4">
        <!-- INFO METADATA TUGAS -->
        <div class="ws-card mb-4">
            <h2 class="ws-card-title mb-3">Informasi Tugas</h2>

            <?php
            $stDetailClass = match ($tugas['status']) {
                'selesai'         => 'ws-badge-green',
                'revisi'          => 'ws-badge-red',
                'menunggu_review' => 'ws-badge-purple',
                'proses'          => 'ws-badge-amber',
                default           => 'ws-badge-gray',
            };
            $prDetailClass = match (strtolower($tugas['prioritas'])) {
                'tinggi' => 'ws-badge-pink',
                'sedang' => 'ws-badge-amber',
                default  => 'ws-badge-blue',
            };
            ?>

            <div class="ws-meta-row">
                <span class="text-muted">Status Saat Ini</span>
                <span class="ws-badge <?= $stDetailClass ?>">
                    <?= esc(str_replace('_', ' ', ucfirst($tugas['status']))) ?>
                </span>
            </div>
            <div class="ws-meta-row">
                <span class="text-muted">Prioritas</span>
                <span class="ws-badge <?= $prDetailClass ?>">
                    <span class="ws-badge-dot"></span><?= esc(ucfirst($tugas['prioritas'])) ?>
                </span>
            </div>
            <div class="ws-meta-row">
                <span class="text-muted">Pelaksana</span>
                <span class="fw-bold text-dark"><?= esc($tugas['nama_pelaksana'] ?? '-') ?></span>
            </div>
            <div class="ws-meta-row">
                <span class="text-muted">Penanggung Jawab</span>
                <span class="fw-semibold text-dark"><?= esc($tugas['nama_penanggung_jawab'] ?? '-') ?></span>
            </div>
            <div class="ws-meta-row">
                <span class="text-muted">Kategori</span>
                <span class="fw-medium text-dark"><?= esc($tugas['nama_kategori'] ?? '-') ?></span>
            </div>
            <div class="ws-meta-row">
                <span class="text-muted">Batas Waktu</span>
                <span class="fw-bold text-danger"><?= date('d M Y', strtotime($tugas['deadline'])) ?></span>
            </div>
        </div>

        <!-- TRACKING RIWAYAT STATUS (TIMELINE VERTIKAL) -->
        <div class="ws-card">
            <div class="ws-card-header">
                <h2 class="ws-card-title">Riwayat Status</h2>
                <i class="bi bi-activity text-primary"></i>
            </div>

            <?php if (empty($riwayat)): ?>
                <p class="text-muted small mb-0">Belum ada riwayat perubahan status.</p>
            <?php else: ?>
                <ul class="ws-timeline">
                    <?php foreach ($riwayat as $r): ?>
                        <li class="ws-timeline-item">
                            <span class="ws-timeline-dot"></span>
                            <div class="small fw-bold text-dark">
                                <?= esc(str_replace('_', ' ', ucfirst($r['status_baru']))) ?>
                            </div>
                            <div class="text-muted" style="font-size: 12px;">
                                Oleh <strong><?= esc($r['nama_pengubah'] ?? '-') ?></strong>
                                <?php if (! empty($r['status_lama'])): ?>
                                    (dari <em><?= esc(str_replace('_', ' ', $r['status_lama'])) ?></em>)
                                <?php endif; ?>
                            </div>
                            <div class="text-muted mt-1" style="font-size: 11px;">
                                <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($r['tanggal_perubahan'])) ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

    </main>
</div>
</body>
</html>