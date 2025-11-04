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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('profil_balita/update/' . $balita->id_balita) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>  
                  <form class="form form-horizontal">
                  <div class="form-body">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Balita</label>
                                <input type="text" id="nama" class="form-control" 
                                      name="nama_balita" 
                                      value="<?= esc($balita->nama_balita) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="orangtua" class="form-label">Nama Orangtua</label>
                                <select id="orangtua" name="id_user" class="form-control select2" required>
                                    <option value="">- Pilih Orangtua -</option>
                                    <?php foreach ($orangtua as $o): ?>
                                        <option value="<?= $o->id_user ?>" 
                                            <?= $o->id_user == $balita->id_user ? 'selected' : '' ?>>
                                            <?= esc($o->nama) ?> (<?= esc($o->no_hp) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                          </div>

                          <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" class="form-control" 
                                      name="tanggal_lahir" 
                                      value="<?= esc($balita->tgl_lahir) ?>" required>
                            </div>

                            <div class="col-md-6">
                              <div class="mb-3">
                                  <label for="jenis" class="form-label">Jenis Kelamin</label>
                                  <select id="jenis" class="form-control" name="jenis_kelamin" required>
                                      <option value="L" <?= $balita->jenis_kelamin == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                      <option value="P" <?= $balita->jenis_kelamin == 'P' ? 'selected' : '' ?>>Perempuan</option>
                                  </select>
                              </div>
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

