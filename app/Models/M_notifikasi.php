<?php

namespace App\Models;
use CodeIgniter\Model;

class M_notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notifikasi';
    protected $allowedFields = [
        'id_user', 'tipe', 'judul', 'pesan', 'status_baca', 'created_at', 'dibuat_oleh'
    ];
}
