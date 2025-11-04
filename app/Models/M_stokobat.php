<?php
namespace App\Models;

use CodeIgniter\Model;

class M_stokobat extends Model
{
    protected $table = 'stok_obat';
    protected $primaryKey = 'id_obat';
    protected $allowedFields = ['nama_obat','jenis','stok','satuan','tanggal_update'];
    protected $useTimestamps = true;
    protected $createdField  = 'tanggal_update';
    protected $updatedField  = 'tanggal_update';
}
