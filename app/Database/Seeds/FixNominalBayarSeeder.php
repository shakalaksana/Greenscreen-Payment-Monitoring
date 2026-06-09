<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FixNominalBayarSeeder extends Seeder
{
    public function run()
    {
        // Fix: set nominal_bayar = nominal for all rows with status = 'Lunas'
        $affected = $this->db->query("UPDATE tagihan SET nominal_bayar = nominal WHERE status = 'Lunas'");
        $rows = $this->db->affectedRows();
        echo "Fixed {$rows} rows: SET nominal_bayar = nominal WHERE status = 'Lunas'" . PHP_EOL;

        // Verify
        $result = $this->db->query("SELECT COUNT(*) as cnt, SUM(nominal_bayar) as total_bayar, SUM(nominal - nominal_bayar) as total_sisa FROM tagihan")->getRowArray();
        echo "Verification: total_bayar = Rp" . number_format($result['total_bayar'], 0, ',', '.') . ", total_sisa = Rp" . number_format($result['total_sisa'], 0, ',', '.') . PHP_EOL;
    }
}
