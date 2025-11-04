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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('user/update_petugas/' . $user->id_user) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>  
                <form class="form form-horizontal">
                  <div class="form-body">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Nama</label>
                                <input type="text" name="nama" value="<?= $user->nama ?>" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" value="<?= $user->email ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Nomor HP</label>
                                <input type="text" name="no_hp" value="<?= $user->no_hp ?>" class="form-control" required>
                            </div>
                          </div>

                          <div class="col-md-6">
                            <div class="mb-3">
                                <label>Jabatan</label>
                                <select name="jabatan" class="form-control" required>
                                    <option value="Dokter" <?= ($tenaga->jabatan == 'Dokter') ? 'selected' : '' ?>>Dokter</option>
                                    <option value="Perawat" <?= ($tenaga->jabatan == 'Perawat') ? 'selected' : '' ?>>Perawat</option>
                                    <option value="Bidan" <?= ($tenaga->jabatan == 'Bidan') ? 'selected' : '' ?>>Bidan</option>
                                    <option value="Tenaga Kesehatan" <?= ($tenaga->jabatan == 'Tenaga Kesehatan') ? 'selected' : '' ?>>Tenaga Kesehatan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Spesialisasi</label>
                                <select name="spesialisasi" class="form-control" required>
                                    <option value="Balita" <?= ($tenaga->spesialisasi == 'Balita') ? 'selected' : '' ?>>Balita</option>
                                    <option value="Ibu Hamil" <?= ($tenaga->spesialisasi == 'Ibu Hamil') ? 'selected' : '' ?>>Ibu Hamil</option>
                                    <option value="Lansia & Umum" <?= ($tenaga->spesialisasi == 'Lansia & Umum') ? 'selected' : '' ?>>Lansia & Umum</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Kapasitas Per Jam</label>
                                <select name="kapasitas_per_jam" class="form-control" required>
                                    <option value="3" <?= ($tenaga->kapasitas_per_jam == 3) ? 'selected' : '' ?>>3</option>
                                    <option value="5" <?= ($tenaga->kapasitas_per_jam == 5) ? 'selected' : '' ?>>5</option>
                                    <option value="10" <?= ($tenaga->kapasitas_per_jam == 10) ? 'selected' : '' ?>>10</option>
                                </select>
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

