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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('profil_umum/update/' . $umum->id_lansia) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>  
                <form class="form form-horizontal">
                  <div class="form-body">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="orang" class="form-label">Nama</label>
                                <select id="orang" name="id_user" class="form-control" required>
                                    <option value="">- Pilih Nama -</option>
                                    <?php foreach($orangtua as $m): ?>
                                        <option value="<?= $m->id_user ?>"
                                            data-alamat="<?= esc($m->alamat) ?>"
                                            data-nomor="<?= esc($m->no_hp) ?>"
                                            <?= ($m->id_user == $umum->id_user) ? 'selected' : '' ?>>
                                            <?= esc($m->nama) ?> (<?= esc($m->no_hp) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" id="tgl_lahir" class="form-control" 
                                        name="tgl_lahir" 
                                        value="<?= esc($umum->tgl_lahir) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="usia" class="form-label">Usia</label>
                                <input type="text" id="usia" class="form-control" 
                                        name="usia" 
                                        value="<?= esc($umum->usia) ?>" readonly>
                            </div>
                          </div>

                          <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis Kelamin</label>
                                <select id="jenis" class="form-control" name="jenis_kelamin" required>
                                    <option value="L" <?= ($umum->jenis_kelamin == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="P" <?= ($umum->jenis_kelamin == 'P') ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea id="alamat" class="form-control" name="alamat" rows="3" required><?= esc($user->alamat) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="nomor" class="form-label">Nomor Telepon</label>
                                <input type="number" id="nomor" class="form-control" 
                                        name="nomor" 
                                        value="<?= esc($user->no_hp) ?>" required>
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
  document.addEventListener("DOMContentLoaded", function() {
      const tglLahirInput = document.getElementById('tgl_lahir');
      const usiaInput = document.getElementById('usia');

      tglLahirInput.addEventListener('change', function() {
          if (!this.value) {
              usiaInput.value = '';
              return;
          }

          let tglLahir = new Date(this.value);
          let today = new Date();

          let usia = today.getFullYear() - tglLahir.getFullYear();
          let bulan = today.getMonth() - tglLahir.getMonth();

          if (bulan < 0 || (bulan === 0 && today.getDate() < tglLahir.getDate())) {
              usia--;
          }

          usiaInput.value = usia + " Tahun";
      });
  });
</script>