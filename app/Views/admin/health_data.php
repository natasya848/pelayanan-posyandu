<div class="page-heading">
    <div class="page-title">
        <h3>Data Kesehatan Masyarakat</h3>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4>Filter Data</h4>
            </div>
            <div class="card-body">
                <form method="GET" action="<?= base_url('admin/health-data') ?>">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="start_date">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?= $_GET['start_date'] ?? '' ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="end_date">Tanggal Selesai</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="<?= $_GET['end_date'] ?? '' ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="<?= base_url('admin/health-data') ?>" class="btn btn-secondary ms-2">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between">
                <h4>Profil Balita</h4>
                <span class="badge bg-info"><?= count($balita_data) ?> Records</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Umur</th>
                                <th>Jenis Kelamin</th>
                                <th>Tanggal Lahir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($balita_data as $item): ?>
                            <tr>
                                <td><?= $item['nama_balita'] ?? 'N/A' ?></td>
                                <td><?php
                                    if (isset($item['tgl_lahir'])) {
                                        $birthDate = new DateTime($item['tgl_lahir']);
                                        $today = new DateTime();
                                        $age = $today->diff($birthDate)->y;
                                        echo $age . ' tahun';
                                    } else {
                                        echo 'N/A';
                                    }
                                ?></td>
                                <td><?= ($item['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                <td><?= date('d/m/Y', strtotime($item['tgl_lahir'] ?? '')) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between">
                <h4>Profil Ibu Hamil</h4>
                <span class="badge bg-warning"><?= count($ibu_hamil_data) ?> Records</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Ibu</th>
                                <th>Usia Kehamilan</th>
                                <th>Tanggal Perkiraan Lahir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ibu_hamil_data as $item): ?>
                            <tr>
                                <td><?= $item['nama_ibu'] ?? 'N/A' ?></td>
                                <td><?= $item['usia_kehamilan'] ?? 'N/A' ?> minggu</td>
                                <td><?= date('d/m/Y', strtotime($item['tgl_perkiraan_lahir'] ?? '')) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between">
                <h4>Profil Lansia</h4>
                <span class="badge bg-secondary"><?= count($lansia_data) ?> Records</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Umum</th>
                                <th>Umur</th>
                                <th>Jenis Kelamin</th>
                                <th>Tanggal Lahir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lansia_data as $item): ?>
                            <tr>
                                <td><?= $item['nama_umum'] ?? 'N/A' ?></td>
                                <td><?= $item['usia'] ?? 'N/A' ?> tahun</td>
                                <td><?= ($item['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                <td><?= date('d/m/Y', strtotime($item['tgl_lahir'] ?? '')) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
