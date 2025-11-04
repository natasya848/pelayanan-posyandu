<?php

namespace App\Controllers;

use App\Models\M_user;
use App\Models\M_tenaga_kesehatan;

class User extends BaseController
{
    public function index()
    {
        $role = session()->get('role');
        if (!in_array($role, ['Admin'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $model = new M_user();
        $data = [
            'title' => 'Data User',
            'user'  => $model->orderBy('id_user', 'DESC')->findAll(), 
        ];

        echo view('header');
        echo view('menu');
        echo view('user/v_user', $data); 
        echo view('footer');
    }

    public function edit_user($id)
    {   
        $M_user = new M_user();

        $data = [
            "password" => md5('1111') 
        ];

        $M_user->update($id, $data);

        $db = \Config\Database::connect();
        $user = $db->table('users')->where('id_user', $id)->get()->getRowArray();

        // if ($user) {
        //     $this->logActivity("Reset password untuk user: " . $user['email']);
        // } else {
        //     $this->logActivity("Reset password gagal, user dengan ID $id tidak ditemukan.");
        // }

        return redirect()->to('user');
    }

    public function detail($id)
    {
        $session = session();
        $user_id = $session->get('id_user'); 
        $user_level = $session->get('level'); 

        // $logModel = new \App\Models\M_log();
        $M_user = new M_user();

        $user = $M_user->getUserById($id);
        $creator = (new M_user())->find($user->created_by);

        // if (!$user) {
        //     $logModel->saveLog($user_id, "id_user={$user_id} tidak menemukan data user ID {$id}", $ip_address);
        //     return redirect()->to(base_url('user/tabel_user'))->with('error', 'Data user tidak ditemukan.');
        // }

        // $logModel->saveLog($user_id, "id_user={$user_id} berhasil melihat detail user ID {$id}", $ip_address);

        $data = [
            'title' => 'Detail User',
            'user' => $user
        ];

        echo view('header');
        echo view('menu');
        echo view('user/detail', $data); 
        echo view('footer');
    }

    public function tambah()
    {
        $data = [
            'title' => 'Tambah User',
        ];

        echo view('header');
        echo view('menu');
        echo view('user/tambah_user', $data); 
        echo view('footer');
    }

    public function simpan()
    {
        $userModel = new \App\Models\M_user();
        $tenagaModel = new \App\Models\M_tenaga_kesehatan();

        $userData = [
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => md5($this->request->getPost('password')),
            'role'     => $this->request->getPost('role'),
            'no_hp'    => $this->request->getPost('no_hp'),
            'alamat'   => $this->request->getPost('alamat_lengkap'),
        ];

        $userModel->insert($userData);
        $id_user = $userModel->insertID();

        if ($this->request->getPost('role') === 'Petugas') {
            $tenagaModel->insert([
                'id_user'          => $id_user,
                'jabatan'          => $this->request->getPost('jabatan'),
                'spesialisasi'     => $this->request->getPost('spesialisasi'),
                'kapasitas_per_jam'=> $this->request->getPost('kapasitas_per_jam'),
                'status_aktif'     => 1,
            ]);
        }

        return redirect()->to(base_url('user'))->with('success', 'Data disimpan');
    }

    public function edit_petugas($id)
    {
        $db = \Config\Database::connect();
        $user = $db->table('users')->where('id_user', $id)->get()->getRow();
        $tenaga = $db->table('tenaga_kesehatan')->where('id_user', $id)->get()->getRow();

        $data = [
            'title' => 'Edit Petugas',
            'user'  => $user,
            'tenaga'=> $tenaga
        ];

        echo view('header');
        echo view('menu');
        echo view('user/edit_petugas', $data);
        echo view('footer');
    }

    public function update_petugas($id)
    {
        $userModel = new \App\Models\M_user();
        $tenagaModel = new \App\Models\M_tenaga_kesehatan();

        $userModel->update($id, [
            'nama'   => $this->request->getPost('nama'),
            'email'  => $this->request->getPost('email'),
            'no_hp'  => $this->request->getPost('no_hp'),
        ]);

        $tenagaModel->where('id_user', $id)->set([
            'jabatan'          => $this->request->getPost('jabatan'),
            'spesialisasi'     => $this->request->getPost('spesialisasi'),
            'kapasitas_per_jam'=> $this->request->getPost('kapasitas_per_jam'),
        ])->update();

        return redirect()->to(base_url('user'))->with('success', 'Data petugas berhasil diperbarui');
    }



}
