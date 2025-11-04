<?php

namespace App\Controllers;

use App\Models\M_user;
use App\Models\M_layanan;
use App\Models\M_profil_balita;
use App\Models\M_profil_ibu_hamil;
use App\Models\M_profil_lansia;
use App\Models\M_Profil_umum;
use App\Models\M_booking;
use App\Models\M_jadwal_slot;
use CodeIgniter\HTTP\RedirectResponse;

class Masyarakat extends BaseController
{
    protected $session;
    protected $M_user;
    protected $M_layanan;
    protected $M_profil_balita;
    protected $M_profil_ibu_hamil;
    protected $M_profil_lansia;
    protected $M_Profil_umum;
    protected $M_booking;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->M_user = new M_user();
        $this->M_layanan = new M_layanan();
        $this->M_profil_balita = new M_profil_balita();
        $this->M_profil_ibu_hamil = new M_profil_ibu_hamil();
        $this->M_profil_lansia = new M_profil_lansia();
        $this->M_Profil_umum = new M_Profil_umum();
        $this->M_booking = new M_booking();

        if (!$this->session->get('isLoggedIn') || $this->session->get('role') !== 'Masyarakat') {
            return redirect()->to('/login');
        }
    }

    public function index()
    {
        $id_user = $this->session->get('id_user');
        if (!$id_user) {
            return redirect()->to('login');
        }

        $data['user'] = $this->M_user->find($id_user);
        if (!$data['user']) {
            return redirect()->to('login');
        }

        $data['layanan'] = $this->M_layanan->findAll();
        $data['profil_balita'] = $this->M_profil_balita->where('id_user', $id_user)->findAll();
        $data['profil_ibu'] = $this->M_profil_ibu_hamil->where('id_user', $id_user)->findAll();
        $data['profil_lansia'] = $this->M_Profil_umum->where('id_user', $id_user)->findAll();

        $data['bookings'] = $this->M_booking
            ->select('
                booking_layanan.*,
                l.nama_layanan,
                l.kategori,
                ewt.estimasi_mulai,
                ewt.estimasi_selesai,
                ewt.estimasi_waktu_tunggu
            ')
            ->join('layanan l', 'l.id_layanan = booking_layanan.id_layanan')
            ->join('estimasi_waktu_tunggu ewt', 'ewt.id_booking = booking_layanan.id_booking', 'left')
            ->where('booking_layanan.id_user', $id_user)
            ->orderBy('booking_layanan.id_booking', 'DESC')
            ->findAll();

        foreach ($data['bookings'] as &$booking) {
            $booking['nama_pasien'] = $this->getPatientName($booking['id_profil'], $booking['kategori']);
        }

        $M_notifikasi = new \App\Models\M_notifikasi();
        $data['notifikasi'] = $M_notifikasi
            ->where('id_user', $id_user)
            ->orderBy('created_at', 'DESC')
            ->findAll(5);

        return view('masyarakat/index', $data);
    }

    public function layanan()
    {
        $data['layanan'] = $this->M_layanan->findAll();
        return view('masyarakat/layanan', $data);
    }

    public function booking($id_layanan = null)
    {
        if ($id_layanan) {
            $data['layanan'] = $this->M_layanan->find($id_layanan);
            if (!$data['layanan']) {
                return redirect()->to('masyarakat/layanan')->with('error', 'Layanan tidak ditemukan.');
            }
            $id_user = $this->session->get('id_user');
            $profiles = $this->getUserProfiles($id_user);
            $kategori = $data['layanan']['kategori'];
            $data['profiles'] = [];
            if ($kategori === 'Balita') {
                $data['profiles']['balita'] = $profiles['balita'] ?? [];
            } elseif ($kategori === 'Ibu Hamil') {
                $data['profiles']['ibu'] = $profiles['ibu'] ?? [];
            } elseif ($kategori === 'Lansia/Umum') {
                $data['profiles']['lansia'] = $profiles['lansia'] ?? [];
            }
            return view('masyarakat/booking_form', $data);
        }
        return redirect()->to('masyarakat');
    }

    public function getSlotByLayananTanggal($id_layanan, $tanggal)
    {
        $db = \Config\Database::connect();

        $slots = $db->table('jadwal_slot')
            ->where('id_layanan', $id_layanan)
            ->where('tanggal', $tanggal)
            ->get()->getResultArray();

        $result = [];

        foreach ($slots as $slot) {
            $count = $db->table('booking_layanan')
                ->where('id_slot', $slot['id_slot'])
                ->whereIn('status', ['Menunggu', 'Diterima'])
                ->countAllResults();

            $slot['kapasitas_terpakai'] = $count;
            $slot['tersedia'] = max(0, $slot['kapasitas'] - $count);
            $result[] = $slot;
        }

        return $this->response->setJSON($result);
    }

    public function simpan_booking()
    {
        $id_user = $this->session->get('id_user');
        $id_slot = $this->request->getPost('id_slot');
        
        if (!$id_slot) {
            return redirect()->back()->with('error', 'Silakan pilih slot waktu terlebih dahulu.');
        }

        $data = [
            'id_user'     => $id_user,
            'id_profil'   => $this->request->getPost('id_profil'),
            'id_layanan'  => $this->request->getPost('id_layanan'),
            'tgl_booking' => $this->request->getPost('tgl_booking'),
            'status'      => 'Menunggu',
            'id_slot'     => $id_slot,
            'created_at'  => date('Y-m-d H:i:s'),
            'created_by'  => $id_user
        ];

        if ($this->M_booking->insert($data)) {
            return redirect()->to('masyarakat')->with('success', 'Booking berhasil dibuat!');
        }

        return redirect()->back()->with('error', 'Gagal membuat booking.');
    }

    public function profil()
    {
        $id_user = $this->session->get('id_user');
        $data['user'] = $this->M_user->find($id_user);
        $data['profil_balita'] = $this->M_profil_balita->where('id_user', $id_user)->findAll();
        $data['profil_ibu'] = $this->M_profil_ibu_hamil->where('id_user', $id_user)->findAll();
        $data['profil_lansia'] = $this->M_Profil_umum->where('id_user', $id_user)->findAll();
        return view('masyarakat/profil', $data);
    }

    public function edit_profil_user()
    {
        $id_user = $this->session->get('id_user');
        $data = [
            'nama' => $this->request->getPost('nama'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $id_user
        ];

        if ($this->M_user->update($id_user, $data)) {
            $this->session->set('nama', $data['nama']);
            return redirect()->to('masyarakat/profil')->with('success', 'Profil diperbarui!');
        }
        return redirect()->back()->with('error', 'Gagal memperbarui profil.');
    }

    public function tambah_profil($tipe = 'balita')
    {
        $id_user = $this->session->get('id_user');
        if ($tipe === 'ibu_hamil') {
            $count = $this->M_profil_ibu_hamil->where('id_user', $id_user)->countAllResults();
            if ($count > 0) {
                return redirect()->to('masyarakat/profil')->with('error', 'Anda sudah memiliki profil ibu hamil. Hanya satu profil ibu hamil yang diizinkan.');
            }
        }
        $data['id_user'] = $id_user;
        $data['tipe'] = $tipe;
        return view('masyarakat/tambah_profil', $data);
    }

    public function simpan_profil()
    {
        $tipe = $this->request->getPost('tipe');
        $id_user = $this->session->get('id_user');
        $model = $this->getProfilModel($tipe);

        $data = [
            'id_user' => $id_user,
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $id_user
        ];

        if ($tipe === 'balita') {
            $data += [
                'nama_balita' => $this->request->getPost('nama'),
                'tgl_lahir' => $this->request->getPost('tgl_lahir'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin')
            ];
        } elseif ($tipe === 'ibu_hamil') {
            $data += [
                'usia_kehamilan' => $this->request->getPost('usia_kehamilan'),
                'tgl_perkiraan_lahir' => $this->request->getPost('tgl_perkiraan_lahir')
            ];
        } elseif ($tipe === 'lansia') {
            $data += [
                'nama_umum' => $this->request->getPost('nama_umum'),
                'tgl_lahir' => $this->request->getPost('tgl_lahir'),
                'usia' => $this->request->getPost('usia'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin')
            ];
        }

        if ($model->insert($data)) {
            return redirect()->to('masyarakat/profil')->with('success', 'Profil ditambahkan!');
        }
        return redirect()->back()->with('error', 'Gagal menambahkan profil.');
    }

    public function edit_profil($tipe, $id)
    {
        $model = $this->getProfilModel($tipe);
        $data['profil'] = $model->find($id);
        $data['tipe'] = $tipe;
        if (!$data['profil'] || $data['profil']['id_user'] != $this->session->get('id_user')) {
            return redirect()->to('masyarakat/profil');
        }
        return view('masyarakat/edit_profil', $data);
    }

    public function update_profil($tipe, $id)
    {
        $model = $this->getProfilModel($tipe);
        $profil = $model->find($id);
        if (!$profil || $profil['id_user'] != $this->session->get('id_user')) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $data = [
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->get('id_user')
        ];

        if ($tipe === 'balita') {
            $data += [
                'nama_balita' => $this->request->getPost('nama'),
                'tgl_lahir' => $this->request->getPost('tgl_lahir'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin')
            ];
        } elseif ($tipe === 'ibu_hamil') {
            $data += [
                'usia_kehamilan' => $this->request->getPost('usia_kehamilan'),
                'tgl_perkiraan_lahir' => $this->request->getPost('tgl_perkiraan_lahir')
            ];
        } elseif ($tipe === 'lansia') {
            $data += [
                'nama_umum' => $this->request->getPost('nama_umum'),
                'tgl_lahir' => $this->request->getPost('tgl_lahir'),
                'usia' => $this->request->getPost('usia'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin')
            ];
        }

        if ($model->update($id, $data)) {
            return redirect()->to('masyarakat/profil')->with('success', 'Profil diperbarui!');
        }
        return redirect()->back()->with('error', 'Gagal memperbarui profil.');
    }

    public function hapus_profil($tipe, $id)
    {
        $model = $this->getProfilModel($tipe);
        $profil = $model->find($id);
        if (!$profil || $profil['id_user'] != $this->session->get('id_user')) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        if ($model->delete($id)) {
            return redirect()->to('masyarakat/profil')->with('success', 'Profil dihapus!');
        }
        return redirect()->back()->with('error', 'Gagal menghapus profil.');
    }

    private function getUserProfiles($id_user)
    {
        $profiles = [];
        $profiles['balita'] = $this->M_profil_balita->where('id_user', $id_user)->findAll();
        $profiles['ibu'] = $this->M_profil_ibu_hamil->where('id_user', $id_user)->findAll();
        $profiles['lansia'] = $this->M_Profil_umum->where('id_user', $id_user)->findAll();
        return $profiles;
    }

    private function getProfilModel($tipe)
    {
        switch ($tipe) {
            case 'balita':
                return $this->M_profil_balita;
            case 'ibu_hamil':
                return $this->M_profil_ibu_hamil;
            case 'lansia':
                return $this->M_Profil_umum;
            default:
                throw new \Exception('Tipe profil tidak valid');
        }
    }

    private function getPatientName($id_profil, $kategori)
    {
        if ($kategori === 'Balita') {
            $profil = $this->M_profil_balita->find($id_profil);
            return $profil ? $profil['nama_balita'] : 'N/A';
        } elseif ($kategori === 'Ibu Hamil') {
            $user = $this->M_user->find($this->session->get('id_user'));
            return $user ? $user['nama'] : 'N/A';
        } elseif ($kategori === 'Lansia/Umum') {
            $profil = $this->M_Profil_umum->find($id_profil);
            return $profil ? $profil['nama_umum'] : 'N/A';
        }
        return 'N/A';
    }
}
