<?php

namespace App\Controllers;
use App\Models\M_notifikasi;
use App\Models\M_user;

class Notifikasi extends BaseController
{
    protected $notifikasiModel;

    public function __construct()
    {
        $this->notifikasiModel = new M_notifikasi();
    }

    public function index()
    {
        $data['title'] = 'Daftar Notifikasi';
        $data['notifikasi'] = $this->notifikasiModel
            ->select('notifikasi.*, users.nama as nama_user')
            ->join('users', 'users.id_user = notifikasi.id_user', 'left')
            ->orderBy('notifikasi.id_notifikasi', 'DESC')
            ->findAll();

        echo view('header');
        echo view('menu');
        echo view('notifikasi/table', $data);
        echo view('footer');
    }

    public function hapus($id)
    {
        $this->notifikasiModel->delete($id);
        return redirect()->to(base_url('notifikasi'))->with('success', 'Notifikasi berhasil dihapus');
    }
}
