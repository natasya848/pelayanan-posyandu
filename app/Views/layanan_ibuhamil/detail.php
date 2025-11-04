<div class="container mt-4">

    <div class="card shadow-sm mb-4">
        <div class="card-header text-center bg-light">
            <h4 class="mb-0">
                <?php if (!empty($layanan_ibuhamil)) : ?>
                    <?= esc($layanan_ibuhamil[0]->nama_ibu) ?> - Rekap Layanan Ibu Hamil
                <?php else : ?>
                    Data ibu hamil tidak ditemukan
                <?php endif; ?>
            </h4>
        </div>

        <div class="card-body">
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible show fade">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible show fade">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Tanggal Booking</th>
                            <th>Status</th>
                            <th>Layanan</th>
                            <th>Berat (kg)</th>
                            <th>Tekanan Darah</th>
                            <th>Suplemen</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($layanan_ibuhamil)) : ?>
                            <?php $no = 1; foreach ($layanan_ibuhamil as $row) : ?>
                                <tr>
                                    <form action="<?= base_url('layanan_ibuhamil/update') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id_layanan_ibuhamil" value="<?= esc($row->id_layanan_ibu) ?>">
                                        <input type="hidden" name="id_profil" value="<?= esc($id_profil) ?>">

                                        <td class="text-center"><?= $no++ ?></td>
                                        <td><?= date('d-m-Y', strtotime($row->tgl_booking)) ?></td>
                                        <td class="text-center">
                                            <?php 
                                                $badgeClass = [
                                                    'Menunggu' => 'secondary',
                                                    'Diterima' => 'info',
                                                    'Selesai'  => 'success',
                                                    'Batal'    => 'danger'
                                                ];
                                                $color = $badgeClass[$row->status] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $color ?>"><?= esc($row->status) ?></span>
                                        </td>
                                        <td><?= esc($row->nama_layanan) ?></td>
                                        <td><input type="number" step="0.1" name="berat_badan" value="<?= esc($row->berat_badan) ?>" class="form-control form-control-sm"></td>
                                        <td><input type="text" name="tekanan_darah" value="<?= esc($row->tekanan_darah) ?>" class="form-control form-control-sm"></td>
                                        <td><input type="text" name="suplemen" value="<?= esc($row->suplemen) ?>" class="form-control form-control-sm"></td>
                                        <td><textarea name="catatan" class="form-control form-control-sm" rows="1"><?= esc($row->catatan) ?></textarea></td>

                                        <td class="text-center">
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="bi bi-save"></i> Simpan
                                            </button>
                                        </td>
                                    </form>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted">Belum ada data layanan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if (!empty($rekap_gizi)): ?>
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-activity"></i> Riwayat Perkembangan Gizi Ibu Hamil</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Berat (kg)</th>
                            <th>Tekanan Darah</th>
                            <th>Status Gizi</th>
                            <th>Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($rekap_gizi as $r): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= date('d-m-Y', strtotime($r['tanggal'])) ?></td>
                            <td><?= esc($r['berat_badan']) ?></td>
                            <td><?= esc($r['tekanan_darah']) ?></td>
                            <td><?= esc($r['status_gizi']) ?></td>
                            <td><?= esc($r['rekomendasi']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($rujukan_ibuhamil)) : ?>
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-arrow-up-right-circle"></i> Rujukan Ibu Hamil</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Rujukan</th>
                            <th>Tujuan</th>
                            <th>Alasan</th>
                            <th>Status</th>
                            <th>Catatan Petugas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($rujukan_ibuhamil as $r) : ?>
                            <tr>
                                <form action="<?= base_url('layanan_ibuhamil/updateRujukan') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_rujukan" value="<?= esc($r->id_rujukan) ?>">
                                    <input type="hidden" name="id_profil" value="<?= esc($id_profil) ?>">

                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><input type="date" name="tanggal_rujukan" value="<?= esc($r->tanggal_rujukan) ?>" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="tujuan_rujukan" value="<?= esc($r->tujuan_rujukan) ?>" class="form-control form-control-sm"></td>
                                    <td><textarea name="alasan" class="form-control form-control-sm" rows="1"><?= esc($r->alasan) ?></textarea></td>
                                    <td>
                                        <select name="status" class="form-select form-select-sm">
                                            <?php 
                                                $statuses = ['Dikirim', 'Diproses', 'Selesai'];
                                                foreach ($statuses as $s) : 
                                            ?>
                                                <option value="<?= $s ?>" <?= $r->status == $s ? 'selected' : '' ?>><?= $s ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td><textarea name="catatan_petugas" class="form-control form-control-sm" rows="1"><?= esc($r->catatan_petugas) ?></textarea></td>
                                    <td class="text-center">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="bi bi-save"></i> Simpan
                                        </button>
                                    </td>
                                </form>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="mt-3 text-end">
        <a href="<?= base_url('layanan_ibuhamil') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
