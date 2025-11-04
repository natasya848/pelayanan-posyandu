<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
    <title>Layanan Posyandu - Pelayanan Posyandu</title>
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
        .service-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.2);
            border: 1px solid #AED6F1;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(93, 173, 226, 0.3);
        }
        .service-icon {
            font-size: 3rem;
            color: #5DADE2;
        }
        .btn-primary {
            background-color: #5DADE2;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #3498DB;
        }
        .kategori-badge {
            background: linear-gradient(135deg, #AED6F1, #85C1E9);
            color: #2c3e50;
            font-weight: bold;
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

    <div class="container-fluid py-5">
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="fw">Layanan Posyandu</h2>
                </div>
                <div class="col-12">
                    <select id="kategori-filter" class="form-select mb-3" style="max-width: 200px;">
                        <option value="">Semua Kategori</option>
                        <option value="Balita">Balita</option>
                        <option value="Ibu Hamil">Ibu Hamil</option>
                        <option value="Lansia/Umum">Lansia/Umum</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <?php if (!empty($layanan)): ?>
                <?php foreach($layanan as $layanan_item): ?>
                    <div class="col-md-6 col-lg-4 mb-4" data-kategori="<?= esc($layanan_item['kategori']) ?>">
                        <div class="service-card h-100 p-4">
                            <div class="text-center mb-3">
                                <?php if ($layanan_item['kategori'] === 'Balita'): ?>
                                    <i class="bi bi-baby service-icon"></i>
                                <?php elseif ($layanan_item['kategori'] === 'Ibu Hamil'): ?>
                                    <i class="bi bi-heart-pulse service-icon"></i>
                                <?php else: ?>
                                    <i class="bi bi-person-walking service-icon"></i>
                                <?php endif; ?>
                                <span class="badge kategori-badge ms-2"><?= esc($layanan_item['kategori']) ?></span>
                            </div>
                            <h5 class="text-center mb-3"><?= esc($layanan_item['nama_layanan']) ?></h5>
                            <p class="text-muted"><?= esc($layanan_item['keterangan']) ?></p>
                            <div class="d-flex justify-content-between mb-3">
                                <small><i class="bi bi-calendar3"></i> <?= esc($layanan_item['jadwal_hari']) ?></small>
                                <small><i class="bi bi-clock"></i> <?= date('H:i', strtotime($layanan_item['jam_mulai'])) ?> - <?= date('H:i', strtotime($layanan_item['jam_selesai'])) ?></small>
                            </div>
                            <div class="text-center">
                                <a href="<?= base_url('masyarakat/booking/' . $layanan_item['id_layanan']) ?>" class="btn btn-primary">
                                    <i class="bi bi-calendar-check"></i> Booking Layanan
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i> Belum ada layanan tersedia. Hubungi petugas posyandu.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('kategori-filter').addEventListener('change', function() {
            const filter = this.value;
            const cards = document.querySelectorAll('[data-kategori]');
            cards.forEach(card => {
                const kat = card.getAttribute('data-kategori');
                if (filter === '' || kat === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
