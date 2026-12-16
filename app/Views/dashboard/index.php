<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard - WorkSync') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?= $this->include('layout/navbar') ?>

<?php
$belum   = (int) ($statistik['belum'] ?? 0);
$proses  = (int) ($statistik['proses'] ?? 0);
$selesai = (int) ($statistik['selesai'] ?? 0);
$total   = $belum + $proses + $selesai;
$divBar  = max($total, 1);
?>

<!-- 4 KARTU STATISTIK GRADIEN ALA REFERENSI -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ws-stat-card ws-stat-purple">
            <div class="ws-stat-top">
                <span class="ws-stat-label">Total Tugas</span>
                <div class="ws-stat-icon"><i class="bi bi-layers-fill"></i></div>
            </div>
            <div class="ws-stat-value"><?= $total ?></div>
            <div class="ws-stat-desc">Seluruh tugas terdaftar</div>
            <div class="ws-stat-bar">
                <div class="ws-stat-bar-fill" style="width: 100%;"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ws-stat-card ws-stat-blue">
            <div class="ws-stat-top">
                <span class="ws-stat-label">Sedang Diproses</span>
                <div class="ws-stat-icon"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <div class="ws-stat-value"><?= $proses ?></div>
            <div class="ws-stat-desc">Aktif dikerjakan / direview</div>
            <div class="ws-stat-bar">
                <div class="ws-stat-bar-fill" style="width: <?= round(($proses / $divBar) * 100) ?>%;"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ws-stat-card ws-stat-amber">
            <div class="ws-stat-top">
                <span class="ws-stat-label">Belum Dikerjakan</span>
                <div class="ws-stat-icon"><i class="bi bi-clock-history"></i></div>
            </div>
            <div class="ws-stat-value"><?= $belum ?></div>
            <div class="ws-stat-desc">Menunggu dimulai</div>
            <div class="ws-stat-bar">
                <div class="ws-stat-bar-fill" style="width: <?= round(($belum / $divBar) * 100) ?>%;"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ws-stat-card ws-stat-pink">
            <div class="ws-stat-top">
                <span class="ws-stat-label">Tugas Selesai</span>
                <div class="ws-stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            </div>
            <div class="ws-stat-value"><?= $selesai ?></div>
            <div class="ws-stat-desc">Telah disetujui (ACC)</div>
            <div class="ws-stat-bar">
                <div class="ws-stat-bar-fill" style="width: <?= round(($selesai / $divBar) * 100) ?>%;"></div>
            </div>
        </div>
    </div>
</div>

<!-- KARTU TABEL DAFTAR TUGAS & TENGGAT -->
<div class="ws-card">
    <div class="ws-card-header">
        <div>
            <h2 class="ws-card-title">Daftar Tugas & Tenggat</h2>
            <small class="text-muted">Klik judul tugas untuk membuka ruang kerja & pengumpulan</small>
        </div>
        <a href="<?= site_url('tugas') ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" style="background: #4B74FF; border: none;">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="ws-table">
            <thead>
                <tr>
                    <th>Judul Tugas</th>
                    <th>Penanggung Jawab</th>
                    <th>Deadline</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarTugas)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>
                            Belum ada tugas yang tersedia.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    $avatarColors = ['#9874FF', '#6A98FF', '#FFB547', '#FF71C1'];
                    foreach ($daftarTugas as $i => $t):
                        $lewatDeadline = ($t['status'] !== 'selesai' && $t['deadline'] < $hariIni);
                        $pjName = $t['nama_penanggung_jawab'] ?? '-';
                        $pjInit = strtoupper(substr($pjName, 0, 2));
                        $bgInit = $avatarColors[$i % count($avatarColors)];

                        // Warna badge prioritas
                        $prio = strtolower($t['prioritas']);
                        $prioClass = $prio === 'tinggi' ? 'ws-badge-pink' : ($prio === 'sedang' ? 'ws-badge-amber' : 'ws-badge-blue');

                        // Warna badge status
                        $st = strtolower($t['status']);
                        $stClass = $st === 'selesai' ? 'ws-badge-green' : ($st === 'revisi' ? 'ws-badge-red' : ($st === 'belum_dikerjakan' ? 'ws-badge-gray' : 'ws-badge-purple'));
                    ?>
                        <tr class="<?= $lewatDeadline ? 'ws-row-late' : '' ?>">
                            <td>
                                <a href="<?= site_url('tugas/detail/' . $t['id_tugas']) ?>" class="fw-bold text-decoration-none text-dark d-block">
                                    <?= esc($t['judul']) ?>
                                </a>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="ws-pill-initial" style="background: <?= $bgInit ?>;"><?= esc($pjInit) ?></span>
                                    <span class="fw-medium"><?= esc($pjName) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium <?= $lewatDeadline ? 'text-danger fw-bold' : 'text-secondary' ?>">
                                    <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($t['deadline'])) ?>
                                </span>
                                <?php if ($lewatDeadline): ?>
                                    <span class="ws-badge ws-badge-red ms-1" style="padding: 2px 8px; font-size: 11px;">Terlambat</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="ws-badge <?= $prioClass ?>">
                                    <span class="ws-badge-dot"></span><?= esc(ucfirst($t['prioritas'])) ?>
                                </span>
                            </td>
                            <td>
                                <span class="ws-badge <?= $stClass ?>">
                                    <?= esc(str_replace('_', ' ', ucfirst($t['status']))) ?>
                                </span>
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