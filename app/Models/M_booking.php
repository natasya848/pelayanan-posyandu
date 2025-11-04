<?php

namespace App\Models;

use CodeIgniter\Model;

class M_booking extends Model
{
    protected $table            = 'booking_layanan';
    protected $primaryKey       = 'id_booking';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'id_user', 'id_profil', 'id_layanan', 'tgl_booking', 'status',
        'created_at', 'created_by', 'updated_at', 'updated_by', 'id_slot'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'id_user'     => 'required|is_not_unique[users.id_user]',
        'id_profil'   => 'required|integer',
        'id_layanan'  => 'required|is_not_unique[layanan.id_layanan]',
        'tgl_booking' => 'required|valid_date[Y-m-d]',
        'status'      => 'required|in_list[Menunggu,Diterima,Selesai,Batal]'
    ];

    protected $beforeInsert = ['setCreatedBy'];
    protected $beforeUpdate = ['setUpdatedBy'];

    protected function setCreatedBy(array $data)
    {
        $data['data']['created_by'] = session()->get('id_user') ?? 1;
        return $data;
    }

    protected function setUpdatedBy(array $data)
    {
        $data['data']['updated_by'] = session()->get('id_user') ?? 1;
        return $data;
    }

    public function getBookingsByUser($id_user)
    {
        return $this->select('bl.*, l.nama_layanan')
                    ->join('layanan l', 'l.id_layanan = bl.id_layanan')
                    ->where('bl.id_user', $id_user)
                    ->findAll();
    }

    public function getByIdWithDetails($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('booking_layanan b');
        $builder->select('b.*, u.nama as nama_user, l.nama_layanan, l.kategori');
        $builder->join('users u', 'u.id_user = b.id_user', 'left');
        $builder->join('layanan l', 'l.id_layanan = b.id_layanan', 'left');
        $builder->where('b.id_booking', $id);
        $booking = $builder->get()->getRowArray();

        if (!$booking) {
            return null;
        }

        if ($booking['kategori'] == 'Balita') {
            $profil = $db->table('profil_balita')->select('nama_balita')->where('id_balita', $booking['id_profil'])->get()->getRowArray();
            $booking['nama_profil'] = $profil ? $profil['nama_balita'] : 'N/A';
        } elseif ($booking['kategori'] == 'Ibu Hamil') {
            $booking['nama_profil'] = $booking['nama_user'] ?: 'N/A';
        } else {
            $profil = $db->table('profil_lansia_umum')->select('nama_umum as nama_lansia')->where('id_lansia', $booking['id_profil'])->get()->getRowArray();
            $booking['nama_profil'] = $profil ? $profil['nama_lansia'] : 'N/A';
        }

        return $booking;
    }
}
