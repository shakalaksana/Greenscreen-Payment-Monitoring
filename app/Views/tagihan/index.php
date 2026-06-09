<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="glass-card mb-4">
    <h5 class="mb-3 font-weight-bold"><i class="fas fa-filter text-emerald me-2"></i>Filter Tagihan</h5>
    <form action="<?= base_url('tagihan') ?>" method="GET" class="row g-2">
        <div class="col-6 col-md-3">
            <label for="id_penghuni" class="form-label">Penghuni</label>
            <select class="form-select form-glass" id="id_penghuni" name="id_penghuni">
                <option value="">Semua Penghuni</option>
                <?php foreach ($penghuni as $p): ?>
                    <option value="<?= $p['id_penghuni'] ?>" <?= $filter_penghuni == $p['id_penghuni'] ? 'selected' : '' ?>><?= $p['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="col-6 col-md-2">
            <label for="bulan" class="form-label">Bulan</label>
            <select class="form-select form-glass" id="bulan" name="bulan">
                <option value="">Semua Bulan</option>
                <?php for($m=1; $m<=12; $m++): ?>
                    <option value="<?= $m ?>" <?= $filter_bulan == $m ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m, 10)) ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label for="tahun" class="form-label">Tahun</label>
            <select class="form-select form-glass" id="tahun" name="tahun">
                <option value="">Semua Tahun</option>
                <?php for($y=date('Y')-2; $y<=date('Y')+1; $y++): ?>
                    <option value="<?= $y ?>" <?= $filter_tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="col-6 col-md-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select form-glass" id="status" name="status">
                <option value="">Semua Status</option>
                <option value="Belum Bayar" <?= $filter_status === 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                <option value="Lunas" <?= $filter_status === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
            </select>
        </div>

        <div class="col-12 col-md-2 d-flex align-items-end gap-2">
            <button type="submit" class="btn-glass btn-glass-primary w-100 justify-content-center py-2"><i class="fas fa-search"></i> Cari</button>
            <a href="<?= base_url('tagihan') ?>" class="btn-glass w-100 justify-content-center py-2"><i class="fas fa-rotate-left"></i> Reset</a>
        </div>
    </form>
</div>

<!-- Bills Table -->
<div class="glass-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="m-0 font-weight-bold"><i class="fas fa-table-list text-emerald me-2"></i>Daftar Tagihan Terdaftar</h5>
        <a href="<?= base_url('tagihan/create') ?>" class="btn-glass btn-glass-primary py-2 px-3 text-decoration-none">
            <i class="fas fa-plus"></i> Tambah Tagihan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-glass datatable" data-order-col="0" data-order-dir="desc">
            <thead>
                <tr>
                    <th>Bulan / Tahun</th>
                    <th>Nama Penghuni</th>
                    <th>Jenis Tagihan</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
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
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="<?= base_url('tagihan/edit/' . $t['id_tagihan']) ?>" class="btn-glass py-1 px-3 text-decoration-none" style="font-size: 0.8rem;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?= base_url('tagihan/delete/' . $t['id_tagihan']) ?>" 
                                       class="btn-glass btn-glass-danger py-1 px-3 text-decoration-none delete-confirm" 
                                       data-name="tagihan <?= $t['jenis_tagihan'] ?> <?= $t['nama_penghuni'] ?>"
                                       style="font-size: 0.8rem;">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
