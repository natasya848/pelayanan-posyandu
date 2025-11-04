<?php

namespace App\Controllers;
use Config\Database;
use App\Models\M_booking;
use App\Models\M_user;
use App\Models\M_Profil_balita;
use App\Models\M_Profil_ibuhamil;
use App\Models\M_Profil_umum;
use App\Models\M_Layanan;
use App\Models\M_jadwal_slot;

class Booking extends BaseController
{
    public function __construct()
    {
        helper('notifikasi');
    }

    public function index()
    {
        // $role = session()->get('role');
        // if (!in_array($role, ['Admin', 'Petugas'])) {
        //     return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        // }

        $db = \Config\Database::connect();
        $builder = $db->table('booking_layanan b');
        $builder->select("b.id_booking, b.tgl_booking, b.status,
                        u.nama as nama_user,
                        b.id_profil, l.kategori,
                        l.nama_layanan, l.jadwal_hari, l.jam_mulai, l.jam_selesai,
                        CASE
                            WHEN l.kategori = 'Balita' THEN pb.nama_balita
                            WHEN l.kategori = 'Ibu Hamil' THEN u.nama
                            WHEN l.kategori = 'Lansia/Umum' THEN plu.nama_umum
                            ELSE u.nama
                        END as nama_profil");
        $builder->join('users u', 'u.id_user = b.id_user', 'left');
        $builder->join('layanan l', 'l.id_layanan = b.id_layanan', 'left');
        $builder->join('profil_balita pb', 'pb.id_balita = b.id_profil', 'left');
        $builder->join('profil_ibu_hamil pih', 'pih.id_ibu = b.id_profil', 'left');
        $builder->join('profil_lansia_umum plu', 'plu.id_lansia = b.id_profil', 'left');

        $builder->orderBy('b.id_booking', 'DESC');

        $query = $builder->get()->getResultArray();

        $data = [
            'title'   => 'Data Booking',
            'booking' => $query
        ];

        echo view('header');
        echo view('menu');
        echo view('booking/table', $data); 
        echo view('footer');
    }

    public function tambah()
    {
        $M_user    = new M_user();
        $M_layanan = new M_Layanan();

        $data = [
            'title'   => 'Tambah Booking',
            'users'   => $M_user->where('role', 'Masyarakat')->asArray()->findAll(),
            'layanan' => $M_layanan->findAll(),
        ];

        echo view('header');
        echo view('menu');
        echo view('booking/tambah', $data);
        echo view('footer');
    }

    public function getProfilByUser($id_user)
    {
        $M_balita = new M_Profil_balita();
        $M_ibu    = new M_Profil_ibuhamil();
        $M_lansia = new M_Profil_umum();

        $result = [];

        $balita = $M_balita->where('id_user', $id_user)->findAll();
        foreach ($balita as $b) {
            $result[] = [
                'id'       => $b['id_balita'],
                'nama'     => $b['nama_balita'],
                'kategori' => 'Balita'
            ];
        }

        $ibu = $M_ibu->select('profil_ibu_hamil.id_ibu, users.nama')
                    ->join('users', 'users.id_user = profil_ibu_hamil.id_user')
                    ->where('profil_ibu_hamil.id_user', $id_user)
                    ->findAll();
        foreach ($ibu as $i) {
            $result[] = [
                'id'       => $i['id_ibu'],
                'nama'     => $i['nama'],  
                'kategori' => 'Ibu Hamil'
            ];
        }

        $lansia = $M_lansia->select('profil_lansia_umum.id_lansia, profil_lansia_umum.nama_umum as nama')
                        ->join('users', 'users.id_user = profil_lansia_umum.id_user')
                        ->where('profil_lansia_umum.id_user', $id_user)
                        ->findAll();
        foreach ($lansia as $l) {
            $result[] = [
                'id'       => $l['id_lansia'],
                'nama'     => $l['nama'],  
                'kategori' => 'Lansia/Umum'
            ];
        }

        return $this->response->setJSON($result);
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

    public function updateStatus($id_booking)
    {
        $status = $this->request->getPost('status');
        $validStatuses = ['Menunggu', 'Diterima', 'Selesai', 'Batal'];
        $status = ucfirst(strtolower($status));

        if (!in_array($status, $validStatuses)) {
            return $this->respondError('Status tidak valid.');
        }

        $M_booking = new \App\Models\M_booking();
        $booking = $M_booking->find($id_booking);

        if (!$booking) {
            return $this->respondError('Booking tidak ditemukan.');
        }

        $update = $M_booking->update($id_booking, [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        if (!$update) {
            return $this->respondError('Gagal memperbarui status di database.');
        }

        if ($status === 'Diterima') {
            $this->generateEstimasiWaktuTunggu($id_booking);
        }
        
        $booking = $M_booking->find($id_booking);
        if ($status === 'Diterima') {
            tambahNotifikasi($booking['id_user'], 'Pengingat',
                'Booking Anda Diterima',
                'Booking layanan ' . $booking['id_layanan'] . ' pada ' . $booking['tgl_booking'] . ' telah diterima. Harap datang sesuai jadwal.'
            );
        } elseif ($status === 'Selesai') {
            tambahNotifikasi($booking['id_user'], 'Informasi',
                'Terima kasih telah berkunjung!',
                'Layanan Anda pada tanggal ' . $booking['tgl_booking'] . ' telah selesai. Tetap jaga kesehatan!'
            );
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Status berhasil diubah.',
                'status'  => $status
            ]);
        }

        return redirect()->to(base_url('booking'))->with('success', 'Status booking berhasil diperbarui!');
    }

    // private function respondError($message)
    // {
    //     if ($this->request->isAJAX()) {
    //         return $this->response->setJSON(['success' => false, 'message' => $message]);
    //     }
    //     return redirect()->back()->with('error', $message);
    // }

    private function generateEstimasiWaktuTunggu(int $id_booking)
    {
        $db = \Config\Database::connect();

        $booking = $db->table('booking_layanan bl')
            ->select('bl.*, js.id_slot, js.jam_mulai, js.jam_selesai, js.kapasitas, js.tanggal as slot_tanggal')
            ->join('jadwal_slot js', 'js.id_slot = bl.id_slot', 'left')
            ->where('bl.id_booking', $id_booking)
            ->get()
            ->getRowArray();

        if (!$booking) return; 

        if (empty($booking['id_slot']) || empty($booking['jam_mulai']) || empty($booking['jam_selesai'])) {
            $db->table('estimasi_waktu_tunggu')->where('id_booking', $id_booking)->delete();
            return;
        }

        $slot_date = !empty($booking['slot_tanggal']) ? $booking['slot_tanggal'] : $booking['tgl_booking'];

        $slot_start_ts = strtotime($slot_date . ' ' . $booking['jam_mulai']);
        $slot_end_ts   = strtotime($slot_date . ' ' . $booking['jam_selesai']);

        if ($slot_end_ts <= $slot_start_ts) {
            $slot_end_ts = $slot_start_ts + (60 * 60); 
        }

        $slot_duration_minutes = max(1, round(($slot_end_ts - $slot_start_ts) / 60));
        $kapasitas = (int) ($booking['kapasitas'] ?? 0);

        if ($kapasitas <= 0) {
            $durasi_per_booking_min = 15;
        } else {
            $durasi_per_booking_min = $slot_duration_minutes / $kapasitas;
            if ($durasi_per_booking_min < 1) $durasi_per_booking_min = 1; 
        }

        $urutan = (int) $db->table('booking_layanan')
            ->where('id_slot', $booking['id_slot'])
            ->where('status', 'Diterima')
            ->where('id_booking <', $id_booking) 
            ->countAllResults();

        $estimasi_mulai_ts = $slot_start_ts + round($urutan * $durasi_per_booking_min * 60);
        $estimasi_selesai_ts = $estimasi_mulai_ts + round($durasi_per_booking_min * 60);
        $estimasi_waktu_tunggu_min = max(0, round(($estimasi_mulai_ts - $slot_start_ts) / 60));

        $exist = $db->table('estimasi_waktu_tunggu')->where('id_booking', $id_booking)->get()->getRowArray();

        $saveData = [
            'id_booking' => $id_booking,
            'estimasi_mulai' => date('Y-m-d H:i:s', $estimasi_mulai_ts),
            'estimasi_selesai' => date('Y-m-d H:i:s', $estimasi_selesai_ts),
            'estimasi_waktu_tunggu' => $estimasi_waktu_tunggu_min
        ];

        if ($exist) {
            $db->table('estimasi_waktu_tunggu')->where('id_booking', $id_booking)->update($saveData);
        } else {
            $db->table('estimasi_waktu_tunggu')->insert($saveData);
        }
    }

    public function simpan()
    {
        $M_booking = new \App\Models\M_booking();
        $M_slot    = new \App\Models\M_jadwal_slot(); 
        $validation = \Config\Services::validation();
        $validation->setRules($M_booking->validationRules);

        if (!$validation->run($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $id_user     = $this->request->getPost('id_user');
        $id_profil   = $this->request->getPost('id_profil');
        $id_layanan  = $this->request->getPost('id_layanan');
        $tgl_booking = $this->request->getPost('tgl_booking');
        $status      = $this->request->getPost('status') ?? 'Menunggu';

        $slots = $M_slot->where('id_layanan', $id_layanan)
                        ->where('tanggal', $tgl_booking)
                        ->findAll();

        if (empty($slots)) {
            return redirect()->back()->with('errors', ['Tidak ada slot tersedia untuk layanan dan tanggal ini.']);
        }

        $selectedSlot = null;
        $lowestLoad = 9999; 

        foreach ($slots as $slot) {
            $countBooking = $M_booking->where('id_slot', $slot['id_slot'])
                                    ->where('tgl_booking', $tgl_booking)
                                    ->whereIn('status', ['Menunggu', 'Diterima'])
                                    ->countAllResults();

            $load = $countBooking / max(1, $slot['kapasitas']); 

            if ($load < $lowestLoad) {
                $lowestLoad = $load;
                $selectedSlot = $slot;
            }
        }

        if (!$selectedSlot) {
            return redirect()->back()->with('errors', ['Tidak ada slot dengan kapasitas tersedia.']);
        }

        $data = [
            'id_user'     => $id_user,
            'id_profil'   => $id_profil,
            'id_layanan'  => $id_layanan,
            'tgl_booking' => $tgl_booking,
            'status'      => $status,
            'id_slot'     => $selectedSlot['id_slot'],
            'created_by'  => session()->get('id_user'),
        ];

        $M_booking->insert($data);

        return redirect()->to(base_url('booking'))
                        ->with('success', 'Booking layanan berhasil ditambahkan pada slot terbaik!');
    }

    public function edit($id_booking)
    {
        $M_booking = new M_Booking();
        $M_user    = new M_user();
        $M_layanan = new M_Layanan();

        $booking = $M_booking->asArray()->find($id_booking);

        $data = [
            'title'   => 'Edit Booking Layanan',
            'booking' => $booking,
            'users'   => $M_user->where('role', 'masyarakat')->asArray()->findAll(),
            'layanan' => $M_layanan->findAll(),
        ];

        echo view('header');
        echo view('menu');
        echo view('booking/edit', $data);
        echo view('footer');
    }

    public function update($id_booking)
    {
        $M_booking = new M_booking();
        $validation = \Config\Services::validation();
        $validation->setRules($M_booking->validationRules);

        if (!$validation->run($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'id_user'     => $this->request->getPost('id_user'),
            'id_profil'   => $this->request->getPost('id_profil'),
            'id_layanan'  => $this->request->getPost('id_layanan'),
            'tgl_booking' => $this->request->getPost('tgl_booking'),
            'status'      => $this->request->getPost('status'),
            'updated_at'  => date('Y-m-d H:i:s'),
            'updated_by'  => session()->get('id_user') ?? null
        ];

        $M_booking->update($id_booking, $data);

        return redirect()->to(base_url('booking'))->with('success', 'Booking berhasil diperbarui.');
    }

    public function detail($id)
    {
        $M_booking = new M_booking();
        $M_user = new M_user();

        $booking = $M_booking->getByIdWithDetails($id);

        if (!$booking) {
            return redirect()->to(base_url('booking'))
                            ->with('error', 'Data booking tidak ditemukan.');
        }

        $creator = null;
        $updater = null;

        if (!empty($booking['created_by'])) {
            $creator = $M_user->find($booking['created_by']);
        }

        if (!empty($booking['updated_by'])) {
            $updater = $M_user->find($booking['updated_by']);
        }

        $data = [
            'title'    => 'Detail Booking',
            'booking' => $booking,
            'creator'  => $creator,
            'updater'  => $updater,
        ];

        echo view('header');
        echo view('menu');
        echo view('booking/detail', $data); 
        echo view('footer');
    }

    public function hapus($id)
    {
        $M_booking = new M_booking();

        $booking = $M_booking->find($id);
        if (!$booking) {
            return redirect()->to(base_url('booking'))->with('error', 'Data booking tidak ditemukan.');
        }

        $M_booking->delete($id);

        return redirect()->to(base_url('booking'))->with('success', 'Booking berhasil dihapus.');
    }

}
