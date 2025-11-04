<?php

namespace App\Controllers;
use Config\Database;
use App\Models\M_layanan_umum;
use App\Models\M_booking;

class Layanan_umum extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $builder = $db->table('layanan_lansia_umum lu');
        $builder->select('lu.*, bl.tgl_booking, bl.status, pu.nama_umum as nama_user, pu.id_lansia, pu.nama_umum as nama_lansia_umum, l.nama_layanan');
        $builder->join('booking_layanan bl', 'bl.id_booking = lu.id_booking');
        $builder->join('users u', 'u.id_user = bl.id_user');
        $builder->join('profil_lansia_umum pu', 'pu.id_lansia = bl.id_profil');
        $builder->join('layanan l', 'l.id_layanan = bl.id_layanan');
        $builder->groupBy('pu.id_lansia');
        $builder->orderBy('bl.tgl_booking', 'DESC');

        $query = $builder->get()->getResult();


        $M_layanan = new M_layanan_umum();
        $data = [
            'title'   => 'Rekap Layanan Lansia & Umum',
            'layanan_umum' => $query
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan_umum/table', $data);
        echo view('footer');
    }

    public function tambah()
    {
        $db = \Config\Database::connect();

        $builder = $db->table('booking_layanan bl');
        $builder->select('bl.id_booking, bl.tgl_booking, pu.nama_umum as nama_lansia_umum, l.nama_layanan');
        $builder->join('profil_lansia_umum pu', 'pu.id_lansia = bl.id_profil');
        $builder->join('users u', 'u.id_user = bl.id_user');
        $builder->join('layanan l', 'l.id_layanan = bl.id_layanan');
        
        $builder->where('l.kategori', 'Lansia/Umum');

        $builder->whereIn('bl.status', ['Diterima', 'Selesai']);

        $builder->orderBy('bl.tgl_booking', 'DESC');
        $booking_umum = $builder->get()->getResultArray();

        $data = [
            'title'       => 'Tambah Layanan Lansia & Umum',
            'booking_umum' => $booking_umum
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan_umum/tambah', $data);
        echo view('footer');
    }

    public function simpan()
    {
        $M_layanan = new M_layanan_umum();

        $M_layanan->insert([
            'id_booking'    => $this->request->getPost('id_booking'),
            'berat_badan'   => $this->request->getPost('berat_badan'),
            'tekanan_darah' => $this->request->getPost('tekanan_darah'),
            'keluhan'       => $this->request->getPost('keluhan'),
            'catatan'       => $this->request->getPost('catatan'),
        ]);

        return redirect()->to('layanan_umum')->with('success', 'Data berhasil ditambahkan');
    }

    public function update()
    {
        $id = $this->request->getPost('id_layanan_lansia');

        $data = [
            'berat_badan'   => $this->request->getPost('berat_badan'),
            'tekanan_darah' => $this->request->getPost('tekanan_darah'),
            'keluhan'       => $this->request->getPost('keluhan'),
            'catatan'       => $this->request->getPost('catatan'),
        ];

        $db = \Config\Database::connect();
        $builder = $db->table('layanan_lansia_umum');
        $builder->where('id_layanan_lansia', $id);
        $builder->update($data);

        return redirect()->to('layanan_umum')->with('success', 'Data berhasil diperbarui!');
    }


    public function detail($id_profil)
    {
        $db = \Config\Database::connect();

        $builder = $db->table('layanan_lansia_umum lu');
        $builder->select('lu.*, bl.tgl_booking, bl.status, l.nama_layanan, pu.nama_umum as nama_user, pu.nama_umum as nama_lansia_umum');
        $builder->join('booking_layanan bl', 'bl.id_booking = lu.id_booking');
        $builder->join('layanan l', 'l.id_layanan = bl.id_layanan');
        $builder->join('users u', 'u.id_user = bl.id_user');
        $builder->join('profil_lansia_umum pu', 'pu.id_lansia = bl.id_profil');
        $builder->where('bl.id_profil', $id_profil);
        $builder->orderBy('bl.tgl_booking', 'DESC');

        $query = $builder->get()->getResult();

        $data = [
            'title' => 'Detail Rekap Layanan Lansia & Umum',
            'layanan_umum' => $query
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan_umum/detail', $data);
        echo view('footer');
    }

}
