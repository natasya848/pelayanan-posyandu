<div class="page-heading">
    <div class="page-title">
        <h3>Analitik & Diagram Posyandu</h3>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Transparansi: Distribusi Status Booking</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="statusPie" height="200"></canvas>
                        <script>
                            const statusCtx = document.getElementById('statusPie').getContext('2d');
                            const statusData = <?= json_encode($booking_statuses) ?>;
                            const labels = statusData.map(item => item.status);
                            const data = statusData.map(item => item.count);
                            const backgroundColors = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0']; // Red, Blue, Yellow, Teal
                            new Chart(statusCtx, {
                                type: 'pie',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        data: data,
                                        backgroundColor: backgroundColors.slice(0, labels.length)
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    plugins: {
                                        legend: { position: 'bottom' }
                                    }
                                }
                            });
                        </script>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Akurasi: Tingkat Persetujuan Booking</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="approvalBar" height="200"></canvas>
                        <script>
                            const approvalCtx = document.getElementById('approvalBar').getContext('2d');
                            const approvalData = <?= json_encode($approval_rates) ?>;
                            const approved = approvalData.find(item => item.status === 'Disetujui')?.count || 0;
                            const rejected = approvalData.find(item => item.status === 'Ditolak')?.count || 0;
                            const pending = approvalData.find(item => item.status === 'Menunggu')?.count || 0;
                            const total = approved + rejected + pending;
                            const accuracyRate = total > 0 ? (approved / total * 100) : 0;
                            new Chart(approvalCtx, {
                                type: 'bar',
                                data: {
                                    labels: ['Disetujui', 'Ditolak', 'Menunggu'],
                                    datasets: [{
                                        label: 'Jumlah',
                                        data: [approved, rejected, pending],
                                        backgroundColor: ['#36A2EB', '#FF6384', '#FFCE56']
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    scales: {
                                        y: { beginAtZero: true }
                                    },
                                    plugins: {
                                        title: { display: true, text: `Akurasi: ${accuracyRate.toFixed(2)}%` }
                                    }
                                }
                            });
                        </script>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Efisiensi: Waktu Pemrosesan Rata-rata</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="efficiencyLine" height="200"></canvas>
                        <script>
                            const efficiencyCtx = document.getElementById('efficiencyLine').getContext('2d');
                            const avgTime = <?= json_encode($avg_processing_time['avg_time'] ?? 0) ?>;
                            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
                            const times = new Array(6).fill(avgTime || 0); 
                            new Chart(efficiencyCtx, {
                                type: 'line',
                                data: {
                                    labels: months,
                                    datasets: [{
                                        label: 'Hari Rata-rata',
                                        data: times,
                                        borderColor: '#4BC0C0',
                                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                        tension: 0.4
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    scales: {
                                        y: { beginAtZero: true }
                                    },
                                    plugins: {
                                        title: { display: true, text: `Rata-rata: ${avgTime || 0} hari` }
                                    }
                                }
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Ringkasan Metrik</h4>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <h5 class="text-primary">Total Bookings: <?= array_sum(array_column($booking_statuses, 'count')) ?></h5>
                                <p class="text-muted">Semua status</p>
                            </div>
                            <div class="col-md-4">
                                <h5 class="text-success">Akurasi Persetujuan: <?= $total > 0 ? round(($approved / $total * 100), 2) : 0 ?>%</h5>
                                <p class="text-muted">Berdasarkan data terbaru</p>
                            </div>
                            <div class="col-md-4">
                                <h5 class="text-info">Efisiensi Rata-rata: <?= $avg_processing_time['avg_time'] ?? 0 ?> hari</h5>
                                <p class="text-muted">Waktu pemrosesan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
