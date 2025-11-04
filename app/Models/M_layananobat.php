<?php
namespace App\Models;

use CodeIgniter\Model;

class M_layananobat extends Model
{
    protected $table = 'layanan_obat';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_layanan', 'id_obat', 'jumlah'];
}
