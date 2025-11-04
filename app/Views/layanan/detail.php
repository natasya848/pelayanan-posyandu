<div class="container">
  <div class="card">
    <div class="card-header text-center">
      <h4><?=$title?></h4>
    </div>

        <div class="card-body">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Nama Layanan</th>
                        <th>Kategori</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Created At</th>
                        <th>Created By</th>
                        <th>Updated At</th>
                        <th>Updated By</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc($umum->nama_layanan) ?></td>
                        <td>
                            <?php 
                                switch ($umum->kategori) {
                                    case 'Balita':
                                        echo '<span class="badge bg-warning">Balita</span>';
                                        break;
                                    case 'Ibu Hamil':
                                        echo '<span class="badge bg-succes">Ibu Hamil</span>';
                                        break;
                                    default:
                                        echo '<span class="badge bg-primary">Lansia/Umum</span>';
                                        break;
                                }
                            ?>
                        </td>
                        <td><?= esc($umum->jadwal_hari) ?></td>
                        <td><?= esc($umum->jam_mulai) ?>-<?= esc($umum->jam_selesai) ?></td>
                        <td><?= esc($umum->created_at) ?></td>
                        <td><?= esc($creator->nama ?? '-') ?></td>
                        <td><?= esc($umum->updated_at ?? '-') ?></td>
                        <td><?= esc($updater->updated_by ?? '-') ?></td>
                    </tr>
                </tbody>
            </table>
            <a href="<?= base_url('layanan') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>

