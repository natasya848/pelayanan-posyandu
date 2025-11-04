<?php 
namespace App\Controllers;

use App\Models\M_Layanan_balita;
use App\Models\M_rekapgizibalita;
use App\Models\M_rujukan;
use CodeIgniter\Controller;

class Layanan_balita extends BaseController
{
    protected $M_rujukan; 

    public function __construct()
    {
        $this->M_rujukan = new M_rujukan(); 
    }

    public function index()
    {
        $db = \Config\Database::connect();

        $builder = $db->table('layanan_balita lb');
        $builder->select('lb.*, bl.tgl_booking, bl.status, u.nama as nama_user, pb.id_balita, pb.nama_balita, l.nama_layanan');
        $builder->join('booking_layanan bl', 'bl.id_booking = lb.id_booking');
        $builder->join('users u', 'u.id_user = bl.id_user');
        $builder->join('profil_balita pb', 'pb.id_balita = bl.id_profil');
        $builder->join('layanan l', 'l.id_layanan = bl.id_layanan');
        $builder->groupBy('pb.id_balita');
        $builder->orderBy('bl.tgl_booking', 'DESC');

        $query = $builder->get()->getResult();

        $data = [
            'title' => 'Rekap Layanan Balita',
            'layanan_balita' => $query
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan_balita/table', $data);
        echo view('footer');
    }

    public function tambah()
    {
        $db = \Config\Database::connect();

        $builder = $db->table('booking_layanan bl');
        $builder->select('bl.id_booking, bl.tgl_booking, pb.nama_balita, l.nama_layanan');
        $builder->join('profil_balita pb', 'pb.id_balita = bl.id_profil');
        $builder->join('layanan l', 'l.id_layanan = bl.id_layanan');
        $builder->where('l.kategori', 'Balita');
        $builder->orderBy('bl.tgl_booking', 'DESC');
        $booking_balita = $builder->get()->getResultArray();

        $obat = $db->table('stok_obat')
                ->orderBy('nama_obat', 'ASC')
                ->get()
                ->getResultArray();

        $data = [
            'title' => 'Tambah Layanan Balita',
            'booking_balita' => $booking_balita,
            'obat' => $obat 
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan_balita/tambah', $data);
        echo view('footer');
    }

    public function simpan()
    {
        $M_layanan = new M_Layanan_balita();
        $id_booking = $this->request->getPost('id_booking');

        $data = [
            'id_booking'     => $id_booking,
            'berat_badan'    => $this->request->getPost('berat_badan'),
            'tinggi_badan'   => $this->request->getPost('tinggi_badan'),
            'lingkar_kepala' => $this->request->getPost('lingkar_kepala'),
            'imunisasi'      => $this->request->getPost('imunisasi'),
            'vitamin'        => $this->request->getPost('vitamin'),
            'catatan'        => $this->request->getPost('catatan'),
            'created_by'     => session()->get('id_user'),
        ];

        $M_layanan->insert($data);
        $id_layanan_balita = $M_layanan->insertID();

        $M_layananObat = new \App\Models\M_LayananObat();
        $obatList     = $this->request->getPost('obat');
        $jumlahList   = $this->request->getPost('jumlah');

        if ($obatList) {
            foreach ($obatList as $i => $id_obat) {
                $M_layananObat->insert([
                    'id_layanan' => $id_layanan_balita,
                    'id_obat'    => $id_obat,
                    'jumlah'     => $jumlahList[$i] ?? 1
                ]);
            }
        }
        $this->prosesRekapGizi($id_layanan_balita, $id_booking, $data);
        $this->updateStokPrediksi($id_layanan_balita);

        return redirect()->to('layanan_balita')->with('success', 'Data berhasil ditambahkan');
    }

    public function update()
    {
        $id = $this->request->getPost('id_layanan_balita');
        $M_layanan = new M_Layanan_balita();

        $data = [
            'berat_badan'    => $this->request->getPost('berat_badan'),
            'tinggi_badan'   => $this->request->getPost('tinggi_badan'),
            'lingkar_kepala' => $this->request->getPost('lingkar_kepala'),
            'imunisasi'      => $this->request->getPost('imunisasi'),
            'vitamin'        => $this->request->getPost('vitamin'),
            'catatan'        => $this->request->getPost('catatan'),
            'updated_by'     => session()->get('id_user'),
        ];

        $M_layanan->update($id, $data);

        $layanan = $M_layanan->find($id);
        $id_booking = $layanan['id_booking'] ?? null;

        if ($id_booking) {
            $this->prosesRekapGizi($id, $id_booking, $data);
        }

        return redirect()->to('layanan_balita')->with('success', 'Data berhasil diperbarui!');
    }

    private function prosesRekapGizi($id_layanan_balita, $id_booking, $data)
    {
        $db = \Config\Database::connect();

        $booking = $db->table('booking_layanan')
                    ->select('id_profil, id_user')
                    ->where('id_booking', $id_booking)
                    ->get()->getRow();

        if (!$booking) return;

        $id_balita = $booking->id_profil;
        $id_user   = $booking->id_user;

        $zscore = $this->hitungZScore($data['berat_badan'], $data['tinggi_badan']);
        $status = $this->tentukanStatusGizi($zscore);

        $rekap = new M_RekapGiziBalita();
        $rekap->insert([
            'id_layanan_balita' => $id_layanan_balita,
            'id_balita'         => $id_balita,
            'tanggal'           => date('Y-m-d'),
            'berat_badan'       => $data['berat_badan'],
            'tinggi_badan'      => $data['tinggi_badan'],
            'zscore'            => $zscore,
            'status_gizi'       => $status,
            'rekomendasi'       => $status !== 'Normal' ? 'Segera lakukan pemeriksaan lanjutan.' : null,
        ]);

        $id_rekap = $rekap->getInsertID();

        if ($status !== 'Normal') {
            $this->tambahNotifikasi(
                $id_user,
                'Peringatan',
                'Indikasi Gizi Tidak Normal',
                'Ditemukan indikasi ' . strtolower($status) . ' pada pemeriksaan tanggal ' . date('d-m-Y')
            );

            $this->M_rujukan->insert([
                'id_booking'       => $id_booking,
                'id_user'          => $id_user,
                'kategori'         => 'Balita',
                'id_referensi'     => $id_rekap,
                'tanggal_rujukan'  => date('Y-m-d'),
                'tujuan_rujukan'   => 'Rumah Sakit Terdekat',
                'alasan'           => 'Indikasi ' . $status,
                'created_by'       => session()->get('id_user'),
            ]);

            $this->tambahNotifikasi(
                $id_user,
                'Rujukan Kesehatan',
                'Rujukan Otomatis',
                'Anda mendapatkan rujukan ke Rumah Sakit Terdekat karena indikasi ' . $status
            );
        }
    }

    private function hitungZScore($berat, $tinggi)
    {
        $bmi = $berat / pow($tinggi / 100, 2);
        if ($bmi >= 14 && $bmi <= 17) return 0;       
        if ($bmi >= 12.5 && $bmi < 14) return -2;     
        if ($bmi < 12.5) return -3;                   
        if ($tinggi < 80) return -2.5;                
        return 0;
    }

    private function tentukanStatusGizi($zscore)
    {
        if ($zscore <= -3) return 'Gizi Buruk';
        if ($zscore > -3 && $zscore <= -2) return 'Gizi Kurang';
        if ($zscore > -2 && $zscore < 0) return 'Stunting';
        return 'Normal';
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

    public function detail($id_balita)
    {
        $db = \Config\Database::connect();

        $builder = $db->table('layanan_balita lb');
        $builder->select('lb.*, bl.tgl_booking, bl.status, u.nama as nama_user, pb.id_balita, pb.nama_balita, l.nama_layanan, bl.id_booking');
        $builder->join('booking_layanan bl', 'bl.id_booking = lb.id_booking');
        $builder->join('users u', 'u.id_user = bl.id_user');
        $builder->join('profil_balita pb', 'pb.id_balita = bl.id_profil');
        $builder->join('layanan l', 'l.id_layanan = bl.id_layanan');
        $builder->where('pb.id_balita', $id_balita);
        $builder->orderBy('bl.tgl_booking', 'DESC');
        $layanan_balita = $builder->get()->getResult();

        $rekapModel = new \App\Models\M_rekapgizibalita();
        $rekap_gizi = $rekapModel
            ->where('id_balita', $id_balita)
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        $booking_ids = array_map(fn($lb) => $lb->id_booking, $layanan_balita);
        $rujukan_balita = [];
        if (!empty($booking_ids)) {
            $rujukan_balita = $db->table('rujukan_kesehatan')
                ->whereIn('id_booking', $booking_ids)
                ->orderBy('tanggal_rujukan', 'DESC')
                ->get()
                ->getResult();
        }

        $data = [
            'title'           => 'Detail Layanan Balita',
            'layanan_balita'  => $layanan_balita,
            'rekap_gizi'      => $rekap_gizi,
            'rujukan_balita'  => $rujukan_balita
        ];

        echo view('header');
        echo view('menu');
        echo view('layanan_balita/detail', $data);
        echo view('footer');
    }

    public function updateRujukan()
    {
        $db = \Config\Database::connect();
        
        $id_rujukan = $this->request->getPost('id_rujukan');
        $id_profil  = $this->request->getPost('id_profil');

        $data = [
            'tanggal_rujukan' => $this->request->getPost('tanggal_rujukan'),
            'tujuan_rujukan'  => $this->request->getPost('tujuan_rujukan'),
            'alasan'          => $this->request->getPost('alasan'),
            'status'          => $this->request->getPost('status'),          
            'catatan_petugas' => $this->request->getPost('catatan_petugas'), 
            'updated_by'      => session()->get('id_user')
        ];

        $builder = $db->table('rujukan_kesehatan');
        $builder->where('id_rujukan', $id_rujukan)->update($data);

        return redirect()->to('layanan_balita/detail/'.$id_profil)
                        ->with('success', 'Data rujukan berhasil diperbarui!');
    }

    private function updateStokPrediksi($id_layanan)
    {
        $M_layananObat = new \App\Models\M_LayananObat();
        $prediksiModel  = new \App\Models\M_kebutuhanstok();

        $obatList = $M_layananObat->where('id_layanan', $id_layanan)->findAll();

        foreach ($obatList as $o) {
            $bulan = date('m');
            $tahun = date('Y');

            $last3Months = $prediksiModel->where('id_obat', $o['id_obat'])
                                         ->orderBy('tahun DESC, bulan DESC')
                                         ->limit(3)
                                         ->findAll();

            $totalPast = array_sum(array_column($last3Months, 'aktual_pemakaian'));
            $avg = ($totalPast / max(count($last3Months), 1));
            $prediksi_baru = ceil($avg * 1.2); 

            $row = $prediksiModel->where('id_obat', $o['id_obat'])
                                ->where('bulan', $bulan)
                                ->where('tahun', $tahun)
                                ->first();

            if ($row) {
                $prediksiModel->update($row['id_prediksi'], [
                    'prediksi_kebutuhan' => $prediksi_baru,
                    'aktual_pemakaian'   => $row['aktual_pemakaian'] + $o['jumlah']
                ]);
            } else {
                $prediksiModel->insert([
                    'id_obat' => $o['id_obat'],
                    'bulan'   => $bulan,
                    'tahun'   => $tahun,
                    'prediksi_kebutuhan' => $prediksi_baru,
                    'aktual_pemakaian'   => $o['jumlah']
                ]);
            }

            $stokModel = new \App\Models\M_StokObat();
            $stok = $stokModel->find($o['id_obat']);
            if ($stok) {
                $stokModel->update($o['id_obat'], [
                    'stok' => max($stok['stok'] - $o['jumlah'], 0),
                    'tanggal_update' => date('Y-m-d H:i:s')
                ]);
            }
        }
    }

}

