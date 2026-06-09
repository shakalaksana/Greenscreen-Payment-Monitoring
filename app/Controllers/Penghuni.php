<?php

namespace App\Controllers;

use App\Models\PenghuniModel;
use App\Models\UserModel;

class Penghuni extends BaseController
{
    protected $penghuniModel;
    protected $userModel;

    public function __construct()
    {
        $this->penghuniModel = new PenghuniModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Penghuni',
            'penghuni' => $this->penghuniModel->findAll(),
        ];
        return view('penghuni/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Penghuni',
        ];
        return view('penghuni/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama'          => 'required|min_length[3]|max_length[100]',
            'username'      => 'required|min_length[3]|max_length[50]|is_unique[penghuni.username]',
            'role'          => 'required',
            'tanggal_masuk' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = $this->request->getPost('nama');
        $username = strtolower(trim($this->request->getPost('username')));
        $role = $this->request->getPost('role');
        $tanggal_masuk = $this->request->getPost('tanggal_masuk');

        $db = \Config\Database::connect();
        $db->transStart();

        $this->penghuniModel->insert([
            'nama'          => $nama,
            'username'      => $username,
            'role'          => $role,
            'tanggal_masuk' => $tanggal_masuk,
        ]);

        $this->userModel->insert([
            'nama'     => $nama,
            'username' => $username,
            'role'     => $role,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan penghuni.');
        }

        return redirect()->to('/penghuni')->with('success', 'Penghuni berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penghuni = $this->penghuniModel->find($id);
        if (!$penghuni) {
            return redirect()->to('/penghuni')->with('error', 'Penghuni tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Penghuni',
            'penghuni' => $penghuni,
        ];
        return view('penghuni/edit', $data);
    }

    public function update($id)
    {
        $penghuni = $this->penghuniModel->find($id);
        if (!$penghuni) {
            return redirect()->to('/penghuni')->with('error', 'Penghuni tidak ditemukan.');
        }

        $rules = [
            'nama'          => 'required|min_length[3]|max_length[100]',
            'username'      => "required|min_length[3]|max_length[50]|is_unique[penghuni.username,id_penghuni,{$id}]",
            'role'          => 'required',
            'tanggal_masuk' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = $this->request->getPost('nama');
        $username = strtolower(trim($this->request->getPost('username')));
        $role = $this->request->getPost('role');
        $tanggal_masuk = $this->request->getPost('tanggal_masuk');

        $db = \Config\Database::connect();
        $db->transStart();

        // Find user by old username
        $user = $this->userModel->where('username', $penghuni['username'])->first();

        // Update Penghuni
        $this->penghuniModel->update($id, [
            'nama'          => $nama,
            'username'      => $username,
            'role'          => $role,
            'tanggal_masuk' => $tanggal_masuk,
        ]);

        // Update User
        if ($user) {
            $this->userModel->update($user['id'], [
                'nama'     => $nama,
                'username' => $username,
                'role'     => $role,
            ]);
        } else {
            // If somehow doesn't exist, create it
            $this->userModel->insert([
                'nama'     => $nama,
                'username' => $username,
                'role'     => $role,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui penghuni.');
        }

        // If the updated user is the current logged in user, refresh their session
        if (session()->get('username') === $penghuni['username']) {
            session()->set([
                'username' => $username,
                'nama'     => $nama,
                'role'     => $role,
            ]);
        }

        return redirect()->to('/penghuni')->with('success', 'Penghuni berhasil diperbarui.');
    }

    public function delete($id)
    {
        $penghuni = $this->penghuniModel->find($id);
        if (!$penghuni) {
            return redirect()->to('/penghuni')->with('error', 'Penghuni tidak ditemukan.');
        }

        // Avoid deleting current logged in user
        if (session()->get('username') === $penghuni['username']) {
            return redirect()->to('/penghuni')->with('error', 'Tidak dapat menghapus diri sendiri.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Delete associated user
        $this->userModel->where('username', $penghuni['username'])->delete();
        // Delete resident
        $this->penghuniModel->delete($id);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/penghuni')->with('error', 'Gagal menghapus penghuni.');
        }

        return redirect()->to('/penghuni')->with('success', 'Penghuni berhasil dihapus.');
    }
}
