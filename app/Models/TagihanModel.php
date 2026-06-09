<?php

namespace App\Models;

use CodeIgniter\Model;

class TagihanModel extends Model
{
    protected $table            = 'tagihan';
    protected $primaryKey       = 'id_tagihan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_penghuni', 'jenis_tagihan', 'bulan', 'tahun', 'nominal', 'nominal_bayar', 'catatan', 'status'];

    // Validation
    protected $validationRules      = [
        'id_penghuni'   => 'required|integer',
        'jenis_tagihan' => 'required|in_list[wifi,listrik]',
        'bulan'         => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[12]',
        'tahun'         => 'required|integer',
        'nominal'       => 'required|numeric',
        'nominal_bayar' => 'permit_empty|numeric',
        'catatan'       => 'permit_empty|max_length[255]',
        'status'        => 'required|in_list[Belum Bayar,Cicilan,Lunas]',
    ];

    /**
     * Get bills with resident details
     */
    public function getTagihanWithPenghuni($id = null, $filters = [])
    {
        $builder = $this->select('tagihan.*, penghuni.nama as nama_penghuni, penghuni.username as username_penghuni, penghuni.role as role_penghuni');
        $builder->join('penghuni', 'penghuni.id_penghuni = tagihan.id_penghuni');

        if ($id !== null) {
            return $builder->where('tagihan.id_tagihan', $id)->first();
        }

        if (!empty($filters['jenis_tagihan'])) {
            $builder->where('tagihan.jenis_tagihan', $filters['jenis_tagihan']);
        }
        if (!empty($filters['id_penghuni'])) {
            $builder->where('tagihan.id_penghuni', $filters['id_penghuni']);
        }
        if (!empty($filters['bulan'])) {
            $builder->where('tagihan.bulan', $filters['bulan']);
        }
        if (!empty($filters['tahun'])) {
            $builder->where('tagihan.tahun', $filters['tahun']);
        }
        if (!empty($filters['status'])) {
            $builder->where('tagihan.status', $filters['status']);
        }

        // Sort by year desc, month desc, and then by name asc
        $builder->orderBy('tagihan.tahun', 'DESC');
        $builder->orderBy('tagihan.bulan', 'DESC');
        $builder->orderBy('penghuni.nama', 'ASC');

        return $builder->findAll();
    }
}
