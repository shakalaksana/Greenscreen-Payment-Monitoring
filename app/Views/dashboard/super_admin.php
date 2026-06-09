<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <!-- Card 1: Jumlah Penghuni -->
    <div class="col-6 col-md-4">
        <div class="glass-card metric-card">
            <div>
                <span class="metric-title">Jumlah Penghuni</span>
                <div class="metric-value"><?= $totalPenghuni ?> <span style="font-size: 1rem; font-weight: 500; color: var(--text-secondary);">Orang</span></div>
                <small class="text-muted"><i class="fas fa-check-circle text-emerald"></i> Semua Akun Aktif</small>
            </div>
            <div class="metric-icon">
                <i class="fas fa-user-group"></i>
            </div>
        </div>
    </div>
    
    <!-- Card 2: Total Iuran WiFi -->
    <div class="col-6 col-md-4">
        <div class="glass-card metric-card">
            <div>
                <span class="metric-title">Tagihan WiFi / Bulan</span>
                <div class="metric-value">Rp<?= number_format($totalTagihanWifi, 0, ',', '.') ?></div>
                <small class="text-emerald font-weight-bold">Rp<?= number_format($wifiPerOrang, 0, ',', '.') ?> <span class="text-muted">/ orang</span></small>
            </div>
            <div class="metric-icon">
                <i class="fas fa-wifi text-emerald"></i>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Iuran Listrik -->
    <div class="col-12 col-md-4">
        <div class="glass-card metric-card">
            <div>
                <span class="metric-title">Tagihan Listrik / Bulan</span>
                <div class="metric-value">Rp<?= number_format($totalTagihanListrik, 0, ',', '.') ?></div>
                <small class="text-emerald font-weight-bold">Rp<?= number_format($listrikPerOrang, 0, ',', '.') ?> <span class="text-muted">/ orang</span></small>
            </div>
            <div class="metric-icon">
                <i class="fas fa-bolt text-emerald"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Card 4: Total Iuran Gabungan -->
    <div class="col-6 col-md-6">
        <div class="glass-card metric-card" style="background: linear-gradient(135deg, var(--card-bg) 60%, var(--primary-glow) 100%);">
            <div>
                <span class="metric-title">Total Iuran Bulanan</span>
                <div class="metric-value" style="color: var(--primary);">Rp<?= number_format($totalIuranBulanan, 0, ',', '.') ?></div>
                <small class="text-muted"><i class="fas fa-circle-info"></i> WiFi + Listrik 6 Penghuni</small>
            </div>
            <div class="metric-icon" style="background: var(--primary); color: white;">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>

    <!-- Card 5: Total Tagihan Gabungan Per Orang -->
    <div class="col-6 col-md-6">
        <div class="glass-card metric-card">
            <div>
                <span class="metric-title">Total Iuran / Orang / Bulan</span>
                <div class="metric-value">Rp<?= number_format($wifiPerOrang + $listrikPerOrang, 0, ',', '.') ?></div>
                <small class="text-muted"><i class="fas fa-circle-nodes"></i> WiFi (46.250) + Listrik (100.000)</small>
            </div>
            <div class="metric-icon">
                <i class="fas fa-credit-card"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-5">
    <!-- Grafik Pembayaran Bulanan -->
    <div class="col-lg-4">
        <div class="glass-card h-100">
            <h5 class="mb-4 font-weight-bold"><i class="fas fa-circle-dot text-emerald me-2"></i>Status Pembayaran</h5>
            <div class="chart-container" style="position: relative; height:240px;">
                <canvas id="paymentStatusChart"></canvas>
            </div>
            <div class="text-center mt-3 text-muted small">
                Status tagihan keseluruhan dalam sistem
            </div>
        </div>
    </div>
    
    <!-- Grafik Detail WiFi vs Listrik (Rupiah) -->
    <div class="col-lg-8">
        <div class="glass-card h-100">
            <h5 class="mb-4 font-weight-bold"><i class="fas fa-chart-simple text-emerald me-2"></i>Iuran WiFi & Listrik (Rupiah)</h5>
            <div class="chart-container" style="position: relative; height:240px;">
                <canvas id="wifiListrikChart"></canvas>
            </div>
            <div class="text-center mt-3 text-muted small">
                Perbandingan nominal Lunas, Pending, dan Tunggakan berdasarkan jenis iuran
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // 1. Chart Status Pembayaran (Doughnut)
    const ctxStatus = document.getElementById('paymentStatusChart').getContext('2d');
    
    // Theme colors
    const isDarkMode = document.body.classList.contains('dark-mode');
    const labelColor = isDarkMode ? '#94a3b8' : '#64748b';
    
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['Lunas', 'Belum Bayar'],
            datasets: [{
                data: [
                    <?= $chartStatus['Lunas'] ?>, 
                    <?= $chartStatus['Belum Bayar'] ?>
                ],
                backgroundColor: ['#10b981', '#ef4444'],
                borderWidth: 2,
                borderColor: isDarkMode ? '#1e293b' : '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: labelColor,
                        padding: 15,
                        font: {
                            family: 'Plus Jakarta Sans',
                            size: 11
                        }
                    }
                }
            },
            cutout: '75%'
        }
    });

    // 2. Chart Iuran WiFi vs Listrik (Bar Chart)
    const ctxWifiListrik = document.getElementById('wifiListrikChart').getContext('2d');
    new Chart(ctxWifiListrik, {
        type: 'bar',
        data: {
            labels: ['Iuran WiFi', 'Iuran Listrik'],
            datasets: [
                {
                    label: 'Lunas',
                    data: [<?= $chartWifi['Lunas'] ?>, <?= $chartListrik['Lunas'] ?>],
                    backgroundColor: '#10b981',
                    borderRadius: 8
                },
                {
                    label: 'Belum Bayar',
                    data: [<?= $chartWifi['Belum Bayar'] ?>, <?= $chartListrik['Belum Bayar'] ?>],
                    backgroundColor: '#ef4444',
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: labelColor,
                        font: {
                            family: 'Plus Jakarta Sans',
                            size: 11
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: labelColor,
                        font: {
                            family: 'Plus Jakarta Sans'
                        }
                    }
                },
                y: {
                    grid: {
                        color: isDarkMode ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        color: labelColor,
                        font: {
                            family: 'Plus Jakarta Sans'
                        },
                        callback: function(value) {
                            return 'Rp' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>
