<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/bulet.png') ?>">
    <title>Kelola Profil - Pelayanan Posyandu</title>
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
        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.2);
            border: 1px solid #AED6F1;
            padding: 20px;
            margin-bottom: 20px;
        }
        .profile-item {
            background: white;
            border: 1px solid #AED6F1;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            transition: box-shadow 0.3s ease;
        }
        .profile-item:hover {
            box-shadow: 0 4px 10px rgba(93, 173, 226, 0.2);
        }
        .btn-primary, .btn-outline-primary {
            border-radius: 20px;
            padding: 8px 16px;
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
            color: white;
        }
        .btn-danger {
            border-radius: 20px;
            padding: 8px 16px;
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
            <div class="col-md-10">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Kelola Profil</h2>
                </div>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <div class="profile-card">
                    <h4><i class="bi bi-person-circle"></i> Profil Pribadi</h4>
                    <form action="<?= base_url('masyarakat/edit_profil_user') ?>" method="POST" class="row g-3">
                        <?= csrf_field(); ?>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama" value="<?= esc($user['nama']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor HP</label>
                            <input type="text" class="form-control" name="no_hp" value="<?= esc($user['no_hp']) ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="3" required><?= esc($user['alamat']) ?></textarea>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
                        </div>
                    </form>
                </div>

                <div class="profile-card">
                    <h4><i class="bi bi-plus-circle"></i> Tambah Profil Keluarga</h4>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="<?= base_url('masyarakat/tambah_profil/balita') ?>" class="btn btn-outline-primary w-100 h-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-baby fs-3 me-2"></i> Tambah Balita
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="<?= base_url('masyarakat/tambah_profil/ibu_hamil') ?>" class="btn btn-outline-primary w-100 h-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-heart-pulse fs-3 me-2"></i> Tambah Ibu Hamil
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="<?= base_url('masyarakat/tambah_profil/lansia') ?>" class="btn btn-outline-primary w-100 h-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-person-walking fs-3 me-2"></i> Tambah Lansia/Umum
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <?php if (!empty($profil_balita)): ?>
                        <div class="col-md-4">
                            <h5 class="mb-3"><i class="bi bi-baby"></i> Profil Balita</h5>
                            <?php foreach($profil_balita as $pb): ?>
                                <div class="profile-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong><?= esc($pb['nama_balita']) ?></strong>
                                            <br>
                                            <small>Lahir: <?= date('d/m/Y', strtotime($pb['tgl_lahir'])) ?> | <?= $pb['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></small>
                                        </div>
                                        <div>
                                            <a href="<?= base_url('masyarakat/edit_profil/balita/' . $pb['id_balita']) ?>" class="btn btn-outline-primary btn-sm me-1"><i class="bi bi-pencil"></i></a>
                                            <a href="<?= base_url('masyarakat/hapus_profil/balita/' . $pb['id_balita']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus profil ini?')"><i class="bi bi-trash"></i></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($profil_ibu)): ?>
                        <div class="col-md-4">
                            <h5 class="mb-3"><i class="bi bi-heart-pulse"></i> Profil Ibu Hamil</h5>
                            <?php foreach($profil_ibu as $pi): ?>
                                <div class="profile-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong>Ibu Hamil</strong>
                                            <br>
                                            <small>Usia Kehamilan: <?= esc($pi['usia_kehamilan']) ?> minggu | HPL: <?= date('d/m/Y', strtotime($pi['tgl_perkiraan_lahir'])) ?></small>
                                        </div>
                                        <div>
                                            <a href="<?= base_url('masyarakat/edit_profil/ibu_hamil/' . $pi['id_ibu']) ?>" class="btn btn-outline-primary btn-sm me-1"><i class="bi bi-pencil"></i></a>
                                            <a href="<?= base_url('masyarakat/hapus_profil/ibu_hamil/' . $pi['id_ibu']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus profil ini?')"><i class="bi bi-trash"></i></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($profil_lansia)): ?>
                        <div class="col-md-4">
                            <h5 class="mb-3"><i class="bi bi-person-walking"></i> Profil Lansia/Umum</h5>
                            <?php foreach($profil_lansia as $pl): ?>
                                <div class="profile-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong><?= esc($pl['nama_umum']) ?></strong>
                                            <br>
                                            <small>Usia: <?= esc($pl['usia']) ?> tahun | Lahir: <?= date('d/m/Y', strtotime($pl['tgl_lahir'])) ?> | <?= $pl['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></small>
                                        </div>
                                        <div>
                                            <a href="<?= base_url('masyarakat/edit_profil/lansia/' . $pl['id_lansia']) ?>" class="btn btn-outline-primary btn-sm me-1"><i class="bi bi-pencil"></i></a>
                                            <a href="<?= base_url('masyarakat/hapus_profil/lansia/' . $pl['id_lansia']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus profil ini?')"><i class="bi bi-trash"></i></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($profil_balita) && empty($profil_ibu) && empty($profil_lansia)): ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle"></i> Belum ada profil keluarga. Gunakan tombol di atas untuk menambahkan.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
</body>
</html>
