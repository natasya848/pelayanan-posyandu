<?php

namespace App\Models;
use CodeIgniter\Model;

class M_Layanan_balita extends Model
{
    protected $table      = 'layanan_balita';
    protected $primaryKey = 'id_layanan_balita';
    protected $allowedFields = [
        'id_booking', 'berat_badan', 'tinggi_badan', 'lingkar_kepala', 
        'imunisasi', 'vitamin', 'catatan', 
        'created_by', 'updated_by'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
