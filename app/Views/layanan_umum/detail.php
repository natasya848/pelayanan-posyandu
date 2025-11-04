<div class="container">
        <div class="card">
            <div class="card-header text-center">
            <h4>
                <?php if (!empty($layanan_umum)) : ?>
                <?= $layanan_umum[0]->nama_lansia_umum ?> - Rekap Layanan
                <?php else : ?>
                Data lansia & umum tidak ditemukan
                <?php endif; ?>
            </h4>
            </div>

            <div class="card-body">
                <div class="table-responsive" style="overflow-x:auto;">
                    <form action="<?= base_url('layanan_umum/update') ?>" method="post">
                        <?= csrf_field() ?>   
                        <table class="table table-bordered table-striped table-sm" style="min-width: 1200px;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal Booking</th>
                                <th>Status</th>
                                <th>Layanan</th>
                                <th>Berat Badan</th>
                                <th>Tekanan Darah</th>
                                <th>Keluhan</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($layanan_umum)) : ?>
                            <?php $no = 1; foreach ($layanan_umum as $row) : ?>
                            <tr>
                                <form action="<?= base_url('layanan_umum/update') ?>" method="post">
                                    <td><?= $no++ ?></td>
                                    <td><?= $row->tgl_booking ?></td>
                                    <td>
                                        <?php
                                            if($row->status == 'Menunggu'){
                                                echo '<span class="badge bg-secondary">Menunggu</span>';
                                            } elseif($row->status == 'Diterima'){
                                                echo '<span class="badge bg-info">Diterima</span>';
                                            } elseif($row->status == 'Selesai'){
                                                echo '<span class="badge bg-success">Selesai</span>';
                                            } else {
                                                echo '<span class="badge bg-danger">Batal</span>';
                                            }
                                        ?>
                                    </td>
                                    <td><?= $row->nama_layanan ?></td>

                                    <input type="hidden" name="id_layanan_lansia" value="<?= $row->id_layanan_lansia ?>">

                                    <td><input type="number" step="0.1" name="berat_badan" value="<?= $row->berat_badan ?>" class="form-control"></td>
                                    <td><input type="text" name="tekanan_darah" value="<?= $row->tekanan_darah ?>" class="form-control"></td>
                                    <td><textarea name="keluhan" class="form-control"><?= $row->keluhan ?></textarea></td>
                                    <td><textarea name="catatan" class="form-control"><?= $row->catatan ?></textarea></td>

                                    <td>
                                        <button type="submit" class="btn btn-success btn-sm">Simpan</button>
                                    </td>
                                </form>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                    </form>
                </div>
                <a href="<?= base_url('layanan_umum') ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
