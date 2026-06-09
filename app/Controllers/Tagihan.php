<?php

namespace App\Controllers;

use App\Models\TagihanModel;
use App\Models\PenghuniModel;

class Tagihan extends BaseController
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

        // Apply URL query filters if present
        $filter_penghuni = $this->request->getVar('id_penghuni');
        $filter_bulan = $this->request->getVar('bulan');
        $filter_tahun = $this->request->getVar('tahun');
        $filter_status = $this->request->getVar('status');

        if (!empty($filter_penghuni)) $filters['id_penghuni'] = $filter_penghuni;
        if (!empty($filter_bulan)) $filters['bulan'] = $filter_bulan;
        if (!empty($filter_tahun)) $filters['tahun'] = $filter_tahun;
        if (!empty($filter_status)) $filters['status'] = $filter_status;

        $tagihan = $this->tagihanModel->getTagihanWithPenghuni(null, $filters);
        $penghuni = $this->penghuniModel->findAll();

        $data = [
            'title' => 'Kelola Tagihan',
            'tagihan' => $tagihan,
            'penghuni' => $penghuni,
            'filter_penghuni' => $filter_penghuni,
            'filter_bulan' => $filter_bulan,
            'filter_tahun' => $filter_tahun,
            'filter_status' => $filter_status,
            'role' => $role
        ];

        return view('tagihan/index', $data);
    }



    public function create()
    {
        $session = session();
        $role = $session->get('role');

        $data = [
            'title' => 'Tambah Tagihan Manual',
            'penghuni' => $this->penghuniModel->findAll(),
            'role' => $role
        ];
        return view('tagihan/create', $data);
    }

    public function store()
    {
        $session = session();
        $role = $session->get('role');

        $jenis = $this->request->getPost('jenis_tagihan');

        if ($role === 'admin_wifi' && $jenis !== 'wifi') {
            return redirect()->back()->withInput()->with('error', 'Anda hanya diizinkan membuat tagihan WiFi.');
        }
        if ($role === 'admin_listrik' && $jenis !== 'listrik') {
            return redirect()->back()->withInput()->with('error', 'Anda hanya diizinkan membuat tagihan Listrik.');
        }

        $rules = [
            'id_penghuni'   => 'required|integer',
            'jenis_tagihan' => 'required|in_list[wifi,listrik]',
            'bulan'         => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[12]',
            'tahun'         => 'required|integer',
            'nominal'       => 'required|numeric',
            'status'        => 'required|in_list[Belum Bayar,Lunas]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Check if duplicate
        $exists = $this->tagihanModel->where([
            'id_penghuni'   => $this->request->getPost('id_penghuni'),
            'jenis_tagihan' => $jenis,
            'bulan'         => $this->request->getPost('bulan'),
            'tahun'         => $this->request->getPost('tahun')
        ])->first();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'Tagihan yang serupa sudah ada di sistem.');
        }

        $this->tagihanModel->insert([
            'id_penghuni'   => $this->request->getPost('id_penghuni'),
            'jenis_tagihan' => $jenis,
            'bulan'         => $this->request->getPost('bulan'),
            'tahun'         => $this->request->getPost('tahun'),
            'nominal'       => $this->request->getPost('nominal'),
            'catatan'       => trim($this->request->getPost('catatan') ?? ''),
            'status'        => $this->request->getPost('status'),
        ]);

        return redirect()->to('/tagihan')->with('success', 'Tagihan berhasil ditambahkan secara manual.');
    }

    public function edit($id)
    {
        $session = session();
        $role = $session->get('role');

        $tagihan = $this->tagihanModel->find($id);
        if (!$tagihan) {
            return redirect()->to('/tagihan')->with('error', 'Tagihan tidak ditemukan.');
        }

        if ($role === 'admin_wifi' && $tagihan['jenis_tagihan'] !== 'wifi') {
            return redirect()->to('/tagihan')->with('error', 'Anda tidak memiliki hak akses untuk mengedit tagihan Listrik.');
        }
        if ($role === 'admin_listrik' && $tagihan['jenis_tagihan'] !== 'listrik') {
            return redirect()->to('/tagihan')->with('error', 'Anda tidak memiliki hak akses untuk mengedit tagihan WiFi.');
        }

        $data = [
            'title' => 'Edit Tagihan',
            'tagihan' => $tagihan,
            'penghuni' => $this->penghuniModel->findAll(),
            'role' => $role
        ];
        return view('tagihan/edit', $data);
    }

    public function update($id)
    {
        $session = session();
        $role = $session->get('role');

        $tagihan = $this->tagihanModel->find($id);
        if (!$tagihan) {
            return redirect()->to('/tagihan')->with('error', 'Tagihan tidak ditemukan.');
        }

        $jenis = $this->request->getPost('jenis_tagihan');

        if ($role === 'admin_wifi' && ($tagihan['jenis_tagihan'] !== 'wifi' || $jenis !== 'wifi')) {
            return redirect()->back()->withInput()->with('error', 'Anda tidak diizinkan mengubah tagihan ini.');
        }
        if ($role === 'admin_listrik' && ($tagihan['jenis_tagihan'] !== 'listrik' || $jenis !== 'listrik')) {
            return redirect()->back()->withInput()->with('error', 'Anda tidak diizinkan mengubah tagihan ini.');
        }

        $rules = [
            'id_penghuni'   => 'required|integer',
            'jenis_tagihan' => 'required|in_list[wifi,listrik]',
            'bulan'         => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[12]',
            'tahun'         => 'required|integer',
            'nominal'       => 'required|numeric',
            'status'        => 'required|in_list[Belum Bayar,Lunas]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Check duplicate if key fields changed
        if (
            $tagihan['id_penghuni'] != $this->request->getPost('id_penghuni') ||
            $tagihan['jenis_tagihan'] != $jenis ||
            $tagihan['bulan'] != $this->request->getPost('bulan') ||
            $tagihan['tahun'] != $this->request->getPost('tahun')
        ) {
            $exists = $this->tagihanModel->where([
                'id_penghuni'   => $this->request->getPost('id_penghuni'),
                'jenis_tagihan' => $jenis,
                'bulan'         => $this->request->getPost('bulan'),
                'tahun'         => $this->request->getPost('tahun')
            ])->where('id_tagihan !=', $id)->first();

            if ($exists) {
                return redirect()->back()->withInput()->with('error', 'Tagihan serupa sudah ada di sistem.');
            }
        }

        $this->tagihanModel->update($id, [
            'id_penghuni'   => $this->request->getPost('id_penghuni'),
            'jenis_tagihan' => $jenis,
            'bulan'         => $this->request->getPost('bulan'),
            'tahun'         => $this->request->getPost('tahun'),
            'nominal'       => $this->request->getPost('nominal'),
            'catatan'       => trim($this->request->getPost('catatan') ?? ''),
            'status'        => $this->request->getPost('status'),
        ]);

        return redirect()->to('/tagihan')->with('success', 'Tagihan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $session = session();
        $role = $session->get('role');

        $tagihan = $this->tagihanModel->find($id);
        if (!$tagihan) {
            return redirect()->to('/tagihan')->with('error', 'Tagihan tidak ditemukan.');
        }

        if ($role === 'admin_wifi' && $tagihan['jenis_tagihan'] !== 'wifi') {
            return redirect()->to('/tagihan')->with('error', 'Anda tidak memiliki hak akses untuk menghapus tagihan Listrik.');
        }
        if ($role === 'admin_listrik' && $tagihan['jenis_tagihan'] !== 'listrik') {
            return redirect()->to('/tagihan')->with('error', 'Anda tidak memiliki hak akses untuk menghapus tagihan WiFi.');
        }

        $this->tagihanModel->delete($id);

        return redirect()->to('/tagihan')->with('success', 'Tagihan berhasil dihapus.');
    }
}
