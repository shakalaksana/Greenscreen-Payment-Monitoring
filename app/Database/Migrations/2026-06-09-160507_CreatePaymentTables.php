<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentTables extends Migration
{
    public function up()
    {
        // 1. Users Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users');

        // 2. Penghuni Table
        $this->forge->addField([
            'id_penghuni' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'tanggal_masuk' => [
                'type' => 'DATE',
            ],
        ]);
        $this->forge->addKey('id_penghuni', true);
        $this->forge->createTable('penghuni');

        // 3. Tagihan Table
        $this->forge->addField([
            'id_tagihan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_penghuni' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'jenis_tagihan' => [
                'type'       => 'VARCHAR',
                'constraint' => '20', // wifi, listrik
            ],
            'bulan' => [
                'type'       => 'INT',
                'constraint' => 2,
            ],
            'tahun' => [
                'type'       => 'INT',
                'constraint' => 4,
            ],
            'nominal' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => '30', // Belum Bayar, Menunggu Verifikasi, Lunas
                'default'    => 'Belum Bayar',
            ],
        ]);
        $this->forge->addKey('id_tagihan', true);
        $this->forge->addForeignKey('id_penghuni', 'penghuni', 'id_penghuni', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tagihan');

        // 4. Pembayaran Table
        $this->forge->addField([
            'id_pembayaran' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_tagihan' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nomor_transaksi' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'nominal' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'tanggal_bayar' => [
                'type' => 'DATE',
            ],
            'bukti_pembayaran' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'status_verifikasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '30', // Menunggu Verifikasi, Disetujui, Ditolak
                'default'    => 'Menunggu Verifikasi',
            ],
        ]);
        $this->forge->addKey('id_pembayaran', true);
        $this->forge->addForeignKey('id_tagihan', 'tagihan', 'id_tagihan', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pembayaran');
    }

    public function down()
    {
        $this->forge->dropTable('pembayaran');
        $this->forge->dropTable('tagihan');
        $this->forge->dropTable('penghuni');
        $this->forge->dropTable('users');
    }
}
