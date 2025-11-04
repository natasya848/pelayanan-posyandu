<?php

namespace App\Models;

use CodeIgniter\Model;

class M_user extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array'; 
    protected $useSoftDeletes   = false; 

    protected $allowedFields    = [
        'nama', 'email', 'password', 'role', 'no_hp', 'alamat',
        'created_at', 'created_by', 'updated_at', 'updated_by',
        'status_delete', 'status_aktif', 'kode_aktivasi', 'waktu_kode'
    ];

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

    public function getUserById($id)
    {
        return $this->db->table('users')
                        ->where('id_user', $id)
                        ->get()
                        ->getRow();
    }
}
