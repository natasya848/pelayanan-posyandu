<div class="container">
  <div class="card">
    <div class="card-header text-center">
      <h4><?=$title?></h4>
    </div>

       <div class="card-body">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Waktu Lapor</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc($laporan->judul) ?></td>
                        <td><?= esc($laporan->waktu_lapor) ?></td>
                        <td>
                            <?= esc($laporan->nama) ?><br>
                            (<?= esc($laporan->nomor) ?>)
                        </td>
                        <td>
                            <?= esc($laporan->kategori) === 'Lainnya' 
                                ? esc($laporan->kategori_lainnya) 
                                : esc($laporan->kategori) ?>
                        </td>
                        <td>
                            <?php if ($laporan->status === 'Menunggu'): ?>
                                <span class="badge bg-warning">Menunggu</span>
                            <?php elseif ($laporan->status === 'Dikonfirmasi'): ?>
                                <span class="badge bg-primary">Dikonfirmasi</span>
                            <?php elseif ($laporan->status === 'Diproses'): ?>
                                <span class="badge bg-info">Sedang Diproses</span>
                            <?php elseif ($laporan->status === 'Ditolak'): ?>
                                <span class="badge bg-danger">Laporan Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($laporan->alamat_lengkap) ?></td>
                    </tr>
                </tbody>
            </table>

            <a href="<?= base_url('laporan') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>