<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
    <title>Dashboard Masyarakat - Pelayanan Posyandu</title>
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
        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.2);
            border: 1px solid #AED6F1;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(93, 173, 226, 0.3);
        }
        .card-icon {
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
        .profile-section {
            background: linear-gradient(135deg, #AED6F1, #85C1E9);
            border-radius: 15px;
            padding: 20px;
            color: white;
        }
        .booking-item {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .status-menunggu { color: #f39c12; }
        .status-diterima { color: #27ae60; }
        .status-selesai { color: #2c3e50; }
        .status-batal { color: #e74c3c; }
        .advantages-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.2);
            border: 1px solid #AED6F1;
            padding: 20px;
            text-align: center;
            height: 100%;
        }
        .advantages-icon {
            font-size: 2.5rem;
            color: #5DADE2;
            margin-bottom: 15px;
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
        .notification-popup {
            position: fixed;
            top: 80px;
            right: 20px;
            width: 350px;
            max-height: 400px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(93, 173, 226, 0.3);
            border: 1px solid #AED6F1;
            z-index: 1001;
            display: none;
            overflow-y: auto;
        }
        .notification-header {
            background: linear-gradient(135deg, #AED6F1, #85C1E9);
            color: white;
            padding: 15px;
            border-radius: 15px 15px 0 0;
            font-weight: 600;
        }
        .notification-item {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s ease;
        }
        .notification-item:hover {
            background-color: rgba(174, 214, 241, 0.1);
        }
        .notification-item:last-child {
            border-bottom: none;
        }
        .notification-title {
            font-weight: 600;
            color: #5DADE2;
            margin-bottom: 5px;
        }
        .notification-message {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 5px;
        }
        .notification-date {
            font-size: 0.8rem;
            color: #999;
        }
        .notification-empty {
            padding: 30px 15px;
            text-align: center;
            color: #666;
        }
        .notification-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="nav-icons">
        <a href="<?= base_url('masyarakat') ?>" class="nav-icon" title="Dashboard">
            <i class="bi bi-house-door"></i>
        </a>
        <a href="#" class="nav-icon position-relative" title="Notifikasi" onclick="showNotifications()">
            <i class="bi bi-bell"></i>
            <?php if (!empty($notifikasi)): ?>
                <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" style="font-size: 0.7rem;">
                    <?= count($notifikasi) ?>
                </span>
            <?php endif; ?>
        </a>
        <a href="<?= base_url('logout') ?>" class="nav-icon" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>

    <div class="container-fluid py-5">
        <div class="row">
            <div class="col-12 mb-4">
                <div class="profile-section text-center">
                    <h2>Selamat Datang, <?= esc($user['nama']) ?>!</h2>
                    <p class="mb-0">Kelola layanan posyandu Anda dengan mudah.</p>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-3 mb-3">
                <div class="dashboard-card h-100 text-center p-4">
                    <i class="bi bi-bookmark-plus card-icon mb-3"></i>
                    <h5>Booking Layanan</h5>
                    <p class="text-muted">Jelajahi dan booking layanan posyandu.</p>
                    <a href="<?= base_url('masyarakat/layanan') ?>" class="btn btn-primary">Booking Layanan</a>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="dashboard-card h-100 text-center p-4">
                    <i class="bi bi-person-lines-fill card-icon mb-3"></i>
                    <h5>Kelola Profil</h5>
                    <p class="text-muted">Tambah/edit profil pribadi dan keluarga.</p>
                    <a href="<?= base_url('masyarakat/profil') ?>" class="btn btn-primary">Kelola Profil</a>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="dashboard-card h-100 text-center p-4">
                    <i class="bi bi-clock-history card-icon mb-3"></i>
                    <h5>Riwayat Booking</h5>
                    <p class="text-muted">Lihat status booking Anda.</p>
                    <a href="#" class="btn btn-primary" onclick="showBookings()">Lihat Riwayat</a>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="dashboard-card h-100 text-center p-4">
                    <i class="bi bi-chat-dots card-icon mb-3"></i>
                    <h5>Chatbot Posyandu</h5>
                    <p class="text-muted">Konsultasi kesehatan dengan AI.</p>
                    <a href="<?= base_url('chatbot') ?>" class="btn btn-primary">Mulai Chat</a>
                </div>
            </div>

        </div>

        <div class="row mb-5">
            <div class="col-12">
                <h4 class="mb-3">Profil Keluarga Anda</h4>
                <div class="row">
                    <?php if (!empty($profil_balita)): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card dashboard-card">
                                <div class="card-body">
                                    <h6 class="card-title">Balita</h6>
                                    <ul class="list-unstyled">
                                        <?php foreach($profil_balita as $pb): ?>
                                            <li class="mb-2"><i class="bi bi-person-circle"></i> <?= esc($pb['nama_balita']) ?> (<?= date('Y-m-d', strtotime($pb['tgl_lahir'])) ?>)</li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <a href="<?= base_url('masyarakat/tambah_profil/balita') ?>" class="btn btn-sm btn-primary">Tambah Balita</a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($profil_ibu)): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card dashboard-card">
                                <div class="card-body">
                                    <h6 class="card-title">Ibu Hamil</h6>
                                    <ul class="list-unstyled">
                                        <?php foreach($profil_ibu as $pi): ?>
                                            <li class="mb-2"><i class="bi bi-heart-pulse"></i> Kehamilan <?= esc($pi['usia_kehamilan']) ?> minggu (HPL: <?= date('Y-m-d', strtotime($pi['tgl_perkiraan_lahir'])) ?>)</li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <a href="<?= base_url('masyarakat/tambah_profil/ibu_hamil') ?>" class="btn btn-sm btn-primary">Tambah Ibu Hamil</a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($profil_lansia)): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card dashboard-card">
                                <div class="card-body">
                                    <h6 class="card-title">Lansia/Umum</h6>
                                    <ul class="list-unstyled">
                                        <?php foreach($profil_lansia as $pl): ?>
                                            <li class="mb-2"><i class="bi bi-person-badge"></i> <?= esc($pl['nama_umum']) ?> (<?= esc($pl['usia']) ?> tahun, <?= $pl['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?>)</li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <a href="<?= base_url('masyarakat/tambah_profil/lansia') ?>" class="btn btn-sm btn-primary">Tambah Lansia</a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($profil_balita) && empty($profil_ibu) && empty($profil_lansia)): ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle"></i> Belum ada profil keluarga. <a href="<?= base_url('masyarakat/tambah_profil/balita') ?>">Tambahkan sekarang</a> untuk memulai booking layanan.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12">
                <h4 class="mb-4 text-center">Keunggulan Posyandu Kami</h4>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="advantages-card h-100">
                            <i class="bi bi-ui-checks advantages-icon"></i>
                            <h6>Layanan Terintegrasi</h6>
                            <p class="text-muted">Semua kebutuhan kesehatan ibu, anak, dan lansia dalam satu platform mudah.</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="advantages-card h-100">
                            <i class="bi bi-calendar-check advantages-icon"></i>
                            <h6>Booking Mudah</h6>
                            <p class="text-muted">Jadwalkan layanan posyandu kapan saja dengan proses yang cepat dan sederhana.</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="advantages-card h-100">
                            <i class="bi bi-heart-pulse advantages-icon"></i>
                            <h6>Monitoring Kesehatan</h6>
                            <p class="text-muted">Pantau perkembangan kesehatan keluarga Anda secara real-time dan terstruktur.</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="advantages-card h-100">
                            <i class="bi bi-people advantages-icon"></i>
                            <h6>Dukungan Komunitas</h6>
                            <p class="text-muted">Bergabunglah dengan komunitas untuk berbagi pengalaman dan tips kesehatan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12">
                <h4 class="mb-3">Booking Terbaru</h4>
                <div id="bookings-list">
                    <?php if (!empty($bookings)): ?>
                        <?php foreach($bookings as $booking): ?>
                            <div class="booking-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= esc($booking['nama_layanan']) ?></strong>
                                        <br>
                                        <small>
                                            Pasien: <?= esc($booking['nama_pasien']) ?> |
                                            Tanggal: <?= date('d/m/Y', strtotime($booking['tgl_booking'])) ?>
                                        </small>
                                        <?php if (!empty($booking['estimasi_mulai'])): ?>
                                            <br><small class="text-muted">
                                                Estimasi: <?= date('H:i', strtotime($booking['estimasi_mulai'])) ?> -
                                                <?= date('H:i', strtotime($booking['estimasi_selesai'])) ?>
                                                (± <?= esc($booking['estimasi_waktu_tunggu']) ?> menit)
                                            </small>
                                        <?php else: ?>
                                            <br><small class="text-muted fst-italic">
                                                Estimasi akan muncul setelah dikonfirmasi petugas
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                    <span class="badge bg-secondary status-<?= strtolower($booking['status']) ?>"><?= esc($booking['status']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="bi bi-calendar-x"></i> Belum ada booking. <a href="<?= base_url('masyarakat/layanan') ?>">Buat booking pertama Anda</a>.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div id="notification-popup" class="notification-popup">
        <div class="notification-header">
            <i class="bi bi-bell me-2"></i>Notifikasi
            <button class="notification-close" onclick="closeNotificationPopup()">&times;</button>
        </div>
        <div id="notification-content">
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showBookings() {
            alert('Riwayat booking dapat dilihat di sini. Implementasi lengkap akan menampilkan daftar lengkap.');
        }

        function showNotifications() {
            const notifications = <?php echo json_encode($notifikasi ?? []); ?>;
            const popup = document.getElementById('notification-popup');
            const content = document.getElementById('notification-content');

            if (notifications.length === 0) {
                content.innerHTML = '<div class="notification-empty"><i class="bi bi-bell-slash" style="font-size: 2rem; color: #ccc;"></i><br>Tidak ada notifikasi baru.</div>';
            } else {
                let html = '';
                notifications.forEach(notif => {
                    const date = new Date(notif.created_at).toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    html += `
                        <div class="notification-item">
                            <div class="notification-title">${notif.judul}</div>
                            <div class="notification-message">${notif.pesan}</div>
                            <div class="notification-date">${date}</div>
                        </div>
                    `;
                });
                content.innerHTML = html;
            }

            popup.style.display = 'block';
        }

        function closeNotificationPopup() {
            document.getElementById('notification-popup').style.display = 'none';
        }

        document.addEventListener('click', function(event) {
            const popup = document.getElementById('notification-popup');
            const bellIcon = document.querySelector('.nav-icon[title="Notifikasi"]');

            if (!popup.contains(event.target) && !bellIcon.contains(event.target)) {
                popup.style.display = 'none';
            }
        });
    </script>
</body>
</html>
