<?php

namespace App\Controllers;

use App\Models\M_user;
use App\Models\M_booking;
use App\Models\M_profil_balita;
use App\Models\M_profil_ibu_hamil;
use App\Models\M_profil_lansia;
use App\Models\M_layanan;

class Admin extends BaseController
{
    protected $M_user;
    protected $M_booking;
    protected $M_profil_balita;
    protected $M_profil_ibu_hamil;
    protected $M_profil_lansia;
    protected $M_layanan;

    public function __construct()
    {
        $this->M_user = new M_user();
        $this->M_booking = new M_booking();
        $this->M_profil_balita = new M_profil_balita();
        $this->M_profil_ibu_hamil = new M_profil_ibu_hamil();
        $this->M_profil_lansia = new M_profil_lansia();
        $this->M_layanan = new M_layanan();
    }

    public function index()
    {
        $role = session()->get('role');
        if (!in_array($role, ['Admin', 'Petugas'])) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data = [
            'total_users' => $this->M_user->countAll(),
            'total_bookings' => $this->M_booking->countAll(),
            'total_balita' => $this->M_profil_balita->countAll(),
            'total_ibu_hamil' => $this->M_profil_ibu_hamil->countAll(),
            'total_lansia' => $this->M_profil_lansia->countAll(),
            'total_layanan' => $this->M_layanan->countAll(),
            'pending_bookings' => $this->M_booking->where('status', 'Menunggu')->countAll(),
            'recent_bookings' => $this->M_booking->orderBy('created_at', 'DESC')->limit(5)->findAll()
        ];

        echo view('header');
        echo view('menu');
        echo view('dashadmin', $data);
        echo view('footer');
    }

    public function healthData()
    {
        $role = session()->get('role');
        if (!in_array($role, ['Admin', 'Super Admin'])) {
            return redirect()->to('/admin')->with('error', 'Akses ditolak.');
        }

        $start_date = $this->request->getGet('start_date');
        $end_date = $this->request->getGet('end_date');

        $balita_query = $this->M_profil_balita;
        $ibu_hamil_query = $this->M_profil_ibu_hamil->select('profil_ibu_hamil.*, users.nama as nama_ibu')->join('users', 'users.id_user = profil_ibu_hamil.id_user');
        $lansia_query = $this->M_profil_lansia;

        if ($start_date) {
            $balita_query = $balita_query->where('created_at >=', $start_date . ' 00:00:00');
            $ibu_hamil_query = $ibu_hamil_query->where('profil_ibu_hamil.created_at >=', $start_date . ' 00:00:00');
            $lansia_query = $lansia_query->where('created_at >=', $start_date . ' 00:00:00');
        }

        if ($end_date) {
            $balita_query = $balita_query->where('created_at <=', $end_date . ' 23:59:59');
            $ibu_hamil_query = $ibu_hamil_query->where('profil_ibu_hamil.created_at <=', $end_date . ' 23:59:59');
            $lansia_query = $lansia_query->where('created_at <=', $end_date . ' 23:59:59');
        }

        $data = [
            'balita_data' => $balita_query->findAll(),
            'ibu_hamil_data' => $ibu_hamil_query->findAll(),
            'lansia_data' => $lansia_query->findAll()
        ];

        echo view('header');
        echo view('menu');
        echo view('admin/health_data', $data);
        echo view('footer');
    }

    public function rekapPosyandu()
    {
        $role = session()->get('role');
        if (!in_array($role, ['Admin', 'Super Admin'])) {
            return redirect()->to('/admin')->with('error', 'Akses ditolak.');
        }

        $data = [
            'bookings_by_category' => $this->M_booking->select('l.kategori, COUNT(*) as count')->join('layanan l', 'l.id_layanan = booking_layanan.id_layanan')->groupBy('l.kategori')->findAll(),
            'monthly_bookings' => $this->M_booking->select('MONTH(created_at) as month, COUNT(*) as count')->groupBy('MONTH(created_at)')->findAll()
        ];

        echo view('header');
        echo view('menu');
        echo view('admin/rekap_posyandu', $data);
        echo view('footer');
    }

    public function analytics()
    {
        $role = session()->get('role');
        if (!in_array($role, ['Admin', 'Super Admin'])) {
            return redirect()->to('/admin')->with('error', 'Akses ditolak.');
        }

        $booking_statuses = $this->M_booking->select('status, COUNT(*) as count')->groupBy('status')->findAll();
        $approved = array_column(array_filter($booking_statuses, fn($item) => $item['status'] === 'Disetujui'), 'count')[0] ?? 0;
        $rejected = array_column(array_filter($booking_statuses, fn($item) => $item['status'] === 'Ditolak'), 'count')[0] ?? 0;
        $pending = array_column(array_filter($booking_statuses, fn($item) => $item['status'] === 'Menunggu'), 'count')[0] ?? 0;
        $total = $approved + $rejected + $pending;

        $data = [
            'booking_statuses' => $booking_statuses,
            'approval_rates' => $booking_statuses, // For accuracy bar
            'avg_processing_time' => $this->M_booking->select('AVG(DATEDIFF(updated_at, created_at)) as avg_time')->first(), // Simplified; assume updated_at exists
            'total' => $total,
            'approved' => $approved
        ];

        echo view('header');
        echo view('menu');
        echo view('admin/analytics', $data);
        echo view('footer');
    }
}
