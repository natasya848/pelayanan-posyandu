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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('jadwal_slot/update/' . $slot['id_slot']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>  
                <form class="form form-horizontal">
                  <div class="form-body">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Layanan</label>
                                <select name="id_layanan" id="id_layanan" class="form-control" required>
                                    <option value="">- Pilih Layanan -</option>
                                    <?php foreach($layanan as $l): ?>
                                        <option value="<?= $l['id_layanan'] ?>" 
                                                data-hari="<?= $l['jadwal_hari'] ?>" 
                                                <?= ($slot['id_layanan'] == $l['id_layanan']) ? 'selected' : '' ?>>
                                            <?= esc($l['nama_layanan']) ?> (<?= esc($l['jadwal_hari']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Tenaga Kesehatan</label>
                                <select name="id_tenaga" class="form-control" required>
                                    <option value="">- Pilih Tenaga Kesehatan -</option>
                                    <?php foreach($tenaga as $t): ?>
                                        <option value="<?= $t['id_tenaga'] ?>"
                                            <?= ($slot['id_tenaga'] == $t['id_tenaga']) ? 'selected' : '' ?>>
                                            <?= esc($t['nama']) ?> - <?= esc($t['jabatan']) ?> - <?= esc($t['spesialisasi']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Tanggal (Sesuai Hari Jadwal Layanan)</label>
                                <input type="date" id="tanggal" name="tanggal" class="form-control" 
                                    value="<?= $slot['tanggal'] ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Jam Mulai</label>
                                <input type="time" id="jam_mulai" name="jam_mulai" class="form-control" 
                                    value="<?= $slot['jam_mulai'] ?>" required>
                            </div>   

                            <div class="mb-3">
                                <label>Jam Selesai</label>
                                <input type="time" id="jam_selesai" name="jam_selesai" class="form-control" 
                                    value="<?= $slot['jam_selesai'] ?>" required>
                            </div>   

                            <div class="mb-3">
                                <label>Kapasitas</label>
                                <input type="number" name="kapasitas" class="form-control" 
                                    value="<?= $slot['kapasitas'] ?>" required>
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
    document.addEventListener('DOMContentLoaded', function () {
        const selectLayanan = document.getElementById('id_layanan');
        const tanggalInput = document.getElementById('tanggal');
        const jamMulai = document.getElementById('jam_mulai');
        const jamSelesai = document.getElementById('jam_selesai');

        selectLayanan.addEventListener('change', function() {
            const id = this.value;
            if (!id) return;

            fetch(`<?= base_url('jadwal_slot/layanan/') ?>${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert('Data layanan tidak ditemukan');
                        return;
                    }

                    jamMulai.value = data.jam_mulai;
                    jamSelesai.value = data.jam_selesai;

                    const hariLayanan = data.jadwal_hari.toLowerCase();
                    const tanggalSekarang = new Date();
                    let tanggalTerpilih = null;

                    for (let i = 0; i < 7; i++) {
                        const cekTanggal = new Date();
                        cekTanggal.setDate(tanggalSekarang.getDate() + i);
                        const hari = cekTanggal.toLocaleDateString('id-ID', { weekday: 'long' }).toLowerCase();
                        if (hari.includes(hariLayanan)) {
                            tanggalTerpilih = cekTanggal.toISOString().split('T')[0];
                            break;
                        }
                    }

                    if (tanggalTerpilih) {
                        tanggalInput.value = tanggalTerpilih;
                    } else {
                        tanggalInput.value = '';
                        alert('Tidak ditemukan hari sesuai jadwal minggu ini!');
                    }
                })
                .catch(err => console.error(err));
        });
    });
</script>