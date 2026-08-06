<?php

namespace App\Controllers;

use App\Models\HarvestingRecordModel;
use App\Models\FarmModel;
use App\Models\ZoneModel;

class Panen extends BaseController
{
    protected $harvestModel;
    protected $farmModel;
    protected $zoneModel;
    protected $session;

    public function __construct()
    {
        $this->harvestModel = new HarvestingRecordModel();
        $this->farmModel    = new FarmModel();
        $this->zoneModel    = new ZoneModel();
        $this->session      = session();
    }

    private function checkAuth()
    {
        if (!$this->session->has('user_id')) {
            return redirect()->to('auth/login')->with('error', 'Silakan login terlebih dahulu.');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'title' => 'Data Hasil Panen Sawit',
            'panen' => $this->harvestModel->getHarvestsWithDetails(),
        ];

        return view('panen/index', $data);
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'title' => 'Catat Hasil Panen Baru',
            'panen' => null,
            'kebun' => $this->farmModel->orderBy('name', 'ASC')->findAll(),
            'blok'  => $this->zoneModel->getZonesWithFarm(),
        ];

        return view('panen/form', $data);
    }

    public function store()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'farm_id'             => (int) $this->request->getPost('farm_id'),
            'zone_id'             => (int) $this->request->getPost('zone_id'),
            'harvest_date'        => $this->request->getPost('harvest_date'),
            'weight_harvested_kg' => (float) $this->request->getPost('weight_harvested_kg'),
            'bunches_harvested'   => (int) $this->request->getPost('bunches_harvested'),
            'notes'               => trim($this->request->getPost('notes')),
        ];

        if (!$this->harvestModel->save($data)) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan catatan hasil panen.');
        }

        return redirect()->to('/panen')->with('success', 'Catatan hasil panen berhasil disimpan! 🌸');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $panen = $this->harvestModel->find($id);
        if (!$panen) {
            return redirect()->to('/panen')->with('error', 'Data hasil panen tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Catatan Hasil Panen',
            'panen' => $panen,
            'kebun' => $this->farmModel->orderBy('name', 'ASC')->findAll(),
            'blok'  => $this->zoneModel->getZonesWithFarm(),
        ];

        return view('panen/form', $data);
    }

    public function update($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $panen = $this->harvestModel->find($id);
        if (!$panen) {
            return redirect()->to('/panen')->with('error', 'Data hasil panen tidak ditemukan.');
        }

        $data = [
            'id'                  => $id,
            'farm_id'             => (int) $this->request->getPost('farm_id'),
            'zone_id'             => (int) $this->request->getPost('zone_id'),
            'harvest_date'        => $this->request->getPost('harvest_date'),
            'weight_harvested_kg' => (float) $this->request->getPost('weight_harvested_kg'),
            'bunches_harvested'   => (int) $this->request->getPost('bunches_harvested'),
            'notes'               => trim($this->request->getPost('notes')),
        ];

        if (!$this->harvestModel->save($data)) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui catatan hasil panen.');
        }

        return redirect()->to('/panen')->with('success', 'Catatan hasil panen berhasil diperbarui! ✨');
    }

    public function delete($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $panen = $this->harvestModel->find($id);
        if ($panen) {
            $this->harvestModel->delete($id);
            return redirect()->to('/panen')->with('success', 'Catatan hasil panen berhasil dihapus.');
        }

        return redirect()->to('/panen')->with('error', 'Data hasil panen tidak ditemukan.');
    }
}
