<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
// Maintain GET query parameters for exports
$queryString = $_SERVER['QUERY_STRING'] ?? '';
$pdfUrl = base_url('laporan/pdf') . ($queryString ? '?' . $queryString : '');
$excelUrl = base_url('laporan/excel') . ($queryString ? '?' . $queryString : '');
?>

<!-- Filter Laporan -->
<div class="glass-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="m-0 font-weight-bold"><i class="fas fa-filter text-emerald me-2"></i>Filter Laporan Keuangan</h5>
        <div class="d-flex gap-2">
            <a href="<?= $pdfUrl ?>" target="_blank" class="btn-glass btn-glass-danger py-2 px-3 text-decoration-none">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
            <a href="<?= $excelUrl ?>" class="btn-glass btn-glass-primary py-2 px-3 text-decoration-none" style="background: rgba(16, 185, 129, 0.15); border-color: rgba(16, 185, 129, 0.25); color: #10b981;">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
        </div>
    </div>

    <form action="<?= base_url('laporan') ?>" method="GET" class="row g-3">
        <div class="col-md-3">
            <label for="id_penghuni" class="form-label">Penghuni</label>
            <select class="form-select form-glass" id="id_penghuni" name="id_penghuni">
                <option value="">Semua Penghuni</option>
                <?php foreach ($penghuni as $p): ?>
                    <option value="<?= $p['id_penghuni'] ?>" <?= $filter_penghuni == $p['id_penghuni'] ? 'selected' : '' ?>><?= $p['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($role === 'super_admin'): ?>
            <div class="col-md-3">
                <label for="jenis_tagihan" class="form-label">Jenis Iuran</label>
                <select class="form-select form-glass" id="jenis_tagihan" name="jenis_tagihan">
                    <option value="">Semua Jenis</option>
                    <option value="wifi" <?= $filter_jenis === 'wifi' ? 'selected' : '' ?>>WiFi</option>
                    <option value="listrik" <?= $filter_jenis === 'listrik' ? 'selected' : '' ?>>Listrik</option>
                </select>
            </div>
        <?php endif; ?>

        <div class="col-md-2">
            <label for="bulan" class="form-label">Bulan</label>
            <select class="form-select form-glass" id="bulan" name="bulan">
                <option value="">Semua Bulan</option>
                <?php for($m=1; $m<=12; $m++): ?>
                    <option value="<?= $m ?>" <?= $filter_bulan == $m ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m, 10)) ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="col-md-2">
            <label for="tahun" class="form-label">Tahun</label>
            <select class="form-select form-glass" id="tahun" name="tahun">
                <option value="">Semua Tahun</option>
                <?php for($y=date('Y')-2; $y<=date('Y')+1; $y++): ?>
                    <option value="<?= $y ?>" <?= $filter_tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="col-md-2">
            <label for="status" class="form-label">Status</label>
            <select class="form-select form-glass" id="status" name="status">
                <option value="">Semua Status</option>
                <option value="Belum Bayar" <?= $filter_status === 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                <option value="Lunas" <?= $filter_status === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
            </select>
        </div>

        <div class="col-12 mt-4 text-end">
            <a href="<?= base_url('laporan') ?>" class="btn-glass"><i class="fas fa-rotate-left"></i> Reset Filter</a>
            <button type="submit" class="btn-glass btn-glass-primary"><i class="fas fa-search"></i> Terapkan Filter</button>
        </div>
    </form>
</div>

<!-- Laporan Table Card -->
<div class="glass-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="m-0 font-weight-bold"><i class="fas fa-file-medical-trend text-emerald me-2"></i>Hasil Laporan</h5>
        
        <?php
        // Calculate dynamic total in report
        $totalNominal = 0;
        foreach ($tagihan as $t) {
            $totalNominal += $t['nominal'];
        }
        ?>
        <div class="glass-card py-2 px-3 m-0 font-weight-bold" style="border-radius: 16px; font-size: 0.9rem; background: var(--primary-glow); border-color: rgba(16, 185, 129, 0.25);">
            Total Nominal: <span class="text-emerald">Rp<?= number_format($totalNominal, 0, ',', '.') ?></span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-glass datatable" data-order-col="0" data-order-dir="desc">
            <thead>
                <tr>
                    <th>Bulan / Tahun</th>
                    <th>Nama Penghuni</th>
                    <th>Jenis Iuran</th>
                    <th>Nominal</th>
                    <th>Status Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tagihan)): ?>
                    <?php foreach ($tagihan as $t): ?>
                        <tr>
                            <td class="font-weight-bold" data-order="<?= $t['tahun'] . str_pad($t['bulan'], 2, '0', STR_PAD_LEFT) ?>">
                                <?= date('F', mktime(0, 0, 0, $t['bulan'], 10, $t['tahun'])) ?> <?= $t['tahun'] ?>
                            </td>
                            <td><?= $t['nama_penghuni'] ?></td>
                            <td>
                                <span class="badge badge-status <?= $t['jenis_tagihan'] === 'wifi' ? 'badge-lunas' : 'badge-pending' ?>">
                                    <?= ucfirst($t['jenis_tagihan']) ?>
                                </span>
                            </td>
                            <td class="font-weight-bold">Rp<?= number_format($t['nominal'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($t['status'] === 'Lunas'): ?>
                                    <span class="badge badge-status badge-lunas">Lunas</span>
                                <?php else: ?>
                                    <span class="badge badge-status badge-belum">Belum Bayar</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
