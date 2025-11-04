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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('booking/update/' . $booking['id_booking']) ?>" method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <div class="form-body">
                      <?php if (session()->getFlashdata('errors')): ?>
                          <div class="alert alert-danger">
                              <ul>
                                  <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                      <li><?= esc($error) ?></li>
                                  <?php endforeach; ?>
                              </ul>
                          </div>
                      <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_user" class="form-label">Nama</label>
                                <select id="id_user" name="id_user" class="form-control" required>
                                    <option value="">- Pilih User -</option>
                                    <?php foreach($users as $u): ?>
                                        <option value="<?= $u['id_user'] ?>"
                                            <?= $u['id_user'] == $booking['id_user'] ? 'selected' : '' ?>>
                                            <?= esc($u['nama']) ?> (<?= esc($u['no_hp']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="id_profil" class="form-label">Profil</label>
                                <select id="id_profil" name="id_profil" class="form-control" required>
                                    <option value="">- Pilih Profil -</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_layanan" class="form-label">Layanan</label>
                                <select id="id_layanan" name="id_layanan" class="form-control" required>
                                    <option value="">- Pilih Layanan -</option>
                                    <?php foreach($layanan as $l): ?>
                                        <option value="<?= $l['id_layanan'] ?>"
                                            <?= $l['id_layanan'] == $booking['id_layanan'] ? 'selected' : '' ?>>
                                            <?= esc($l['nama_layanan']) ?> (<?= esc($l['kategori']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="tgl_booking" class="form-label">Tanggal Booking</label>
                                <input type="date" id="tgl_booking" name="tgl_booking"
                                    class="form-control"
                                    value="<?= $booking['tgl_booking'] ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-control" required>
                                    <option value="Menunggu" <?= $booking['status']=='Menunggu'?'selected':'' ?>>Menunggu</option>
                                    <option value="Diterima" <?= $booking['status']=='Diterima'?'selected':'' ?>>Diterima</option>
                                    <option value="Selesai" <?= $booking['status']=='Selesai'?'selected':'' ?>>Selesai</option>
                                    <option value="Batal" <?= $booking['status']=='Batal'?'selected':'' ?>>Batal</option>
                                </select>
                            </div>
                        </div>

                      <div class="col-sm-12 d-flex justify-content-end">
                        <button
                        type="submit"
                        class="btn btn-primary me-1 mb-1"
                        >
                        Update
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
document.addEventListener('DOMContentLoaded', function() {
    const userSelect = document.getElementById('id_user');
    if (userSelect.value) {
        loadProfiles(userSelect.value);
    }

    userSelect.addEventListener('change', function() {
        loadProfiles(this.value);
    });

    function loadProfiles(userId) {
        const profilSelect = document.getElementById('id_profil');
        profilSelect.innerHTML = '<option value="">Memuat...</option>';

        if (userId) {
            fetch('<?= base_url("booking/getProfilByUser") ?>/' + userId)
            .then(res => res.json())
            .then(data => {
                profilSelect.innerHTML = '<option value="">- Pilih Profil -</option>';
                data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.nama + " (" + p.kategori + ")";
                    if (p.id == "<?= $booking['id_profil'] ?>") {
                        opt.selected = true;
                    }
                    profilSelect.appendChild(opt);
                });
            })
            .catch(err => {
                console.error('Error loading profiles:', err);
                profilSelect.innerHTML = '<option value="">Error loading profiles</option>';
            });
        } else {
            profilSelect.innerHTML = '<option value="">- Pilih Profil -</option>';
        }
    }
});
</script>
