<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
  <title>Register - Pelayanan Posyandu</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  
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
      height: auto;
      display: block;
      margin: 0 auto 20px;
      object-fit: contain;
    }

    .form-control {
      border-radius: 30px;
      border: 1px solid #5DADE2;
    }

    .form-control:focus {
      border-color: #3498DB;
      box-shadow: 0 0 5px rgba(52, 152, 219, 0.4);
    }

    .form-control-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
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

    .text-gray-600 a {
      color: #5DADE2;
      font-weight: 600;
      text-decoration: underline;
    }

    .step {
      display: none;
    }

    .step.active {
      display: block;
    }

    .warning-box {
      background: #E3F2FD;
      color: #1976D2;
      padding: 8px;
      border: 1px solid #BBDEFB;
      border-radius: 5px;
      margin-top: 5px;
      font-size: 14px;
    }

    .btn input[type="radio"]:checked + i {
      color: white;
    }

    .btn input[type="radio"]:checked ~ * {
      color: white;
      font-weight: bold;
    }

    .btn input[type="radio"]:checked ~ i.bi-envelope,
    .btn input[type="radio"]:checked ~ span {
      color: white;
    }

    .btn input[type="radio"]:checked ~ i.bi-envelope {
      background-color: transparent;
    }

    .btn input[type="radio"]:checked ~ i.bi-whatsapp {
      background-color: transparent;
    }

    .btn input[type="radio"]:checked ~ i {
      transform: scale(1.2);
    }

    .btn input[type="radio"]:checked ~ i.bi-envelope,
    .btn input[type="radio"]:checked ~ span {
      color: black;
    }

    .btn input[type="radio"]:checked ~ i.bi-whatsapp,
    .btn input[type="radio"]:checked ~ span {
      color: black;
    }

    .btn input[type="radio"]:checked ~ i.bi-envelope {
      color: black;
    }

    .btn[value="email"]:checked ~ i,
    .btn[value="email"]:checked ~ span {
      color: black;
    }

    .btn[value="email"]:checked {
      background-color: #5DADE2;
    }

    .btn[value="wa"]:checked {
      background-color: #5DADE2;
    }

    .btn input[type="radio"]:checked ~ * {
      color: black !important;
    }

    .btn input[type="radio"]:checked ~ i {
      transform: scale(1.2);
    }

    .btn input[type="radio"]:checked ~ * {
      color: black !important;
    }

    .btn input[type="radio"]:checked ~ i.bi-envelope,
    .btn input[type="radio"]:checked ~ i.bi-whatsapp {
      background-color: transparent !important;
    }

    .btn input[type="radio"]:checked ~ i {
      transform: scale(1.2);
    }

    .btn input[type="radio"]:checked ~ * {
      background-color: transparent;
    }

    .btn input[type="radio"]:checked ~ span {
      color: white;
    }

    .btn input[type="radio"]:checked:checked ~ * {
      font-weight: bold;
    }

    .alert-danger {
      border-color: #5DADE2;
      background-color: #E3F2FD;
      color: #1976D2;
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

    <?php if(session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger">
        <ul>
          <?php foreach(session()->getFlashdata('errors') as $error): ?>
            <li><?= $error ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('register/aksi_register') ?>" method="POST">
      <?= csrf_field(); ?>

      <div id="step-1" class="step active">
        <div class="form-group position-relative mb-3">
          <input type="email" name="email" class="form-control form-control-lg ps-5" placeholder="Email" required>
          <i class="bi bi-envelope form-control-icon"></i>
        </div>
        <div class="form-group position-relative mb-3">
          <input type="password" name="password" class="form-control form-control-lg ps-5" placeholder="Password" required>
          <i class="bi bi-shield-lock form-control-icon"></i>
        </div>

        <div id="password-warning" class="warning-box" style="display:none;">
          <i class='bi bi-exclamation-triangle-fill'></i> Password harus mengandung minimal satu angka.
        </div>

        <button type="button" class="btn btn-primary btn-block btn-lg mt-4 w-100" onclick="validateAndNext()">Lanjut</button>
      </div>

      <div id="step-2" class="step">
        <div class="form-group position-relative mb-3">
          <input type="text" name="nama" class="form-control form-control-lg ps-5" placeholder="Nama Lengkap" required>
          <i class="bi bi-person form-control-icon"></i>
        </div>

        <div class="form-group position-relative mb-3">
          <input type="text" name="no_hp" class="form-control form-control-lg ps-5" placeholder="8xxxxxxxx" required>
          <i class="bi bi-phone form-control-icon"></i>
        </div>

        <div class="form-group position-relative mb-3">
          <textarea name="alamat" class="form-control form-control-lg" rows="3" placeholder="Alamat Lengkap" required style="padding-left: 45px; resize: vertical;"></textarea>
          <i class="bi bi-geo-alt form-control-icon"></i>
        </div>

        <button type="button" class="btn btn-primary btn-block btn-lg mt-4 w-100" onclick="validateAndNext()">Lanjut</button>
      </div>

      <div id="step-3" class="step">
        <div class="form-group mb-4 text-center">
          <label class="mb-3 d-block">Pilih Metode Aktivasi</label>

          <div class="d-flex justify-content-center gap-3 flex-wrap">
            <label class="btn btn-outline-primary d-flex align-items-center gap-2 px-4 py-2 rounded-3">
              <input type="radio" name="aktivasi_via" value="email" class="d-none" required>
              <i class="bi bi-envelope fs-5"></i>
              <span class="fw-semibold">Email</span>
            </label>

            <label class="btn btn-outline-primary d-flex align-items-center gap-2 px-4 py-2 rounded-3">
              <input type="radio" name="aktivasi_via" value="wa" class="d-none" required>
              <i class="bi bi-whatsapp fs-5"></i>
              <span class="fw-semibold">WhatsApp</span>
            </label>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg rounded-pill px-5 w-100">Daftar</button>
      </div>


    </form>

    <div class="text-center mt-4 text-lg fs-6">
      <p class='text-gray-600'>Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
    </div>
  </div>

  <script>
    let currentStep = 1;

    function nextStep(step) {
      document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
      document.getElementById('step-' + step).classList.add('active');
    }

    function validateAndNext() {
      if (currentStep === 1) {
        var password = document.querySelector('input[name="password"]').value;
        var warning = document.getElementById('password-warning');
        var pattern = /\d/;

        if (!pattern.test(password)) {
          warning.style.display = "block";
          return;
        } else {
          warning.style.display = "none";
        }
      }

      currentStep++;
      nextStep(currentStep);
    }
</script>   
</body>
</html>
