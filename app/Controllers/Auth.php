<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PenghuniModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return redirect()->to('/login');
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $userModel = new UserModel();
        $penghuniModel = new PenghuniModel();
        $db = \Config\Database::connect();

        // 1. Fetch only Philip and Paskal for the login modal selector
        $allowedUsers = $userModel->whereIn('username', ['philip', 'paskal'])->findAll();

        // 2. Fetch all residents
        $penghuniList = $penghuniModel->findAll();

        // 3. Generate period columns from July 2025 to January 2027
        $startYear  = 2025;
        $startMonth = 7; // July
        $endYear    = 2027;
        $endMonth   = 1; // January

        $periods = [];
        $y = $startYear;
        $m = $startMonth;

        while ($y < $endYear || ($y === $endYear && $m <= $endMonth)) {
            $periods[] = [
                'bulan' => $m,
                'tahun' => $y,
                'label' => date('F Y', mktime(0, 0, 0, $m, 10, $y))
            ];
            
            $m++;
            if ($m > 12) {
                $m = 1;
                $y++;
            }
        }



        // 4. Fetch all bills and map statuses to [id_penghuni][year-month][type] = status
        $bills = $db->table('tagihan')
            ->select('id_penghuni, jenis_tagihan, bulan, tahun, status, nominal_bayar')
            ->get()->getResultArray();

        $statusMap = [];
        foreach ($bills as $b) {
            $pid = (int)$b['id_penghuni'];
            $key = $b['tahun'] . '-' . $b['bulan'];
            $type = $b['jenis_tagihan'];
            $statusMap[$pid][$key][$type] = [
                'status' => $b['status'],
                'nominal_bayar' => (float)$b['nominal_bayar']
            ];
        }

        // 5. Calculate global aggregates
        $stats = $db->table('tagihan')
            ->select('jenis_tagihan, SUM(nominal_bayar) as total_bayar, SUM(nominal - nominal_bayar) as total_sisa')
            ->groupBy('jenis_tagihan')
            ->get()->getResultArray();

        $wifiLunas = 0;
        $wifiBelum = 0;
        $listrikLunas = 0;
        $listrikBelum = 0;

        foreach ($stats as $row) {
            if ($row['jenis_tagihan'] === 'wifi') {
                $wifiLunas = (float)$row['total_bayar'];
                $wifiBelum = (float)$row['total_sisa'];
            } else {
                $listrikLunas = (float)$row['total_bayar'];
                $listrikBelum = (float)$row['total_sisa'];
            }
        }

        $data = [
            'users'         => $allowedUsers, // only philip and paskal
            'penghuniList'  => $penghuniList,  // all residents (rows)
            'periods'       => $periods,       // generated months (columns)
            'statusMap'     => $statusMap,     // mapped statuses lookup
            'wifiLunas'     => $wifiLunas,
            'wifiBelum'     => $wifiBelum,
            'listrikLunas'  => $listrikLunas,
            'listrikBelum'  => $listrikBelum
        ];

        return view('auth/login', $data);
    }

    public function loginShakaDirect()
    {
        $userModel = new UserModel();
        $user = $userModel->where('username', 'shaka')->first();

        if ($user) {
            $sessionData = [
                'id'        => $user['id'],
                'username'  => $user['username'],
                'nama'      => $user['nama'],
                'role'      => $user['role'],
                'logged_in' => true,
            ];
            session()->set($sessionData);
            return redirect()->to('/dashboard')->with('success', 'Selamat datang kembali, ' . $user['nama'] . ' (Super Admin)!');
        }

        return redirect()->to('/login')->with('error', 'Gagal masuk sebagai Shaka.');
    }

    public function selectProfile()
    {
        $username = $this->request->getPost('username');
        
        if (empty($username)) {
            return redirect()->back()->with('error', 'Silakan pilih pengguna.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if ($user && in_array($user['username'], ['shaka', 'philip', 'paskal'])) {
            $sessionData = [
                'id'        => $user['id'],
                'username'  => $user['username'],
                'nama'      => $user['nama'],
                'role'      => $user['role'],
                'logged_in' => true,
            ];
            session()->set($sessionData);
            return redirect()->to('/dashboard')->with('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
        }

        return redirect()->back()->with('error', 'Pengguna tidak memiliki hak akses login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
