<?php

namespace App\Models;
use CodeIgniter\Model;

class M_layanan_umum extends Model
{
    protected $table      = 'layanan_lansia_umum';
    protected $primaryKey = 'id_layanan_lansia';
    protected $allowedFields = [
        'id_booking', 'berat_badan', 'tekanan_darah', 'keluhan', 'catatan',
        'created_by', 'updated_by'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
