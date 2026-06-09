<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Filter Card -->
<div class="glass-card mb-4">
    <h5 class="mb-3 font-weight-bold"><i class="fas fa-filter text-emerald me-2"></i>Filter Pencatatan Iuran</h5>
    <form action="<?= base_url('pembayaran') ?>" method="GET" class="row g-2">
        
        <div class="col-6 <?= $role === 'super_admin' ? 'col-md-2' : 'col-md-3' ?>">
            <label for="id_penghuni" class="form-label">Penghuni</label>
            <select class="form-select form-glass" id="id_penghuni" name="id_penghuni">
                <option value="">Semua Penghuni</option>
                <?php foreach ($penghuni as $p): ?>
                    <option value="<?= $p['id_penghuni'] ?>" <?= $filter_penghuni == $p['id_penghuni'] ? 'selected' : '' ?>><?= $p['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($role === 'super_admin'): ?>
            <div class="col-6 col-md-2">
                <label for="jenis_tagihan" class="form-label">Jenis Iuran</label>
                <select class="form-select form-glass" id="jenis_tagihan" name="jenis_tagihan">
                    <option value="">Semua Jenis</option>
                    <option value="wifi" <?= $filter_jenis === 'wifi' ? 'selected' : '' ?>>WiFi</option>
                    <option value="listrik" <?= $filter_jenis === 'listrik' ? 'selected' : '' ?>>Listrik</option>
                </select>
            </div>
        <?php endif; ?>

        <div class="col-6 <?= $role === 'super_admin' ? 'col-md-2' : 'col-md-3' ?>">
            <label for="status" class="form-label">Status Pembayaran</label>
            <select class="form-select form-glass" id="status" name="status">
                <option value="">Semua Status</option>
                <option value="Lunas" <?= $filter_status === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                <option value="Belum Bayar" <?= $filter_status === 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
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
                <?php for($y=date('Y')-1; $y<=date('Y')+1; $y++): ?>
                    <option value="<?= $y ?>" <?= $filter_tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="col-12 col-md-2 d-flex align-items-end gap-2">
            <button type="submit" class="btn-glass btn-glass-primary w-100 justify-content-center py-2"><i class="fas fa-search"></i> Cari</button>
            <a href="<?= base_url('pembayaran') ?>" class="btn-glass w-100 justify-content-center py-2"><i class="fas fa-rotate-left"></i> Reset</a>
        </div>
    </form>
</div>

<!-- Bills Toggling Table -->
<div class="glass-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h5 class="m-0 font-weight-bold"><i class="fas fa-receipt text-emerald me-2"></i>Pencatatan Status Pembayaran Iuran</h5>
        <button type="button" class="btn-glass btn-glass-primary py-2 px-3" onclick="openRecordPaymentModal()">
            <i class="fas fa-plus-circle"></i> Catat Pembayaran Baru
        </button>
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
                    <th>Catatan</th>
                    <th class="text-center" style="width: 220px;">Aksi Pencatatan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tagihanList)): ?>
                    <?php foreach ($tagihanList as $t): ?>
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
                                <?php elseif ($t['status'] === 'Cicilan'): ?>
                                    <span class="badge badge-status badge-pending" title="Dibayar: Rp<?= number_format($t['nominal_bayar'], 0, ',', '.') ?>">Cicilan (Rp<?= number_format($t['nominal_bayar'], 0, ',', '.') ?>)</span>
                                <?php else: ?>
                                    <span class="badge badge-status badge-belum">Belum Bayar</span>
                                <?php endif; ?>
                            </td>
                            <td style="max-width: 180px;">
                                <?php if (!empty($t['catatan'])): ?>
                                    <span class="catatan-badge" title="<?= esc($t['catatan']) ?>">
                                        <i class="fas fa-comment-dots me-1"></i><?= esc($t['catatan']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted" style="font-size:0.8rem;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2 w-100 px-2">
                                    <?php if ($t['status'] === 'Lunas'): ?>
                                        <form action="<?= base_url('pembayaran/toggle/' . $t['id_tagihan']) ?>" method="POST" class="w-100">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-glass btn-glass-danger w-100 py-1 px-2" style="font-size: 0.78rem; justify-content: center;">
                                                <i class="fas fa-times-circle"></i> Tandai Belum Bayar
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form action="<?= base_url('pembayaran/toggle/' . $t['id_tagihan']) ?>" method="POST" class="w-50">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-glass btn-glass-primary w-100 py-1 px-2" style="font-size: 0.78rem; justify-content: center;">
                                                <i class="fas fa-check-circle"></i> Lunas
                                            </button>
                                        </form>
                                        <button type="button" class="btn-glass btn-glass-warning w-50 py-1 px-2" style="font-size: 0.78rem; justify-content: center; background: rgba(245, 158, 11, 0.15); border-color: rgba(245, 158, 11, 0.3); color: #f59e0b;" onclick="openPartialPaymentModal('<?= $t['id_tagihan'] ?>', '<?= esc($t['nama_penghuni']) ?>', '<?= $t['jenis_tagihan'] ?>', '<?= $t['nominal'] ?>', '<?= $t['nominal_bayar'] ?>', '<?= esc($t['catatan'] ?? '', 'js') ?>')">
                                            <i class="fas fa-wallet"></i> Cicil
                                        </button>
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

<?= $this->section('modals') ?>
<!-- Record Payment Modal -->
<div class="modal fade" id="recordPaymentModal" tabindex="-1" aria-labelledby="recordPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-glass p-4 border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold" id="recordPaymentModalLabel" style="color: var(--text-primary);">Catat Pembayaran Baru</h5>
                <button type="button" class="btn-close btn-glass p-2" data-bs-dismiss="modal" aria-label="Close" style="box-shadow: none; border-radius: 50%;"></button>
            </div>
            <form action="<?= base_url('pembayaran/record') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body pt-3">
                    <!-- Penghuni Select -->
                    <div class="mb-3">
                        <label for="modal_id_penghuni" class="form-label text-secondary small">Penghuni</label>
                        <select class="form-select form-glass" id="modal_id_penghuni" name="id_penghuni" required>
                            <option value="" disabled selected>Pilih Penghuni</option>
                            <?php foreach ($penghuni as $p): ?>
                                <option value="<?= $p['id_penghuni'] ?>"><?= $p['nama'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Jenis Tagihan Select -->
                    <div class="mb-3">
                        <label for="modal_jenis_tagihan" class="form-label text-secondary small">Jenis Iuran</label>
                        <select class="form-select form-glass" id="modal_jenis_tagihan" name="jenis_tagihan" required>
                            <?php if ($role === 'super_admin'): ?>
                                <option value="" disabled selected>Pilih Jenis</option>
                                <option value="wifi">WiFi (Rp46.250)</option>
                                <option value="listrik">Listrik (Rp100.000)</option>
                            <?php elseif ($role === 'admin_wifi'): ?>
                                <option value="wifi" selected>WiFi (Rp46.250)</option>
                            <?php elseif ($role === 'admin_listrik'): ?>
                                <option value="listrik" selected>Listrik (Rp100.000)</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Bulan & Tahun Select -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="modal_bulan" class="form-label text-secondary small">Bulan Periode</label>
                            <select class="form-select form-glass" id="modal_bulan" name="bulan" required>
                                <?php for($m=1; $m<=12; $m++): ?>
                                    <option value="<?= $m ?>" <?= date('n') == $m ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m, 10)) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="modal_tahun" class="form-label text-secondary small">Tahun Periode</label>
                            <select class="form-select form-glass" id="modal_tahun" name="tahun" required>
                                <?php for($y=date('Y')-1; $y<=date('Y')+1; $y++): ?>
                                    <option value="<?= $y ?>" <?= date('Y') == $y ? 'selected' : '' ?>><?= $y ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Catatan / Keterangan -->
                    <div class="mb-3">
                        <label for="modal_catatan" class="form-label text-secondary small"><i class="fas fa-comment-dots text-emerald me-1"></i>Keterangan Pembayaran <span class="text-muted">(opsional)</span></label>
                        <div class="quick-chips mb-2">
                            <span class="chip" onclick="setChip('modal_catatan', this)"><i class="fas fa-building-columns"></i> BCA</span>
                            <span class="chip" onclick="setChip('modal_catatan', this)"><i class="fas fa-building-columns"></i> BNI</span>
                            <span class="chip" onclick="setChip('modal_catatan', this)"><i class="fas fa-mobile-screen-button"></i> GoPay / Dana</span>
                            <span class="chip" onclick="setChip('modal_catatan', this)"><i class="fas fa-money-bill-wave"></i> Cash</span>
                        </div>
                        <input type="text" class="form-control form-glass" id="modal_catatan" name="catatan" maxlength="255" placeholder="Misal: BCA, BNI, Cash...">
                    </div>

                    <div class="p-3 bg-light rounded-4 border mb-2" style="background: rgba(255, 255, 255, 0.05) !important;">
                        <span class="small text-muted d-block mb-1"><i class="fas fa-info-circle text-emerald"></i> Catatan:</span>
                        <span class="small text-secondary">Pembayaran yang dicatatkan akan langsung dibuatkan tagihannya (jika belum ada) dan ditandai sebagai status <strong>Lunas</strong>.</span>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn-glass" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-glass btn-glass-primary"><i class="fas fa-save"></i> Catat Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Partial Payment Modal -->
<div class="modal fade" id="partialPaymentModal" tabindex="-1" aria-labelledby="partialPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-glass p-4 border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold" id="partialPaymentModalLabel" style="color: var(--text-primary);">Catat Cicilan Pembayaran</h5>
                <button type="button" class="btn-close btn-glass p-2" data-bs-dismiss="modal" aria-label="Close" style="box-shadow: none; border-radius: 50%;"></button>
            </div>
            <form action="<?= base_url('pembayaran/partial') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id_tagihan" id="partial_id_tagihan">
                <div class="modal-body pt-3">
                    <div class="p-3 bg-light rounded-4 border mb-3" style="background: rgba(255, 255, 255, 0.05) !important;">
                        <div class="row g-2 small">
                            <div class="col-6">
                                <span class="text-secondary">Penghuni:</span>
                                <div class="font-weight-bold text-primary" id="partial_nama_penghuni">-</div>
                            </div>
                            <div class="col-6">
                                <span class="text-secondary">Iuran / Total:</span>
                                <div class="font-weight-bold text-emerald" id="partial_jenis_tagihan">-</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="partial_nominal_bayar" class="form-label text-secondary small">Nominal yang Dibayar (Rp)</label>
                        <input type="number" class="form-control form-glass font-weight-bold" id="partial_nominal_bayar" name="nominal_bayar" min="1" step="any" required>
                        <div class="form-text small text-muted">Jika sama/melebihi total tagihan, status otomatis <strong>Lunas</strong>.</div>
                    </div>

                    <!-- Catatan Cicilan -->
                    <div class="mb-3">
                        <label for="partial_catatan" class="form-label text-secondary small"><i class="fas fa-comment-dots text-emerald me-1"></i>Keterangan Pembayaran <span class="text-muted">(opsional)</span></label>
                        <div class="quick-chips mb-2">
                            <span class="chip" onclick="setChip('partial_catatan', this)"><i class="fas fa-building-columns"></i> BCA</span>
                            <span class="chip" onclick="setChip('partial_catatan', this)"><i class="fas fa-building-columns"></i> BNI</span>
                            <span class="chip" onclick="setChip('partial_catatan', this)"><i class="fas fa-mobile-screen-button"></i> GoPay / Dana</span>
                            <span class="chip" onclick="setChip('partial_catatan', this)"><i class="fas fa-money-bill-wave"></i> Cash</span>
                        </div>
                        <input type="text" class="form-control form-glass" id="partial_catatan" name="catatan" maxlength="255" placeholder="Misal: BCA, BNI, Cash...">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn-glass" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-glass btn-glass-primary"><i class="fas fa-check"></i> Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function openRecordPaymentModal() {
        const modalEl = document.getElementById('recordPaymentModal');
        if (modalEl) {
            const modalInst = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalInst.show();
        }
    }

    function openPartialPaymentModal(id, nama, jenis, total, current, catatan) {
        document.getElementById('partial_id_tagihan').value = id;
        document.getElementById('partial_nama_penghuni').innerText = nama;
        document.getElementById('partial_jenis_tagihan').innerText = jenis.toUpperCase() + ' (Rp' + parseFloat(total).toLocaleString('id-ID') + ')';
        
        const inputBayar = document.getElementById('partial_nominal_bayar');
        inputBayar.value = current > 0 ? current : '';
        inputBayar.max = total;

        // Pre-fill catatan if exists
        const catatanEl = document.getElementById('partial_catatan');
        if (catatanEl) catatanEl.value = catatan || '';
        
        const modalEl = document.getElementById('partialPaymentModal');
        if (modalEl) {
            const modalInst = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalInst.show();
        }
    }

    // Quick chip helper — accepts input ID + chip element (this)
    function setChip(inputId, chipEl) {
        const input = document.getElementById(inputId);
        if (!input) return;

        // Extract text only (strip icon text), trim whitespace
        const label = chipEl.textContent.trim();
        input.value = label;
        input.focus();

        // Highlight active chip, deactivate siblings
        chipEl.closest('.quick-chips').querySelectorAll('.chip').forEach(c => c.classList.remove('chip-active'));
        chipEl.classList.add('chip-active');
    }
</script>
<?= $this->endSection() ?>
