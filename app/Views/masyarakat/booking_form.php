<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
    <title>Booking Layanan - Pelayanan Posyandu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Nunito:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #AED6F1, #fff);
            font-family: 'Nunito', sans-serif;
            padding-top: 20px;
            padding-left: 20px;
            padding-right: 20px;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }
        .booking-form {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.2);
            border: 1px solid #AED6F1;
            padding: 30px;
        }
        .profile-option {
            background: white;
            border: 2px solid #AED6F1;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: border-color 0.3s ease;
        }
        .profile-option:hover, .profile-option.selected {
            border-color: #5DADE2;
            background: #f8fbff;
        }
        .btn-primary {
            background-color: #5DADE2;
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
        }
        .btn-primary:hover {
            background-color: #3498DB;
        }
        .nav-icons {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 1000;
        }
        .nav-icon {
            background: #5DADE2;
            color: white;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1.5rem;
            transition: background-color 0.3s ease;
        }
        .nav-icon:hover {
            background-color: #3498DB;
        }
    </style>
</head>
<body>
    <div class="nav-icons">
        <a href="<?= base_url('masyarakat') ?>" class="nav-icon" title="Dashboard">
            <i class="bi bi-house-door"></i>
        </a>
        <a href="<?= base_url('logout') ?>" class="nav-icon" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <div class="booking-form">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">Booking Layanan</h2>
                        <p class="text-muted">Pilih profil dan tanggal untuk <?= esc($layanan['nama_layanan']) ?></p>
                        <small class="text-primary">Kategori: <?= esc($layanan['kategori']) ?> | Jadwal: <?= esc($layanan['jadwal_hari']) ?> (<?= date('H:i', strtotime($layanan['jam_mulai'])) ?> - <?= date('H:i', strtotime($layanan['jam_selesai'])) ?>)</small>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('masyarakat/simpan_booking') ?>" method="POST">
                        <?= csrf_field(); ?>
                        <input type="hidden" name="id_layanan" value="<?= $layanan['id_layanan'] ?>">

                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Profil</label>
                            <?php if (!empty($profiles)): ?>
                                <div id="profile-options">
                                    <?php if (isset($profiles['balita']) && !empty($profiles['balita'])): ?>
                                        <?php foreach($profiles['balita'] as $pb): ?>
                                            <div class="profile-option" onclick="selectProfile(this, '<?= $pb['id_balita'] ?>', 'Balita - <?= esc($pb['nama_balita']) ?>')">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-baby fs-3 text-primary me-3"></i>
                                                    <div>
                                                        <strong><?= esc($pb['nama_balita']) ?></strong>
                                                        <br><small>Balita | Lahir: <?= date('d/m/Y', strtotime($pb['tgl_lahir'])) ?></small>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                    <?php if (isset($profiles['ibu']) && !empty($profiles['ibu'])): ?>
                                        <?php foreach($profiles['ibu'] as $pi): ?>
                                            <div class="profile-option" onclick="selectProfile(this, '<?= $pi['id_ibu'] ?>', 'Ibu Hamil - Kehamilan <?= esc($pi['usia_kehamilan']) ?> minggu')">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-heart-pulse fs-3 text-primary me-3"></i>
                                                    <div>
                                                        <strong>Ibu Hamil</strong>
                                                        <br><small>HPL: <?= date('d/m/Y', strtotime($pi['tgl_perkiraan_lahir'])) ?></small>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                    <?php if (isset($profiles['lansia']) && !empty($profiles['lansia'])): ?>
                                        <?php foreach($profiles['lansia'] as $pl): ?>
                                            <div class="profile-option" onclick="selectProfile(this, '<?= $pl['id_lansia'] ?>', 'Lansia - <?= esc($pl['nama_umum']) ?>')">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-person-walking fs-3 text-primary me-3"></i>
                                                    <div>
                                                        <strong><?= esc($pl['nama_umum']) ?></strong>
                                                        <br><small>Usia: <?= esc($pl['usia']) ?> tahun | <?= $pl['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></small>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <input type="hidden" name="id_profil" id="selected-profile" required>
                                <small class="text-danger" id="profile-error" style="display:none;">Pilih profil terlebih dahulu.</small>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> Belum ada profil yang sesuai untuk kategori ini. <a href="<?= base_url('masyarakat/profil') ?>">Tambahkan profil</a> sebelum booking.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label for="tgl_booking" class="form-label fw-bold">Tanggal Booking</label>
                            <input type="date" class="form-control" id="tgl_booking" name="tgl_booking" min="<?= date('Y-m-d') ?>" required>
                            <div class="form-text">Pilih tanggal sesuai jadwal layanan (<?= esc($layanan['jadwal_hari']) ?>).</div>
                            <small class="text-danger" id="date-error" style="display:none;">Tanggal yang dipilih tidak sesuai dengan jadwal layanan. Pilih hari lain.</small>
                        </div>

                        <div class="mb-4">
                            <label for="slot_waktu" class="form-label fw-bold">Pilih Slot Waktu</label>
                            <select class="form-select" id="slot_waktu" name="id_slot" required>
                                <option value="">- Pilih Tanggal Terlebih Dahulu -</option>
                            </select>
                            <div class="form-text">Slot akan muncul otomatis setelah memilih tanggal.</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('masyarakat/layanan') ?>" class="btn btn-secondary me-md-2">Batal</a>
                            <button type="submit" class="btn btn-primary" id="submit-btn" disabled>Konfirmasi Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedId = null;
        const jadwalHari = '<?= esc($layanan['jadwal_hari']) ?>';
        const allowedDays = jadwalHari.split(',').map(day => day.trim()).map(day => {
            const dayMap = {
                'Senin': 1, 'Selasa': 2, 'Rabu': 3, 'Kamis': 4,
                'Jumat': 5, 'Sabtu': 6, 'Minggu': 0
            };
            return dayMap[day] || -1;
        }).filter(day => day !== -1);

        function selectProfile(element, id, label) {
            document.querySelectorAll('.profile-option').forEach(opt => opt.classList.remove('selected'));
            element.classList.add('selected');
            selectedId = id;
            document.getElementById('selected-profile').value = id;
            document.getElementById('profile-error').style.display = 'none';
            document.getElementById('submit-btn').disabled = false;

            console.log('Selected: ' + label);
        }

        document.getElementById('tgl_booking').addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const dayOfWeek = selectedDate.getDay();
            if (allowedDays.includes(dayOfWeek)) {
                document.getElementById('date-error').style.display = 'none';
                if (selectedId) {
                    document.getElementById('submit-btn').disabled = false;
                }
            } else {
                document.getElementById('date-error').style.display = 'block';
                this.value = '';
                document.getElementById('submit-btn').disabled = true;
            }
        });

        document.querySelector('form').addEventListener('submit', function(e) {
            if (!selectedId) {
                e.preventDefault();
                document.getElementById('profile-error').style.display = 'block';
            }
            const tglInput = document.getElementById('tgl_booking');
            if (tglInput.value) {
                const selectedDate = new Date(tglInput.value);
                const dayOfWeek = selectedDate.getDay();
                if (!allowedDays.includes(dayOfWeek)) {
                    e.preventDefault();
                    document.getElementById('date-error').style.display = 'block';
                }
            }
        });

        document.getElementById('tgl_booking').addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const dayOfWeek = selectedDate.getDay();
            const idLayanan = <?= $layanan['id_layanan'] ?>;
            const slotSelect = document.getElementById('slot_waktu');

            if (allowedDays.includes(dayOfWeek)) {
                document.getElementById('date-error').style.display = 'none';

                fetch(`<?= base_url('masyarakat/getSlotByLayananTanggal') ?>/${idLayanan}/${this.value}`)
                    .then(res => res.json())
                    .then(data => {
                        slotSelect.innerHTML = '';

                        if (data.length === 0) {
                            slotSelect.innerHTML = `<option value="">Tidak ada slot tersedia</option>`;
                            return;
                        }

                        data.forEach(slot => {
                            const tersedia = slot.kapasitas - slot.kapasitas_terpakai;
                            const label = `${slot.jam_mulai.substr(0,5)} - ${slot.jam_selesai.substr(0,5)} (Kapasitas: ${slot.kapasitas_terpakai}/${slot.kapasitas})`;
                            const option = document.createElement('option');
                            option.value = slot.id_slot;
                            option.textContent = label;
                            option.disabled = tersedia <= 0;
                            slotSelect.appendChild(option);
                        });
                    })
                    .catch(err => {
                        console.error('Error loading slot:', err);
                        slotSelect.innerHTML = `<option value="">Gagal memuat slot</option>`;
                    });

                if (selectedId) {
                    document.getElementById('submit-btn').disabled = false;
                }
            } else {
                document.getElementById('date-error').style.display = 'block';
                this.value = '';
                slotSelect.innerHTML = `<option value="">-- Pilih Tanggal Terlebih Dahulu --</option>`;
                document.getElementById('submit-btn').disabled = true;
            }
        });
    </script>
</body>
</html>
