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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('profil_ibuhamil/update/' . $ibuhamil->id_ibu) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>  
                <form class="form form-horizontal">
                  <div class="form-body">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="orangtua" class="form-label">Nama Ibu</label>
                                <select id="orangtua" name="id_user" class="form-control" required>
                                    <option value="">- Pilih Ibu -</option>
                                    <?php foreach($orangtua as $o): ?>
                                        <option value="<?= $o->id_user ?>"
                                            data-alamat="<?= esc($o->alamat) ?>"
                                            data-nomor="<?= esc($o->no_hp) ?>"
                                            <?= ($ibuhamil->id_user == $o->id_user) ? 'selected' : '' ?>>
                                            <?= esc($o->nama) ?> (<?= esc($o->no_hp) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="usia" class="form-label">Usia Kehamilan</label>
                                <input type="number" id="usia" class="form-control" 
                                    name="usia_kehamilan" 
                                    value="<?= esc($ibuhamil->usia_kehamilan) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="tgl_lahir" class="form-label">Tanggal Perkiraan Lahir</label>
                                <input type="date" id="tgl_lahir" class="form-control" 
                                    name="tgl_lahir" 
                                    value="<?= esc($ibuhamil->tgl_perkiraan_lahir) ?>" required>
                            </div>
                          </div>

                          <div class="col-md-6">
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea id="alamat" class="form-control" 
                                        name="alamat" rows="3" required><?= esc($user->alamat ?? '') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="nomor" class="form-label">Nomor Telepon</label>
                                <input type="number" id="nomor" class="form-control" 
                                    name="nomor" value="<?= esc($user->no_hp ?? '') ?>" required>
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

<script>
    document.getElementById('orangtua').addEventListener('change', function () {
        let selected = this.options[this.selectedIndex];
        let alamat = selected.getAttribute('data-alamat') || '';
        let nomor = selected.getAttribute('data-nomor') || '';

        document.getElementById('alamat').value = alamat;
        document.getElementById('nomor').value = nomor;
    });
</script>