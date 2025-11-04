<?php

namespace App\Controllers;

use App\Models\M_user;
use CodeIgniter\HTTP\RedirectResponse;

class Register extends BaseController
{
    public function index()
    {
        return view('register');
    }

    public function aksi_register()
    {
        $validation = \Config\Services::validation();

        $no_hpInput = $this->request->getPost('no_hp');
        $no_hp = preg_replace('/^0/', '', $no_hpInput);
        $no_hp = '62' . $no_hp;

        $validation->setRules([
            'email'           => 'required|valid_email|is_unique[user.email]',
            'password'        => 'required|min_length[1]',
            'nama'            => 'required',
            'no_hp'           => 'required|numeric',
            'alamat'          => 'required',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $M_user = new M_user();

        $kode_aktivasi = rand(100000, 999999); 
        $via = $this->request->getPost('aktivasi_via');

        $dataUser = [
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'no_hp'         => $no_hp,
            'alamat'        => $this->request->getPost('alamat'),
            'password'      => md5($this->request->getPost('password')),
            'role'          => 'Masyarakat',
            'status_aktif'  => 0,
            'kode_aktivasi' => $kode_aktivasi,
        ];

        $M_user->insert($dataUser);

        if ($via === 'email') {
            $this->kirimEmailAktivasi($dataUser['email'], $kode_aktivasi);
        } elseif ($via === 'wa') {
            $this->kirimWAAktivasi($no_hp, $kode_aktivasi);
        }

        return redirect()->to(base_url('aktivasi'))->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function kirimEmailAktivasi($email, $kode)
    {
        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setSubject('Kode Aktivasi Akun');
        $emailService->setMessage("Halo, berikut kode aktivasi akun kamu: <b>$kode</b>");
        $emailService->send();
    }

    private function kirimWAAktivasi($no_hp, $kode)
    {
        $pesan = "Halo, terima kasih sudah mendaftar di Sistem Kami.\n\n";
        $pesan .= "Kode aktivasi Anda adalah: {$kode}\n";
        $pesan .= "Mohon jangan membagikan kode ini kepada siapapun demi keamanan akun Anda.";

        $url = "http://localhost:3000/send-wa";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'nomor' => $no_hp,
            'pesan' => $pesan
        ]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }

}
