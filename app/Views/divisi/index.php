<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Divisi & Tim - WorkSync') ?></title>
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
        .ws-div-card {
            background: #FFFFFF;
            border: 1px solid var(--ws-border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 6px 24px rgba(149, 157, 165, 0.06);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .ws-div-header {
            padding: 18px 22px;
            color: #FFFFFF;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ws-div-body {
            padding: 20px 22px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .ws-member-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #F2F4F9;
            font-size: 13.5px;
        }
        .ws-member-item:last-child {
            border-bottom: none;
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

<!-- FORM TAMBAH DIVISI BARU -->
<div class="ws-card mb-4">
    <div class="ws-card-header mb-3">
        <div>
            <h2 class="ws-card-title"><i class="bi bi-diagram-3-fill text-primary me-2"></i>Tambah Divisi Baru</h2>
            <small class="text-muted">Buat divisi baru dan tetapkan Penanggung Jawab (Kepala Divisi)</small>
        </div>
    </div>

    <form action="<?= site_url('divisi/store') ?>" method="post" class="row g-3 align-items-center">
        <?= csrf_field() ?>
        <div class="col-md-5">
            <input type="text" name="nama_divisi" class="form-control ws-form-control" placeholder="Nama Divisi (misal: Divisi IT, Keuangan, Marketing)" required>
        </div>
        <div class="col-md-5">
            <select name="id_penanggung_jawab" class="form-select ws-form-select" required>
                <option value="">-- Pilih Penanggung Jawab (Kepala Divisi) --</option>
                <?php foreach ($calonPJ as $pj): ?>
                    <option value="<?= $pj['id_user'] ?>"><?= esc($pj['nama']) ?> (<?= esc($pj['email']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn w-100 rounded-pill py-2 text-white fw-semibold shadow-sm"
                    style="background: linear-gradient(135deg, #8B6EFF 0%, #4B74FF 100%); border: none;">
                <i class="bi bi-plus-lg me-1"></i> Simpan
            </button>
        </div>
    </form>
</div>

<!-- DAFTAR KARTU PER DIVISI -->
<div class="row g-4">
    <?php if (empty($divisi)): ?>
        <div class="col-12">
            <div class="ws-card text-center py-5 text-muted">
                <i class="bi bi-diagram-3 fs-2 d-block mb-2 opacity-50"></i>
                Belum ada divisi yang dibuat.
            </div>
        </div>
    <?php else: ?>
        <?php
        $gradients = [
            'linear-gradient(135deg, #9874FF 0%, #B79CFF 100%)',
            'linear-gradient(135deg, #6A98FF 0%, #8EB3FF 100%)',
            'linear-gradient(135deg, #FFB547 0%, #FFD07B 100%)',
            'linear-gradient(135deg, #FF71C1 0%, #FFA1D6 100%)',
        ];
        $pillColors = ['#9874FF', '#6A98FF', '#FFB547', '#FF71C1'];

        foreach ($divisi as $idx => $d):
            $gradHeader = $gradients[$idx % count($gradients)];
            $pillBg     = $pillColors[$idx % count($pillColors)];
            $jmlAnggota = count($d['anggota'] ?? []);
        ?>
            <div class="col-md-6">
                <div class="ws-div-card">
                    <div class="ws-div-header" style="background: <?= $gradHeader ?>;">
                        <div>
                            <h5 class="fw-bold mb-0"><?= esc($d['nama_divisi']) ?></h5>
                            <small class="opacity-90"><?= $jmlAnggota ?> Anggota Tim</small>
                        </div>
                        <form action="<?= site_url('divisi/delete/' . $d['id_divisi']) ?>" method="post" onsubmit="return confirm('Hapus divisi ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm rounded-circle text-white"
                                    style="background: rgba(255,255,255,0.22); width: 34px; height: 34px;" title="Hapus Divisi">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>

                    <div class="ws-div-body">
                        <!-- INFO PENANGGUNG JAWAB -->
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3" style="background: #F8FAFD;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="ws-pill-initial" style="background: <?= $pillBg ?>;">
                                    <?= strtoupper(substr($d['nama_pj'] ?? 'PJ', 0, 2)) ?>
                                </span>
                                <div>
                                    <div class="text-muted" style="font-size: 11px; font-weight: 600;">PENANGGUNG JAWAB</div>
                                    <div class="fw-bold text-dark small"><?= esc($d['nama_pj'] ?? 'Belum ditentukan') ?></div>
                                </div>
                            </div>
                            <span class="ws-badge ws-badge-purple">Kepala Divisi</span>
                        </div>

                        <!-- DAFTAR ANGGOTA -->
                        <div class="small fw-bold text-muted text-uppercase mb-2" style="font-size: 11px; letter-spacing: 0.5px;">
                            Daftar Anggota Divisi
                        </div>

                        <div class="mb-3 flex-grow-1">
                            <?php if (empty($d['anggota'])): ?>
                                <div class="text-muted small py-2">Belum ada anggota di divisi ini.</div>
                            <?php else: ?>
                                <?php foreach ($d['anggota'] as $agt): ?>
                                    <div class="ws-member-item">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="ws-pill-initial" style="width: 28px; height: 28px; font-size: 10.5px; background: #E2E8F5; color: #475569;">
                                                <?= strtoupper(substr($agt['nama'], 0, 2)) ?>
                                            </span>
                                            <span class="fw-semibold text-dark"><?= esc($agt['nama']) ?></span>
                                        </div>
                                        <span class="text-muted small"><?= esc($agt['email']) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- FORM ASSIGN ANGGOTA -->
                        <form action="<?= site_url('divisi/assign-anggota/' . $d['id_divisi']) ?>" method="post" class="d-flex gap-2 pt-3 border-top mt-auto">
                            <?= csrf_field() ?>
                            <select name="id_user" class="form-select form-select-sm ws-form-select" required>
                                <option value="">-- Pilih Anggota untuk Dimasukkan --</option>
                                <?php foreach ($calonAnggota as $ca): ?>
                                    <option value="<?= $ca['id_user'] ?>">
                                        <?= esc($ca['nama']) ?> <?= $ca['nama_divisi'] ? '(' . esc($ca['nama_divisi']) . ')' : '(Belum berdivisi)' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm rounded-pill px-3 fw-semibold text-nowrap"
                                    style="background: #EEF3FF; color: #4B74FF;">
                                + Anggota
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

    </main>
</div>
</body>
</html>