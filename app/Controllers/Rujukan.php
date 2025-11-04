<?php

namespace App\Controllers;
use App\Models\M_rujukan;
use CodeIgniter\Controller;

class Rujukan extends BaseController
{
    protected $M_Rujukan;

    public function __construct()
    {
        $this->M_Rujukan = new M_Rujukan();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Rujukan Kesehatan',
            'rujukan' => $this->M_Rujukan->getAll()
        ];

        echo view('header');
        echo view('menu');
        echo view('rujukan/index', $data);
        echo view('footer');
    }

    public function tambah()
    {
        echo view('header');
        echo view('menu');
        echo view('rujukan/tambah');
        echo view('footer');
    }

    public function simpan()
    {
        $this->M_Rujukan->insert([
            'id_booking' => $this->request->getPost('id_booking'),
            'id_user' => $this->request->getPost('id_user'),
            'kategori' => $this->request->getPost('kategori'),
            'id_referensi' => $this->request->getPost('id_referensi'),
            'tanggal_rujukan' => $this->request->getPost('tanggal_rujukan'),
            'tujuan_rujukan' => $this->request->getPost('tujuan_rujukan'),
            'alasan' => $this->request->getPost('alasan'),
            'status' => 'Dikirim',
            'created_by' => session()->get('id_user'),
        ]);

        return redirect()->to('rujukan')->with('success', 'Rujukan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Rujukan',
            'rujukan' => $this->M_Rujukan->find($id)
        ];

        echo view('header');
        echo view('menu');
        echo view('rujukan/edit', $data);
        echo view('footer');
    }

    public function update()
    {
        $id = $this->request->getPost('id_rujukan');
        $this->M_Rujukan->update($id, [
            'status' => $this->request->getPost('status'),
            'catatan_petugas' => $this->request->getPost('catatan_petugas'),
            'updated_by' => session()->get('id_user')
        ]);

        return redirect()->to('rujukan')->with('success', 'Rujukan berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $this->M_Rujukan->delete($id);
        return redirect()->to('rujukan')->with('success', 'Rujukan berhasil dihapus!');
    }
}
