<?php namespace App\Models;

use CodeIgniter\Model;

class M_rekapgizibalita extends Model
{
    protected $table      = 'rekap_gizi_balita';
    protected $primaryKey = 'id_rekap';
    protected $allowedFields = [
        'id_layanan_balita',
        'id_balita',
        'tanggal',
        'berat_badan',
        'tinggi_badan',
        'zscore',
        'status_gizi',
        'rekomendasi',
        'created_at'
    ];
}
