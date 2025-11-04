<?php

namespace App\Models;

use CodeIgniter\Model;

class M_konfirmasi extends Model
{
    protected $table = 'konfirmasi';
    protected $primaryKey = 'id_konfirmasi';
    protected $allowedFields = ['id_laporan', 'id_admin', 'waktu_konfirmasi', 'id_instansi', 
    'catatan_admin', 'status_tindak', 'waktu_tindak'];

    public function getKonfirmasiLengkap($status_tindak = null)
    {
        $builder = $this->db->table('konfirmasi');
        $builder->select('
            konfirmasi.*,
            laporan.judul, laporan.kategori, laporan.status AS status_laporan, 
            laporan.deskripsi, laporan.alamat_lengkap, laporan.foto_bukti,
            pelapor.nama AS nama_pelapor,
            admin.nama AS nama_admin,
            pelapor.nomor,
            instansi.nama_instansi
        ');
        $builder->join('laporan', 'laporan.id_laporan = konfirmasi.id_laporan');
        $builder->join('user AS pelapor', 'pelapor.id_user = laporan.id_user');
        $builder->join('user AS admin', 'admin.id_user = konfirmasi.id_admin');
        $builder->join('instansi', 'instansi.id_instansi = konfirmasi.id_instansi', 'left');

        if (!is_null($status_tindak) && $status_tindak !== '') {
            $builder->where('konfirmasi.status_tindak', $status_tindak);
        }

        return $builder->get()->getResultArray();
    }

public function getKonfirmasiById($id)
{
    $builder = $this->db->table('konfirmasi');
    $builder->select('
        konfirmasi.*,
        laporan.judul, laporan.kategori, laporan.status AS status_laporan, 
        laporan.deskripsi, laporan.alamat_lengkap, laporan.foto_bukti,
        pelapor.nama AS nama_pelapor,
        admin.nama AS nama_admin,
        pelapor.nomor,
        instansi.nama_instansi
    ');
    $builder->join('laporan', 'laporan.id_laporan = konfirmasi.id_laporan');
    $builder->join('user AS pelapor', 'pelapor.id_user = laporan.id_user');
    $builder->join('user AS admin', 'admin.id_user = konfirmasi.id_admin');
    $builder->join('instansi', 'instansi.id_instansi = konfirmasi.id_instansi', 'left');
    $builder->where('konfirmasi.id_konfirmasi', $id);

    return $builder->get()->getRow(); // getRow supaya hasilnya satu object
}

}
