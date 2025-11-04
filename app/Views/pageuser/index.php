<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
  <title>Selamat Datang di Pelayanan Posyandu</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background-color: #fff;
      color: #333;
    }

    header {
      background-color: #AED6F1;
      color: #fff;
      padding: 2rem 0;
    }

    .hero {
      padding: 4rem 2rem;
      background: linear-gradient(to bottom, #AED6F1, #fff);
      color: #333;
      text-align: center;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
      color: #2C3E50;
    }

    .hero p {
      font-size: 1.2rem;
      color: #5D6D7E;
    }

    .btn-primary {
      background-color: #5DADE2;
      border: none;
    }

    .btn-primary:hover {
      background-color: #3498DB;
    }

    .btn-outline-primary {
      border-color: #5DADE2;
      color: #5DADE2;
    }

    .btn-outline-primary:hover {
      background-color: #5DADE2;
      color: #fff;
    }

    .feature-box {
      text-align: center;
      padding: 2rem 1rem;
      background-color: #fff;
      border: 1px solid #D5DBDB;
      border-radius: 10px;
      margin-bottom: 1rem;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .feature-box img {
      width: 80px;
      height: 80px;
      margin-bottom: 1rem;
    }

    .footer {
      background-color: #AED6F1;
      color: #fff;
      padding: 1rem;
      text-align: center;
      margin-top: 2rem;
    }

    .auth-logo {
      font-size: 2rem;
      font-weight: bold;
      color: #2C3E50;
    }

    .logo-img {
      max-width: 150px;
      height: auto;
      display: block;
      margin: 0 auto;
    }

    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2rem;
      }
      .hero {
        padding: 2rem 1rem;
      }
      .feature-box {
        margin-bottom: 2rem;
      }
      .logo-img {
        max-width: 120px;
      }
    }
  </style>
</head>
<body>

  <header class="text-center">
    <div class="container">
      <img src="<?= base_url('assets2/img/bulet.png') ?>" alt="Posyandu Logo" class="logo-img mb-3">
      <h1 class="auth-logo">Pelayanan Posyandu</h1>
      <p class="mb-0">Kesehatan Ibu dan Anak untuk Masyarakat Sehat</p>
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <h1>Selamat Datang</h1>
      <p class="lead">Layanan kesehatan terintegrasi untuk ibu hamil, balita, dan keluarga di posyandu terdekat.</p>
      <div class="mt-4">
        <a href="<?= base_url('login') ?>" class="btn btn-primary btn-lg me-2">Masuk</a>
        <a href="<?= base_url('register') ?>" class="btn btn-outline-primary btn-lg">Daftar</a>
      </div>
    </div>
  </section>

  <section class="container mt-5">
    <h2 class="text-center mb-4" style="color: #2C3E50;">Layanan Kami</h2>
    <div class="row">
      <div class="col-12 col-md-6 col-lg-3 feature-box">
        <img src="https://img.icons8.com/ios-filled/100/5DADE2/pregnant.png" alt="Ibu Hamil">
        <h5>Pelayanan Ibu Hamil</h5>
        <p>Pemeriksaan kesehatan, nutrisi, dan pendampingan kehamilan.</p>
      </div>
      <div class="col-12 col-md-6 col-lg-3 feature-box">
        <img src="https://img.icons8.com/ios-filled/100/5DADE2/baby.png" alt="Balita">
        <h5>Pelayanan Balita</h5>
        <p>Monitoring pertumbuhan, imunisasi, dan kesehatan anak.</p>
      </div>
      <div class="col-12 col-md-6 col-lg-3 feature-box">
        <img src="https://img.icons8.com/ios-filled/100/5DADE2/calendar.png" alt="Booking">
        <h5>Booking Layanan</h5>
        <p>Jadwalkan kunjungan dan layanan kesehatan dengan mudah.</p>
      </div>
      <div class="col-12 col-md-6 col-lg-3 feature-box">
        <img src="https://img.icons8.com/ios-filled/100/5DADE2/user.png" alt="Profil">
        <h5>Profil & Notifikasi</h5>
        <p>Kelola profil keluarga dan terima notifikasi penting.</p>
      </div>
    </div>
  </section>

  <footer class="footer">
    <div class="container">
      &copy; <?= date('Y') ?> Sistem Pelayanan Posyandu. Semua Hak Dilindungi.
    </div>
  </footer>

</body>
</html>
