<?php

use App\Models\M_notifikasi;

if (!function_exists('tambahNotifikasi')) {
    /**
     * Menambahkan notifikasi baru ke database.
     *
     * @param int    $id_user      ID user penerima
     * @param string $tipe         Jenis notifikasi (Informasi, Pengingat, dll)
     * @param string $judul        Judul notifikasi
     * @param string $pesan        Isi notifikasi
     * @return bool
     */
    function tambahNotifikasi($id_user, $tipe, $judul, $pesan)
    {
        $model = new M_notifikasi();

        $data = [
            'id_user'     => $id_user,
            'tipe'        => $tipe,
            'judul'       => $judul,
            'pesan'       => $pesan,
            'is_read'     => 0,
            'created_at'  => date('Y-m-d H:i:s'),
        ];

        return $model->insert($data);
    }
}
