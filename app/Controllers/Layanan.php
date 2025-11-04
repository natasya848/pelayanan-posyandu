<?php

namespace App\Controllers;
use Config\Database;
use App\Models\M_Layanan;
use App\Models\M_user;

class Layanan extends BaseController
{
    public function index()
    {
        // $role = session()->get('role');
        // if (!in_array($role, ['Admin', 'Super Admin'])) {
        //     return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        // }
        
        $model = new M_Layanan();
        $data = [
            'title' => 'Layanan Tersedia',
            'layanan' => $model->findAll(), 
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan/table', $data); 
        echo view('footer');
    }

    public function tambah()
    {
        $db = Database::connect();
        $builder = $db->table('users');
        $builder->where('role', 'masyarakat');
        $builder->orderBy('nama', 'ASC');
        $orangtua = $builder->get()->getResult();

        $data = [
            'title'    => 'Tambah Layanan',
            'umum' => $orangtua
        ];

        echo view('header');
        echo view('menu');
        echo view('Layanan/tambah', $data); 
        echo view('footer');
    }

    public function simpan()
    {
        $modelUmum = new M_Layanan();
        $modelUser = new M_user(); 

        $id_user = $this->request->getPost('id_user');

        $hariDipilih = $this->request->getPost('jadwal_hari');
        $hariString  = $hariDipilih ? implode(',', $hariDipilih) : null;

        $data = [
            'nama_layanan'     => $this->request->getPost('nama'),
            'kategori'     => $this->request->getPost('kategori'),
            'jadwal_hari' => $hariString,
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'keterangan'     => $this->request->getPost('keterangan'),
            // 'created_by'     => $this->request->getPost('created_by')
        ];

        $model = new M_layanan();
        $model->insert($data);

        return redirect()->to('layanan')
            ->with('success', 'Data Layanan berhasil disimpan');
    }

    public function edit($id)
    {
        $M_layanan = new M_Layanan();
        $layanan   = $M_layanan->asObject()->find($id);

        if (!$layanan) {
            return redirect()->to('layanan')->with('error', 'Data layanan tidak ditemukan');
        }

        $data = [
            'title'   => 'Edit Layanan',
            'layanan' => $layanan
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan/edit', $data); 
        echo view('footer');
    }

    public function update($id)
    {
        $M_layanan = new M_Layanan();

        $jadwal_hari = $this->request->getPost('jadwal_hari');
        $jadwal_hari_str = is_array($jadwal_hari) ? implode(',', $jadwal_hari) : '';

        $data = [
            'nama_layanan'        => $this->request->getPost('nama'),
            'kategori'    => $this->request->getPost('kategori'),
            'jadwal_hari' => $jadwal_hari_str,
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'keterangan'  => $this->request->getPost('keterangan'),
            // 'updated_by' => session()->get('id_user'),
        ];

        $M_layanan->update($id, $data);

        return redirect()->to('layanan')->with('success', 'Data layanan berhasil diperbarui');
    }

    public function detail($id)
    {
        $session = session();
        $user_id = $session->get('id_user'); 
        $user_level = $session->get('level'); 

        $M_user = new M_user();
        $M_umum = new M_Layanan();

        $umum = (object) $M_umum->getLayananById($id);

        if (!$umum) {
            return redirect()->to(base_url('layanan'))
                            ->with('error', 'Data Umum tidak ditemukan.');
        }

        $creator = null;
        $updater = null;

        if (!empty($umum->created_by)) {
            $creator = $M_user->find($umum->created_by);
        }

        if (!empty($umum->updated_by)) {
            $updater = $M_user->find($umum->updated_by);
        }

        $data = [
            'title'    => 'Detail Layanan',
            'umum' => $umum,
            'creator'  => $creator,
            'updater'  => $updater,
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan/detail', $data); 
        echo view('footer');
    }

}
