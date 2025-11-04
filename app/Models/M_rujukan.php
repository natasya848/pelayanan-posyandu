<?php

namespace App\Models;
use CodeIgniter\Model;

class M_rujukan extends Model
{
    protected $table = 'rujukan_kesehatan';
    protected $primaryKey = 'id_rujukan';
    protected $allowedFields = [
        'id_booking', 'id_user', 'kategori', 'id_referensi', 'tanggal_rujukan',
        'tujuan_rujukan', 'alasan', 'status', 'catatan_petugas',
        'created_by', 'updated_by'
    ];

    public function getAll()
    {
        return $this->select('rujukan_kesehatan.*, u.nama as nama_user')
                    ->join('users u', 'u.id_user = rujukan_kesehatan.id_user', 'left')
                    ->orderBy('tanggal_rujukan', 'DESC')
                    ->findAll();
    }
}
