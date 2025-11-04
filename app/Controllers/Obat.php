<?php
namespace App\Controllers;

use App\Models\M_stokobat;
use App\Models\M_kebutuhanstok;
use CodeIgniter\Controller;

class Obat extends BaseController
{
    protected $stokObat;
    protected $kebutuhanStok;

    public function __construct()
    {
        $this->stokObat = new M_stokobat();
        $this->kebutuhanStok = new M_kebutuhanstok();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Obat / Suplemen',
            'obat'  => $this->stokObat->findAll()
        ];
        echo view('header');
        echo view('menu');
        echo view('obat/table', $data);
        echo view('footer');
    }

    public function tambah()
    {
        $data = ['title' => 'Tambah Obat / Suplemen'];
        echo view('header');
        echo view('menu');
        echo view('obat/tambah', $data);
        echo view('footer');
    }

    public function simpan()
    {
        $this->stokObat->insert([
            'nama_obat' => $this->request->getPost('nama_obat'),
            'jenis'     => $this->request->getPost('jenis'),
            'stok'      => $this->request->getPost('stok'),
            'satuan'    => $this->request->getPost('satuan')
        ]);
        return redirect()->to('obat')->with('success', 'Data obat berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Obat / Suplemen',
            'obat'  => $this->stokObat->find($id)
        ];
        echo view('header');
        echo view('menu');
        echo view('obat/edit', $data);
        echo view('footer');
    }

    public function update($id)
    {
        $this->stokObat->update($id, [
            'nama_obat' => $this->request->getPost('nama_obat'),
            'jenis'     => $this->request->getPost('jenis'),
            'stok'      => $this->request->getPost('stok'),
            'satuan'    => $this->request->getPost('satuan')
        ]);
        return redirect()->to('obat')->with('success', 'Data obat berhasil diperbarui');
    }

    public function hapus($id)
    {
        $this->stokObat->delete($id);
        return redirect()->to('obat')->with('success', 'Data obat berhasil dihapus');
    }

    public function prediksi()
    {
        $db = \Config\Database::connect();

        $bulan = date('m');
        $tahun = date('Y');

        $query = $db->table('stok_obat so')
            ->select('so.*, ksp.prediksi_kebutuhan, ksp.aktual_pemakaian')
            ->join('kebutuhan_stok_prediksi ksp', 'ksp.id_obat = so.id_obat AND ksp.bulan = '.$bulan.' AND ksp.tahun = '.$tahun, 'left')
            ->get()->getResult();

        $data = [
            'title' => 'Prediksi Kebutuhan Stok',
            'prediksi' => $query,
            'bulan' => $bulan,
            'tahun' => $tahun
        ];

        echo view('header');
        echo view('menu');
        echo view('obat/prediksi', $data);
        echo view('footer');
    }
}
