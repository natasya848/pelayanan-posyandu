<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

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
                        <a href="<?php echo base_url('laporan/tambah/')?>"><button class="btn btn-primary mt-2"><i class="fa-solid fa-plus"></i>
                            Tambah</button>
                        </a>
                    </div>
                </div>

                <ul class="nav nav-tabs mb-3 ms-4">
                    <?php
                    $statusTabs = [
                        '' => 'Semua',
                        'Kecelakaan' => 'Kecelakaan',
                        'Kebakaran' => 'Kebakaran',
                        'Kriminal' => 'Kriminal',
                        'Bencama Alam' => 'Bencana Alam',
                        'Lainnya' => 'Lainnya'
                    ];
                    foreach ($statusTabs as $key => $label): 
                    ?>
                        <li class="nav-item">
                            <button class="nav-link status-tab <?= ($status == $key) ? 'active' : '' ?>" 
                                data-status="<?= $key ?>">
                                <?= $label ?>
                            </button>
                        </li>
                    <?php endforeach ?>
                </ul>

            <div class="card-body">
                <div class="table-responsive">
                    <div id="konten-laporan">
                        <?= view('laporan/data_laporan', ['laporan' => $laporan]) ?>
                    </div>
                </div>
            </div>
        </div>

<script>
    document.querySelectorAll('.status-tab').forEach(button => {
        button.addEventListener('click', function() {
            const status = this.getAttribute('data-status');

            fetch(`<?= base_url('laporan/ajax_data') ?>?status=${encodeURIComponent(status)}`)
                .then(response => {
                    if (!response.ok) throw new Error('Gagal memuat data');
                    return response.text();
                })
                .then(html => {
                    document.getElementById('konten-laporan').innerHTML = html;

                    document.querySelectorAll('.status-tab').forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                })
                .catch(error => {
                    console.error(error);
                    document.getElementById('konten-laporan').innerHTML = '<p class="text-danger">Gagal memuat data.</p>';
                });
        });
    });

</script>

