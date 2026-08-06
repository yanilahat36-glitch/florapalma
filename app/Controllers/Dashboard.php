<?php

namespace App\Controllers;

use App\Models\FarmModel;
use App\Models\ZoneModel;
use App\Models\HarvestingRecordModel;

class Dashboard extends BaseController
{
    protected $session;
    protected $farmModel;
    protected $zoneModel;
    protected $harvestModel;

    public function __construct()
    {
        $this->session      = session();
        $this->farmModel    = new FarmModel();
        $this->zoneModel    = new ZoneModel();
        $this->harvestModel = new HarvestingRecordModel();
    }

    public function index()
    {
        // Auth protection
        if (!$this->session->has('user_id')) {
            return redirect()->to('auth/login')->with('error', 'Silakan login terlebih dahulu untuk mengakses sistem.');
        }

        // Agregat statistik Tugas 1
        $totalKebun         = $this->farmModel->getTotalFarms();
        $totalLuasLahan     = $this->farmModel->getTotalAreaHectares();
        $totalProduksiBulan = $this->harvestModel->getTotalProductionThisMonth();
        
        // Data Grafik Panen
        $chartRawData       = $this->harvestModel->getMonthlyHarvestChartData();
        
        $chartLabels = [];
        $chartValues = [];

        foreach ($chartRawData as $row) {
            $chartLabels[] = $row['label_date'];
            $chartValues[] = (float) $row['total_kg'];
        }

        // 5 Hasil Panen Terkini
        $recentHarvests = $this->harvestModel->getHarvestsWithDetails();
        $recentHarvests = array_slice($recentHarvests, 0, 5);

        $data = [
            'title'                 => 'Dashboard Utama',
            'user_name'             => $this->session->get('user_name'),
            'user_email'            => $this->session->get('user_email'),
            'total_kebun'           => $totalKebun,
            'total_luas_lahan'      => $totalLuasLahan,
            'total_produksi_bulan'  => $totalProduksiBulan,
            'chart_labels'          => json_encode($chartLabels),
            'chart_values'          => json_encode($chartValues),
            'recent_harvests'       => $recentHarvests,
        ];

        return view('dashboard/index', $data);
    }
}
