<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Kategori Divisi - WorkSync') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .ws-form-control {
            border-radius: 12px;
            padding: 10px 14px;
            border: 1.5px solid #E6EAF4;
            background-color: #F9FAFD;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        .ws-form-control:focus {
            background-color: #FFFFFF;
            border-color: var(--ws-primary);
            box-shadow: 0 0 0 4px rgba(75, 116, 255, 0.12);
        }
    </style>
</head>
<body>
<?= $this->include('layout/navbar') ?>

<div style="max-width: 780px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="ws-badge ws-badge-purple px-3 py-2">
            <i class="bi bi-building"></i> Divisi Aktif: <strong><?= esc($divisi['nama_divisi']) ?></strong>
        </span>
        <span class="ws-badge ws-badge-blue px-3 py-2">
            Total: <strong><?= count($kategori ?? []) ?></strong> Kategori
        </span>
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

    <!-- FORM TAMBAH KATEGORI -->
    <div class="ws-card mb-4">
        <div class="ws-card-header mb-3">
            <div>
                <h2 class="ws-card-title"><i class="bi bi-tags-fill text-primary me-2"></i>Tambah Kategori Tugas</h2>
                <small class="text-muted">Kelompokkan jenis pekerjaan di divisi <?= esc($divisi['nama_divisi']) ?></small>
            </div>
        </div>

        <form action="<?= site_url('kategori/store') ?>" method="post" class="d-flex flex-wrap flex-sm-nowrap gap-2">
            <?= csrf_field() ?>
            <input type="text" name="nama_kategori" class="form-control ws-form-control" placeholder="Contoh: Laporan Bulanan, Desain Konten, Bug Fixing..." required>
            <button type="submit" class="btn rounded-pill px-4 py-2 text-white fw-semibold text-nowrap shadow-sm"
                    style="background: linear-gradient(135deg, #8B6EFF 0%, #4B74FF 100%); border: none;">
                <i class="bi bi-plus-lg me-1"></i> Tambah
            </button>
        </form>
    </div>

    <!-- TABEL DAFTAR KATEGORI -->
    <div class="ws-card">
        <div class="ws-card-header">
            <h2 class="ws-card-title">Daftar Kategori Tersedia</h2>
        </div>

        <div class="table-responsive">
            <table class="ws-table">
                <thead>
                    <tr>
                        <th style="width: 55px;">#</th>
                        <th>Nama Kategori</th>
                        <th>Divisi</th>
                        <th class="text-end" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kategori)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="bi bi-tags fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada kategori untuk divisi ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php
                        $dotColors = ['#9874FF', '#6A98FF', '#FFB547', '#FF71C1'];
                        foreach ($kategori as $i => $k):
                            $c = $dotColors[$i % count($dotColors)];
                        ?>
                            <tr>
                                <td class="text-muted fw-semibold"><?= $i + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="ws-pill-initial" style="width: 28px; height: 28px; font-size: 11px; background: <?= $c ?>;">
                                            <?= strtoupper(substr($k['nama_kategori'], 0, 2)) ?>
                                        </span>
                                        <span class="fw-bold text-dark"><?= esc($k['nama_kategori']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="ws-badge ws-badge-purple"><?= esc($k['nama_divisi'] ?? $divisi['nama_divisi']) ?></span>
                                </td>
                                <td class="text-end">
                                    <form action="<?= site_url('kategori/delete/' . $k['id_kategori']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-light border rounded-circle" title="Hapus Kategori">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

    </main>
</div>
</body>
</html>