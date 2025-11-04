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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('layanan_umum/simpan')?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>       
                  <div class="form-body">

                   <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_booking" class="form-label">Pilih Booking Lansia & Umum</label>
                                <select name="id_booking" id="id_booking" class="form-control" required>
                                    <option value="">- Pilih Booking -</option>
                                    <?php foreach($booking_umum as $b): ?>
                                        <option value="<?= $b['id_booking'] ?>">
                                            <?= esc($b['nama_lansia_umum']) ?> - <?= date('d M Y', strtotime($b['tgl_booking'])) ?> - <?= esc($b['nama_layanan']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Berat Badan (kg)</label>
                                <input type="number" step="0.1" name="berat_badan" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Tekanan Darah (mmHg)</label>
                                <input type="text" name="tekanan_darah" class="form-control" placeholder="120/80" required>
                            </div>

                            <div class="mb-3">
                                <label>Keluhan</label>
                                <textarea name="keluhan" class="form-control"></textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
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
