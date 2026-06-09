<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papan Informasi Iuran - Greenscreen Payment Monitoring</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <style>
        /* Standalone Landing Page Styling */
        .public-navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 3rem;
            z-index: 50;
            position: relative;
        }
        
        .public-content {
            padding: 2rem 3rem;
            z-index: 10;
            position: relative;
        }

        .board-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .board-header h1 {
            font-size: 2.25rem;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--text-primary) 30%, var(--primary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Matrix Table Overrides for spacing */
        .table-matrix th, .table-matrix td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
        }

        .status-cell-box {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 130px;
        }

        .status-badge-inline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--card-border);
            border-radius: 10px;
            padding: 4px 10px;
            font-size: 0.72rem;
            font-weight: 600;
        }

        body.dark-mode .status-badge-inline {
            background: rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 767.98px) {
            .public-navbar {
                padding: 1rem 1.5rem;
            }
            .public-content {
                padding: 1.5rem;
            }
            .board-header h1 {
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>

    <!-- Liquid Background Blobs -->
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- Public Navigation Bar -->
    <nav class="public-navbar">
        <!-- Logo acts as hidden click trigger for Shaka -->
        <div class="sidebar-logo m-0" id="shakaTrigger" title="Greenscreen Payment Monitoring">
            <i class="fas fa-circle-nodes text-emerald"></i>
            <span>Greenscreen</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <button class="theme-toggle" id="themeToggle" title="Ganti Tema">
                <i class="fas fa-moon"></i>
            </button>
            <button class="btn-glass btn-glass-primary py-2 px-3" data-bs-toggle="modal" data-bs-target="#loginModal">
                <i class="fas fa-right-to-bracket"></i> Pilih Pengguna / Masuk
            </button>
        </div>
    </nav>

    <!-- Public Monitoring Dashboard Board Content -->
    <div class="public-content container-fluid" style="max-width: 1600px;">
        <header class="board-header">
            <h1>Papan Informasi Pembayaran Iuran Greenscreen</h1>
            <p class="text-secondary font-weight-bold">Transparansi Keuangan Pembayaran Iuran WiFi &amp; Listrik Kontrakan</p>
            <!-- Realtime Clock -->
            <div class="realtime-clock-wrap" id="realtimeClock">
                <div class="clock-date" id="clockDate">--</div>
                <div class="clock-sep"></div>
                <div class="clock-time" id="clockTime"><span id="clockHM">--:--</span><span class="clock-secs" id="clockSecs">:--</span></div>
            </div>
        </header>

        <!-- Global Summary Cards -->
        <div class="row g-4 mb-5 justify-content-center">
            <!-- Summary WiFi -->
            <div class="col-md-5">
                <div class="glass-card d-flex align-items-center justify-content-between p-4" style="background: linear-gradient(135deg, var(--card-bg) 60%, var(--primary-glow) 100%);">
                    <div>
                        <span class="metric-title font-weight-bold"><i class="fas fa-wifi text-emerald me-1"></i> Akumulasi Iuran WiFi (Seluruh Periode)</span>
                        <div class="d-flex gap-4 mt-2">
                            <div>
                                <small class="text-muted d-block small" style="font-size: 0.75rem;">LUNAS</small>
                                <span class="font-weight-bold text-emerald" style="font-size: 1.15rem;">Rp<?= number_format($wifiLunas, 0, ',', '.') ?></span>
                            </div>
                            <div>
                                <small class="text-muted d-block small" style="font-size: 0.75rem;">TUNGGAKAN</small>
                                <span class="font-weight-bold text-danger" style="font-size: 1.15rem;">Rp<?= number_format($wifiBelum, 0, ',', '.') ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="metric-icon" style="background: var(--primary-glow); color: var(--primary);">
                        <i class="fas fa-wifi"></i>
                    </div>
                </div>
            </div>

            <!-- Summary Listrik -->
            <div class="col-md-5">
                <div class="glass-card d-flex align-items-center justify-content-between p-4" style="background: linear-gradient(135deg, var(--card-bg) 60%, var(--primary-glow) 100%);">
                    <div>
                        <span class="metric-title font-weight-bold"><i class="fas fa-bolt text-emerald me-1"></i> Akumulasi Iuran Listrik (Seluruh Periode)</span>
                        <div class="d-flex gap-4 mt-2">
                            <div>
                                <small class="text-muted d-block small" style="font-size: 0.75rem;">LUNAS</small>
                                <span class="font-weight-bold text-emerald" style="font-size: 1.15rem;">Rp<?= number_format($listrikLunas, 0, ',', '.') ?></span>
                            </div>
                            <div>
                                <small class="text-muted d-block small" style="font-size: 0.75rem;">TUNGGAKAN</small>
                                <span class="font-weight-bold text-danger" style="font-size: 1.15rem;">Rp<?= number_format($listrikBelum, 0, ',', '.') ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="metric-icon" style="background: var(--primary-glow); color: var(--primary);">
                        <i class="fas fa-bolt"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Matrix Table Card -->
        <div class="glass-card mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <h5 class="m-0 font-weight-bold text-secondary">
                    <i class="fas fa-table-cells text-emerald me-2"></i>Matriks Status Transparansi Iuran (Juli 2025 - Januari 2027)
                </h5>
                
                <!-- Segmented Tabs for Matrix View Mode -->
                <div class="glass-tab-control">
                    <button type="button" class="btn-tab active" onclick="setMatrixMode('all')"><i class="fas fa-table-cells me-1"></i> Semua</button>
                    <button type="button" class="btn-tab" onclick="setMatrixMode('wifi')"><i class="fas fa-wifi me-1"></i> WiFi Saja</button>
                    <button type="button" class="btn-tab" onclick="setMatrixMode('listrik')"><i class="fas fa-bolt me-1"></i> Listrik Saja</button>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn-glass py-1 px-3" onclick="scrollMatrix('left')" title="Geser Kiri">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="btn-glass py-1 px-3" onclick="scrollMatrix('right')" title="Geser Kanan">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            
            <div class="table-responsive drag-scroll-container" id="matrixTableContainer">
                <table class="table table-glass table-matrix align-middle mode-all" id="matrixTable">
                    <thead>
                        <tr>
                            <th style="min-width: 180px; font-size: 0.9rem;">Nama Penghuni</th>
                            <?php foreach ($periods as $period): ?>
                                <th class="text-center" style="font-size: 0.8rem; min-width: 150px; background: rgba(255, 255, 255, 0.05);"><?= $period['label'] ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($penghuniList)): ?>
                            <?php foreach ($penghuniList as $p): ?>
                                <tr>
                                    <!-- Resident Name -->
                                    <td class="font-weight-bold" style="font-size: 0.95rem; color: var(--text-primary);">
                                        <i class="far fa-user text-emerald me-2"></i><?= $p['nama'] ?>
                                    </td>
                                    
                                    <!-- Monthly matrix cells -->
                                    <?php foreach ($periods as $period): ?>
                                        <?php 
                                        $key = $period['tahun'] . '-' . $period['bulan'];
                                        $wifiData = $statusMap[$p['id_penghuni']][$key]['wifi'] ?? ['status' => 'Belum Bayar', 'nominal_bayar' => 0];
                                        $listrikData = $statusMap[$p['id_penghuni']][$key]['listrik'] ?? ['status' => 'Belum Bayar', 'nominal_bayar' => 0];
                                        
                                        $wifiStatus = $wifiData['status'];
                                        $wifiPaid = $wifiData['nominal_bayar'];
                                        
                                        $listrikStatus = $listrikData['status'];
                                        $listrikPaid = $listrikData['nominal_bayar'];
                                        ?>
                                        <td>
                                            <!-- View 1: Semua Iuran (Side-by-side indicator pills) -->
                                            <div class="mode-all-view justify-content-center gap-2">
                                                <?php if ($wifiStatus === 'Lunas'): ?>
                                                    <div class="indicator-pill bg-emerald-dim" title="WiFi: Lunas">
                                                        <i class="fas fa-wifi"></i>
                                                        <span>Lunas</span>
                                                    </div>
                                                <?php elseif ($wifiStatus === 'Cicilan'): ?>
                                                    <div class="indicator-pill bg-warning-dim" title="WiFi: Cicil Rp<?= number_format($wifiPaid, 0, ',', '.') ?>">
                                                        <i class="fas fa-wifi"></i>
                                                        <span>Cicil</span>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="indicator-pill bg-danger-dim" title="WiFi: Belum Bayar">
                                                        <i class="fas fa-wifi"></i>
                                                        <span>Belum</span>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($listrikStatus === 'Lunas'): ?>
                                                    <div class="indicator-pill bg-emerald-dim" title="Listrik: Lunas">
                                                        <i class="fas fa-bolt"></i>
                                                        <span>Lunas</span>
                                                    </div>
                                                <?php elseif ($listrikStatus === 'Cicilan'): ?>
                                                    <div class="indicator-pill bg-warning-dim" title="Listrik: Cicil Rp<?= number_format($listrikPaid, 0, ',', '.') ?>">
                                                        <i class="fas fa-bolt"></i>
                                                        <span>Cicil</span>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="indicator-pill bg-danger-dim" title="Listrik: Belum Bayar">
                                                        <i class="fas fa-bolt"></i>
                                                        <span>Belum</span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <!-- View 2: WiFi Saja -->
                                            <div class="mode-wifi-view justify-content-center">
                                                <?php if ($wifiStatus === 'Lunas'): ?>
                                                    <span class="badge badge-status badge-lunas">
                                                        <i class="fas fa-wifi me-1"></i> Lunas
                                                    </span>
                                                <?php elseif ($wifiStatus === 'Cicilan'): ?>
                                                    <span class="badge badge-status badge-pending" title="Dibayar: Rp<?= number_format($wifiPaid, 0, ',', '.') ?>">
                                                        <i class="fas fa-wifi me-1"></i> Cicil Rp<?= number_format($wifiPaid, 0, ',', '.') ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-status badge-belum">
                                                        <i class="fas fa-wifi me-1"></i> Belum Bayar
                                                    </span>
                                                <?php endif; ?>
                                            </div>

                                            <!-- View 3: Listrik Saja -->
                                            <div class="mode-listrik-view justify-content-center">
                                                <?php if ($listrikStatus === 'Lunas'): ?>
                                                    <span class="badge badge-status badge-lunas">
                                                        <i class="fas fa-bolt me-1"></i> Lunas
                                                    </span>
                                                <?php elseif ($listrikStatus === 'Cicilan'): ?>
                                                    <span class="badge badge-status badge-pending" title="Dibayar: Rp<?= number_format($listrikPaid, 0, ',', '.') ?>">
                                                        <i class="fas fa-bolt me-1"></i> Cicil Rp<?= number_format($listrikPaid, 0, ',', '.') ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-status badge-belum">
                                                        <i class="fas fa-bolt me-1"></i> Belum Bayar
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3 text-muted small d-flex flex-wrap align-items-center gap-2">
                <span><i class="fas fa-circle-info text-emerald"></i> Gunakan tombol geser <i class="fas fa-chevron-left"></i> <i class="fas fa-chevron-right"></i> di kanan atas, seret tabel dengan mouse, atau geser langsung di layar HP Anda untuk melihat periode lainnya.</span>
            </div>
        </div>
    </div>

    <!-- Login Profile Selector Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content modal-glass p-4 border-0">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title font-weight-bold" id="loginModalLabel" style="color: var(--text-primary); letter-spacing: -0.5px;">Masuk Sebagai Admin</h5>
                    <button type="button" class="btn-close btn-glass p-2" data-bs-dismiss="modal" aria-label="Close" style="box-shadow: none; border-radius: 50%;"></button>
                </div>
                <div class="modal-body text-center pt-2">
                    <p class="text-secondary small mb-4">Pilih akun admin Anda untuk mengelola pembukuan.</p>
                    
                    <form action="<?= base_url('login') ?>" method="POST" id="loginForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="username" id="selectedUsername">
                        
                        <div class="profile-grid m-0" style="grid-template-columns: repeat(2, 1fr);">
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $user): ?>
                                    <?php 
                                    $userInit = substr($user['nama'], 0, 2);
                                    $adminLabel = $user['username'] === 'philip' ? 'Admin WiFi' : 'Admin Listrik';
                                    ?>
                                    <div class="profile-card" onclick="selectUser('<?= $user['username'] ?>')">
                                        <div class="profile-avatar">
                                            <?= $userInit ?>
                                        </div>
                                        <div class="profile-name"><?= $user['nama'] ?></div>
                                        <div class="profile-role" style="font-size: 0.75rem; color: var(--text-secondary);"><?= $adminLabel ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Core Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="<?= base_url('js/script.js') ?>"></script>
    
    <script>
        function selectUser(username) {
            document.getElementById('selectedUsername').value = username;
            
            Swal.fire({
                title: 'Sedang masuk...',
                text: 'Memuat dashboard untuk ' + username,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            setTimeout(() => {
                document.getElementById('loginForm').submit();
            }, 600);
        }

        function setMatrixMode(mode) {
            // Update active state on tab buttons
            const tabButtons = document.querySelectorAll('.glass-tab-control .btn-tab');
            tabButtons.forEach(btn => btn.classList.remove('active'));
            
            // Find which button was clicked and make it active
            if (window.event && window.event.currentTarget) {
                window.event.currentTarget.classList.add('active');
            } else {
                // Fallback for direct triggers or custom bindings
                const clickedBtn = Array.from(tabButtons).find(btn => btn.getAttribute('onclick').includes(mode));
                if (clickedBtn) clickedBtn.classList.add('active');
            }

            // Update class on table
            const table = document.getElementById('matrixTable');
            if (table) {
                table.className = 'table table-glass table-matrix align-middle mode-' + mode;
            }
        }

        // Easter Egg: Click 3 times on logo to login as Shaka (Super Admin)
        let clickCount = 0;
        const shakaTrigger = document.getElementById('shakaTrigger');
        if (shakaTrigger) {
            shakaTrigger.style.cursor = 'pointer';
            shakaTrigger.addEventListener('click', function() {
                clickCount++;
                if (clickCount === 3) {
                    clickCount = 0;
                    selectUser('shaka');
                }
                setTimeout(() => {
                    clickCount = 0;
                }, 2000);
            });
        }

        // Realtime Clock — smooth with tick animation
        (function() {
            const HARI  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            const BULAN = ['Januari','Februari','Maret','April','Mei','Juni',
                           'Juli','Agustus','September','Oktober','November','Desember'];
            let prevSec = -1;

            function updatePublicClock() {
                const now  = new Date();
                const hh   = String(now.getHours()).padStart(2, '0');
                const mm   = String(now.getMinutes()).padStart(2, '0');
                const ss   = String(now.getSeconds()).padStart(2, '0');
                const sec  = now.getSeconds();

                const dateEl = document.getElementById('clockDate');
                const hmEl   = document.getElementById('clockHM');
                const ssEl   = document.getElementById('clockSecs');
                const timeEl = document.getElementById('clockTime');

                if (!dateEl) return;

                dateEl.textContent = `${HARI[now.getDay()]}, ${now.getDate()} ${BULAN[now.getMonth()]} ${now.getFullYear()}`;

                if (sec !== prevSec) {
                    prevSec = sec;
                    if (hmEl) hmEl.textContent = `${hh}:${mm}`;
                    if (ssEl) ssEl.textContent = `:${ss}`;
                    if (timeEl) {
                        timeEl.classList.remove('ticking');
                        void timeEl.offsetWidth; // force reflow
                        timeEl.classList.add('ticking');
                    }
                }
            }

            updatePublicClock();
            setInterval(updatePublicClock, 500); // poll 500ms for crisp ticks
        })();


        // Show flash alerts if any
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata('success') ?>',
                confirmButtonColor: '#10b981'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan',
                text: '<?= session()->getFlashdata('error') ?>',
                confirmButtonColor: '#10b981'
            });
        <?php endif; ?>
    </script>
</body>
</html>
