<?php
include __DIR__ . '/../koneksi.php';

// Ambil data klik dari database
$query = $conn->query("
    SELECT button_clicked, COUNT(*) AS jumlah 
    FROM user_behavior 
    WHERE button_clicked IN ('dashboard', 'profil', 'setting')
    GROUP BY button_clicked
");

$data = ['dashboard' => 0, 'profil' => 0, 'setting' => 0];
while ($row = $query->fetch_assoc()) {
    $data[$row['button_clicked']] = (int)$row['jumlah'];
}
$conn->close();
?>

<section class="dashboard-section">
    <header class="topbar">
        <h2>Dashboard Aktivitas User</h2>
        <p>Statistik interaksi pengguna dengan tombol utama.</p>
    </header>

    <div class="chart-container">
        <canvas id="clickChart"></canvas>
    </div>
</section>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('clickChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Dashboard', 'Profil', 'Setting'],
        datasets: [{
            label: 'Jumlah Klik',
            data: [<?= $data['dashboard']; ?>, <?= $data['profil']; ?>, <?= $data['setting']; ?>],
            backgroundColor: ['#e1306c', '#0095f6', '#f0b90b'],
            borderRadius: 10
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            title: {
                display: true,
                text: 'Interaksi Pengguna (Tombol Sidebar)',
                color: '#fff',
                font: { size: 16 }
            }
        },
        scales: {
            x: {
                ticks: { color: '#ddd' },
                grid: { color: 'rgba(255,255,255,0.1)' }
            },
            y: {
                ticks: { color: '#ddd' },
                grid: { color: 'rgba(255,255,255,0.1)' },
                beginAtZero: true
            }
        }
    }
});
</script>
