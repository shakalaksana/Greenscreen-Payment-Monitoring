<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - Greenscreen</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #ffffff;
            color: #000000;
            font-family: 'Times New Roman', Times, serif;
            padding: 2rem;
        }
        .report-header {
            text-align: center;
            border-bottom: 3px double #000000;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        .report-header h2 {
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .report-header p {
            margin: 5px 0 0 0;
            font-style: italic;
        }
        .filter-info {
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }
        .filter-info table {
            width: auto;
        }
        .filter-info td {
            padding: 2px 10px 2px 0;
        }
        .table-report {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3rem;
        }
        .table-report th {
            background-color: #f1f5f9;
            border: 1px solid #000000;
            padding: 8px 12px;
            font-weight: bold;
            text-align: center;
            font-size: 0.9rem;
            text-transform: uppercase;
        }
        .table-report td {
            border: 1px solid #000000;
            padding: 8px 12px;
            font-size: 0.95rem;
        }
        .signature-box {
            float: right;
            text-align: center;
            width: 250px;
            margin-top: 2rem;
        }
        .signature-line {
            margin-top: 4.5rem;
            border-top: 1px solid #000000;
            font-weight: bold;
        }
        @media print {
            .btn-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Print Trigger Button (Hidden in Print Mode) -->
        <div class="text-end mb-4 btn-print">
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak Laporan / Simpan PDF</button>
        </div>

        <!-- Report Header / Kop Surat -->
        <div class="report-header">
            <h2>Laporan Pembayaran Iuran Kontrakan Greenscreen</h2>
            <p>Memonitor Transparansi Pembayaran Iuran WiFi & Listrik Bulanan Penghuni</p>
        </div>

        <!-- Filter Metadata -->
        <div class="filter-info">
            <h6 class="font-weight-bold mb-2">Parameter Laporan:</h6>
            <table>
                <tr>
                    <td>Penghuni</td>
                    <td>: <strong><?= esc($filters['penghuni']) ?></strong></td>
                </tr>
                <tr>
                    <td>Jenis Iuran</td>
                    <td>: <strong><?= esc(ucfirst($filters['jenis'])) ?></strong></td>
                </tr>
                <tr>
                    <td>Periode</td>
                    <td>: <strong><?= esc($filters['bulan'] != 'Semua' ? date('F', mktime(0,0,0,$filters['bulan'], 10)) : 'Semua') ?> / <?= esc($filters['tahun']) ?></strong></td>
                </tr>
                <tr>
                    <td>Status Verifikasi</td>
                    <td>: <strong><?= esc($filters['status']) ?></strong></td>
                </tr>
                <tr>
                    <td>Tanggal Cetak</td>
                    <td>: <strong><?= date('d-m-Y H:i:s') ?></strong></td>
                </tr>
            </table>
        </div>

        <!-- Main Data Table -->
        <table class="table-report">
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th>Periode</th>
                    <th>Nama Penghuni</th>
                    <th>Jenis Iuran</th>
                    <th>Nominal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tagihan)): ?>
                    <?php 
                    $no = 1; 
                    $total = 0;
                    ?>
                    <?php foreach ($tagihan as $t): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= date('F', mktime(0, 0, 0, $t['bulan'], 10)) ?> <?= $t['tahun'] ?></td>
                            <td><?= esc($t['nama_penghuni']) ?></td>
                            <td class="text-center"><?= esc(ucfirst($t['jenis_tagihan'])) ?></td>
                            <td class="text-end font-weight-bold">Rp<?= number_format($t['nominal'], 0, ',', '.') ?></td>
                            <td class="text-center"><?= esc($t['status']) ?></td>
                        </tr>
                        <?php $total += $t['nominal']; ?>
                    <?php endforeach; ?>
                    <tr style="font-weight: bold; background-color: #f8fafc;">
                        <td colspan="4" class="text-end">Total Nominal Keuangan:</td>
                        <td class="text-end">Rp<?= number_format($total, 0, ',', '.') ?></td>
                        <td></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-3">Tidak ada data tagihan yang sesuai dengan filter.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Signatures -->
        <div class="row">
            <div class="col-12">
                <div class="signature-box">
                    <p>Mengetahui,</p>
                    <p>Super Admin Greenscreen</p>
                    <div class="signature-line">
                        Shaka
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Automatically Trigger Print Dialog -->
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
