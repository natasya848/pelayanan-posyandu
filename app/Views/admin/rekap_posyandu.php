<div class="page-heading">
    <div class="page-title">
        <h3>Rekapitulasi Data Posyandu</h3>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4>Ringkasan Bookings berdasarkan Kategori</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Kategori Layanan</th>
                                <th>Jumlah Booking</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total = array_sum(array_column($bookings_by_category, 'count')); ?>
                            <?php foreach ($bookings_by_category as $item): ?>
                            <tr>
                                <td><?= $item['kategori'] ?? 'N/A' ?></td>
                                <td><?= $item['count'] ?></td>
                                <td><?= $total > 0 ? round(($item['count'] / $total) * 100, 2) : 0 ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total</th>
                                <th><?= $total ?></th>
                                <th>100%</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Tren Bookings Bulanan</h4>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="100"></canvas>
                <script>
                    const ctx = document.getElementById('monthlyChart').getContext('2d');
                    const monthlyData = <?= json_encode($monthly_bookings) ?>;
                    const labels = monthlyData.map(item => `Bulan ${item.month}`);
                    const data = monthlyData.map(item => item.count);
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Jumlah Bookings',
                                data: data,
                                borderColor: '#5DADE2',
                                backgroundColor: 'rgba(93, 173, 226, 0.2)',
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                </script>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Export Data</h4>
            </div>
            <div class="card-body">
                <button onclick="exportToCSV()" class="btn btn-success">Export CSV</button>
                <button onclick="printTable()" class="btn btn-info ms-2">Print Rekap</button>
                <script>
                    function exportToCSV() {
                        let csv = 'Kategori,Jumlah,Pensentase\n';
                        <?php foreach ($bookings_by_category as $item): ?>
                        csv += '<?= $item['kategori'] ?>,<?= $item['count'] ?>,<?= $total > 0 ? round(($item['count'] / $total) * 100, 2) : 0 ?>%\n';
                        <?php endforeach; ?>
                        const blob = new Blob([csv], { type: 'text/csv' });
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = 'rekap_posyandu.csv';
                        a.click();
                    }

                    function printTable() {
                        window.print();
                    }
                </script>
            </div>
        </div>
    </section>
</div>
