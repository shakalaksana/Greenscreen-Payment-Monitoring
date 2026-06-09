<?php

namespace App\Controllers;

use App\Models\TagihanModel;
use App\Models\PenghuniModel;

class Pembayaran extends BaseController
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

        // Apply URL query filters
        $filter_penghuni = $this->request->getVar('id_penghuni');
        $filter_jenis = $this->request->getVar('jenis_tagihan');
        $filter_status = $this->request->getVar('status');
        $filter_bulan = $this->request->getVar('bulan') ?? '';
        $filter_tahun = $this->request->getVar('tahun') ?? '';

        if (!empty($filter_penghuni)) {
            $filters['id_penghuni'] = $filter_penghuni;
        }
        if ($role === 'super_admin' && !empty($filter_jenis)) {
            $filters['jenis_tagihan'] = $filter_jenis;
        }
        if (!empty($filter_status)) {
            $filters['status'] = $filter_status;
        }
        if (!empty($filter_bulan)) {
            $filters['bulan'] = $filter_bulan;
        }
        if (!empty($filter_tahun)) {
            $filters['tahun'] = $filter_tahun;
        }

        // Fetch Tagihan with details
        $tagihanList = $this->tagihanModel->getTagihanWithPenghuni(null, $filters);
        $penghuni = $this->penghuniModel->findAll();

        $data = [
            'title' => 'Pencatatan Iuran Bulanan',
            'tagihanList' => $tagihanList,
            'penghuni' => $penghuni,
            'filter_penghuni' => $filter_penghuni,
            'filter_jenis' => $filter_jenis,
            'filter_status' => $filter_status,
            'filter_bulan' => $filter_bulan,
            'filter_tahun' => $filter_tahun,
            'role' => $role
        ];

        return view('pembayaran/index', $data);
    }

    public function toggleStatus($id_tagihan)
    {
        $session = session();
        $role = $session->get('role');

        $tagihan = $this->tagihanModel->find($id_tagihan);
        if (!$tagihan) {
            return redirect()->back()->with('error', 'Tagihan tidak ditemukan.');
        }

        // Authorization checks
        if ($role === 'admin_wifi' && $tagihan['jenis_tagihan'] !== 'wifi') {
            return redirect()->back()->with('error', 'Akses ditolak. Anda hanya dapat memverifikasi iuran WiFi.');
        }
        if ($role === 'admin_listrik' && $tagihan['jenis_tagihan'] !== 'listrik') {
            return redirect()->back()->with('error', 'Akses ditolak. Anda hanya dapat memverifikasi iuran Listrik.');
        }

        $newStatus = $tagihan['status'] === 'Lunas' ? 'Belum Bayar' : 'Lunas';
        $newNominalBayar = ($newStatus === 'Lunas') ? $tagihan['nominal'] : 0.00;

        $this->tagihanModel->update($id_tagihan, [
            'status' => $newStatus,
            'nominal_bayar' => $newNominalBayar
        ]);

        return redirect()->back()->with('success', 'Status iuran berhasil diubah menjadi ' . $newStatus . '.');
    }

    public function recordPayment()
    {
        $session = session();
        $role = $session->get('role');

        $rules = [
            'id_penghuni'   => 'required|integer',
            'jenis_tagihan' => 'required|in_list[wifi,listrik]',
            'bulan'         => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[12]',
            'tahun'         => 'required|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id_penghuni = $this->request->getPost('id_penghuni');
        $jenis = $this->request->getPost('jenis_tagihan');
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');
        $catatan = trim($this->request->getPost('catatan') ?? '');

        // Role restriction checks
        if ($role === 'admin_wifi' && $jenis !== 'wifi') {
            return redirect()->back()->with('error', 'Akses ditolak. Anda hanya dapat mencatat iuran WiFi.');
        }
        if ($role === 'admin_listrik' && $jenis !== 'listrik') {
            return redirect()->back()->with('error', 'Akses ditolak. Anda hanya dapat mencatat iuran Listrik.');
        }

        // Determine nominal based on type
        $nominal = ($jenis === 'wifi') ? 46250 : 100000;

        // Check if tagihan already exists
        $exists = $this->tagihanModel->where([
            'id_penghuni'   => $id_penghuni,
            'jenis_tagihan' => $jenis,
            'bulan'         => $bulan,
            'tahun'         => $tahun
        ])->first();

        if ($exists) {
            // Update existing status to Lunas
            $this->tagihanModel->update($exists['id_tagihan'], [
                'status'        => 'Lunas',
                'nominal'       => $nominal,
                'nominal_bayar' => $nominal,
                'catatan'       => $catatan ?: $exists['catatan'], // keep existing if not overwritten
            ]);
            $msg = 'Tagihan yang ada berhasil diperbarui menjadi LUNAS.';
        } else {
            // Insert new tagihan as Lunas
            $this->tagihanModel->insert([
                'id_penghuni'   => $id_penghuni,
                'jenis_tagihan' => $jenis,
                'bulan'         => $bulan,
                'tahun'         => $tahun,
                'nominal'       => $nominal,
                'nominal_bayar' => $nominal,
                'catatan'       => $catatan,
                'status'        => 'Lunas'
            ]);
            $msg = 'Tagihan baru berhasil dibuat dan ditandai LUNAS.';
        }

        return redirect()->to('/pembayaran')->with('success', $msg);
    }

    public function recordPartial()
    {
        $session = session();
        $role = $session->get('role');

        $rules = [
            'id_tagihan'    => 'required|integer',
            'nominal_bayar' => 'required|numeric|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Nominal cicilan tidak valid.');
        }

        $id_tagihan    = $this->request->getPost('id_tagihan');
        $nominal_bayar = (float)$this->request->getPost('nominal_bayar');
        $catatan       = trim($this->request->getPost('catatan') ?? '');

        $tagihan = $this->tagihanModel->find($id_tagihan);
        if (!$tagihan) {
            return redirect()->back()->with('error', 'Tagihan tidak ditemukan.');
        }

        // Authorization checks
        if ($role === 'admin_wifi' && $tagihan['jenis_tagihan'] !== 'wifi') {
            return redirect()->back()->with('error', 'Akses ditolak. Anda hanya dapat mencatat iuran WiFi.');
        }
        if ($role === 'admin_listrik' && $tagihan['jenis_tagihan'] !== 'listrik') {
            return redirect()->back()->with('error', 'Akses ditolak. Anda hanya dapat mencatat iuran Listrik.');
        }

        if ($nominal_bayar >= $tagihan['nominal']) {
            $newStatus     = 'Lunas';
            $nominal_bayar = $tagihan['nominal'];
        } else {
            $newStatus = 'Cicilan';
        }

        $updateData = [
            'status'        => $newStatus,
            'nominal_bayar' => $nominal_bayar,
        ];
        // Only update catatan if a new value was provided
        if ($catatan !== '') {
            $updateData['catatan'] = $catatan;
        }

        $this->tagihanModel->update($id_tagihan, $updateData);

        return redirect()->back()->with('success', 'Pembayaran Rp' . number_format($nominal_bayar, 0, ',', '.') . ' berhasil dicatat.');
    }
}
