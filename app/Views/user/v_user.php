<div id="main-content">
	<div class="page-heading">
		<div class="page-title">
			<div class="row">
				<div class="col-12 col-md-6 order-md-1 order-last">
					<h3><?=$title?></h3>
					<p class="text-subtitle text-muted">Anda dapat melihat <?=$title?> di bawah</p>
				</div>
				<div class="col-12 col-md-6 order-md-2 order-first">
					<nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="<?=base_url('admin')?>">Dashboard</a></li>
							<li class="breadcrumb-item active" aria-current="page"><?=$title?></li>
						</ol>
					</nav>
				</div>
			</div>
		</div>

		<?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible show fade">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible show fade">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <section class="section">
            <div class="card">
                <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <a href="<?= base_url('user/tambah') ?>" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Tambah
                    </a>

                    <div class="d-flex align-items-center">
                    <label for="filterRole" class="me-2 mb-0">Filter:</label>
                    <select id="filterRole" class="form-control" style="width: 180px;">
                        <option value="">- Semua Role -</option>
                        <option value="Petugas">Petugas</option>
                        <option value="Masyarakat">Masyarakat</option>
                        <option value="Admin">Admin</option>
                    </select>
                    </div>
                </div>
            </div>

           <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-user">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Nomor</th>
                                <th>Role</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($user as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?= $row['nama'] ?>
                                        <?php if ($row['role'] === 'Petugas'): ?>
                                            <button type="button" class="btn btn-sm btn-outline-primary ms-2"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalPetugas<?= $row['id_user'] ?>">
                                                <i class="fa fa-info-circle"></i>
                                            </button>

                                            <div class="modal fade" id="modalPetugas<?= $row['id_user'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $row['id_user'] ?>" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title" id="modalLabel<?= $row['id_user'] ?>">Detail Petugas</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <?php
                                                                $db = \Config\Database::connect();
                                                                $tenaga = $db->table('tenaga_kesehatan')->where('id_user', $row['id_user'])->get()->getRowArray();
                                                            ?>
                                                            <?php if ($tenaga): ?>
                                                                <p><strong>Jabatan:</strong> <?= esc($tenaga['jabatan']) ?></p>
                                                                <p><strong>Spesialisasi:</strong> <?= esc($tenaga['spesialisasi']) ?></p>
                                                                <p><strong>Kapasitas per Jam:</strong> <?= esc($tenaga['kapasitas_per_jam']) ?> Pasien</p>
                                                            <?php else: ?>
                                                                <p class="text-muted">Data tenaga kesehatan belum diisi.</p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= $row['no_hp'] ?></td>
                                    <td>
                                        <?php if ($row['role'] === 'Masyarakat'): ?>
                                            <span class="badge bg-success">Masyarakat</span>
                                        <?php elseif (in_array($row['role'], ['Admin', 'Super Admin'])): ?> 
                                            <span class="badge bg-warning">Admin</span>
                                        <?php elseif ($row['role'] === 'Petugas'): ?>
                                            <span class="badge bg-primary">Petugas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['alamat'] ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fa fa-cog"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item text-info" href="<?= base_url('user/detail/' . $row['id_user']) ?>">
                                                        <i class="fa-solid fa-info me-1"></i> Detail
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-warning" href="<?= base_url('user/edit/' . $row['id_user']) ?>">
                                                        <i class="fa fa-key me-1"></i> Reset Password
                                                    </a>
                                                </li>

                                                <?php if ($row['role'] === 'Petugas'): ?>
                                                <li>
                                                    <a class="dropdown-item text-primary" href="<?= base_url('user/edit_petugas/' . $row['id_user']) ?>">
                                                        <i class="fa fa-user-edit me-1"></i> Edit Petugas
                                                    </a>
                                                </li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

<script>
$(document).ready(function() {
    var table = $('#table-user').DataTable();

    $('#filterRole').on('change', function() {
        var value = $(this).val();
        if (value) {
            table.column(4).search(value).draw();
        } else {
            table.column(4).search('').draw();
        }
    });
});
</script>
