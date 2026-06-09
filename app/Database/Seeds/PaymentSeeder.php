<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        
        // 1. Fetch all residents
        $penghuniList = $db->table('penghuni')->get()->getResultArray();
        
        if (empty($penghuniList)) {
            echo "Error: No residents found in the 'penghuni' table.\n";
            return;
        }

        // 2. Define the target periods (July 2025 to April 2026)
        $periods = [];
        
        // 2025: Months 7 to 12
        for ($m = 7; $m <= 12; $m++) {
            $periods[] = ['bulan' => $m, 'tahun' => 2025];
        }
        
        // 2026: Months 1 to 4
        for ($m = 1; $m <= 4; $m++) {
            $periods[] = ['bulan' => $m, 'tahun' => 2026];
        }

        $wifiNominal = 46250;
        $listrikNominal = 100000;
        
        $insertedCount = 0;
        $updatedCount = 0;

        foreach ($penghuniList as $p) {
            $id_penghuni = $p['id_penghuni'];
            $nama = $p['nama'];
            
            foreach ($periods as $per) {
                $bulan = $per['bulan'];
                $tahun = $per['tahun'];
                
                // Process both wifi and listrik
                foreach (['wifi', 'listrik'] as $jenis) {
                    $nominal = ($jenis === 'wifi') ? $wifiNominal : $listrikNominal;
                    
                    // Check if tagihan already exists
                    $existing = $db->table('tagihan')
                                   ->where([
                                       'id_penghuni'   => $id_penghuni,
                                       'jenis_tagihan' => $jenis,
                                       'bulan'         => $bulan,
                                       'tahun'         => $tahun
                                   ])
                                   ->get()
                                   ->getRowArray();
                                   
                    if ($existing) {
                        // Update status to Lunas
                        $db->table('tagihan')
                           ->where('id_tagihan', $existing['id_tagihan'])
                           ->update([
                               'status'        => 'Lunas',
                               'nominal'       => $nominal,
                               'nominal_bayar' => $nominal
                           ]);
                        $updatedCount++;
                    } else {
                        // Insert new tagihan as Lunas
                        $db->table('tagihan')->insert([
                            'id_penghuni'   => $id_penghuni,
                            'jenis_tagihan' => $jenis,
                            'bulan'         => $bulan,
                            'tahun'         => $tahun,
                            'nominal'       => $nominal,
                            'nominal_bayar' => $nominal,
                            'status'        => 'Lunas'
                        ]);
                        $insertedCount++;
                    }
                }
            }
            echo "Processed all periods for: {$nama}\n";
        }
        
        echo "Completed: Inserted {$insertedCount} new bills, updated {$updatedCount} existing bills to LUNAS.\n";
    }
}
