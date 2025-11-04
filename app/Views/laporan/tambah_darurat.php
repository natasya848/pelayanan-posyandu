<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporkan Kejadian Darurat</title>
  <link rel="icon" href="<?= base_url('assets2/img/bulet.png') ?>" type="image/png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Bootstrap & Leaflet -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

  <style>
    body {
      font-family: 'Nunito', sans-serif;
      background-color: #f8f9fa;
    }

    .form-section {
      padding: 2rem 1rem;
      max-width: 960px;
      margin: auto;
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      border-radius: 8px;
      margin-top: 2rem;
    }

    .form-title {
      color: #c1121f;
      font-weight: bold;
      margin-bottom: 1.5rem;
    }

    #map {
      height: 300px;
      border-radius: 6px;
    }

    .preview-image {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 8px;
      margin-right: 10px;
      margin-bottom: 10px;
      position: relative;
    }

    .remove-btn {
      position: absolute;
      top: 0;
      right: 5px;
      background-color: rgba(255, 0, 0, 0.7);
      border: none;
      color: white;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      cursor: pointer;
    }

    .footer {
      background-color: #d32f2f;
      color: white;
      padding: 1rem;
      text-align: center;
      margin-top: 3rem;
    }
  </style>
</head>
<body>

<?= view('masyarakat/navbar'); ?>

<div class="form-section">
  <h3 class="form-title text-center">Laporkan Kejadian Darurat</h3>

  <form action="<?= base_url('laporan/kirim') ?>" method="post" enctype="multipart/form-data">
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

        <div id="kategoriLainnya" style="display:none;" class="mb-3">
          <label>Kategori Lainnya:</label>
          <input type="text" name="kategori_lainnya" class="form-control">
        </div>

        <div class="mb-3">
          <label for="judul" class="form-label">Judul Laporan</label>
          <input type="text" id="judul" class="form-control" name="judul" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <textarea id="deskripsi" class="form-control" name="deskripsi" rows="3" required></textarea>
        </div>

        <div class="mb-3">
          <label for="foto_bukti">Foto Bukti</label>
          <input type="file" id="foto_bukti" class="form-control" accept="image/*" multiple>
          <input type="hidden" name="foto_bukti_data" id="foto_bukti_data">
          <div id="preview" class="d-flex flex-wrap mt-2"></div>
        </div>

      </div>

      <div class="col-md-6">

        <div class="mb-3">
          <label for="alamat_lengkap" class="form-label">Alamat Lengkap</label>
          <textarea id="alamat_lengkap" class="form-control" name="alamat_lengkap" rows="2" required></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Tentukan Lokasi</label>
          <div id="map"></div>
          <small class="text-muted">Klik, drag, atau cari nama lokasi untuk menentukan titik.</small>
        </div>

        <input type="hidden" id="latitude" name="latitude">
        <input type="hidden" id="longitude" name="longitude">
      </div>
    </div>

    <div class="text-center mt-4">
      <button type="submit" class="btn btn-danger px-4">Kirim Laporan</button>
    </div>
  </form>
</div>

<footer class="footer">
  &copy; <?= date('Y') ?> Pelayanan Posyandu. Kesehatan Ibu dan Anak untuk Masyarakat Sehat.
</footer>


<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
  document.getElementById('kategori').addEventListener('change', function () {
    const lainnya = document.getElementById('kategoriLainnya');
    lainnya.style.display = this.value === 'Lainnya' ? 'block' : 'none';
  });

  const map = L.map('map').setView([-2.5489, 118.0149], 5);
  const marker = L.marker([-2.5489, 118.0149], { draggable: true }).addTo(map);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap',
    maxZoom: 18
  }).addTo(map);

  function updatePosition(latlng) {
    document.getElementById('latitude').value = latlng.lat;
    document.getElementById('longitude').value = latlng.lng;

    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${latlng.lat}&lon=${latlng.lng}&format=json`)
      .then(res => res.json())
      .then(data => {
        if (data.display_name) {
          document.getElementById('alamat_lengkap').value = data.display_name;
        }
      });
  }

  marker.on('dragend', function () {
    updatePosition(marker.getLatLng());
  });

  L.Control.geocoder({ defaultMarkGeocode: false })
    .on('markgeocode', function (e) {
      const latlng = e.geocode.center;
      marker.setLatLng(latlng);
      map.setView(latlng, 15);
      updatePosition(latlng);
    })
    .addTo(map);
</script>

<script>
  let filesArray = [];
  const input = document.getElementById('foto_bukti');
  const preview = document.getElementById('preview');
  const hiddenInput = document.getElementById('foto_bukti_data');

  input.addEventListener('change', function (event) {
    Array.from(event.target.files).forEach(file => {
      if (!file.type.startsWith('image/')) return;

      const reader = new FileReader();
      reader.onload = function (e) {
        filesArray.push({ name: file.name, dataUrl: e.target.result });
        renderPreview();
      };
      reader.readAsDataURL(file);
    });
    input.value = '';
  });

  function renderPreview() {
    preview.innerHTML = '';
    filesArray.forEach((file, index) => {
      const wrapper = document.createElement('div');
      wrapper.className = 'position-relative me-2 mb-2';

      const img = document.createElement('img');
      img.src = file.dataUrl;
      img.className = 'preview-image';

      const btn = document.createElement('button');
      btn.innerHTML = '&times;';
      btn.className = 'remove-btn';
      btn.onclick = () => {
        filesArray.splice(index, 1);
        renderPreview();
      };

      wrapper.appendChild(img);
      wrapper.appendChild(btn);
      preview.appendChild(wrapper);
    });

    hiddenInput.value = JSON.stringify(filesArray);
  }
</script>

</body>
</html>
