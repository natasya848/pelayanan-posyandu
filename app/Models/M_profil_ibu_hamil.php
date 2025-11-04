<?php

namespace App\Models;

use CodeIgniter\Model;

class M_profil_ibu_hamil extends Model
{
    protected $table            = 'profil_ibu_hamil';
    protected $primaryKey       = 'id_ibu';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'id_user', 'usia_kehamilan', 'tgl_perkiraan_lahir', 'berat_badan', 'tekanan_darah', 'suplemen', 'catatan',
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
