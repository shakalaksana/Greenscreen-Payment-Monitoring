<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <!-- Card 1: Jumlah Penghuni -->
    <div class="col-md-4 col-lg-4">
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
    
    <!-- Card 2: Total Iuran Listrik -->
    <div class="col-md-4 col-lg-4">
        <div class="glass-card metric-card" style="background: linear-gradient(135deg, var(--card-bg) 60%, var(--primary-glow) 100%);">
            <div>
                <span class="metric-title">Tagihan Listrik Kontrakan</span>
                <div class="metric-value" style="color: var(--primary);">Rp<?= number_format($totalTagihanListrik, 0, ',', '.') ?></div>
                <small class="text-muted"><i class="fas fa-circle-info"></i> Total tagihan per bulan</small>
            </div>
            <div class="metric-icon" style="background: var(--primary); color: white;">
                <i class="fas fa-bolt"></i>
            </div>
        </div>
    </div>

    <!-- Card 3: Listrik Per Orang -->
    <div class="col-md-4 col-lg-4">
        <div class="glass-card metric-card">
            <div>
                <span class="metric-title">Tagihan Listrik / Orang</span>
                <div class="metric-value">Rp<?= number_format($listrikPerOrang, 0, ',', '.') ?></div>
                <small class="text-muted"><i class="fas fa-circle-nodes"></i> Tetap Rp100.000 / orang</small>
            </div>
            <div class="metric-icon">
                <i class="fas fa-credit-card"></i>
            </div>
        </div>
    </div>
</div>

<!-- Chart & Info Grid -->
<div class="row g-4 mb-5">
    <!-- Chart Listrik -->
    <div class="col-lg-8">
        <div class="glass-card h-100">
            <h5 class="mb-4 font-weight-bold"><i class="fas fa-chart-simple text-emerald me-2"></i>Status Keuangan Listrik (Rupiah)</h5>
            <div class="chart-container" style="position: relative; height:240px;">
                <canvas id="listrikChart"></canvas>
            </div>
            <div class="text-center mt-3 text-muted small">
                Status total nominal uang iuran listrik berdasarkan verifikasi
            </div>
        </div>
    </div>

    <!-- Quick info card -->
    <div class="col-lg-4">
        <div class="glass-card h-100 d-flex flex-column justify-content-between">
            <div>
                <h5 class="mb-3 font-weight-bold"><i class="fas fa-circle-info text-emerald me-2"></i>Aturan Iuran Listrik</h5>
                <p class="text-muted small mb-3">Tagihan iuran listrik Greenscreen bersifat tetap Rp100.000 per orang per bulan. Nominal ini digunakan untuk iuran operasional listrik bersama.</p>
                <div class="p-3 bg-light rounded-4 border" style="background: rgba(255, 255, 255, 0.15) !important;">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span>Tagihan Per Orang:</span>
                        <span class="font-weight-bold">Rp100.000</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span>Jumlah Penghuni:</span>
                        <span class="font-weight-bold"><?= $totalPenghuni ?> Orang</span>
                    </div>
                    <hr class="my-2 border-dashed">
                    <div class="d-flex justify-content-between small text-emerald font-weight-bold">
                        <span>Total Akumulasi:</span>
                        <span>Rp<?= number_format($totalTagihanListrik, 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <a href="<?= base_url('pembayaran') ?>" class="btn-glass btn-glass-primary w-100 text-center justify-content-center">
                    <i class="fas fa-receipt"></i> Verifikasi Pembayaran Listrik
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Listrik Chart Status (Bar)
    const ctxListrik = document.getElementById('listrikChart').getContext('2d');
    const isDarkMode = document.body.classList.contains('dark-mode');
    const labelColor = isDarkMode ? '#94a3b8' : '#64748b';

    new Chart(ctxListrik, {
        type: 'bar',
        data: {
            labels: ['Lunas', 'Belum Bayar'],
            datasets: [{
                label: 'Nominal Listrik',
                data: [
                    <?= $chartListrik['Lunas'] ?>, 
                    <?= $chartListrik['Belum Bayar'] ?>
                ],
                backgroundColor: ['#10b981', '#ef4444'],
                borderRadius: 12,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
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
