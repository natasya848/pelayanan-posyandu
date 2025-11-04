<?php

namespace App\Controllers;
use Config\Database;
use App\Models\M_Layanan_ibuhamil;
use App\Models\M_booking;
use App\Models\M_rekapgiziibuhamil;
use App\Models\M_rujukan;

class Layanan_ibuhamil extends BaseController
{
    protected $M_rujukan; 

    public function __construct()
    {
        $this->M_rujukan = new M_rujukan(); 
    }

    public function index()
    {
        $db = \Config\Database::connect();

        $builder = $db->table('layanan_ibu_hamil lb');
        $builder->select('
            lb.*,
            bl.tgl_booking,
            bl.status,
            u.nama as nama_ibuhamil,
            pb.id_ibu,
            pb.usia_kehamilan,
            l.nama_layanan
        ');
        $builder->join('booking_layanan bl', 'bl.id_booking = lb.id_booking');
        $builder->join('profil_ibu_hamil pb', 'pb.id_ibu = bl.id_profil');
        $builder->join('users u', 'u.id_user = pb.id_user');
        $builder->join('layanan l', 'l.id_layanan = bl.id_layanan');
        $builder->groupBy('pb.id_ibu');
        $builder->orderBy('bl.tgl_booking', 'DESC');

        $query = $builder->get()->getResult();

        $data = [
            'title'   => 'Rekap Layanan Ibu Hamil',
            'layanan_ibuhamil' => $query
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan_ibuhamil/table', $data);
        echo view('footer');
    }

    public function tambah()
    {
        $db = \Config\Database::connect();

        $ibu = $db->table('profil_ibu_hamil p')
              ->select('p.id_user, u.nama, p.usia_kehamilan, p.tgl_perkiraan_lahir')
              ->join('users u', 'u.id_user = p.id_user')
              ->get()
              ->getResultArray();

        $booking_ibuhamil = $db->table('booking_layanan bl')
            ->select('bl.id_booking, u.nama as nama_ibu, bl.tgl_booking, l.nama_layanan, bl.status')
            ->join('profil_ibu_hamil pb', 'pb.id_ibu = bl.id_profil')
            ->join('users u', 'u.id_user = pb.id_user')
            ->join('layanan l', 'l.id_layanan = bl.id_layanan')
            ->where('l.kategori', 'Ibu Hamil')
            ->orderBy('bl.tgl_booking', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Tambah Layanan Ibu Hamil',
            'ibu'   => $ibu,
            'booking_ibuhamil' => $booking_ibuhamil
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan_ibuhamil/tambah', $data);
        echo view('footer');
    }

    public function simpan()
    {
        $db = \Config\Database::connect();

        $data = [
            'id_booking'        => $this->request->getPost('id_booking'),
            'berat_badan'       => $this->request->getPost('berat_badan'),
            'tekanan_darah'     => $this->request->getPost('tekanan_darah'),
            'suplemen'          => $this->request->getPost('suplemen'),
            'catatan'           => $this->request->getPost('catatan'),
            'created_by'        => session()->get('id_user')
        ];

        $db->table('layanan_ibu_hamil')->insert($data);
        $id_layanan_ibu = $db->insertID();

        $this->prosesRekapGiziIbuHamil($id_layanan_ibu, $data['id_booking'], $data);

        return redirect()->to(base_url('layanan_ibuhamil'))
                        ->with('success', 'Data layanan ibu hamil berhasil disimpan dan direkap.');
    }

    private function prosesRekapGiziIbuHamil($id_layanan_ibu, $id_booking, $data)
    {
        $db = \Config\Database::connect();

        $booking = $db->table('booking_layanan')
                    ->select('id_profil, id_user')
                    ->where('id_booking', $id_booking)
                    ->get()->getRow();

        if (!$booking) return;

        $id_ibu  = $booking->id_profil;
        $id_user = $booking->id_user;

        $tekanan = $data['tekanan_darah'];
        $berat   = (float)$data['berat_badan'];
        $status  = 'Normal';
        $rekomendasi = null;

        if ($berat < 45) {
            $status = 'Berat Kurang';
            $rekomendasi = 'Perlu peningkatan asupan nutrisi dan pemeriksaan lanjutan.';
        } elseif (strpos($tekanan, '/') !== false) {
            list($sistol, $diastol) = explode('/', $tekanan);
            if ((int)$sistol > 140 || (int)$diastol > 90) {
                $status = 'Tekanan Darah Tinggi';
                $rekomendasi = 'Perlu pemeriksaan lanjutan ke fasilitas kesehatan.';
            } elseif ((int)$sistol < 90 || (int)$diastol < 60) {
                $status = 'Tekanan Darah Rendah';
                $rekomendasi = 'Perlu istirahat cukup dan konsultasi tenaga medis.';
            }
        }

        $rekap = new \App\Models\M_rekapgiziibuhamil(); 
        $rekap->insert([
            'id_layanan_ibu' => $id_layanan_ibu,
            'id_ibu'         => $id_ibu,
            'tanggal'        => date('Y-m-d'),
            'berat_badan'    => $berat,
            'tekanan_darah'  => $tekanan,
            'status_gizi'    => $status,
            'rekomendasi'    => $rekomendasi,
        ]);

        $id_rekap = $rekap->getInsertID();

        if ($status !== 'Normal') {
            $this->tambahNotifikasi(
                $id_user,
                'Peringatan Kondisi Kehamilan',
                'Indikasi ' . $status,
                'Ditemukan indikasi ' . strtolower($status) . ' pada pemeriksaan tanggal ' . date('d-m-Y')
            );

            $this->M_rujukan->insert([
                'id_booking'       => $id_booking,
                'id_user'          => $id_user,
                'kategori'         => 'Ibu Hamil',
                'id_referensi'     => $id_rekap,
                'tanggal_rujukan'  => date('Y-m-d'),
                'tujuan_rujukan'   => 'Puskesmas Terdekat',
                'alasan'           => 'Indikasi ' . $status,
                'created_by'       => session()->get('id_user'),
            ]);

            $this->tambahNotifikasi(
                $id_user,
                'Rujukan Kesehatan Ibu Hamil',
                'Rujukan Otomatis',
                'Anda mendapatkan rujukan ke Puskesmas karena indikasi ' . $status
            );
        }
    }

    private function tambahNotifikasi($id_user, $judul, $pesan)
    {
        $db = \Config\Database::connect();
        $db->table('notifikasi')->insert([
            'id_user'      => $id_user,
            'judul'        => $judul,
            'tipe'         => 'Informasi',
            'pesan'        => $pesan,
            'status_baca'  => 'Belum Dibaca',
            'created_at'   => date('Y-m-d H:i:s')
        ]);
    }

    public function getBooking($id_booking){
        $db = \Config\Database::connect();
        $booking = $db->table('booking_layanan')->where('id_booking', $id_booking)->get()->getRow();
        if($booking){
            $profil = $db->table('profil_ibu_hamil')->where('id_ibu', $booking->id_profil)->get()->getRow();
            echo json_encode([
                'usia_kehamilan' => $profil->usia_kehamilan,
                'tgl_perkiraan_lahir' => $profil->tgl_perkiraan_lahir
            ]);
        }
    }

    public function update()
    {
        $id = $this->request->getPost('id_layanan_ibuhamil');

        $data = [
            'berat_badan'    => $this->request->getPost('berat_badan'),
            'tekanan_darah'  => $this->request->getPost('tekanan_darah'),
            'suplemen'       => $this->request->getPost('suplemen'),
            'catatan'        => $this->request->getPost('catatan'),
            'updated_by'     => session()->get('id_user')
        ];

        $db = \Config\Database::connect();
        $builder = $db->table('layanan_ibu_hamil');
        $builder->where('id_layanan_ibu', $id);
        $builder->update($data);

        $row = $db->table('layanan_ibu_hamil')->where('id_layanan_ibu', $id)->get()->getRow();

        if ($row) {
            $this->prosesRekapGiziIbuHamil($id, $row->id_booking, $data);
        }

        return redirect()->to('layanan_ibuhamil/detail/' . $this->request->getPost('id_profil'))
                        ->with('success', 'Data berhasil diperbarui dan direkap ulang.');
    }

    public function detail($id_profil)
    {
        $db = \Config\Database::connect();

        $builder = $db->table('layanan_ibu_hamil lb');
        $builder->select('lb.*, bl.tgl_booking, bl.status, l.nama_layanan, u.nama as nama_ibu');
        $builder->join('booking_layanan bl', 'bl.id_booking = lb.id_booking');
        $builder->join('layanan l', 'l.id_layanan = bl.id_layanan');
        $builder->join('users u', 'u.id_user = bl.id_user');
        $builder->join('profil_ibu_hamil pb', 'pb.id_ibu = bl.id_profil');
        $builder->where('bl.id_profil', $id_profil);
        $builder->orderBy('bl.tgl_booking', 'DESC');
        $layanan_ibuhamil = $builder->get()->getResult();

        $rekapModel = new \App\Models\M_rekapgiziibuhamil();
        $rekap_gizi = $rekapModel
            ->where('id_ibu', $id_profil)
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        $profil = $db->table('profil_ibu_hamil')->where('id_ibu', $id_profil)->get()->getRow();
        $id_user = $profil ? $profil->id_user : null;

        $rujukan_ibuhamil = [];
        if ($id_user) {
            $rujukanModel = new \App\Models\M_rujukan();
            $rujukan_ibuhamil = $rujukanModel
                ->where('id_user', $id_user)
                ->where('kategori', 'Ibu Hamil')
                ->orderBy('tanggal_rujukan', 'DESC')
                ->get()->getResult();
        }

        $data = [
            'title' => 'Detail Rekap Layanan Ibu Hamil',
            'layanan_ibuhamil' => $layanan_ibuhamil,
            'rekap_gizi' => $rekap_gizi,
            'rujukan_ibuhamil' => $rujukan_ibuhamil,
            'id_profil' => $id_profil,
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan_ibuhamil/detail', $data);
        echo view('footer');
    }

    public function updateRujukan()
    {
        $id = $this->request->getPost('id_rujukan');
        $id_profil = $this->request->getPost('id_profil');

        $db = \Config\Database::connect();

        $profil = $db->table('profil_ibu_hamil')->where('id_ibu', $id_profil)->get()->getRow();
        if (!$profil) {
            return redirect()->back()->with('error', 'Profil ibu hamil tidak ditemukan.');
        }
        $id_user = $profil->id_user;

        $rujukan = $db->table('rujukan_kesehatan')
            ->where('id_rujukan', $id)
            ->where('id_user', $id_user)
            ->where('kategori', 'Ibu Hamil')
            ->get()->getRow();

        if (!$rujukan) {
            return redirect()->back()->with('error', 'Rujukan tidak ditemukan atau tidak valid.');
        }

        $data = [
            'tanggal_rujukan' => $this->request->getPost('tanggal_rujukan'),
            'tujuan_rujukan'  => $this->request->getPost('tujuan_rujukan'),
            'alasan'          => $this->request->getPost('alasan'),
            'status'          => $this->request->getPost('status'),
            'catatan_petugas' => $this->request->getPost('catatan_petugas'),
            'updated_by'      => session()->get('id_user'),
            'updated_at'      => date('Y-m-d H:i:s')
        ];

        $this->M_rujukan->update($id, $data);

        return redirect()->to('layanan_ibuhamil/detail/' . $id_profil)
                        ->with('success', 'Data rujukan berhasil diperbarui.');
    }

}
