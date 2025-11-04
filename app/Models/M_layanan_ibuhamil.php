<?php

namespace App\Models;
use CodeIgniter\Model;

class M_Layanan_ibuhamil extends Model
{
    protected $table      = 'layanan_ibu_hamil';
    protected $primaryKey = 'id_ibu';
    protected $allowedFields = [
        'id_user',
        'created_by', 'updated_by', 'berat_badan', 'tekanan_darah', 'suplemen', 'catatan'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
