<?php
namespace App\Models;

use CodeIgniter\Model;

class M_kebutuhanstok extends Model
{
    protected $table = 'kebutuhan_stok_prediksi';
    protected $primaryKey = 'id_prediksi';
    protected $allowedFields = ['id_obat','bulan','tahun','prediksi_kebutuhan','aktual_pemakaian'];
    protected $useTimestamps = false;
}
