<?php

namespace App\Controllers;

use App\Models\ZoneModel;
use App\Models\FarmModel;

class Blok extends BaseController
{
    protected $zoneModel;
    protected $farmModel;
    protected $session;

    public function __construct()
    {
        $this->zoneModel = new ZoneModel();
        $this->farmModel = new FarmModel();
        $this->session   = session();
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
            'title' => 'Data Blok Kebun',
            'blok'  => $this->zoneModel->getZonesWithFarm(),
        ];

        return view('blok/index', $data);
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'title' => 'Tambah Data Blok Kebun',
            'blok'  => null,
            'kebun' => $this->farmModel->orderBy('name', 'ASC')->findAll(),
        ];

        return view('blok/form', $data);
    }

    public function store()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'farm_id'       => (int) $this->request->getPost('farm_id'),
            'zone_code'     => trim($this->request->getPost('zone_code')),
            'name'          => trim($this->request->getPost('name')),
            'area_hectares' => (float) $this->request->getPost('area_hectares'),
            'tree_count'    => (int) $this->request->getPost('tree_count'),
            'status'        => $this->request->getPost('status') ?? 'active',
        ];

        if (!$this->zoneModel->save($data)) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data blok kebun.');
        }

        return redirect()->to('/blok')->with('success', 'Data blok kebun berhasil ditambahkan! 🌸');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $blok = $this->zoneModel->find($id);
        if (!$blok) {
            return redirect()->to('/blok')->with('error', 'Data blok kebun tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Blok Kebun',
            'blok'  => $blok,
            'kebun' => $this->farmModel->orderBy('name', 'ASC')->findAll(),
        ];

        return view('blok/form', $data);
    }

    public function update($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $blok = $this->zoneModel->find($id);
        if (!$blok) {
            return redirect()->to('/blok')->with('error', 'Data blok kebun tidak ditemukan.');
        }

        $data = [
            'id'            => $id,
            'farm_id'       => (int) $this->request->getPost('farm_id'),
            'zone_code'     => trim($this->request->getPost('zone_code')),
            'name'          => trim($this->request->getPost('name')),
            'area_hectares' => (float) $this->request->getPost('area_hectares'),
            'tree_count'    => (int) $this->request->getPost('tree_count'),
            'status'        => $this->request->getPost('status') ?? 'active',
        ];

        if (!$this->zoneModel->save($data)) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data blok kebun.');
        }

        return redirect()->to('/blok')->with('success', 'Data blok kebun berhasil diperbarui! ✨');
    }

    public function delete($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $blok = $this->zoneModel->find($id);
        if ($blok) {
            $this->zoneModel->delete($id);
            return redirect()->to('/blok')->with('success', 'Data blok kebun berhasil dihapus.');
        }

        return redirect()->to('/blok')->with('error', 'Data blok kebun tidak ditemukan.');
    }
}
