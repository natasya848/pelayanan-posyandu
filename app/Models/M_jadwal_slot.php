<?php

namespace App\Models;

use CodeIgniter\Model;

class M_jadwal_slot extends Model
{
    protected $table            = 'jadwal_slot';
    protected $primaryKey       = 'id_slot';
    protected $allowedFields    = [
        'id_layanan',
        'id_tenaga',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kapasitas',
        'created_by',
        'updated_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
