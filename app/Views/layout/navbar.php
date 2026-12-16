<?php
$roleLogin   = session()->get('nama_role');
$namaUser    = session()->get('nama') ?? 'Pengguna';
$idUserLogin = (int) session()->get('id_user');
$notifModel  = new \App\Models\NotifikasiModel();
$unreadCount = $idUserLogin ? $notifModel->countUnread($idUserLogin) : 0;
$listNotif   = $idUserLogin ? $notifModel->getNotifUser($idUserLogin, 6) : [];

// Deteksi menu aktif otomatis dari URL
$uriSegment  = service('uri')->getSegment(1) ?: 'dashboard';

// Inisial nama user untuk avatar
$words    = explode(' ', trim($namaUser));
$initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

<div class="ws-wrapper" id="wsWrapper">
    <!-- OVERLAY GELAP UNTUK LAYAR MOBILE -->
    <div class="ws-backdrop" id="wsBackdrop" onclick="toggleWsSidebar()"></div>

    <!-- SIDEBAR KIRI -->
    <aside class="ws-sidebar" id="wsSidebar">
        <div class="ws-sidebar-header">
            <a href="<?= site_url('dashboard') ?>" class="ws-brand">
                <div class="ws-brand-logo">W</div>
                <span class="ws-brand-text">WorkSync</span>
            </a>

            <!-- TOMBOL X UNTUK MENUTUP SIDEBAR -->
            <button type="button" class="ws-close-sidebar" onclick="toggleWsSidebar()" title="Tutup Menu Samping">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="ws-nav-label">Menu Utama</div>
        <ul class="ws-nav-list">
            <li>
                <a href="<?= site_url('dashboard') ?>" class="ws-nav-link <?= $uriSegment === 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?= site_url('tugas') ?>" class="ws-nav-link <?= $uriSegment === 'tugas' ? 'active' : '' ?>">
                    <i class="bi bi-kanban"></i>
                    <span>
                        <?= $roleLogin === 'Admin' ? 'Monitoring Tugas' : ($roleLogin === 'Penanggung Jawab' ? 'Tugas Divisi' : 'Tugas Saya') ?>
                    </span>
                </a>
            </li>
        </ul>

        <?php if ($roleLogin === 'Admin' || $roleLogin === 'Penanggung Jawab'): ?>
            <div class="ws-nav-label">Manajemen</div>
            <ul class="ws-nav-list">
                <?php if ($roleLogin === 'Admin'): ?>
                    <li>
                        <a href="<?= site_url('divisi') ?>" class="ws-nav-link <?= $uriSegment === 'divisi' ? 'active' : '' ?>">
                            <i class="bi bi-diagram-3"></i>
                            <span>Divisi & Tim</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('users') ?>" class="ws-nav-link <?= $uriSegment === 'users' ? 'active' : '' ?>">
                            <i class="bi bi-people"></i>
                            <span>Pengguna</span>
                        </a>
                    </li>
                <?php elseif ($roleLogin === 'Penanggung Jawab'): ?>
                    <li>
                        <a href="<?= site_url('kategori') ?>" class="ws-nav-link <?= $uriSegment === 'kategori' ? 'active' : '' ?>">
                            <i class="bi bi-tags"></i>
                            <span>Kategori</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>

        <!-- PROFIL & LOGOUT DI BAWAH -->
        <div class="ws-sidebar-footer">
            <div class="ws-user-box">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <div class="ws-avatar"><?= esc($initials) ?></div>
                    <div class="text-truncate">
                        <div class="ws-user-name text-truncate"><?= esc($namaUser) ?></div>
                        <div class="ws-user-role text-truncate"><?= esc($roleLogin) ?></div>
                    </div>
                </div>
                <a href="<?= site_url('logout') ?>" class="ws-logout-btn" title="Keluar / Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="ws-main">
        <!-- TOPBAR -->
        <header class="ws-topbar">
            <div class="d-flex align-items-center gap-3">
                <!-- TOMBOL UNTUK MENAMPILKAN SIDEBAR KEMBALI -->
                <button class="ws-icon-btn ws-open-sidebar-btn" type="button" onclick="toggleWsSidebar()" title="Tampilkan Menu Samping">
                    <i class="bi bi-layout-sidebar-inset fs-5"></i>
                </button>
                <div>
                    <h1 class="ws-page-title"><?= esc($title ?? 'WorkSync') ?></h1>
                    <div class="ws-page-subtitle">Pantau progres tugas dan kolaborasi tim secara terstruktur</div>
                </div>
            </div>

            <!-- LONCENG NOTIFIKASI -->
            <div class="d-flex align-items-center gap-2">
                <div class="dropdown">
                    <button class="ws-icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
                        <i class="bi bi-bell fs-5"></i>
                        <?php if ($unreadCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                                <?= $unreadCount ?>
                            </span>
                        <?php endif; ?>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-0 mt-2" style="width: 340px; max-height: 400px; overflow-y: auto; border-radius: 16px;">
                        <li class="px-3 py-2.5 d-flex justify-content-between align-items-center border-bottom">
                            <strong class="small">Pemberitahuan</strong>
                            <?php if ($unreadCount > 0): ?>
                                <a href="<?= site_url('notifikasi/baca-semua') ?>" class="small text-primary text-decoration-none fw-semibold">Tandai dibaca</a>
                            <?php endif; ?>
                        </li>

                        <?php if (empty($listNotif)): ?>
                            <li class="px-3 py-4 text-center text-muted small">
                                <i class="bi bi-bell-slash d-block fs-4 mb-1 opacity-50"></i>
                                Belum ada notifikasi.
                            </li>
                        <?php else: ?>
                            <?php foreach ($listNotif as $n): ?>
                                <li>
                                    <a href="<?= site_url('notifikasi/baca/' . $n['id_notifikasi']) ?>"
                                       class="dropdown-item text-wrap px-3 py-2 border-bottom <?= (int) $n['is_read'] === 0 ? 'bg-primary-subtle bg-opacity-25' : '' ?>">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="ws-badge <?= $n['tipe'] === 'acc' ? 'ws-badge-green' : ($n['tipe'] === 'revisi' ? 'ws-badge-red' : 'ws-badge-blue') ?>" style="padding: 2px 8px; font-size: 11px;">
                                                <?= esc($n['judul']) ?>
                                            </span>
                                            <small class="text-muted" style="font-size: 11px;"><?= date('d/m H:i', strtotime($n['created_at'])) ?></small>
                                        </div>
                                        <div class="small text-dark"><?= esc($n['pesan']) ?></div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </header>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function() {
    const wrapper  = document.getElementById('wsWrapper');
    const sidebar  = document.getElementById('wsSidebar');
    const backdrop = document.getElementById('wsBackdrop');

    // Pulihkan state sidebar di layar desktop saat berpindah halaman
    if (window.innerWidth >= 992 && localStorage.getItem('ws_sidebar_closed') === '1') {
        wrapper.classList.add('sidebar-collapsed');
    }

    window.toggleWsSidebar = function() {
        if (window.innerWidth < 992) {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        } else {
            const isCollapsed = wrapper.classList.toggle('sidebar-collapsed');
            localStorage.setItem('ws_sidebar_closed', isCollapsed ? '1' : '0');
        }
    };
})();
</script>