<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="glass-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="m-0 font-weight-bold"><i class="fas fa-triangle-exclamation text-danger me-2"></i>Monitoring Tunggakan Pembayaran</h5>
        <div class="small text-muted font-weight-bold">
            Menampilkan semua tagihan dengan status <span class="text-danger">Belum Bayar</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-glass datatable">
            <thead>
                <tr>
                    <th>Nama Penghuni</th>
                    <th>Jenis Tagihan</th>
                    <th>Periode Tagihan</th>
                    <th>Nominal Tunggakan</th>
                    <th>Status</th>
                    <th class="text-center">Aksi Pengingat</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tunggakanList)): ?>
                    <?php foreach ($tunggakanList as $t): ?>
                        <tr>
                            <td class="font-weight-bold"><?= $t['nama_penghuni'] ?></td>
                            <td>
                                <span class="badge badge-status <?= $t['jenis_tagihan'] === 'wifi' ? 'badge-lunas' : 'badge-pending' ?>">
                                    <?= ucfirst($t['jenis_tagihan']) ?>
                                </span>
                            </td>
                            <td>
                                <?= date('F', mktime(0, 0, 0, $t['bulan'], 10)) ?> <?= $t['tahun'] ?>
                            </td>
                            <td class="font-weight-bold text-danger">
                                Rp<?= number_format($t['nominal'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <span class="badge badge-status badge-belum">Belum Bayar</span>
                            </td>
                            <td class="text-center">
                                <?php
                                // Generate a friendly WhatsApp message
                                $waMsg = "Halo " . $t['nama_penghuni'] . ", mengingatkan untuk pembayaran iuran " . ucfirst($t['jenis_tagihan']) . " bulan " . date('F', mktime(0,0,0,$t['bulan'],10)) . " " . $t['tahun'] . " sebesar Rp" . number_format($t['nominal'], 0, ',', '.') . " di Greenscreen Payment Monitoring. Silakan segera diupload ya. Terima kasih!";
                                $waUrl = "https://wa.me/?text=" . urlencode($waMsg);
                                ?>
                                <a href="<?= $waUrl ?>" target="_blank" class="btn-glass py-1 px-3 text-decoration-none" style="font-size: 0.8rem; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2); color: #10b981;">
                                    <i class="fab fa-whatsapp"></i> Hubungi WA
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
