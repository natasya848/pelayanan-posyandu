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
                    <div class="d-flex gap-2">
                        <a href="<?php echo base_url('booking/tambah/')?>"><button class="btn btn-primary mt-2"><i class="fa-solid fa-plus"></i>
                            Tambah</button></a>
                    </div>
                </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-booking">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Profil</th>
                                <th>Layanan</th>
                                <th>Kategori</th>
                                <th>Tanggal Booking</th>
                                <th>Tersedia Hari</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            $no=1; foreach ($booking as $row) {
                                $statusLabel = [
                                    'Menunggu' => ['Menunggu', 'bg-secondary'],
                                    'Diterima' => ['Diterima', 'bg-info'],
                                    'Selesai' => ['Selesai', 'bg-success'],
                                    'Batal' => ['Batal', 'bg-danger']
                                ];
                                $statusClass = $statusLabel[$row['status']][1] ?? 'bg-secondary';
                                $statusText = $statusLabel[$row['status']][0] ?? 'Unknown';
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($row['nama_user']) ?></td>
                                <td><?= esc($row['nama_profil']) ?></td>
                                <td><?= esc($row['nama_layanan']) ?></td>
                                <td>
                                    <?php 
                                        switch ($row['kategori']) {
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
                                <td><?= date('d-m-Y', strtotime($row['tgl_booking'])) ?></td>
                                <td><?= esc($row['jadwal_hari']) ?> <?= esc($row['jam_mulai']).' - '.esc($row['jam_selesai']) ?></td>
                                <td>
                                    <span id="status-badge-<?= $row['id_booking'] ?>" class="badge <?= $statusClass ?>"><?= $statusText ?></span>
                                </td>
                                <td>
                                    <select id="status-select-<?= $row['id_booking'] ?>" class="form-select form-select-sm" style="width: auto; display: none;" onchange="updateStatus(<?= $row['id_booking'] ?>)">
                                        <option value="Menunggu" <?= $row['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                        <option value="Diterima" <?= $row['status'] == 'Diterima' ? 'selected' : '' ?>>Diterima</option>
                                        <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                        <option value="Batal" <?= $row['status'] == 'Batal' ? 'selected' : '' ?>>Batal</option>
                                    </select>
                                    <button onclick="toggleStatusSelect(<?= $row['id_booking'] ?>)" class="btn btn-sm btn-outline-primary">Ubah Status</button>
                                    <div class="btn-group mt-1">
                                        <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fa fa-cog"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item text-info" href="<?= base_url('booking/detail/' . $row['id_booking']) ?>"><i class="fa-solid fa-info me-1"></i> Detail</a></li>
                                            <li><a class="dropdown-item text-warning" href="<?= base_url('booking/edit/' . $row['id_booking']) ?>"><i class="fa-solid fa-pen-to-square me-1"></i> Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="#" onclick="confirmDelete(<?= $row['id_booking'] ?>)"><i class="fa-solid fa-trash me-1"></i> Hapus</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

<script>
    $(document).ready(function() {
        $('#table-booking').DataTable({
            pageLength: 10,
            responsive: true
        });
    });

    function toggleStatusSelect(id) {
        const select = document.getElementById('status-select-' + id);
        const button = event.target;

        if (select.style.display === 'none' || select.style.display === '') {
            select.style.display = 'inline-block';
            button.textContent = 'Batal';
            button.classList.remove('btn-outline-primary');
            button.classList.add('btn-outline-secondary');
        } else {
            select.style.display = 'none';
            button.textContent = 'Ubah Status';
            button.classList.remove('btn-outline-secondary');
            button.classList.add('btn-outline-primary');
        }
    }

    function updateStatus(id) {
        const select = document.getElementById('status-select-' + id);
        const newStatus = select.value;
        const badge = document.getElementById('status-badge-' + id);
        const button = select.previousElementSibling;

        const csrfName = '<?= csrf_token() ?>';
        const csrfHash = '<?= csrf_hash() ?>';

        fetch(`<?= base_url('booking/updateStatus') ?>/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: `status=${encodeURIComponent(newStatus)}&${csrfName}=${csrfHash}`
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                const statusLabel = {
                    'Menunggu': ['Menunggu', 'bg-secondary'],
                    'Diterima': ['Diterima', 'bg-info'],
                    'Selesai': ['Selesai', 'bg-success'],
                    'Batal': ['Batal', 'bg-danger']
                };

                const label = statusLabel[newStatus][0];
                const className = statusLabel[newStatus][1];

                badge.textContent = label;
                badge.className = 'badge ' + className;
                badge.dataset.currentStatus = newStatus;

                select.style.display = 'none';
                button.textContent = 'Ubah Status';
                button.classList.remove('btn-outline-secondary');
                button.classList.add('btn-outline-primary');

                alert('✅ Status berhasil diubah ke ' + label);
            } else {
                alert('❌ ' + response.message);
                select.value = badge.dataset.currentStatus || 'Menunggu';
            }
        })
        .catch(() => {
            alert('Terjadi kesalahan saat mengubah status.');
            select.value = badge.dataset.currentStatus || 'Menunggu';
        });
    }

    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus booking ini?')) {
            window.location.href = '<?= base_url('booking/hapus/') ?>' + id;
        }
    }
</script>
