<?php

namespace App\Controllers;

use App\Models\M_user;
use CodeIgniter\HTTP\RedirectResponse;

class Aktivasi extends BaseController
{
    public function aktivasi()
    {
        return view('aktivasi/v_aktivasi');
    }

    public function cek()
    {
        $kode = trim($this->request->getPost('kode'));
        $userModel = new M_user();

        $user = $userModel->where('kode_aktivasi', $kode)->first();

        if (!$user) {
            return redirect()->back()->with('errors', ['User tidak ditemukan.']);
        }

        $userModel->update($user['id_user'], [
            'status_aktif' => '1',
            'kode_aktivasi' => null, 
        ]);

        return redirect()->to('/login')->with('success', 'Akun berhasil diaktivasi. Silakan login.');
    }

    public function kirimUlangKode()
    {
        $session = session();
        $email = $session->get('email');
        if (!$email) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        $userModel = new M_user();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('errors', ['User tidak ditemukan.']);
        }

        if ($user['waktu_kode'] && strtotime($user['waktu_kode']) > time() - 60) {
            return redirect()->back()->with('errors', ['Tunggu 1 menit sebelum kirim ulang kode.']);
        }

        $kode = rand(100000, 999999);

        $userModel->update($user['id_user'], [
            'kode_aktivasi' => $kode,
            'waktu_kode' => date('Y-m-d H:i:s')
        ]);

        $this->kirimEmailAktivasi($email, $kode); 

        return redirect()->back()->with('success', 'Kode aktivasi baru telah dikirim ke email Anda.');
    }

    private function kirimEmailAktivasi($email, $kode)
    {
        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setSubject('Kode Aktivasi Akun');
        $emailService->setMessage("Halo, berikut kode aktivasi akun kamu: <b>$kode</b>");
        $emailService->setMailType('html'); 
        $emailService->send();
    }



}