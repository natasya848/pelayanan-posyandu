<?php

namespace App\Controllers;
use Config\Database;
use App\Models\M_Profil_balita;
use App\Models\M_user;

class Profil_balita extends BaseController
{
    public function index()
    {
        // $role = session()->get('role');
        // if (!in_array($role, ['Admin', 'Super Admin'])) {
        //     return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        // }
        
        $model = new M_Profil_balita();
        $data = [
            'title' => 'Profil Balita',
            'profil_balita' => $model->getWithOrangtua(),
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_balita/table', $data); 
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
            'title'    => 'Tambah Profil Balita',
            'orangtua' => $orangtua
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_balita/tambah', $data); 
        echo view('footer');
    }

    public function simpan()
    {
        $model = new M_Profil_balita();

        $data = [
            'nama_balita'   => $this->request->getPost('nama_balita'),
            'tgl_lahir'     => $this->request->getPost('tgl_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'id_user'       => $this->request->getPost('id_user'),
            // 'created_by' => session()->get('id_user'),
        ];

        $model->insert($data);

        return redirect()->to('profil_balita')->with('success', 'Data Profil Balita berhasil disimpan');
    }

    public function edit($id)
    {
        $db = Database::connect();
        $builder = $db->table('users');
        $builder->where('role', 'masyarakat');
        $builder->orderBy('nama', 'ASC');
        $orangtua = $builder->get()->getResult();

        $model = new M_Profil_balita();
        $data = [
            'title'    => 'Edit Profil Balita',
            'balita' => $model->asObject()->find($id),
            'orangtua' => $orangtua
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_balita/edit', $data); 
        echo view('footer');
    }

    public function update($id)
    {
        $model = new M_Profil_balita();

        $data = [
            'nama_balita' => $this->request->getPost('nama_balita'),
            'id_user'            => $this->request->getPost('id_user'),
            'jenis_kelamin'      => $this->request->getPost('jenis_kelamin'),
            'tgl_lahir'      => $this->request->getPost('tanggal_lahir'),
            // 'updated_by' => session()->get('id_user'),
        ];

        $model->update($id, $data);

        return redirect()->to('profil_balita')->with('success', 'Data berhasil diperbarui');
    }

    public function detail($id)
    {
        $session = session();
        $user_id = $session->get('id_user'); 
        $user_level = $session->get('level'); 

        $M_user   = new M_user();
        $M_balita = new M_Profil_balita();

        $balita = $M_balita->getBalitaById($id);

        if (!$balita) {
            return redirect()->to(base_url('profil_balita'))
                            ->with('error', 'Data balita tidak ditemukan.');
        }

        $creator = null;
        $updater = null;

        if (!empty($balita->created_by)) {
            $creator = $M_user->find($balita->created_by);
        }

        if (!empty($balita->updated_by)) {
            $updater = $M_user->find($balita->updated_by);
        }

        $data = [
            'title'   => 'Detail Balita',
            'balita'  => $balita,
            'creator' => $creator,
            'updater' => $updater
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_balita/detail', $data); 
        echo view('footer');
    }

}
