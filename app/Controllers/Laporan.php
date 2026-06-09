<?php

namespace App\Controllers;

use App\Models\TagihanModel;
use App\Models\PenghuniModel;

class Laporan extends BaseController
{
    protected $tagihanModel;
    protected $penghuniModel;

    public function __construct()
    {
        $this->tagihanModel = new TagihanModel();
        $this->penghuniModel = new PenghuniModel();
    }

    public function index()
    {
        $session = session();
        $role = $session->get('role');

        $filters = [];
        if ($role === 'admin_wifi') {
            $filters['jenis_tagihan'] = 'wifi';
        } elseif ($role === 'admin_listrik') {
            $filters['jenis_tagihan'] = 'listrik';
        }

        // Apply filters from GET requests
        $filter_penghuni = $this->request->getVar('id_penghuni');
        $filter_jenis = $this->request->getVar('jenis_tagihan');
        $filter_bulan = $this->request->getVar('bulan');
        $filter_tahun = $this->request->getVar('tahun');
        $filter_status = $this->request->getVar('status');

        if ($role === 'super_admin' && !empty($filter_jenis)) {
            $filters['jenis_tagihan'] = $filter_jenis;
        }
        if (!empty($filter_penghuni)) {
            $filters['id_penghuni'] = $filter_penghuni;
        }
        if (!empty($filter_bulan)) {
            $filters['bulan'] = $filter_bulan;
        }
        if (!empty($filter_tahun)) {
            $filters['tahun'] = $filter_tahun;
        }
        if (!empty($filter_status)) {
            $filters['status'] = $filter_status;
        }

        $tagihan = $this->tagihanModel->getTagihanWithPenghuni(null, $filters);
        $penghuni = $this->penghuniModel->findAll();

        $data = [
            'title' => 'Laporan Keuangan',
            'tagihan' => $tagihan,
            'penghuni' => $penghuni,
            'filter_penghuni' => $filter_penghuni,
            'filter_jenis' => $filter_jenis,
            'filter_bulan' => $filter_bulan,
            'filter_tahun' => $filter_tahun,
            'filter_status' => $filter_status,
            'role' => $role
        ];

        return view('laporan/index', $data);
    }

    public function exportPdf()
    {
        $session = session();
        $role = $session->get('role');

        $filters = [];
        if ($role === 'admin_wifi') {
            $filters['jenis_tagihan'] = 'wifi';
        } elseif ($role === 'admin_listrik') {
            $filters['jenis_tagihan'] = 'listrik';
        }

        // Apply filters
        $filter_penghuni = $this->request->getVar('id_penghuni');
        $filter_jenis = $this->request->getVar('jenis_tagihan');
        $filter_bulan = $this->request->getVar('bulan');
        $filter_tahun = $this->request->getVar('tahun');
        $filter_status = $this->request->getVar('status');

        if ($role === 'super_admin' && !empty($filter_jenis)) {
            $filters['jenis_tagihan'] = $filter_jenis;
        }
        if (!empty($filter_penghuni)) {
            $filters['id_penghuni'] = $filter_penghuni;
        }
        if (!empty($filter_bulan)) {
            $filters['bulan'] = $filter_bulan;
        }
        if (!empty($filter_tahun)) {
            $filters['tahun'] = $filter_tahun;
        }
        if (!empty($filter_status)) {
            $filters['status'] = $filter_status;
        }

        $tagihan = $this->tagihanModel->getTagihanWithPenghuni(null, $filters);

        $data = [
            'title' => 'Laporan Pembayaran Iuran Greenscreen',
            'tagihan' => $tagihan,
            'filters' => [
                'penghuni' => $filter_penghuni ? $this->penghuniModel->find($filter_penghuni)['nama'] : 'Semua',
                'jenis' => $filter_jenis ?: 'Semua',
                'bulan' => $filter_bulan ?: 'Semua',
                'tahun' => $filter_tahun ?: 'Semua',
                'status' => $filter_status ?: 'Semua',
            ]
        ];

        return view('laporan/pdf_print', $data);
    }

    public function exportExcel()
    {
        $session = session();
        $role = $session->get('role');

        $filters = [];
        if ($role === 'admin_wifi') {
            $filters['jenis_tagihan'] = 'wifi';
        } elseif ($role === 'admin_listrik') {
            $filters['jenis_tagihan'] = 'listrik';
        }

        // Apply filters
        $filter_penghuni = $this->request->getVar('id_penghuni');
        $filter_jenis = $this->request->getVar('jenis_tagihan');
        $filter_bulan = $this->request->getVar('bulan');
        $filter_tahun = $this->request->getVar('tahun');
        $filter_status = $this->request->getVar('status');

        if ($role === 'super_admin' && !empty($filter_jenis)) {
            $filters['jenis_tagihan'] = $filter_jenis;
        }
        if (!empty($filter_penghuni)) {
            $filters['id_penghuni'] = $filter_penghuni;
        }
        if (!empty($filter_bulan)) {
            $filters['bulan'] = $filter_bulan;
        }
        if (!empty($filter_tahun)) {
            $filters['tahun'] = $filter_tahun;
        }
        if (!empty($filter_status)) {
            $filters['status'] = $filter_status;
        }

        $tagihan = $this->tagihanModel->getTagihanWithPenghuni(null, $filters);

        $data = [
            'tagihan' => $tagihan,
            'role' => $role
        ];

        // Output headers to trigger Excel download
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Greenscreen_" . date('Ymd_His') . ".xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        return view('laporan/excel', $data);
    }
}
