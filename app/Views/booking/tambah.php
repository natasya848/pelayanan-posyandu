

<div id="main-content">
  <div class="page-heading">
    <div class="page-title">
      <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
          <h3>Input <?=$title?></h3>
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
              Input <?=$title?>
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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('booking/simpan')?>" method="post" enctype="multipart/form-data">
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
                            <label for="id_user" class="form-label">User</label>
                            <select id="id_user" name="id_user" class="form-control" required>
                              <option value="">- Pilih User -</option>
                              <?php foreach($users as $u): ?>
                                <option value="<?= $u['id_user'] ?>"><?= esc($u['nama']) ?></option>
                              <?php endforeach; ?>
                            </select>
                          </div>

                          <div class="mb-3">
                            <label for="id_profil" class="form-label">Profil</label>
                            <select id="id_profil" name="id_profil" class="form-control" required>
                              <option value="">- Pilih Profil -</option>
                            </select>
                          </div>

                          <div class="mb-3">
                            <label for="id_layanan" class="form-label">Layanan</label>
                            <select id="id_layanan" name="id_layanan" class="form-control" required>
                              <option value="">- Pilih Layanan -</option>
                              <?php foreach($layanan as $l): ?>
                                <option value="<?= $l['id_layanan'] ?>" data-jadwal="<?= strtolower($l['jadwal_hari']) ?>">
                                  <?= esc($l['nama_layanan']) ?> (<?= esc($l['kategori']) ?>)
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-6">
                          <div class="mb-3">
                            <label for="tgl_booking" class="form-label">Tanggal Booking</label>
                            <input type="date" id="tgl_booking" name="tgl_booking" class="form-control" required disabled>
                            <div class="form-text">Pilih tanggal sesuai jadwal layanan.</div>
                            <small class="text-danger" id="date-error" style="display:none;">Tanggal yang dipilih tidak sesuai dengan jadwal layanan. Pilih hari lain.</small>
                          </div>

                          <div class="mb-3">
                            <label for="id_slot" class="form-label">Slot Waktu</label>
                            <select id="id_slot" name="id_slot" class="form-control" required>
                              <option value="">- Pilih Slot Waktu -</option>
                            </select>
                          </div>

                          <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-control" required>
                              <option value="Menunggu">Menunggu</option>
                              <option value="Diterima">Diterima</option>
                              <option value="Selesai">Selesai</option>
                              <option value="Batal">Batal</option>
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

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const userSelect = document.getElementById('id_user');
    const profilSelect = document.getElementById('id_profil');
    const layananSelect = document.getElementById('id_layanan');
    const tanggalInput = document.getElementById('tgl_booking');
    const slotSelect = document.getElementById('id_slot');
    const errorDiv = document.getElementById('date-error');

    userSelect.addEventListener('change', function() {
      const userId = this.value;
      profilSelect.innerHTML = '<option value="">Memuat...</option>';

      if (userId) {
        fetch('<?= base_url("booking/getProfilByUser") ?>/' + userId)
          .then(res => res.json())
          .then(data => {
            profilSelect.innerHTML = '<option value="">- Pilih Profil -</option>';
            data.forEach(p => {
              const opt = document.createElement('option');
              opt.value = p.id;
              opt.textContent = `${p.nama} (${p.kategori})`;
              profilSelect.appendChild(opt);
            });
          })
          .catch(() => profilSelect.innerHTML = '<option value="">Gagal memuat profil</option>');
      } else {
        profilSelect.innerHTML = '<option value="">- Pilih Profil -</option>';
      }
    });

    layananSelect.addEventListener('change', function() {
      const selected = layananSelect.options[layananSelect.selectedIndex];
      const jadwalHari = selected.dataset.jadwal || '';
      tanggalInput.disabled = false;
      tanggalInput.value = "";
      slotSelect.innerHTML = '<option value="">- Pilih Slot Waktu -</option>';
      errorDiv.style.display = 'none';

      tanggalInput.replaceWith(tanggalInput.cloneNode(true));
      const newTanggalInput = document.getElementById('tgl_booking');

      newTanggalInput.addEventListener('change', function() {
        const [year, month, day] = this.value.split('-');
        const tgl = new Date(year, month - 1, day);
        const hari = tgl.toLocaleString('id-ID', { weekday: 'long' }).toLowerCase();
        const allowedDays = jadwalHari.split(',').map(h => h.trim().toLowerCase());

        if (!allowedDays.includes(hari)) {
          errorDiv.style.display = 'block';
          this.value = "";
          slotSelect.innerHTML = '<option value="">- Pilih Slot Waktu -</option>';
        } else {
          errorDiv.style.display = 'none';
          loadSlot();
        }
      });
    });

    function loadSlot() {
      const layananId = layananSelect.value;
      const tanggal = document.getElementById('tgl_booking').value;
      if (!layananId || !tanggal) return;

      slotSelect.innerHTML = '<option value="">Memuat slot...</option>';

      fetch(`<?= base_url('booking/getSlotByLayananTanggal') ?>/${layananId}/${tanggal}`)
        .then(res => res.json())
        .then(data => {
          slotSelect.innerHTML = '<option value="">- Pilih Slot Waktu -</option>';

          if (!data || data.length === 0) {
            slotSelect.innerHTML = '<option value="">Tidak ada slot tersedia</option>';
            return;
          }

          data.forEach(s => {
            const opt = document.createElement('option');
            const full = s.kapasitas_terpakai >= s.kapasitas;

            opt.value = s.id_slot;
            opt.textContent = `${s.jam_mulai} - ${s.jam_selesai} (Kapasitas: ${s.kapasitas_terpakai}/${s.kapasitas})`;
            if (full) {
              opt.disabled = true;
              opt.textContent += " - Penuh";
            }
            slotSelect.appendChild(opt);
          });
        })
        .catch(() => slotSelect.innerHTML = '<option value="">Gagal memuat slot</option>');
    }
  });
</script>
