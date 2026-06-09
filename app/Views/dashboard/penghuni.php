<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Resident Personal Stats -->
<div class="row g-4 mb-4">
    <!-- Card 1: Tunggakan Tagihan -->
    <div class="col-md-4 col-lg-4">
        <div class="glass-card metric-card" style="border-left: 4px solid var(--status-danger);">
            <div>
                <span class="metric-title">Belum Dibayar</span>
                <div class="metric-value text-danger"><?= $myUnpaidCount ?> <span style="font-size: 1rem; font-weight: 500; color: var(--text-secondary);">Tagihan</span></div>
                <small class="text-muted">Harap segera dilunasi</small>
            </div>
            <div class="metric-icon" style="background: var(--status-danger-bg); color: var(--status-danger);">
                <i class="fas fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>

    <!-- Card 2: Tagihan Lunas -->
    <div class="col-md-4 col-lg-4">
        <div class="glass-card metric-card" style="border-left: 4px solid var(--status-success);">
            <div>
                <span class="metric-title">Telah Lunas</span>
                <div class="metric-value text-emerald"><?= $myPaidCount ?> <span style="font-size: 1rem; font-weight: 500; color: var(--text-secondary);">Tagihan</span></div>
                <small class="text-muted">Terima kasih atas partisipasinya</small>
            </div>
            <div class="metric-icon" style="background: var(--status-success-bg); color: var(--status-success);">
                <i class="fas fa-circle-check"></i>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Nominal Terbayar -->
    <div class="col-md-4 col-lg-4">
        <div class="glass-card metric-card">
            <div>
                <span class="metric-title">Total Terbayar</span>
                <div class="metric-value" style="color: var(--primary);">Rp<?= number_format($myPaidTotal, 0, ',', '.') ?></div>
                <small class="text-muted">Akumulasi iuran Anda</small>
            </div>
            <div class="metric-icon">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>
</div>

<!-- Bills List -->
<div class="glass-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="m-0 font-weight-bold"><i class="fas fa-file-invoice-dollar text-emerald me-2"></i>Daftar Tagihan Anda</h5>
    </div>

    <div class="table-responsive">
        <table class="table table-glass datatable" data-order-col="0" data-order-dir="desc">
            <thead>
                <tr>
                    <th>Bulan / Tahun</th>
                    <th>Jenis Iuran</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($myBills)): ?>
                    <?php foreach ($myBills as $b): ?>
                        <tr>
                            <td class="font-weight-bold" data-order="<?= $b['tahun'] . str_pad($b['bulan'], 2, '0', STR_PAD_LEFT) ?>">
                                <?= date('F', mktime(0, 0, 0, $b['bulan'], 10, $b['tahun'])) ?> <?= $b['tahun'] ?>
                            </td>
                            <td>
                                <span class="badge badge-status <?= $b['jenis_tagihan'] === 'wifi' ? 'badge-lunas' : 'badge-pending' ?>">
                                    <?= ucfirst($b['jenis_tagihan']) ?>
                                </span>
                            </td>
                            <td class="font-weight-bold">Rp<?= number_format($b['nominal'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($b['status'] === 'Lunas'): ?>
                                    <span class="badge badge-status badge-lunas">Lunas</span>
                                <?php elseif ($b['status'] === 'Cicilan'): ?>
                                    <span class="badge badge-status badge-pending" title="Dibayar: Rp<?= number_format($b['nominal_bayar'], 0, ',', '.') ?>">Cicilan (Rp<?= number_format($b['nominal_bayar'], 0, ',', '.') ?>)</span>
                                <?php else: ?>
                                    <span class="badge badge-status badge-belum">Belum Bayar</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($b['status'] === 'Belum Bayar'): ?>
                                    <span class="text-danger small font-weight-bold"><i class="fas fa-exclamation-circle"></i> Belum Lunas</span>
                                <?php elseif ($b['status'] === 'Cicilan'): ?>
                                    <span class="text-warning small font-weight-bold"><i class="fas fa-spinner"></i> Dibayar Sebagian</span>
                                <?php else: ?>
                                    <span class="text-emerald small font-weight-bold"><i class="fas fa-check-circle"></i> Transaksi Berhasil</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- handled by Datatables if empty, but good fallback -->
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
