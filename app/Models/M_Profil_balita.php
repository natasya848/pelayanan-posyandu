<?php

namespace App\Models;

use CodeIgniter\Model;

class M_profil_balita extends Model
{
    protected $table            = 'profil_balita';
    protected $primaryKey       = 'id_balita';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'id_user', 'nama_balita', 'tgl_lahir', 'jenis_kelamin',
        'created_at', 'created_by', 'updated_at', 'updated_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $beforeInsert = ['setCreatedBy'];
    protected $beforeUpdate = ['setUpdatedBy'];

    protected function setCreatedBy(array $data)
    {
        $data['data']['created_by'] = session()->get('id_user') ?? 1;
        return $data;
    }

    protected function setUpdatedBy(array $data)
    {
        $data['data']['updated_by'] = session()->get('id_user') ?? 1;
        return $data;
    }

    public function getByUser($id_user)
    {
        return $this->where('id_user', $id_user)->findAll();
    }

    public function getWithOrangtua()
    {
        return $this->select('profil_balita.*, users.nama as nama_orangtua, users.email, users.no_hp')
                    ->join('users', 'users.id_user = profil_balita.id_user')
                    ->findAll();
    }

    public function getBalitaById($id)
    {
        return $this->select('profil_balita.*, users.nama as nama_orangtua, users.email, users.no_hp')
                    ->join('users', 'users.id_user = profil_balita.id_user')
                    ->where('profil_balita.id_balita', $id)
                    ->asObject()
                    ->first();
    }

}
