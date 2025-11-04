<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan</title>
    <link rel="icon" href="<?= base_url('assets2/img/bulet.png') ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css') ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">

    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Nunito', sans-serif;
        }
        .paper {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        .paper h2 {
            margin-bottom: 30px;
            font-weight: 700;
        }
        .paper .label {
            font-weight: bold;
            color: #333;
        }
        .paper .value {
            margin-bottom: 15px;
            color: #555;
        }
        .paper .badge {
            font-size: 0.9rem;
            padding: 6px 12px;
        }
        .paper .photo-container img {
            max-width: 150px;
            border-radius: 5px;
            margin: 10px 10px 0 0;
            border: 1px solid #ddd;
            cursor: pointer;
        }

        .photo-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .photo-container img {
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 100px;
            height: auto;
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

<div class="paper">
    <h2>Detail Laporan</h2>

    <div class="label">Judul Laporan:</div>
    <div class="value"><?= esc($laporan->judul) ?></div>

    <div class="label">Waktu Lapor:</div>
    <div class="value"><?= date('d M Y H:i', strtotime($laporan->waktu_lapor)) ?></div>

    <div class="label">Pelapor:</div>
    <div class="value"><?= esc($laporan->nama) ?> (<?= esc($laporan->nomor) ?>)</div>

    <div class="label">Kategori:</div>
    <div class="value">
        <?= esc($laporan->kategori) === 'Lainnya' 
            ? esc($laporan->kategori_lainnya) 
            : esc($laporan->kategori) ?>
    </div>

    <div class="label">Status:</div>
    <div class="value">
        <?php if ($laporan->status === 'Menunggu'): ?>
            <span class="badge bg-warning">Menunggu</span>
        <?php elseif ($laporan->status === 'Dikonfirmasi'): ?>
            <span class="badge bg-primary">Dikonfirmasi</span>
        <?php elseif ($laporan->status === 'Diproses'): ?>
            <span class="badge bg-info">Sedang Diproses</span>
        <?php elseif ($laporan->status === 'Ditolak'): ?>
            <span class="badge bg-danger">Laporan Ditolak</span>
        <?php elseif ($laporan->status === 'Selesai'): ?>
            <span class="badge bg-success">Selesai</span>
        <?php endif; ?>
    </div>

    <div class="label">Alamat Lengkap:</div>
    <div class="value"><?= esc($laporan->alamat_lengkap) ?></div>

    <div class="label">Foto Bukti:</div>
        <div class="photo-container">
            <?php if ($laporan->foto_bukti): ?>
                <?php 
                    $fotos = json_decode($laporan->foto_bukti); 
                    if ($fotos && is_array($fotos)):
                        foreach ($fotos as $foto):
                ?>
                    <a href="<?= base_url('uploads/foto_bukti/' . $foto) ?>" 
                    data-lightbox="foto-bukti" 
                    data-title="Foto Bukti" 
                    rel="lightbox">
                        <img src="<?= base_url('uploads/foto_bukti/' . $foto) ?>" alt="Foto Bukti">
                    </a>
                <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">Tidak ada foto bukti.</p>
                <?php endif; ?>
            <?php else: ?>
                <p class="text-muted">Tidak ada foto bukti.</p>
            <?php endif; ?>
        </div>

        <div class="mt-4">
            <a href="<?= base_url('masyarakat/riwayat') ?>" class="btn btn-outline-primary">
                ← Kembali ke Riwayat
            </a>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                if (typeof lightbox !== 'undefined' && lightbox instanceof Object) {
                    lightbox.option({
                        'resizeDuration': 200,
                        'wrapAround': true
                    });
                }
            });
        </script>

    </body>
</html>
