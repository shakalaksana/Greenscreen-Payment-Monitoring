<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table            = 'pembayaran';
    protected $primaryKey       = 'id_pembayaran';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_tagihan', 'nomor_transaksi', 'nominal', 'tanggal_bayar', 'bukti_pembayaran', 'status_verifikasi'];

    // Validation
    protected $validationRules      = [
        'id_tagihan'        => 'required|integer',
        'nomor_transaksi'   => 'required|min_length[5]|max_length[50]|is_unique[pembayaran.nomor_transaksi,id_pembayaran,{id_pembayaran}]',
        'nominal'           => 'required|numeric',
        'tanggal_bayar'     => 'required|valid_date',
        'bukti_pembayaran'   => 'permit_empty|string|max_length[255]',
        'status_verifikasi' => 'required|in_list[Menunggu Verifikasi,Disetujui,Ditolak]',
    ];

    /**
     * Get payments with details
     */
    public function getPembayaranWithDetails($id = null, $filters = [])
    {
        $builder = $this->select('pembayaran.*, tagihan.jenis_tagihan, tagihan.bulan, tagihan.tahun, tagihan.nominal as nominal_tagihan, tagihan.status as status_tagihan, tagihan.id_penghuni, penghuni.nama as nama_penghuni, penghuni.username as username_penghuni');
        $builder->join('tagihan', 'tagihan.id_tagihan = pembayaran.id_tagihan');
        $builder->join('penghuni', 'penghuni.id_penghuni = tagihan.id_penghuni');

        if ($id !== null) {
            return $builder->where('pembayaran.id_pembayaran', $id)->first();
        }

        if (!empty($filters['jenis_tagihan'])) {
            $builder->where('tagihan.jenis_tagihan', $filters['jenis_tagihan']);
        }
        if (!empty($filters['id_penghuni'])) {
            $builder->where('tagihan.id_penghuni', $filters['id_penghuni']);
        }
        if (!empty($filters['status_verifikasi'])) {
            $builder->where('pembayaran.status_verifikasi', $filters['status_verifikasi']);
        }

        $builder->orderBy('pembayaran.id_pembayaran', 'DESC');

        return $builder->findAll();
    }
}
