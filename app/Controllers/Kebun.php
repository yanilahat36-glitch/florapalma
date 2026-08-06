<?php

namespace App\Controllers;

use App\Models\FarmModel;

class Kebun extends BaseController
{
    protected $farmModel;
    protected $session;

    public function __construct()
    {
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
            'title' => 'Data Kebun Sawit',
            'kebun' => $this->farmModel->orderBy('id', 'DESC')->findAll(),
        ];

        return view('kebun/index', $data);
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'title' => 'Tambah Data Kebun Baru',
            'kebun' => null,
        ];

        return view('kebun/form', $data);
    }

    public function store()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $tahunTanam = $this->request->getPost('tahun_tanam');
        $establishedDate = $tahunTanam ? ($tahunTanam . '-01-01') : date('Y-m-d');

        $data = [
            'name'             => trim($this->request->getPost('name')),
            'location'         => trim($this->request->getPost('location')),
            'area_hectares'    => (float) $this->request->getPost('area_hectares'),
            'established_date' => $establishedDate,
            'notes'            => trim($this->request->getPost('notes')),
            'status'           => $this->request->getPost('status') ?? 'active',
        ];

        if (!$this->farmModel->save($data)) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data kebun.');
        }

        return redirect()->to('/kebun')->with('success', 'Data kebun berhasil ditambahkan! 🌸');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $kebun = $this->farmModel->find($id);
        if (!$kebun) {
            return redirect()->to('/kebun')->with('error', 'Data kebun tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Kebun',
            'kebun' => $kebun,
        ];

        return view('kebun/form', $data);
    }

    public function update($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $kebun = $this->farmModel->find($id);
        if (!$kebun) {
            return redirect()->to('/kebun')->with('error', 'Data kebun tidak ditemukan.');
        }

        $tahunTanam = $this->request->getPost('tahun_tanam');
        $establishedDate = $tahunTanam ? ($tahunTanam . '-01-01') : $kebun['established_date'];

        $data = [
            'id'               => $id,
            'name'             => trim($this->request->getPost('name')),
            'location'         => trim($this->request->getPost('location')),
            'area_hectares'    => (float) $this->request->getPost('area_hectares'),
            'established_date' => $establishedDate,
            'notes'            => trim($this->request->getPost('notes')),
            'status'           => $this->request->getPost('status') ?? 'active',
        ];

        if (!$this->farmModel->save($data)) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data kebun.');
        }

        return redirect()->to('/kebun')->with('success', 'Data kebun berhasil diperbarui! ✨');
    }

    public function delete($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $kebun = $this->farmModel->find($id);
        if ($kebun) {
            $this->farmModel->delete($id);
            return redirect()->to('/kebun')->with('success', 'Data kebun berhasil dihapus.');
        }

        return redirect()->to('/kebun')->with('error', 'Data kebun tidak ditemukan.');
    }
}
