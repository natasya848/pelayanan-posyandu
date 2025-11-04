<?php

namespace App\Controllers;
use Config\Database;
use App\Models\M_Profil_umum;
use App\Models\M_user;

class Profil_umum extends BaseController
{
    public function index()
    {
        // $role = session()->get('role');
        // if (!in_array($role, ['Admin', 'Super Admin'])) {
        //     return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        // }
        
        $model = new M_Profil_umum();
        $data = [
            'title' => 'Profil Umum',
            'profil_umum' => $model->getWithUser(),
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_umum/table', $data); 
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
            'title'    => 'Tambah Profil Umum',
            'umum' => $orangtua
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_umum/tambah', $data); 
        echo view('footer');
    }

    public function simpan()
    {
        $modelUmum = new M_Profil_umum();
        $modelUser = new M_user(); 

        $id_user = $this->request->getPost('id_user');

        $dataUmum = [
            'id_user'    => $id_user,
            'nama_umum'  => $this->request->getPost('nama'),
            'tgl_lahir'  => $this->request->getPost('tgl_lahir'),
            'usia'  => $this->request->getPost('usia'),
            'jenis_kelamin'       => $this->request->getPost('jenis_kelamin'), 
            // 'created_by' => session()->get('id_user'),
        ];

        $modelUmum->insert($dataUmum);

        $dataUser = [
            'alamat' => $this->request->getPost('alamat'),
            'no_hp'  => $this->request->getPost('nomor'),
        ];
        $modelUser->update($id_user, $dataUser);

        return redirect()->to('profil_umum')
            ->with('success', 'Data Profil Umum berhasil disimpan');
    }

    public function edit($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('users');
        $builder->where('role', 'masyarakat');
        $builder->orderBy('nama', 'ASC');
        $orangtua = $builder->get()->getResult(); 

        $M_umum = new M_Profil_umum();
        $M_user = new M_user();

        $umum = $M_umum->asObject()->find($id); 
        $user = $M_user->asObject()->find($umum->id_user);

        $data = [
            'title'    => 'Edit Profil Umum',
            'umum'     => $umum,      
            'user'     => $user,      
            'orangtua' => $orangtua,  
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_umum/edit', $data); 
        echo view('footer');
    }

    public function update($id)
    {
        $M_umum = new M_Profil_umum();
        $M_user = new M_user();

        $id_user = $this->request->getPost('id_user');

        $dataIbu = [
            'id_user'    => $id_user,
            'tgl_lahir'  => $this->request->getPost('tgl_lahir'),
            'usia'  => $this->request->getPost('usia'),
            'jenis_kelamin'       => $this->request->getPost('jenis_kelamin'), 
            // 'updated_by'       => session()->get('id_user'),
        ];
        $M_umum->update($id, $dataIbu);

        $dataUser = [
            'alamat' => $this->request->getPost('alamat'),
            'no_hp'  => $this->request->getPost('nomor'),
        ];
        $M_user->update($id_user, $dataUser);

        return redirect()->to('profil_umum')->with('success', 'Data Profil Umum berhasil diperbarui');
    }

    public function detail($id)
    {
        $session = session();
        $user_id = $session->get('id_user'); 
        $user_level = $session->get('level'); 

        $M_user = new M_user();
        $M_umum = new M_Profil_umum();

        $umum = $M_umum->getUmumById($id);

        if (!$umum) {
            return redirect()->to(base_url('profil_umum'))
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
            'title'    => 'Detail Umum',
            'umum' => $umum,
            'creator'  => $creator,
            'updater'  => $updater,
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_umum/detail', $data); 
        echo view('footer');
    }

}
