<?php
$role = session()->get('role');
$nama = session()->get('nama');
$username = session()->get('username');
$current_uri = service('uri')->getPath();

// Map display role
$displayRole = 'Penghuni';
if ($role === 'super_admin') $displayRole = 'Super Admin';
elseif ($role === 'admin_wifi') $displayRole = 'Admin WiFi';
elseif ($role === 'admin_listrik') $displayRole = 'Admin Listrik';

// Avatar initial
$avatarInit = substr($nama, 0, 2);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Greenscreen Payment Monitoring' ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <!-- Liquid Background Blobs -->
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- Mobile Header Navigation Bar -->
    <div class="mobile-header">
        <div class="sidebar-logo m-0">
            <i class="fas fa-circle-nodes"></i>
            <span>Greenscreen</span>
        </div>
        <button class="sidebar-toggle-btn" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="app-wrapper">
        <!-- Sidebar Navigation -->
        <aside class="app-sidebar">
            <div class="sidebar-logo">
                <i class="fas fa-circle-nodes text-emerald"></i>
                <span>Greenscreen</span>
            </div>

            <!-- Profile Widget -->
            <div class="user-profile-widget">
                <div class="user-avatar">
                    <?= $avatarInit ?>
                </div>
                <div class="user-info">
                    <span class="user-name"><?= $nama ?></span>
                    <span class="user-role"><?= $displayRole ?></span>
                </div>
            </div>

            <!-- Menu Navigation -->
            <ul class="sidebar-menu">
                <li class="menu-item <?= $current_uri === 'dashboard' ? 'active' : '' ?>">
                    <a href="<?= base_url('dashboard') ?>">
                        <i class="fas fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <?php if ($role === 'super_admin'): ?>
                    <li class="menu-item <?= strpos($current_uri, 'penghuni') !== false ? 'active' : '' ?>">
                        <a href="<?= base_url('penghuni') ?>">
                            <i class="fas fa-users"></i>
                            <span>Data Penghuni</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($role === 'super_admin'): ?>
                    <li class="menu-item <?= strpos($current_uri, 'tagihan') !== false ? 'active' : '' ?>">
                        <a href="<?= base_url('tagihan') ?>">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <span>Kelola Tagihan</span>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="menu-item <?= strpos($current_uri, 'pembayaran') !== false ? 'active' : '' ?>">
                    <a href="<?= base_url('pembayaran') ?>">
                        <i class="fas fa-receipt"></i>
                        <span>Pembayaran</span>
                    </a>
                </li>

                <?php if ($role === 'super_admin'): ?>
                    <li class="menu-item <?= $current_uri === 'tunggakan' ? 'active' : '' ?>">
                        <a href="<?= base_url('tunggakan') ?>">
                            <i class="fas fa-triangle-exclamation"></i>
                            <span>Monitoring Tunggakan</span>
                        </a>
                    </li>
                    <li class="menu-item <?= strpos($current_uri, 'laporan') !== false ? 'active' : '' ?>">
                        <a href="<?= base_url('laporan') ?>">
                            <i class="fas fa-file-medical-trend"></i>
                            <span>Laporan Keuangan</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="sidebar-footer">
                <ul class="sidebar-menu p-0">
                    <li class="menu-item">
                        <a href="<?= base_url('logout') ?>" class="text-danger" style="border-radius: 16px;">
                            <i class="fas fa-right-from-bracket text-danger"></i>
                            <span>Keluar</span>
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <div class="page-title">
                    <h1><?= $title ?? 'Halaman Utama' ?></h1>
                    <p>Memonitor dan Mengelola Transparansi Pembayaran Kontrakan</p>
                </div>

                <div class="navbar-actions">
                    <!-- Theme Toggle -->
                    <button class="theme-toggle" id="themeToggle" title="Ganti Tema">
                        <i class="fas fa-moon"></i>
                    </button>
                    <!-- Realtime Clock (Desktop Only) -->
                    <div class="d-none d-md-flex align-items-center glass-card py-2 px-3 m-0" style="border-radius: 16px;">
                        <i class="far fa-clock text-emerald me-2" style="font-size:0.85rem;"></i>
                        <div class="navbar-clock">
                            <span class="nc-date" id="adminClockDate">--</span>
                            <span class="nc-time" id="adminClockTime">--:--:--</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <!-- Render Modals at Root Level to Prevent Backdrop Stacking Issues -->
    <?= $this->renderSection('modals') ?>

    <!-- Core Libraries JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom script.js -->
    <script src="<?= base_url('js/script.js') ?>"></script>

    <script>
        // Init DataTable by default for any .datatable elements
        $(document).ready(function() {
            if ($('.datatable').length > 0) {
                $('.datatable').each(function() {
                    const table = $(this);
                    const orderCol = table.data('order-col');
                    const orderDir = table.data('order-dir') || 'asc';
                    
                    const orderOption = [];
                    if (orderCol !== undefined) {
                        orderOption.push([parseInt(orderCol), orderDir]);
                    }
                    
                    table.DataTable({
                        language: {
                            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                        },
                        responsive: true,
                        order: orderOption
                    });
                });
            }
        });

        /* ── Realtime Clock (shared across all admin pages) ── */
        (function() {
            const HARI  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            const BULAN = ['Januari','Februari','Maret','April','Mei','Juni',
                           'Juli','Agustus','September','Oktober','November','Desember'];

            let prevSec = -1;

            function updateAdminClock() {
                const now  = new Date();
                const hh   = String(now.getHours()).padStart(2, '0');
                const mm   = String(now.getMinutes()).padStart(2, '0');
                const ss   = String(now.getSeconds()).padStart(2, '0');
                const sec  = now.getSeconds();

                const dateEl = document.getElementById('adminClockDate');
                const timeEl = document.getElementById('adminClockTime');

                if (!dateEl || !timeEl) return;

                // Update date
                dateEl.textContent = `${HARI[now.getDay()]}, ${now.getDate()} ${BULAN[now.getMonth()]} ${now.getFullYear()}`;

                // Update time with tick animation only when second changes
                if (sec !== prevSec) {
                    prevSec = sec;
                    timeEl.textContent = `${hh}:${mm}:${ss}`;
                    timeEl.classList.remove('ticking');
                    // force reflow to restart animation
                    void timeEl.offsetWidth;
                    timeEl.classList.add('ticking');
                }
            }

            updateAdminClock();
            setInterval(updateAdminClock, 500); // poll every 500ms for crisp seconds
        })();

        // Flash Alert Popups
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata('success') ?>',
                confirmButtonColor: '#10b981',
                timer: 3500,
                timerProgressBar: true
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('warning')): ?>
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: '<?= session()->getFlashdata('warning') ?>',
                confirmButtonColor: '#10b981',
                timer: 4000,
                timerProgressBar: true
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= session()->getFlashdata('error') ?>',
                confirmButtonColor: '#10b981'
            });
        <?php endif; ?>
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
