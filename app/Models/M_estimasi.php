<?php

namespace App\Models;

use CodeIgniter\Model;

class M_estimasi extends Model
{
    protected $table = 'estimasi_waktu_tunggu';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_booking', 'estimasi_mulai', 'estimasi_selesai', 'estimasi_waktu_tunggu'
    ];

    public function getEstimasiByUser($id_user)
    {
        return $this->db->table('booking_layanan bl')
            ->select('
                bl.id_booking,
                bl.tgl_booking,
                bl.status,
                l.nama_layanan,
                COALESCE(pb.nama_balita, pi.nama_ibu, pl.nama_umum) AS nama_pasien,
                ewt.estimasi_mulai,
                ewt.estimasi_selesai,
                ewt.estimasi_waktu_tunggu
            ')
            ->join('layanan l', 'l.id_layanan = bl.id_layanan', 'left')
            ->join('estimasi_waktu_tunggu ewt', 'ewt.id_booking = bl.id_booking', 'left')
            ->join('profil_balita pb', 'pb.id_balita = bl.id_profil', 'left')
            ->join('profil_ibu_hamil pi', 'pi.id_ibu = bl.id_profil', 'left')
            ->join('profil_lansia_umum pl', 'pl.id_umum = bl.id_profil', 'left')
            ->where('bl.id_user', $id_user)
            ->orderBy('bl.tgl_booking', 'DESC')
            ->get()
            ->getResultArray();
    }
}
