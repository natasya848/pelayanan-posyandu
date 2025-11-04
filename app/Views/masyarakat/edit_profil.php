<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
    <title>Edit Profil - Pelayanan Posyandu</title>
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
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.2);
            border: 1px solid #AED6F1;
            padding: 30px;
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
        .form-icon {
            font-size: 3rem;
            color: #5DADE2;
            margin-bottom: 20px;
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
                <div class="form-card">
                    <div class="text-center mb-4">
                        <?php if ($tipe === 'balita'): ?>
                            <i class="bi bi-baby form-icon"></i>
                            <h2>Edit Profil Balita</h2>
                        <?php elseif ($tipe === 'ibu_hamil'): ?>
                            <i class="bi bi-heart-pulse form-icon"></i>
                            <h2>Edit Profil Ibu Hamil</h2>
                        <?php elseif ($tipe === 'lansia'): ?>
                            <i class="bi bi-person-walking form-icon"></i>
                            <h2>Edit Profil Lansia/Umum</h2>
                        <?php endif; ?>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('masyarakat/update_profil/' . $tipe . '/' . $profil['id_' . ($tipe === 'balita' ? 'balita' : ($tipe === 'ibu_hamil' ? 'ibu' : 'lansia'))]) ?>" method="POST">
                        <?= csrf_field(); ?>

                        <?php if ($tipe === 'balita'): ?>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Nama Balita</label>
                                    <input type="text" class="form-control" name="nama" value="<?= esc($profil['nama_balita']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tanggal Lahir</label>
                                    <input type="date" class="form-control" name="tgl_lahir" value="<?= esc($profil['tgl_lahir']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Jenis Kelamin</label>
                                    <select class="form-select" name="jenis_kelamin" required>
                                        <option value="L" <?= $profil['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                        <option value="P" <?= $profil['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                                    </select>
                                </div>
                            </div>
                        <?php elseif ($tipe === 'ibu_hamil'): ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Usia Kehamilan (minggu)</label>
                                    <input type="number" class="form-control" name="usia_kehamilan" value="<?= esc($profil['usia_kehamilan']) ?>" min="1" max="42" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tanggal Perkiraan Lahir</label>
                                    <input type="date" class="form-control" name="tgl_perkiraan_lahir" value="<?= esc($profil['tgl_perkiraan_lahir']) ?>" required>
                                </div>
                            </div>
                        <?php elseif ($tipe === 'lansia'): ?>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" class="form-control" name="nama_umum" value="<?= esc($profil['nama_umum']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="tgl_lahir_lansia_edit" name="tgl_lahir" value="<?= esc($profil['tgl_lahir']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Usia</label>
                                    <input type="number" class="form-control" id="usia_lansia_edit" name="usia" value="<?= esc($profil['usia']) ?>" min="60" required readonly>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Jenis Kelamin</label>
                                    <select class="form-select" name="jenis_kelamin" required>
                                        <option value="L" <?= $profil['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                        <option value="P" <?= $profil['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                                    </select>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="<?= base_url('masyarakat/profil') ?>" class="btn btn-secondary me-md-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($tipe === 'lansia'): ?>
    <script>
        document.getElementById('tgl_lahir_lansia_edit').addEventListener('change', function() {
            const birthDate = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            document.getElementById('usia_lansia_edit').value = age;
        });
    </script>
    <?php endif; ?>
</body>
</html>
