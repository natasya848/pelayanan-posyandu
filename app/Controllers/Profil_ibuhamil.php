<?php

namespace App\Controllers;
use Config\Database;
use App\Models\M_Profil_ibuhamil;
use App\Models\M_user;

class Profil_ibuhamil extends BaseController
{
    public function index()
    {
        // $role = session()->get('role');
        // if (!in_array($role, ['Admin', 'Super Admin'])) {
        //     return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        // }
        
        $model = new M_Profil_ibuhamil();
        $data = [
            'title' => 'Profil Ibu Hamil',
            'profil_ibuhamil' => $model->getWithUser(),
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_ibuhamil/table', $data); 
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
            'title'    => 'Tambah Profil Ibu Hamil',
            'orangtua' => $orangtua
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_ibuhamil/tambah', $data); 
        echo view('footer');
    }

    public function simpan()
    {
        $modelBalita = new M_Profil_ibuhamil();
        $modelUser   = new M_user(); 

        $id_user = $this->request->getPost('id_user');

        $dataIbu = [
            'nama_ibu'   => $this->request->getPost('nama_ibu'),
            'usia_kehamilan'  => $this->request->getPost('usia_kehamilan'),
            'tgl_perkiraan_lahir'       => $this->request->getPost('tgl_lahir'),
            'id_user'         => $id_user,
            // 'created_by'   => session()->get('id_user'),
        ];

        $modelBalita->insert($dataIbu);

        $dataUser = [
            'alamat' => $this->request->getPost('alamat'),
            'no_hp'  => $this->request->getPost('nomor'),
        ];
        $modelUser->update($id_user, $dataUser);

        return redirect()->to('profil_ibuhamil')->with('success', 'Data Profil Ibu Hamil berhasil disimpan');
    }

    public function edit($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('users');
        $builder->where('role', 'masyarakat');
        $builder->orderBy('nama', 'ASC');
        $orangtua = $builder->get()->getResult();

        $M_ibuhamil = new M_Profil_ibuhamil();
        $M_user = new M_user();

        $ibuhamil = $M_ibuhamil->asObject()->find($id);
        $user = $M_user->asObject()->find($ibuhamil->id_user);

        $data = [
            'title'    => 'Edit Profil Ibu Hamil',
            'ibuhamil' => $ibuhamil,
            'orangtua' => $orangtua,
            'user'     => $user
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_ibuhamil/edit', $data); 
        echo view('footer');
    }

    public function update($id)
    {
        $M_ibuhamil = new M_Profil_ibuhamil();
        $M_user = new M_user();

        $id_user = $this->request->getPost('id_user');

        $dataIbu = [
            'nama_ibu'            => $this->request->getPost('nama_ibu'),
            'usia_kehamilan'      => $this->request->getPost('usia_kehamilan'),
            'tgl_perkiraan_lahir' => $this->request->getPost('tgl_lahir'),
            'id_user'             => $id_user,
            // 'updated_by'       => session()->get('id_user'),
        ];
        $M_ibuhamil->update($id, $dataIbu);

        $dataUser = [
            'alamat' => $this->request->getPost('alamat'),
            'no_hp'  => $this->request->getPost('nomor'),
        ];
        $M_user->update($id_user, $dataUser);

        return redirect()->to('profil_ibuhamil')->with('success', 'Data Profil Ibu Hamil berhasil diperbarui');
    }

    public function detail($id)
    {
        $session = session();
        $user_id = $session->get('id_user'); 
        $user_level = $session->get('level'); 

        $M_user = new M_user();
        $M_ibuhamil = new M_Profil_ibuhamil();

        $ibuhamil = $M_ibuhamil->getIbuhamilById($id);

        if (!$ibuhamil) {
            return redirect()->to(base_url('profil_ibuhamil'))
                            ->with('error', 'Data Ibu Hamil tidak ditemukan.');
        }

        $creator = null;
        $updater = null;

        if (!empty($ibuhamil->created_by)) {
            $creator = $M_user->find($ibuhamil->created_by);
        }

        if (!empty($ibuhamil->updated_by)) {
            $updater = $M_user->find($ibuhamil->updated_by);
        }

        $data = [
            'title'    => 'Detail Ibu Hamil',
            'ibuhamil' => $ibuhamil,
            'creator'  => $creator,
            'updater'  => $updater,
        ];

        echo view('header');
        echo view('menu');
        echo view('profil_ibuhamil/detail', $data); 
        echo view('footer');
    }

}
