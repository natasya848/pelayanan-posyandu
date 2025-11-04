<div class="container">
  <div class="card">
    <div class="card-header text-center">
      <h4><?=$title?></h4>
    </div>

        <div class="card-body">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Profil</th>
                        <th>Layanan</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Created By</th>
                        <th>Updated At</th>
                        <th>Updated By</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc($booking['nama_user']) ?></td>
                        <td><?= esc($booking['nama_profil']) ?></td>
                        <td><?= esc($booking['nama_layanan']) ?></td>
                        <td>
                            <?php
                                switch ($booking['kategori']) {
                                    case 'Balita':
                                        echo '<span class="badge bg-warning">Balita</span>';
                                        break;
                                    case 'Ibu Hamil':
                                        echo '<span class="badge bg-success">Ibu Hamil</span>';
                                        break;
                                    default:
                                        echo '<span class="badge bg-primary">Lansia/Umum</span>';
                                        break;
                                }
                            ?>
                        </td>
                        <td><?= date('d-m-Y', strtotime($booking['tgl_booking'])) ?></td>
                        <td>
                            <?php
                                $statusLabel = [
                                    'menunggu' => ['Menunggu', 'bg-secondary'],
                                    'diterima' => ['Diterima', 'bg-info'],
                                    'selesai' => ['Selesai', 'bg-success'],
                                    'batal' => ['Batal', 'bg-danger']
                                ];
                                $statusClass = $statusLabel[$booking['status']][1] ?? 'bg-secondary';
                                $statusText = $statusLabel[$booking['status']][0] ?? 'Unknown';
                                echo '<span class="badge ' . $statusClass . '">' . $statusText . '</span>';
                            ?>
                        </td>
                        <td><?= date('d-m-Y H:i:s', strtotime($booking['created_at'])) ?></td>
                        <td><?= esc($creator['nama'] ?? '-') ?></td>
                        <td><?= $booking['updated_at'] ? date('d-m-Y H:i:s', strtotime($booking['updated_at'])) : '-' ?></td>
                        <td><?= esc($updater['nama'] ?? '-') ?></td>
                    </tr>
                </tbody>
            </table>
            <a href="<?= base_url('booking') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>

