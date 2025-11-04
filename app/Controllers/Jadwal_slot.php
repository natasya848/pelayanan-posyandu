<?php

namespace App\Controllers;

use App\Models\M_jadwal_slot;
use App\Models\M_Layanan;
use App\Models\M_tenaga_kesehatan;

class Jadwal_slot extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('jadwal_slot js');
        $builder->select('js.*, l.nama_layanan, u.nama as nama_tenaga');
        $builder->join('layanan l', 'l.id_layanan = js.id_layanan');
        $builder->join('tenaga_kesehatan t', 't.id_tenaga = js.id_tenaga');
        $builder->join('users u', 'u.id_user = t.id_user');
        $builder->orderBy('js.tanggal', 'DESC');
        $query = $builder->get()->getResult();

        $data = [
            'title' => 'Manajemen Jadwal Slot',
            'jadwal_slot' => $query
        ];

        echo view('header');
        echo view('menu');
        echo view('jadwal_slot/table', $data);
        echo view('footer');
    }

    public function tambah()
    {
        $layananModel = new M_Layanan();
        $db = \Config\Database::connect();

        $tenaga = $db->table('tenaga_kesehatan')
            ->select('tenaga_kesehatan.id_tenaga, tenaga_kesehatan.id_user, tenaga_kesehatan.jabatan, tenaga_kesehatan.spesialisasi, users.nama')
            ->join('users', 'users.id_user = tenaga_kesehatan.id_user')
            ->get()
            ->getResultArray();

        $data = [
            'title'   => 'Tambah Jadwal Slot',
            'layanan' => $layananModel->findAll(),
            'tenaga'  => $tenaga
        ];

        echo view('header');
        echo view('menu');
        echo view('jadwal_slot/tambah', $data);
        echo view('footer');
    }

    public function getLayananDetail($id_layanan)
    {
        $db = \Config\Database::connect();
        $layanan = $db->table('layanan')
                    ->select('id_layanan, nama_layanan, jadwal_hari, jam_mulai, jam_selesai')
                    ->where('id_layanan', $id_layanan)
                    ->get()->getRowArray();

        if ($layanan) {
            return $this->response->setJSON($layanan);
        }
        return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
    }

    public function simpan()
    {
        $model = new M_jadwal_slot();

        $model->insert([
            'id_layanan'  => $this->request->getPost('id_layanan'),
            'id_tenaga'   => $this->request->getPost('id_tenaga'),
            'tanggal'     => $this->request->getPost('tanggal'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'kapasitas'   => $this->request->getPost('kapasitas'),
            'created_by'  => session()->get('id_user'),
        ]);

        return redirect()->to(base_url('jadwal_slot'))->with('success', 'Jadwal slot berhasil ditambahkan!');
    }

    public function edit($id_slot)
    {
        $model = new M_jadwal_slot();
        $layananModel = new M_Layanan();
        $db = \Config\Database::connect();

        $tenaga = $db->table('tenaga_kesehatan')
            ->select('tenaga_kesehatan.id_tenaga, tenaga_kesehatan.id_user, tenaga_kesehatan.jabatan, tenaga_kesehatan.spesialisasi, users.nama')
            ->join('users', 'users.id_user = tenaga_kesehatan.id_user')
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Edit Jadwal Slot',
            'slot'  => $model->find($id_slot),
            'layanan' => $layananModel->findAll(),
            'tenaga'  => $tenaga
        ];

        echo view('header');
        echo view('menu');
        echo view('jadwal_slot/edit', $data);
        echo view('footer');
    }

    public function update($id)
    {
        $model = new M_jadwal_slot();

        $model->update($id, [
            'id_layanan'  => $this->request->getPost('id_layanan'),
            'id_tenaga'   => $this->request->getPost('id_tenaga'),
            'tanggal'     => $this->request->getPost('tanggal'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'kapasitas'   => $this->request->getPost('kapasitas'),
            'updated_by'  => session()->get('id_user'),
        ]);

        $db = \Config\Database::connect();
        $bookings = $db->table('booking_layanan bl')
                       ->where('bl.id_slot', $id)
                       ->get()->getResultArray();

        foreach ($bookings as $b) {
            tambahNotifikasi($b['id_user'], 'Perubahan',
                'Perubahan Jadwal Slot',
                'Jadwal layanan Anda pada ' . $b['tgl_booking'] . ' mengalami perubahan waktu.'
            );
        }

        return redirect()->to(base_url('jadwal_slot'))->with('success', 'Jadwal slot berhasil diperbarui!');
    }

    public function hapus($id_slot)
    {
        $model = new M_jadwal_slot();
        $model->delete($id_slot);
        return redirect()->to(base_url('jadwal_slot'))->with('success', 'Jadwal slot berhasil dihapus!');
    }
}
