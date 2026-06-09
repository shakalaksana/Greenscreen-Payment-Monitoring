<?php
// Set borders for cells
$borderStyle = 'style="border: 1px solid #000000; padding: 5px;"';
$headerStyle = 'style="background-color: #10b981; color: #ffffff; font-weight: bold; border: 1px solid #000000; padding: 8px;"';
?>
<table>
    <tr>
        <td colspan="6" style="font-size: 14pt; font-weight: bold; text-align: center;">LAPORAN KEUANGAN IURAN GREENSCREEN</td>
    </tr>
    <tr>
        <td colspan="6" style="font-size: 10pt; font-style: italic; text-align: center;">Diekspor pada: <?= date('d-m-Y H:i:s') ?></td>
    </tr>
    <tr>
        <td colspan="6"></td>
    </tr>
    <thead>
        <tr>
            <th <?= $headerStyle ?>>No.</th>
            <th <?= $headerStyle ?>>Periode</th>
            <th <?= $headerStyle ?>>Nama Penghuni</th>
            <th <?= $headerStyle ?>>Jenis Tagihan</th>
            <th <?= $headerStyle ?>>Nominal</th>
            <th <?= $headerStyle ?>>Status Pembayaran</th>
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
                    <td align="center" <?= $borderStyle ?>><?= $no++ ?></td>
                    <td <?= $borderStyle ?>><?= date('F', mktime(0, 0, 0, $t['bulan'], 10)) ?> <?= $t['tahun'] ?></td>
                    <td <?= $borderStyle ?>><?= esc($t['nama_penghuni']) ?></td>
                    <td align="center" <?= $borderStyle ?>><?= esc(ucfirst($t['jenis_tagihan'])) ?></td>
                    <td align="right" <?= $borderStyle ?>><?= $t['nominal'] ?></td>
                    <td align="center" <?= $borderStyle ?>><?= esc($t['status']) ?></td>
                </tr>
                <?php $total += $t['nominal']; ?>
            <?php endforeach; ?>
            <tr style="font-weight: bold;">
                <td colspan="4" align="right" <?= $borderStyle ?>>Total Nominal Keuangan:</td>
                <td align="right" <?= $borderStyle ?>><?= $total ?></td>
                <td <?= $borderStyle ?>></td>
            </tr>
        <?php else: ?>
            <tr>
                <td colspan="6" align="center" <?= $borderStyle ?>>Tidak ada data tagihan yang sesuai.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
