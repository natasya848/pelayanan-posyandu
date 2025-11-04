<table class="table table-striped" id="table-laporan">
    <thead>
        <tr>
            <th>No</th>
            <th>Pelapor</th>
            <th>Kategori</th>
            <th>Judul & Bukti</th>
            <th>Lokasi</th>
            <th>Waktu Lapor</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
        <?php
            $no=1; foreach ($laporan as $row) {
            $lat = $row['latitude'];
            $lng = $row['longitude'];
            $url_map = "https://www.google.com/maps?q=$lat,$lng";
        ?>
        <tr>
            <td><?php echo $no++ ?></td>
            <td><?= $row['nama'] ?><br>(<?= $row['nomor'] ?>)</td>
            <td><?= $row['kategori'] === 'Lainnya' ? $row['kategori_lainnya'] : $row['kategori'] ?></td>
            <td>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalLaporan<?= $row['id_laporan'] ?>">
                    <i class="fa fa-eye"></i> Detail
                </button>

                <div class="modal fade" id="modalLaporan<?= $row['id_laporan'] ?>" tabindex="-1" aria-labelledby="labelLaporan<?= $row['id_laporan'] ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="labelLaporan<?= $row['id_laporan'] ?>"><?= esc($row['judul']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body">

                            <h6><strong>Deskripsi:</strong></h6>
                            <p><?= esc($row['deskripsi']) ?></p>

                            <h6><strong>Alamat Lengkap:</strong></h6>
                            <p><?= esc($row['alamat_lengkap']) ?></p>

                            <h6><strong>Foto Bukti:</strong></h6>
                            <?php 
                                $gambarList = json_decode($row['foto_bukti'], true); 
                                if (is_array($gambarList) && count($gambarList) > 0): 
                                    foreach ($gambarList as $i => $gambar): 
                                        $gambarUrl = base_url('uploads/foto_bukti/' . $gambar);
                                ?>
                                <a href="<?= $gambarUrl ?>" data-lightbox="laporan-<?= $row['id_laporan'] ?>" data-title="<?= esc($row['judul']) ?>">
                                    <img src="<?= $gambarUrl ?>" width="200" height="200" style="object-fit:cover; border-radius:6px; border:1px solid #ddd; margin: 5px;">
                                </a>
                                <?php 
                                        endforeach;
                                    else: 
                                ?>
                                <p class="text-muted">Tidak ada foto bukti</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </td>

            <td>
                <a href="<?= $url_map ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                    📍 Lihat di Peta
                </a>
            </td>
            <td><?= $row['waktu_lapor'] ?></td>  
            <td>
                <?php if ($row['status'] === 'Menunggu'): ?>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalKonfirmasi<?= $row['id_laporan'] ?>">
                        Konfirmasi
                    </button>

                    <div class="modal fade" id="modalKonfirmasi<?= $row['id_laporan'] ?>" tabindex="-1" aria-labelledby="labelKonfirmasi<?= $row['id_laporan'] ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="<?= base_url('laporan/konfirmasi/' . $row['id_laporan']) ?>" method="post">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="labelKonfirmasi<?= $row['id_laporan'] ?>">Konfirmasi Laporan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <label for="catatan_admin" class="form-label">Catatan Konfirmasi</label>
                                        <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Tulis catatan (opsional)"></textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Konfirmasi</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <a href="<?= base_url('laporan/tolak/' . $row['id_laporan']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah kamu yakin ingin menolak laporan ini?')">Tolak</a>

                <?php elseif ($row['status'] === 'Diproses'): ?>
                    <span class="badge bg-info">Sedang Diproses</span>

                <?php elseif ($row['status'] === 'Selesai'): ?>
                    <span class="badge bg-success">Aksi Selesai</span>

                <?php elseif ($row['status'] === 'Gagal'): ?>
                    <span class="badge bg-danger">Aksi Gagal</span>

                <?php elseif ($row['status'] === 'Ditolak'): ?>
                    <span class="badge bg-danger">Laporan Ditolak</span>

                <?php endif; ?>
            </td>
            
            <td>
                <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-cog"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item text-info" href="<?= base_url('laporan/detail/' . $row['id_laporan']) ?>">
                                <i class="fa-solid fa-info me-1"></i> Detail
                            </a>
                        </li>
                    </ul>
                </div>
            </td>
        </tr>
    <?php
    }
    ?>
</table>

<script>
	$(document).ready(function() {
		$('#table-laporan').DataTable({
		});
	});
</script>