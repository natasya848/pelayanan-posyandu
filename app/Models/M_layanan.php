<?php

namespace App\Models;

use CodeIgniter\Model;

class M_layanan extends Model
{
    protected $table            = 'layanan';
    protected $primaryKey       = 'id_layanan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'nama_layanan', 'kategori', 'jadwal_hari', 'jam_mulai', 'jam_selesai', 'keterangan',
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

    public function getLayananByKategori($kategori)
    {
        return $this->where('kategori', $kategori)->findAll();
    }

    public function getLayananById($id)
    {
        return $this->where('id_layanan', $id)->first();
    }

}
