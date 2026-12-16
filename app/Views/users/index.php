<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Manajemen Pengguna - WorkSync') ?></title>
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

<!-- FORM TAMBAH PENGGUNA BARU -->
<div class="ws-card mb-4">
    <div class="ws-card-header mb-3">
        <div>
            <h2 class="ws-card-title"><i class="bi bi-person-plus-fill text-primary me-2"></i>Tambah Pengguna Baru</h2>
            <small class="text-muted">Daftarkan akun Admin, Penanggung Jawab, atau Anggota tim</small>
        </div>
    </div>

    <form action="<?= site_url('users/store') ?>" method="post" class="row g-3">
        <?= csrf_field() ?>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control ws-form-control" placeholder="Nama Lengkap" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-secondary">Email</label>
            <input type="email" name="email" class="form-control ws-form-control" placeholder="nama@email.com" required>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-bold text-secondary">Password</label>
            <input type="password" name="password" class="form-control ws-form-control" placeholder="Min. 6 karakter" required>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-bold text-secondary">Role</label>
            <select name="id_role" class="form-select ws-form-select" required>
                <option value="">-- Pilih Role --</option>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= $r['id_role'] ?>"><?= esc($r['nama_role']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-bold text-secondary">Divisi</label>
            <select name="id_divisi" class="form-select ws-form-select">
                <option value="">-- Opsional --</option>
                <?php foreach ($divisi as $d): ?>
                    <option value="<?= $d['id_divisi'] ?>"><?= esc($d['nama_divisi']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 pt-1">
            <button type="submit" class="btn rounded-pill px-4 py-2 text-white fw-semibold shadow-sm"
                    style="background: linear-gradient(135deg, #8B6EFF 0%, #4B74FF 100%); border: none;">
                <i class="bi bi-check2-circle me-1"></i> Simpan Pengguna
            </button>
        </div>
    </form>
</div>

<!-- TABEL DAFTAR PENGGUNA -->
<div class="ws-card">
    <div class="ws-card-header">
        <div>
            <h2 class="ws-card-title">Daftar Akun Pengguna</h2>
            <small class="text-muted">Seluruh pengguna yang memiliki akses ke WorkSync</small>
        </div>
        <span class="ws-badge ws-badge-blue"><?= count($users ?? []) ?> Pengguna</span>
    </div>

    <div class="table-responsive">
        <table class="ws-table">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Pengguna</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Divisi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $avatarPalette = ['#9874FF', '#6A98FF', '#FFB547', '#FF71C1'];
                foreach ($users as $i => $u):
                    $avColor = $avatarPalette[$i % count($avatarPalette)];
                    $roleStr = $u['nama_role'] ?? '-';
                    $roleBadge = $roleStr === 'Admin' ? 'ws-badge-pink' : ($roleStr === 'Penanggung Jawab' ? 'ws-badge-purple' : 'ws-badge-blue');
                ?>
                    <tr>
                        <td class="text-muted fw-semibold"><?= $i + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="ws-pill-initial" style="background: <?= $avColor ?>;">
                                    <?= strtoupper(substr($u['nama'], 0, 2)) ?>
                                </span>
                                <span class="fw-bold text-dark"><?= esc($u['nama']) ?></span>
                            </div>
                        </td>
                        <td class="text-secondary small"><?= esc($u['email']) ?></td>
                        <td>
                            <span class="ws-badge <?= $roleBadge ?>">
                                <span class="ws-badge-dot"></span><?= esc($roleStr) ?>
                            </span>
                        </td>
                        <td>
                            <?php if (! empty($u['nama_divisi'])): ?>
                                <span class="ws-badge ws-badge-amber"><?= esc($u['nama_divisi']) ?></span>
                            <?php else: ?>
                                <span class="ws-badge ws-badge-gray">Belum diatur</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ((int) $u['id_user'] !== (int) session()->get('id_user')): ?>
                                <form action="<?= site_url('users/delete/' . $u['id_user']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-light border rounded-circle" title="Hapus Pengguna">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="ws-badge ws-badge-green">Akun Anda</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

    </main>
</div>
</body>
</html>