<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="glass-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?= base_url('penghuni') ?>" class="btn-glass py-2 px-3 text-decoration-none">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <h5 class="m-0 font-weight-bold">Edit Informasi Penghuni</h5>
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

            <form action="<?= base_url('penghuni/update/' . $penghuni['id_penghuni']) ?>" method="POST">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control form-glass" id="nama" name="nama" value="<?= old('nama', $penghuni['nama']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username (Untuk Login)</label>
                    <input type="text" class="form-control form-glass" id="username" name="username" value="<?= old('username', $penghuni['username']) ?>" required>
                    <small class="text-muted text-xs">Username disamakan secara lowercase.</small>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Hak Akses / Role</label>
                    <select class="form-select form-glass" id="role" name="role" required>
                        <option value="penghuni" <?= old('role', $penghuni['role']) === 'penghuni' ? 'selected' : '' ?>>Penghuni (Biasa)</option>
                        <option value="super_admin" <?= old('role', $penghuni['role']) === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                        <option value="admin_wifi" <?= old('role', $penghuni['role']) === 'admin_wifi' ? 'selected' : '' ?>>Admin WiFi</option>
                        <option value="admin_listrik" <?= old('role', $penghuni['role']) === 'admin_listrik' ? 'selected' : '' ?>>Admin Listrik</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk Kontrakan</label>
                    <input type="date" class="form-control form-glass" id="tanggal_masuk" name="tanggal_masuk" value="<?= old('tanggal_masuk', $penghuni['tanggal_masuk']) ?>" required>
                </div>

                <div class="d-flex justify-content-end gap-3">
                    <button type="reset" class="btn-glass">Reset</button>
                    <button type="submit" class="btn-glass btn-glass-primary"><i class="fas fa-save"></i> Perbarui Penghuni</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
