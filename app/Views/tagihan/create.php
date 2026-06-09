<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="glass-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?= base_url('tagihan') ?>" class="btn-glass py-2 px-3 text-decoration-none">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <h5 class="m-0 font-weight-bold">Tambah Tagihan Secara Manual</h5>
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

            <form action="<?= base_url('tagihan/store') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="id_penghuni" class="form-label">Penghuni</label>
                    <select class="form-select form-glass" id="id_penghuni" name="id_penghuni" required>
                        <option value="" disabled selected>Pilih Penghuni</option>
                        <?php foreach ($penghuni as $p): ?>
                            <option value="<?= $p['id_penghuni'] ?>" <?= old('id_penghuni') == $p['id_penghuni'] ? 'selected' : '' ?>><?= $p['nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="jenis_tagihan" class="form-label">Jenis Tagihan</label>
                    <select class="form-select form-glass" id="jenis_tagihan" name="jenis_tagihan" required>
                        <option value="" disabled selected>Pilih Jenis</option>
                        <?php if ($role === 'super_admin'): ?>
                            <option value="wifi" <?= old('jenis_tagihan') === 'wifi' ? 'selected' : '' ?>>WiFi (Iuran WiFi)</option>
                            <option value="listrik" <?= old('jenis_tagihan') === 'listrik' ? 'selected' : '' ?>>Listrik (Iuran Listrik)</option>
                        <?php elseif ($role === 'admin_wifi'): ?>
                            <option value="wifi" selected>WiFi (Iuran WiFi)</option>
                        <?php elseif ($role === 'admin_listrik'): ?>
                            <option value="listrik" selected>Listrik (Iuran Listrik)</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="bulan" class="form-label">Bulan Periode</label>
                        <select class="form-select form-glass" id="bulan" name="bulan" required>
                            <?php for($m=1; $m<=12; $m++): ?>
                                <option value="<?= $m ?>" <?= (old('bulan') ?: date('n')) == $m ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m, 10)) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="tahun" class="form-label">Tahun Periode</label>
                        <select class="form-select form-glass" id="tahun" name="tahun" required>
                            <?php for($y=date('Y')-1; $y<=date('Y')+1; $y++): ?>
                                <option value="<?= $y ?>" <?= (old('tahun') ?: date('Y')) == $y ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nominal" class="form-label">Nominal Iuran (Rupiah)</label>
                    <input type="number" class="form-control form-glass" id="nominal" name="nominal" value="<?= old('nominal') ?>" placeholder="Masukkan nominal iuran" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status Pembayaran</label>
                    <select class="form-select form-glass" id="status" name="status" required>
                        <option value="Belum Bayar" <?= old('status') === 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                        <option value="Lunas" <?= old('status') === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="catatan" class="form-label"><i class="fas fa-comment-dots text-emerald me-1"></i>Keterangan Pembayaran <span class="text-muted small">(opsional)</span></label>
                    <div class="quick-chips mb-2">
                        <span class="chip" onclick="setChip('catatan', this)"><i class="fas fa-building-columns"></i> BCA</span>
                        <span class="chip" onclick="setChip('catatan', this)"><i class="fas fa-building-columns"></i> BNI</span>
                        <span class="chip" onclick="setChip('catatan', this)"><i class="fas fa-mobile-screen-button"></i> GoPay / Dana</span>
                        <span class="chip" onclick="setChip('catatan', this)"><i class="fas fa-money-bill-wave"></i> Cash</span>
                    </div>
                    <input type="text" class="form-control form-glass" id="catatan" name="catatan" maxlength="255" value="<?= old('catatan') ?>" placeholder="Misal: BCA, BNI, Cash...">
                </div>

                <div class="d-flex justify-content-end gap-3">
                    <button type="reset" class="btn-glass">Reset</button>
                    <button type="submit" class="btn-glass btn-glass-primary"><i class="fas fa-save"></i> Simpan Tagihan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Autofill nominal based on billing type selection
    const jenisSelect = document.getElementById('jenis_tagihan');
    const nominalInput = document.getElementById('nominal');
    
    const wifiNominal = 46250;
    const listrikNominal = 100000;

    function autofillNominal() {
        if (jenisSelect.value === 'wifi') {
            nominalInput.value = wifiNominal;
        } else if (jenisSelect.value === 'listrik') {
            nominalInput.value = listrikNominal;
        }
    }

    jenisSelect.addEventListener('change', autofillNominal);

    // Run once on load if a type is already selected (e.g. WiFi Admin or old input)
    if (jenisSelect.value && !nominalInput.value) {
        autofillNominal();
    }

    function setChip(inputId, chipEl) {
        const input = document.getElementById(inputId);
        if (!input) return;
        input.value = chipEl.textContent.trim();
        input.focus();
        chipEl.closest('.quick-chips').querySelectorAll('.chip').forEach(c => c.classList.remove('chip-active'));
        chipEl.classList.add('chip-active');
    }
</script>
<?= $this->endSection() ?>
