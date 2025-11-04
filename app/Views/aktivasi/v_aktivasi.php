<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>" />
  <title>Aktivasi Akun - Pelayanan Posyandu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to bottom, #AED6F1, #fff);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Montserrat', sans-serif;
    }

    #auth {
      max-width: 450px;
      width: 100%;
      background: rgba(255, 255, 255, 0.98);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(93, 173, 226, 0.3);
      border: 1px solid #AED6F1;
    }

    .auth-logo img {
      max-width: 150px;
      display: block;
      margin: 0 auto 20px;
      object-fit: contain;
    }

    .form-control {
      border-radius: 30px;
      border: 1px solid #5DADE2;
      padding-left: 45px;
    }

    .form-control:focus {
      border-color: #3498DB;
      box-shadow: 0 0 5px rgba(52, 152, 219, 0.4);
    }

    .form-group {
      position: relative;
    }

    .form-group .bi {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      font-size: 18px;
      color: #5DADE2;
    }

    .btn-primary {
      border-radius: 30px;
      background-color: #5DADE2;
      border: none;
      transition: 0.3s ease-in-out;
    }

    .btn-primary:hover {
      background-color: #3498DB;
    }

    .btn-secondary {
      border-radius: 30px;
      border: 1px solid #5DADE2;
      color: #5DADE2;
    }

    .btn-secondary:hover {
      background-color: #5DADE2;
      color: #fff;
    }

    .text-gray-600 a {
      color: #5DADE2;
      font-weight: 600;
      text-decoration: underline;
    }

    .alert-danger {
      border-color: #5DADE2;
      background-color: #E3F2FD;
      color: #1976D2;
      border-radius: 10px;
      font-size: 14px;
    }

    @media (max-width: 768px) {
      #auth {
        margin: 1rem;
        padding: 30px 20px;
      }
      .auth-logo img {
        max-width: 120px;
      }
    }
  </style>
</head>
<body>
  <div id="auth">
    <h5 class="auth-logo">
      <img src="<?= base_url('assets2/img/bulet.png') ?>" alt="Posyandu Logo">
    </h5>

    <?php if(session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach(session()->getFlashdata('errors') as $error): ?>
            <li><?= $error ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('aktivasi/cek') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="form-group mb-3">
            <i class="bi bi-shield-lock"></i>
            <input type="text" name="kode" class="form-control form-control-lg" placeholder="Masukkan Kode Aktivasi" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-2">Aktifkan Akun</button>
    </form>

    <form action="<?= base_url('aktivasi/kirimulang') ?>" method="POST" class="mt-3">
        <?= csrf_field(); ?>
        <button type="submit" class="btn btn-secondary w-100" id="btnKirimUlang" disabled>Kirim Ulang Kode</button>
        <div class="text-center mt-1">
            <small id="timerInfo" class="text-muted"></small>
        </div>
    </form>

    <div class="text-center mt-4 text-lg fs-6">
      <p class='text-gray-600'>Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
    </div>
  </div>

  <script>
    const btn = document.getElementById('btnKirimUlang');
    const timerInfo = document.getElementById('timerInfo');

    let sisa = 60;
    btn.disabled = true;

    const interval = setInterval(() => {
      sisa--;
      timerInfo.textContent = `Tunggu ${sisa} detik untuk kirim ulang kode`;
      if (sisa <= 0) {
        clearInterval(interval);
        btn.disabled = false;
        timerInfo.textContent = '';
      }
    }, 1000);
  </script>
</body>
</html>
