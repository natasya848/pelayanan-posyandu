<?php

namespace App\Models;

use CodeIgniter\Model;

class M_Profil_ibuhamil extends Model
{
    protected $table = 'profil_ibu_hamil';
    protected $primaryKey = 'id_ibu';
    protected $allowedFields = ['usia_kehamilan', 'tgl_perkiraan_lahir', 'id_user'];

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
        return $this->select('profil_ibu_hamil.id_ibu, profil_ibu_hamil.id_user, profil_ibu_hamil.usia_kehamilan, profil_ibu_hamil.tgl_perkiraan_lahir, profil_ibu_hamil.created_at, profil_ibu_hamil.created_by, profil_ibu_hamil.updated_at, profil_ibu_hamil.updated_by, users.nama AS nama_ibu, users.alamat, users.no_hp')
                    ->join('users', 'users.id_user = profil_ibu_hamil.id_user', 'left')
                    ->findAll();
    }

    public function getIbuhamilById($id)
    {
        return $this->select('profil_ibu_hamil.id_ibu, profil_ibu_hamil.id_user, profil_ibu_hamil.usia_kehamilan, profil_ibu_hamil.tgl_perkiraan_lahir, profil_ibu_hamil.created_at, profil_ibu_hamil.created_by, profil_ibu_hamil.updated_at, profil_ibu_hamil.updated_by, users.nama as nama_ibu, users.alamat, users.no_hp')
            ->join('users', 'users.id_user = profil_ibu_hamil.id_user', 'left')
            ->where('profil_ibu_hamil.id_ibu', $id)
            ->asObject()
            ->first();
    }

    public function getAllWithUser()
    {
        return $this->select('profil_ibu_hamil.id_ibu, profil_ibu_hamil.id_user, profil_ibu_hamil.usia_kehamilan, profil_ibu_hamil.tgl_perkiraan_lahir, profil_ibu_hamil.created_at, profil_ibu_hamil.created_by, profil_ibu_hamil.updated_at, profil_ibu_hamil.updated_by, users.id_user, users.nama AS nama_ibu, users.no_hp')
                    ->join('users', 'users.id_user = profil_ibu_hamil.id_user')
                    ->findAll();
    }

}
