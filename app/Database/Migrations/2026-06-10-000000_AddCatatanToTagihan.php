<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCatatanToTagihan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tagihan', [
            'catatan' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
                'after'      => 'nominal_bayar',
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tagihan', 'catatan');
    }
}
