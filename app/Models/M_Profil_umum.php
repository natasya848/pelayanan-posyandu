<?php

namespace App\Models;

use CodeIgniter\Model;

class M_Profil_umum extends Model
{
    protected $table = 'profil_lansia_umum';
    protected $primaryKey = 'id_lansia';
    protected $allowedFields = ['nama_umum', 'jenis_kelamin', 'tgl_lahir', 'id_user','usia',
    'created_at', 'created_by', 'updated_at', 'updated_by'];

    protected $useTimestamps = true; 
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $beforeInsert = ['setCreatedOnly'];

    protected function setCreatedOnly(array $data)
    {
        if (isset($data['data'])) {
            unset($data['data'][$this->updatedField]);
        }
        return $data;
    }

    public function getWithUser()
    {
        return $this->select('
                profil_lansia_umum.*, 
                users.nama, 
                users.alamat, 
                users.no_hp, 
                TIMESTAMPDIFF(YEAR, profil_lansia_umum.tgl_lahir, CURDATE()) as usia
            ')
            ->join('users', 'users.id_user = profil_lansia_umum.id_user', 'left')
            ->findAll();
    }

    public function getUmumById($id)
    {
        return $this->select('profil_lansia_umum.*, users.alamat, users.no_hp, profil_lansia_umum.created_by, profil_lansia_umum.updated_by')
            ->join('users', 'users.id_user = profil_lansia_umum.id_user', 'left')
            ->where('profil_lansia_umum.id_lansia', $id)
            ->asObject()
            ->first();
    }

    public function getAllWithUser()
    {
        return $this->select('profil_lansia_umum.*, users.id_user, users.nama AS nama_lansia, users.no_hp')
                    ->join('users', 'users.id_user = profil_lansia_umum.id_user')
                    ->findAll();
    }

}
