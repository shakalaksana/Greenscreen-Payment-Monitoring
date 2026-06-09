<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNominalBayarToTagihan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tagihan', [
            'nominal_bayar' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0.00,
                'after'      => 'nominal',
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tagihan', 'nominal_bayar');
    }
}
