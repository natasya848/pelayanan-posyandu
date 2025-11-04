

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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('layanan_ibuhamil/simpan')?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>      
                  <div class="form-body">

                   <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_booking" class="form-label">Pilih Booking Ibu Hamil</label>
                                <select name="id_booking" id="id_booking" class="form-control" required>
                                    <option value="">- Pilih Booking -</option>
                                    <?php foreach($booking_ibuhamil as $b): ?>
                                        <option value="<?= $b['id_booking'] ?>">
                                            <?= esc($b['nama_ibu']) ?> - <?= date('d M Y', strtotime($b['tgl_booking'])) ?> - <?= esc($b['nama_layanan']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Usia Kehamilan (minggu)</label>
                                <input type="number" id="usia_kehamilan" name="usia_kehamilan" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Perkiraan Lahir</label>
                                <input type="date" id="tgl_perkiraan_lahir" name="tgl_perkiraan_lahir" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Berat Badan (kg)</label>
                                <input type="number" step="0.1" name="berat_badan" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tekanan Darah</label>
                                <input type="text" name="tekanan_darah" class="form-control" placeholder="contoh: 110/70" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Suplemen</label>
                                <input type="text" name="suplemen" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Catatan</label>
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
    $('#id_booking').on('change', function(){
        var selected = $(this).val();
        if(selected){
            $.ajax({
                url: '<?= base_url("layanan_ibuhamil/getBooking") ?>/'+selected,
                type: 'GET',
                dataType: 'json',
                success: function(res){
                    $('input[name="usia_kehamilan"]').val(res.usia_kehamilan);
                    $('input[name="tgl_perkiraan_lahir"]').val(res.tgl_perkiraan_lahir);
                }
            });
        }
    });
</script>
