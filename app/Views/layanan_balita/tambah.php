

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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('layanan_balita/simpan')?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>      
                  <div class="form-body">

                   <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_booking" class="form-label">Pilih Booking Balita</label>
                                <select name="id_booking" id="id_booking" class="form-control" required>
                                    <option value="">- Pilih Booking -</option>
                                    <?php foreach($booking_balita as $b): ?>
                                        <option value="<?= $b['id_booking'] ?>">
                                            <?= esc($b['nama_balita']) ?> - <?= date('d M Y', strtotime($b['tgl_booking'])) ?> - <?= esc($b['nama_layanan']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Berat Badan (kg)</label>
                                <input type="number" name="berat_badan" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Tinggi Badan (cm)</label>
                                <input type="number" name="tinggi_badan" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Lingkar Kepala (cm)</label>
                                <input type="number" name="lingkar_kepala" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Imunisasi</label>
                                <input type="text" name="imunisasi" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Vitamin</label>
                                <input type="text" name="vitamin" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Obat / Suplemen</label>
                                <select name="obat[]" id="obat-select" class="form-select" multiple>
                                    <?php foreach($obat as $o): ?>
                                        <option value="<?= $o['id_obat'] ?>"><?= $o['nama_obat'] ?> (<?= $o['jenis'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Jumlah per Obat</label>
                                <div id="jumlah-container"></div>
                            </div>

                            <div class="mb-3">
                                <label>Catatan</label>
                                <textarea name="catatan" class="form-control"></textarea>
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
document.getElementById('obat-select').addEventListener('change', function() {
    let container = document.getElementById('jumlah-container');
    container.innerHTML = "";
    [...this.selectedOptions].forEach(opt => {
        container.innerHTML += `
            <label>Jumlah untuk ${opt.text}</label>
            <input type="number" name="jumlah[]" class="form-control" value="1" required>
        `;
    });
});
</script>

