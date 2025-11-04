<div class="container">
  <div class="card">
    <div class="card-header text-center">
      <h4><?=$title?></h4>
    </div>

        <div class="card-body">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Nama Ibu</th>
                        <th>Usia Kehamilan</th>
                        <th>Perkiraan Tanggal Lahir</th>
                        <th>Nomor Telepon</th>
                        <th>Created At</th>
                        <th>Created By</th>
                        <th>Updated At</th>
                        <th>Updated By</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc($ibuhamil->nama_ibu) ?></td>
                        <td>
                            <?= esc($ibuhamil->usia_kehamilan ?? '-') . ' Minggu' ?> 
                        </td>
                        <td><?= esc($ibuhamil->tgl_perkiraan_lahir) ?></td>
                        <td><?= esc($ibuhamil->alamat) ?></td>
                        <td><?= esc($ibuhamil->no_hp) ?></td>
                        <td><?= esc($ibuhamil->created_at) ?></td>
                        <td><?= esc($creator->nama ?? '-') ?></td>
                        <td><?= esc($ibuhamil->updated_at ?? '-') ?></td>
                        <td><?= esc($updater->updated_by ?? '-') ?></td>
                    </tr>
                </tbody>
            </table>
            <a href="<?= base_url('profil_ibuhamil') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>

