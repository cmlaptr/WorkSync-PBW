<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - WorkSync</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <style>
        .login-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: radial-gradient(circle at top left, #EEF2FF 0%, #F5F7FC 55%, #FDF2F8 100%);
        }
        .login-box {
            width: 100%;
            max-width: 960px;
            background: #FFFFFF;
            border-radius: 26px;
            box-shadow: 0 20px 50px rgba(30, 36, 56, 0.08);
            overflow: hidden;
            border: 1px solid var(--ws-border);
        }
        .login-form-side {
            padding: 52px 44px;
        }
        .login-visual-side {
            background: linear-gradient(135deg, #8B6EFF 0%, #6A98FF 55%, #FF8AC9 100%);
            color: #FFFFFF;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }
        .ws-input {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1.5px solid #E6EAF4;
            background-color: #F9FAFD;
            font-size: 14px;
            transition: all 0.2s;
        }
        .ws-input:focus {
            background-color: #FFFFFF;
            border-color: var(--ws-primary);
            box-shadow: 0 0 0 4px rgba(75, 116, 255, 0.12);
        }
        .ws-password-wrap {
            position: relative;
        }
        .ws-password-wrap .ws-input {
            padding-right: 44px;
        }
        .ws-toggle-pw {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #8A94A6;
            padding: 4px;
            cursor: pointer;
            transition: color 0.2s;
        }
        .ws-toggle-pw:hover {
            color: var(--ws-primary);
        }
        .ws-btn-primary {
            background: linear-gradient(135deg, #7C69FF 0%, #4B74FF 100%);
            border: none;
            border-radius: 12px;
            padding: 13px;
            font-weight: 700;
            font-size: 14.5px;
            color: #fff;
            box-shadow: 0 10px 20px rgba(75, 116, 255, 0.25);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .ws-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 24px rgba(75, 116, 255, 0.32);
            color: #fff;
        }
        .glass-preview {
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 18px;
            padding: 20px;
        }
        @media (max-width: 767.98px) {
            .login-form-side { padding: 36px 24px; }
        }
    </style>
</head>
<body>
<div class="login-shell">
    <div class="login-box">
        <div class="row g-0">
            <!-- SISI KIRI: FORM LOGIN -->
            <div class="col-lg-6 login-form-side">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="ws-brand-logo">W</div>
                    <span class="ws-brand-text">WorkSync</span>
                </div>

                <h3 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Selamat Datang Kembali</h3>
                <p class="text-muted small mb-4">Masuk menggunakan akun yang diberikan Admin untuk mengelola tugas tim.</p>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger border-0 rounded-3 py-2 px-3 small">
                        <i class="bi bi-exclamation-circle me-1"></i> <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success border-0 rounded-3 py-2 px-3 small">
                        <i class="bi bi-check-circle me-1"></i> <?= esc(session()->getFlashdata('success')) ?>
                    </div>
                <?php endif; ?>

                <?php if ($errors = session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger border-0 rounded-3 py-2 px-3 small">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Alamat Email</label>
                        <input type="email" name="email" class="form-control ws-input" placeholder="nama@perusahaan.com" value="<?= old('email') ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Kata Sandi</label>
                        <div class="ws-password-wrap">
                            <input type="password" name="password" id="loginPassword" class="form-control ws-input" placeholder="••••••••" required>
                            <button type="button" class="ws-toggle-pw" onclick="togglePassword('loginPassword', this)" title="Lihat / Sembunyikan Kata Sandi">
                                <i class="bi bi-eye fs-5"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn ws-btn-primary w-100">
                        Masuk ke Workspace <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <span class="small text-muted">
                        <i class="bi bi-shield-lock me-1"></i> Belum memiliki akses? Hubungi Admin divisi Anda.
                    </span>
                </div>
            </div>

            <!-- SISI KANAN: PANEL VISUAL GRADIEN -->
            <div class="col-lg-6 login-visual-side d-none d-lg-flex">
                <div>
                    <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.22); font-weight: 600;">
                        Workspace Kolaborasi Tim
                    </span>
                    <h2 class="fw-bold mb-3" style="line-height: 1.3;">Kelola Tugas, Revisi & Progres dalam Satu Alur.</h2>
                    <p class="small opacity-90 mb-0">
                        Distribusi pekerjaan lintas divisi, pantau tenggat waktu, dan berikan review hasil kerja secara real-time.
                    </p>
                </div>

                <div class="glass-preview mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="small fw-bold">Ringkasan Alur Kerja</span>
                        <span class="badge bg-white text-primary rounded-pill">Aktif</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge rounded-circle p-2" style="background: #FFB547;">UI</span>
                        <div class="flex-grow-1">
                            <div class="small fw-semibold">Distribusi Tugas & Kategori</div>
                            <div class="progress mt-1" style="height: 5px; background: rgba(255,255,255,0.25);">
                                <div class="progress-bar bg-white" style="width: 85%;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-3">
                        <span class="badge rounded-circle p-2" style="background: #FF71C1;">QA</span>
                        <div class="flex-grow-1">
                            <div class="small fw-semibold">Upload Hasil & Review PJ</div>
                            <div class="progress mt-1" style="height: 5px; background: rgba(255,255,255,0.25);">
                                <div class="progress-bar bg-white" style="width: 100%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
</body>
</html>