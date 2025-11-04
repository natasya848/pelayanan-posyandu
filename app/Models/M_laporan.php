<?php

namespace App\Models;

use CodeIgniter\Model;

class M_laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';
    protected $allowedFields = ['id_user', 'kategori', 'kategori_lainnya', 'deskripsi',
        'latitude', 'longitude', 'status', 'foto_bukti', 'judul', 'alamat_lengkap', 'waktu_lapor',
        'provinsi_id', 'kabupaten_id'
    ];

    public function getAllLaporanWithUser()
    {
        return $this->select('laporan.*, user.nama, user.nomor')
                    ->join('user', 'user.id_user = laporan.id_user')
                    ->orderBy('laporan.waktu_lapor', 'DESC')
                    ->findAll();
    }

    public function getLaporanByStatus($status)
    {
        return $this->select('laporan.*, user.nama')
                    ->join('user', 'user.id_user = laporan.id_user')
                    ->where('laporan.status', $status)
                    ->orderBy('laporan.waktu_lapor', 'DESC')
                    ->findAll();
    }

    public function getLaporanById($id)
    {
        return $this->db->table('laporan')
                        ->select('laporan.*, user.nama, user.nomor')
                        ->join('user', 'user.id_user = laporan.id_user')
                        ->orderBy('laporan.waktu_lapor', 'DESC')
                        ->where('id_laporan', $id)
                        ->get()
                        ->getRow(); 
    }

    public function getLaporanByUser($id_laporan, $id_user)
    {
        return $this->db->table('laporan')
            ->select('laporan.*, user.nama, user.nomor')
            ->join('user', 'user.id_user = laporan.id_user')
            ->where('laporan.id_laporan', $id_laporan)
            ->where('laporan.id_user', $id_user) 
            ->get()
            ->getRow();
    }


}
