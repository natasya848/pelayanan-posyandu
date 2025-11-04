<div id="main-content">
  <div class="page-heading">
    <div class="page-title">
      <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
          <h3><?=$title?></h3>
          <p class="text-subtitle text-muted">
            Silakan Masukkan <?=$title?>
          </p>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
          <nav
          aria-label="breadcrumb"
          class="breadcrumb-header float-start float-lg-end"
          >
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?=base_url('admin')?>">Dashboard</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                <?=$title?>
            </li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
  <section id="basic-horizontal-layouts">
    <div class="row match-height">
      <div class="col-12">
        <div class="card">
          <div class="card-content">
            <div class="card-body">
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('layanan/update/' . $layanan->id_layanan) ?>" method="post" enctype="multipart/form-data">
                <form class="form form-horizontal">
                  <div class="form-body">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Layanan</label>
                                <input type="text" id="nama" class="form-control" name="nama"
                                    value="<?= esc($layanan->nama_layanan) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori</label>
                                <select id="kategori" class="form-control" name="kategori" required>
                                    <option value="Balita" <?= ($layanan->kategori == 'Balita') ? 'selected' : '' ?>>Balita</option>
                                    <option value="Ibu Hamil" <?= ($layanan->kategori == 'Ibu Hamil') ? 'selected' : '' ?>>Ibu Hamil</option>
                                    <option value="Lansia/Umum" <?= ($layanan->kategori == 'Lansia/Umum') ? 'selected' : '' ?>>Lansia/Umum</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilih Hari</label><br>
                                <?php 
                                $hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu']; 
                                $selectedHari = explode(',', $layanan->jadwal_hari); 
                                foreach($hariList as $h): ?>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" 
                                            name="jadwal_hari[]" 
                                            value="<?= $h ?>" 
                                            id="hari_<?= strtolower($h) ?>"
                                            <?= in_array($h, $selectedHari) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="hari_<?= strtolower($h) ?>">
                                            <?= $h ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                          </div>

                          <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_mulai" class="form-label">Jam Mulai</label>
                                <input type="time" class="form-control" name="jam_mulai" id="jam_mulai" 
                                    value="<?= esc($layanan->jam_mulai) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="jam_selesai" class="form-label">Jam Selesai</label>
                                <input type="time" class="form-control" name="jam_selesai" id="jam_selesai" 
                                    value="<?= esc($layanan->jam_selesai) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea id="keterangan" class="form-control" name="keterangan" rows="3" required><?= esc($layanan->keterangan) ?></textarea>
                            </div>
                        </div>

                      <div class="col-sm-12 d-flex justify-content-end">
                        <button
                        type="submit"
                        class="btn btn-primary me-1 mb-1"
                        >
                        Submit
                      </button>
                      <button
                      type="reset"
                      class="btn btn-light-secondary me-1 mb-1"
                      >
                      Reset
                    </button>
                  </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
