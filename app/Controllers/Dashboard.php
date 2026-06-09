<?php

namespace App\Controllers;

use App\Models\PenghuniModel;
use App\Models\TagihanModel;
use App\Models\PembayaranModel;

class Dashboard extends BaseController
{
    protected $penghuniModel;
    protected $tagihanModel;
    protected $pembayaranModel;

    public function __construct()
    {
        $this->penghuniModel = new PenghuniModel();
        $this->tagihanModel = new TagihanModel();
        $this->pembayaranModel = new PembayaranModel();
    }

    public function index()
    {
        $session = session();
        $role = $session->get('role');
        $username = $session->get('username');

        // General stats for Admin dashboards
        $totalPenghuni = $this->penghuniModel->countAllResults();
        
        // WiFi Metrics
        $totalTagihanWifi = 277500; // static monthly total
        $wifiPerOrang = 46250;      // per person
        
        // Listrik Metrics
        $totalTagihanListrik = 600000; // static monthly total (6 * 100k)
        $listrikPerOrang = 100000;     // per person

        $totalIuranBulanan = $totalTagihanWifi + $totalTagihanListrik;

        $db = \Config\Database::connect();

        // 1. Data for charts (Super Admin, WiFi Admin, Electricity Admin)
        // Total money collected vs remaining balance
        $statusSums = $db->table('tagihan')
            ->select('SUM(nominal_bayar) as total_bayar, SUM(nominal - nominal_bayar) as total_sisa')
            ->get()->getRowArray();

        $chartStatus = [
            'Lunas' => (float)($statusSums['total_bayar'] ?? 0),
            'Belum Bayar' => (float)($statusSums['total_sisa'] ?? 0)
        ];

        // WiFi vs Listrik total
        $wifiSums = $db->table('tagihan')
            ->select('SUM(nominal_bayar) as total_bayar, SUM(nominal - nominal_bayar) as total_sisa')
            ->where('jenis_tagihan', 'wifi')
            ->get()->getRowArray();

        $chartWifi = [
            'Lunas' => (float)($wifiSums['total_bayar'] ?? 0),
            'Belum Bayar' => (float)($wifiSums['total_sisa'] ?? 0)
        ];

        $listrikSums = $db->table('tagihan')
            ->select('SUM(nominal_bayar) as total_bayar, SUM(nominal - nominal_bayar) as total_sisa')
            ->where('jenis_tagihan', 'listrik')
            ->get()->getRowArray();

        $chartListrik = [
            'Lunas' => (float)($listrikSums['total_bayar'] ?? 0),
            'Belum Bayar' => (float)($listrikSums['total_sisa'] ?? 0)
        ];

        // 2. Load views based on role
        if ($role === 'super_admin') {
            $data = [
                'title' => 'Dashboard Super Admin',
                'totalPenghuni' => $totalPenghuni,
                'totalTagihanWifi' => $totalTagihanWifi,
                'totalTagihanListrik' => $totalTagihanListrik,
                'totalIuranBulanan' => $totalIuranBulanan,
                'wifiPerOrang' => $wifiPerOrang,
                'listrikPerOrang' => $listrikPerOrang,
                'chartStatus' => $chartStatus,
                'chartWifi' => $chartWifi,
                'chartListrik' => $chartListrik,
            ];
            return view('dashboard/super_admin', $data);

        } elseif ($role === 'admin_wifi') {
            $data = [
                'title' => 'Dashboard Admin WiFi',
                'totalPenghuni' => $totalPenghuni,
                'totalTagihanWifi' => $totalTagihanWifi,
                'wifiPerOrang' => $wifiPerOrang,
                'chartWifi' => $chartWifi,
            ];
            return view('dashboard/admin_wifi', $data);

        } elseif ($role === 'admin_listrik') {
            $data = [
                'title' => 'Dashboard Admin Listrik',
                'totalPenghuni' => $totalPenghuni,
                'totalTagihanListrik' => $totalTagihanListrik,
                'listrikPerOrang' => $listrikPerOrang,
                'chartListrik' => $chartListrik,
            ];
            return view('dashboard/admin_listrik', $data);

        } else {
            // Role Penghuni (Hendy, Paqow, Fadil, or others)
            // Fetch Penghuni record
            $penghuni = $this->penghuniModel->where('username', $username)->first();
            if (!$penghuni) {
                session()->destroy();
                return redirect()->to('/login')->with('error', 'Data penghuni tidak valid.');
            }

            $id_penghuni = $penghuni['id_penghuni'];

            // Resident personal stats
            $myUnpaidCount = $this->tagihanModel->where('id_penghuni', $id_penghuni)
                ->whereIn('status', ['Belum Bayar', 'Cicilan'])
                ->countAllResults();

            $myPendingCount = 0;

            $myPaidCount = $this->tagihanModel->where([
                'id_penghuni' => $id_penghuni,
                'status' => 'Lunas'
            ])->countAllResults();

            // Total amount paid (sum of nominal_bayar)
            $myPaidTotal = $this->tagihanModel->selectSum('nominal_bayar')
                ->where('id_penghuni', $id_penghuni)
                ->first();

            // List of bills
            $myBills = $this->tagihanModel->where('id_penghuni', $id_penghuni)
                ->orderBy('tahun', 'DESC')
                ->orderBy('bulan', 'DESC')
                ->findAll();

            $data = [
                'title' => 'Dashboard Pribadi',
                'penghuni' => $penghuni,
                'myUnpaidCount' => $myUnpaidCount,
                'myPendingCount' => $myPendingCount,
                'myPaidCount' => $myPaidCount,
                'myPaidTotal' => $myPaidTotal['nominal'] ?? 0,
                'myBills' => $myBills,
            ];
            return view('dashboard/penghuni', $data);
        }
    }

    public function tunggakan()
    {
        $session = session();
        $role = $session->get('role');

        $filters = ['status' => 'Belum Bayar'];
        
        // WiFi Admin can only see WiFi arrears
        if ($role === 'admin_wifi') {
            $filters['jenis_tagihan'] = 'wifi';
        }
        // Electricity Admin can only see electricity arrears
        elseif ($role === 'admin_listrik') {
            $filters['jenis_tagihan'] = 'listrik';
        }

        $tunggakanList = $this->tagihanModel->getTagihanWithPenghuni(null, $filters);

        $data = [
            'title' => 'Monitoring Tunggakan',
            'tunggakanList' => $tunggakanList,
        ];

        return view('tunggakan/index', $data);
    }
}
