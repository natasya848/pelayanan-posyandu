<?php

namespace App\Models;

use CodeIgniter\Model;

class M_profil_lansia extends Model
{
    protected $table            = 'profil_lansia_umum';
    protected $primaryKey       = 'id_lansia';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'id_user', 'nama_umum', 'tgl_lahir', 'usia', 'jenis_kelamin',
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
}
