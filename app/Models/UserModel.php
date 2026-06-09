<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['username', 'nama', 'role'];

    // Validation
    protected $validationRules      = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username,id,{id}]',
        'nama'     => 'required|min_length[3]|max_length[100]',
        'role'     => 'required',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
}
