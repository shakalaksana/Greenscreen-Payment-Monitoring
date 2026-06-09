<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AppSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed Users table
        $users = [
            [
                'username' => 'shaka',
                'nama'     => 'Shaka',
                'role'     => 'super_admin',
            ],
            [
                'username' => 'hendy',
                'nama'     => 'Hendy',
                'role'     => 'penghuni',
            ],
            [
                'username' => 'philip',
                'nama'     => 'Philip',
                'role'     => 'admin_wifi',
            ],
            [
                'username' => 'paskal',
                'nama'     => 'Paskal',
                'role'     => 'admin_listrik',
            ],
            [
                'username' => 'paqow',
                'nama'     => 'Paqow',
                'role'     => 'penghuni',
            ],
            [
                'username' => 'fadil',
                'nama'     => 'Fadil',
                'role'     => 'penghuni',
            ],
        ];

        // Using Query Builder
        $this->db->table('users')->insertBatch($users);

        // 2. Seed Penghuni table
        $penghuni = [
            [
                'nama'          => 'Shaka',
                'username'      => 'shaka',
                'role'          => 'super_admin',
                'tanggal_masuk' => '2026-01-01',
            ],
            [
                'nama'          => 'Hendy',
                'username'      => 'hendy',
                'role'          => 'penghuni',
                'tanggal_masuk' => '2026-01-01',
            ],
            [
                'nama'          => 'Philip',
                'username'      => 'philip',
                'role'          => 'admin_wifi',
                'tanggal_masuk' => '2026-01-01',
            ],
            [
                'nama'          => 'Paskal',
                'username'      => 'paskal',
                'role'          => 'admin_listrik',
                'tanggal_masuk' => '2026-01-01',
            ],
            [
                'nama'          => 'Paqow',
                'username'      => 'paqow',
                'role'          => 'penghuni',
                'tanggal_masuk' => '2026-01-01',
            ],
            [
                'nama'          => 'Fadil',
                'username'      => 'fadil',
                'role'          => 'penghuni',
                'tanggal_masuk' => '2026-01-01',
            ],
        ];

        $this->db->table('penghuni')->insertBatch($penghuni);
    }
}
