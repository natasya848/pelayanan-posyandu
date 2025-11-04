
<div class="page-heading">
    <h3>Dashboard Admin Posyandu</h3>
    <p class="text-subtitle text-muted">Selamat datang! Pantau layanan kesehatan masyarakat dengan cepat.</p>
</div>
<div class="page-content">
    <section class="row mb-4">
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon purple">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted text-uppercase font-semibold">Total Users</h6>
                            <h5 class="font-extrabold mb-0"><?= $total_users ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon blue">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted text-uppercase font-semibold">Total Bookings</h6>
                            <h5 class="font-extrabold mb-0"><?= $total_bookings ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon green">
                                <i class="bi bi-baby"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted text-uppercase font-semibold">Total Balita</h6>
                            <h5 class="font-extrabold mb-0"><?= $total_balita ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon red">
                                <i class="bi bi-heart-pulse"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted text-uppercase font-semibold">Total Ibu Hamil</h6>
                            <h5 class="font-extrabold mb-0"><?= $total_ibu_hamil ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon cyan">
                                <i class="bi bi-person-eldery-fill"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted text-uppercase font-semibold">Total Lansia</h6>
                            <h5 class="font-extrabold mb-0"><?= $total_lansia ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon yellow">
                                <i class="bi bi-gear"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted text-uppercase font-semibold">Total Layanan</h6>
                            <h5 class="font-extrabold mb-0"><?= $total_layanan ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon orange">
                                <i class="bi bi-clock-history"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted text-uppercase font-semibold">Pending Bookings</h6>
                            <h5 class="font-extrabold mb-0"><?= $pending_bookings ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon primary">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted text-uppercase font-semibold">Quick Actions</h6>
                            <h5 class="font-extrabold mb-0">Manage</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="row">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4>Recent Bookings</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Layanan</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_bookings as $booking): ?>
                                <tr>
                                    <td><?= $booking['id_booking'] ?></td>
                                    <td><?= $booking['user_name'] ?? 'N/A' ?></td>
                                    <td><?= $booking['layanan_name'] ?? 'N/A' ?></td>
                                    <td><span class="badge bg-<?= $booking['status'] == 'Menunggu' ? 'warning' : ($booking['status'] == 'Disetujui' ? 'success' : 'danger') ?>"><?= $booking['status'] ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($booking['created_at'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h4>Quick Links</h4>
                </div>
                <div class="card-body">
                    <a href="<?= base_url('booking') ?>" class="btn btn-primary w-100 mb-2">Kelola Booking</a>
                    <a href="<?= base_url('layanan') ?>" class="btn btn-info w-100 mb-2">Kelola Layanan</a>
                    <a href="<?= base_url('user') ?>" class="btn btn-secondary w-100 mb-2">Kelola Users</a>
                    <a href="<?= base_url('admin/analytics') ?>" class="btn btn-success w-100">Lihat Analitik</a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.stats-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 60px;
    width: 60px;
    border-radius: 10px;
    color: #fff;
    font-size: 1.5rem;
}
.stats-icon.purple { background-color: #667eea; }
.stats-icon.blue { background-color: #764ba2; }
.stats-icon.green { background-color: #f0932b; }
.stats-icon.red { background-color: #eb4d4b; }
.stats-icon.cyan { background-color: #17a2b8; }
.stats-icon.yellow { background-color: #ffc107; }
.stats-icon.orange { background-color: #fd7e14; }
.stats-icon.primary { background-color: #007bff; }
</style>

