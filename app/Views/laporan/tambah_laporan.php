<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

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
              <form class="form-horizontal form-label-left" novalidate action="<?= base_url('laporan/simpan')?>" method="post" enctype="multipart/form-data">
                <form class="form form-horizontal">
                  <div class="form-body">

                   <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori</label>
                                <select id="kategori" class="form-control" name="kategori" required>
                                    <option value="Kebakaran">Kebakaran</option>
                                    <option value="Kecelakaan">Kecelakaan</option>
                                    <option value="Kriminal">Kriminal</option>
                                    <option value="Bencana Alam">Bencana Alam</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div id="kategoriLainnya" style="display: none;">
                                <label>Kategori Lainnya:</label>
                                <input type="text" name="kategori_lainnya" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Laporan</label>
                                <input type="text" id="judul" class="form-control" name="judul" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea id="deskripsi" class="form-control" name="deskripsi" rows="2" required></textarea>
                            </div>     
                            
                             <div class="mb-3">
                                <label for="foto_bukti">Foto Bukti </label>
                                <input type="file" id="foto_bukti" class="form-control" accept="image/*" multiple>
                                <input type="hidden" name="foto_bukti_data" id="foto_bukti_data">
                            </div>
                            <div id="preview" class="mt-2 d-flex flex-wrap"></div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="alamat_lengkap" class="form-label">Alamat Lengkap</label>
                                <textarea id="alamat_lengkap" class="form-control" name="alamat_lengkap" rows="2" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pilih Lokasi di Peta</label>
                                <div id="map" style="height: 350px;"></div>
                                <small class="text-muted">Klik, drag, atau cari nama lokasi.</small>
                            </div>

                            <input type="hidden" id="latitude" name="latitude">
                            <input type="hidden" id="longitude" name="longitude">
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
    document.getElementById('kategori').addEventListener('change', function() {
        const lainnya = document.getElementById('kategoriLainnya');
        if (this.value === 'Lainnya') {
            lainnya.style.display = 'block';
        } else {
            lainnya.style.display = 'none';
        }
    });

    const map = L.map('map').setView([-2.5489, 118.0149], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(map);

    const marker = L.marker([-2.5489, 118.0149], { draggable: true }).addTo(map);

    marker.on('dragend', function (e) {
        const { lat, lng } = marker.getLatLng();
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
        .then(res => res.json())
        .then(data => {
            if (data.display_name) {
            document.getElementById('alamat_lengkap').value = data.display_name;
            }
        });
    });

    L.Control.geocoder({
        defaultMarkGeocode: false
    })
    .on('markgeocode', function (e) {
        const latlng = e.geocode.center;
        marker.setLatLng(latlng);
        map.setView(latlng, 15);

        document.getElementById('latitude').value = latlng.lat;
        document.getElementById('longitude').value = latlng.lng;
        document.getElementById('alamat_lengkap').value = e.geocode.name;
    })
    .addTo(map);
</script>

<script>
    let filesArray = [];

    const input = document.getElementById('foto_bukti');
    const preview = document.getElementById('preview');
    const hiddenInput = document.getElementById('foto_bukti_data');

    input.addEventListener('change', function(event){
        Array.from(event.target.files).forEach(file => {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                filesArray.push({
                    name: file.name,
                    dataUrl: e.target.result
                });

                renderPreview();
            };
            reader.readAsDataURL(file);
        });

        input.value = "";
    });

    function renderPreview() {
        preview.innerHTML = '';
        filesArray.forEach((file, index) => {
            const container = document.createElement('div');
            container.style.position = 'relative';
            container.style.margin = '5px';

            const img = document.createElement('img');
            img.src = file.dataUrl;
            img.style.width = '100px';
            img.style.height = '100px';
            img.style.objectFit = 'cover';
            img.style.border = '1px solid #ddd';
            img.style.borderRadius = '8px';

            const closeBtn = document.createElement('button');
            closeBtn.innerHTML = '&times;';
            closeBtn.style.position = 'absolute';
            closeBtn.style.top = '0';
            closeBtn.style.right = '0';
            closeBtn.style.background = 'rgba(255,0,0,0.7)';
            closeBtn.style.border = 'none';
            closeBtn.style.color = 'white';
            closeBtn.style.borderRadius = '50%';
            closeBtn.style.width = '20px';
            closeBtn.style.height = '20px';
            closeBtn.style.cursor = 'pointer';
            closeBtn.onclick = () => {
                filesArray.splice(index, 1);
                renderPreview();
            };

            container.appendChild(img);
            container.appendChild(closeBtn);
            preview.appendChild(container);
        });

        hiddenInput.value = JSON.stringify(filesArray);
    }
</script>