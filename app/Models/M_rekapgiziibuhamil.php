<?php

namespace App\Models;

use CodeIgniter\Model;

class M_rekapgiziibuhamil extends Model
{
    protected $table            = 'rekap_gizi_ibu_hamil';
    protected $primaryKey       = 'id_rekap_ibu';
    protected $allowedFields    = [
        'id_layanan_ibu',
        'id_ibu',
        'tanggal',
        'berat_badan',
        'tekanan_darah',
        'status_gizi',
        'rekomendasi',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}
