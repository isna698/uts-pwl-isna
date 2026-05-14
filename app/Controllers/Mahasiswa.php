<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    public function index()
    {
        return view('mahasiswa_view');
    }

    public function getData()
    {
        $model = new MahasiswaModel();
        $data = $model->findAll();

        return $this->response->setJSON([
            'data' => $data
        ]);
    }

    public function simpan()
    {
        $model = new MahasiswaModel();

        $nama = $this->request->getPost('nama');
        $prodi = $this->request->getPost('prodi');

        if ($nama == "" || $prodi == "") {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Nama dan prodi wajib diisi'
            ]);
        }

        $simpan = $model->insert([
            'nama' => $nama,
            'prodi' => $prodi
        ]);

        if ($simpan) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Data berhasil disimpan'
            ]);
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'Data gagal disimpan'
        ]);
    }
}