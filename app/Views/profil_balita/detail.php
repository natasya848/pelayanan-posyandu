<div class="container">
  <div class="card">
    <div class="card-header text-center">
      <h4><?=$title?></h4>
    </div>

        <div class="card-body">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Nama Balita</th>
                        <th>Nama Orangtua</th>
                        <th>Tanggal Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>Created At</th>
                        <th>Created By</th>
                        <th>Updated At</th>
                        <th>Updated By</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc($balita->nama_balita) ?></td>
                        <td>
                            <?= esc($balita->nama_orangtua ?? '-') ?> 
                            (<?= esc($balita->no_hp ?? '-') ?>)
                        </td>
                        <td><?= esc($balita->tgl_lahir) ?></td>
                        <td><?= esc($balita->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan') ?></td>
                        <td><?= esc($balita->created_at) ?></td>
                        <td><?= esc($creator->nama ?? '-') ?></td>
                        <td><?= esc($balita->updated_at ?? '-') ?></td>
                        <td><?= esc($updater->updated_by ?? '-') ?></td>
                    </tr>
                </tbody>
            </table>
            <a href="<?= base_url('profil_balita') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>

