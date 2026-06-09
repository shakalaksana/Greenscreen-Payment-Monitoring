<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="glass-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="m-0 font-weight-bold"><i class="fas fa-users text-emerald me-2"></i>Daftar Penghuni Kontrakan</h5>
        <a href="<?= base_url('penghuni/create') ?>" class="btn-glass btn-glass-primary py-2 px-3 text-decoration-none">
            <i class="fas fa-plus"></i> Tambah Penghuni
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-glass datatable">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role / Hak Akses</th>
                    <th>Tanggal Masuk</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($penghuni)): ?>
                    <?php foreach ($penghuni as $p): ?>
                        <?php
                        $displayRole = 'Penghuni';
                        if ($p['role'] === 'super_admin') $displayRole = 'Super Admin';
                        elseif ($p['role'] === 'admin_wifi') $displayRole = 'Admin WiFi';
                        elseif ($p['role'] === 'admin_listrik') $displayRole = 'Admin Listrik';
                        ?>
                        <tr>
                            <td class="font-weight-bold"><?= $p['nama'] ?></td>
                            <td><code><?= $p['username'] ?></code></td>
                            <td>
                                <span class="badge badge-status <?= $p['role'] === 'super_admin' ? 'badge-lunas' : ($p['role'] === 'penghuni' ? 'badge-belum' : 'badge-pending') ?>">
                                    <?= $displayRole ?>
                                </span>
                            </td>
                            <td><?= date('d M Y', strtotime($p['tanggal_masuk'])) ?></td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="<?= base_url('penghuni/edit/' . $p['id_penghuni']) ?>" class="btn-glass py-1 px-3 text-decoration-none" style="font-size: 0.8rem;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    
                                    <?php if (session()->get('username') !== $p['username']): ?>
                                        <a href="<?= base_url('penghuni/delete/' . $p['id_penghuni']) ?>" 
                                           class="btn-glass btn-glass-danger py-1 px-3 text-decoration-none delete-confirm" 
                                           data-name="<?= $p['nama'] ?>"
                                           style="font-size: 0.8rem;">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small py-1" style="font-style: italic;">Aktif (Diri Sendiri)</span>
                                    <?php endif; ?>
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
