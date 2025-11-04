<?php

namespace App\Models;
use CodeIgniter\Model;

class M_tenaga_kesehatan extends Model
{
    protected $table = 'tenaga_kesehatan';
    protected $primaryKey = 'id_tenaga';
    protected $allowedFields = [
        'id_user',
        'jabatan',
        'spesialisasi',
        'kapasitas_per_jam',
        'status_aktif',
        'created_at',
        'updated_at'
    ];
}
