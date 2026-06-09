<?php

namespace App\Models;

use CodeIgniter\Model;

class PenghuniModel extends Model
{
    protected $table            = 'penghuni';
    protected $primaryKey       = 'id_penghuni';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama', 'username', 'role', 'tanggal_masuk'];

    // Validation
    protected $validationRules      = [
        'nama'          => 'required|min_length[3]|max_length[100]',
        'username'      => 'required|min_length[3]|max_length[50]|is_unique[penghuni.username,id_penghuni,{id_penghuni}]',
        'role'          => 'required',
        'tanggal_masuk' => 'required|valid_date',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
}
