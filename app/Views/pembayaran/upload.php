<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="glass-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?= base_url('dashboard') ?>" class="btn-glass py-2 px-3 text-decoration-none">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <h5 class="m-0 font-weight-bold">Upload Bukti Pembayaran</h5>
            </div>

            <!-- Validation Error Alert -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger border-0 rounded-4" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Bill Details Alert Info -->
            <div class="p-3 mb-4 rounded-4 border" style="background: rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.15) !important;">
                <div class="row">
                    <div class="col-6 col-md-3">
                        <span class="text-secondary small">Nama Penghuni</span>
                        <div class="font-weight-bold"><?= $tagihan['nama_penghuni'] ?></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <span class="text-secondary small">Jenis Iuran</span>
                        <div class="font-weight-bold">
                            <span class="badge badge-status <?= $tagihan['jenis_tagihan'] === 'wifi' ? 'badge-lunas' : 'badge-pending' ?>">
                                <?= ucfirst($tagihan['jenis_tagihan']) ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <span class="text-secondary small">Periode</span>
                        <div class="font-weight-bold"><?= date('F', mktime(0, 0, 0, $tagihan['bulan'], 10)) ?> <?= $tagihan['tahun'] ?></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <span class="text-secondary small">Total Tagihan</span>
                        <div class="font-weight-bold text-emerald" style="font-size: 1.1rem;">Rp<?= number_format($tagihan['nominal'], 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>

            <form action="<?= base_url('pembayaran/store_upload/' . $tagihan['id_tagihan']) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="nomor_transaksi" class="form-label">Nomor Transaksi (Otomatis)</label>
                    <input type="text" class="form-control form-glass text-muted" id="nomor_transaksi" name="nomor_transaksi" value="<?= $nomor_transaksi ?>" readonly>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="nominal" class="form-label">Nominal Pembayaran (Rupiah)</label>
                        <input type="number" class="form-control form-glass font-weight-bold" id="nominal" name="nominal" value="<?= old('nominal', $tagihan['nominal']) ?>" required>
                        <small class="text-muted small">Samakan nominal dengan jumlah transfer Anda.</small>
                    </div>
                    <div class="col-md-6">
                        <label for="tanggal_bayar" class="form-label">Tanggal Transfer / Bayar</label>
                        <input type="date" class="form-control form-glass" id="tanggal_bayar" name="tanggal_bayar" value="<?= old('tanggal_bayar', date('Y-m-d')) ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="bukti_pembayaran" class="form-label">Foto Bukti Transfer (JPG, JPEG, PNG)</label>
                            <input class="form-control form-glass" type="file" id="bukti_pembayaran" name="bukti_pembayaran" accept="image/*" required>
                            <small class="text-muted">Ukuran file gambar maksimal adalah 5 MB.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preview Gambar Bukti</label>
                        <div class="image-preview-box" id="imagePreviewContainer">
                            <div class="placeholder-text">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Pilih foto bukti transfer</p>
                                <small class="text-muted">Maks. 5MB</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3">
                    <button type="reset" class="btn-glass">Reset</button>
                    <button type="submit" class="btn-glass btn-glass-primary"><i class="fas fa-paper-plane"></i> Kirim Bukti Transfer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
